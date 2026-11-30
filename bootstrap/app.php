<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(
    basePath: dirname(__DIR__)
)
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware): void {

        /*
        |--------------------------------------------------------------------------
        | Railway / Reverse Proxy vertrouwen
        |--------------------------------------------------------------------------
        |
        | Railway plaatst de Laravel-app achter een reverse proxy.
        |
        | Zonder deze instelling kan Laravel bij:
        |
        |     $request->ip()
        |
        | bijvoorbeeld het interne IP-adres van Railway zien in plaats
        | van het publieke IP-adres van de bezoeker.
        |
        | Door de Railway proxy te vertrouwen kan Laravel gebruikmaken van
        | forwarding headers zoals:
        |
        | - X-Forwarded-For
        | - X-Forwarded-Proto
        | - X-Forwarded-Host
        | - X-Forwarded-Port
        |
        | Dit is belangrijk voor onze login-security module.
        |
        */

        $middleware->trustProxies(
            at: '*'
        );

        // The web session is available to this middleware after StartSession.
        // Apply visitor language preference to public and authenticated pages.
        $middleware->web(append: [\App\Http\Middleware\SetSiteLocale::class]);
    })

    ->withExceptions(function (Exceptions $exceptions): void {

        /*
        |--------------------------------------------------------------------------
        | JSON responses voor API requests
        |--------------------------------------------------------------------------
        |
        | Bestaande Mashal-configuratie behouden.
        |
        */

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request): bool =>
                $request->is('api/*') ||
                $request->expectsJson(),
        );

        // Keep CSRF protection enabled, but never expose Laravel's technical
        // "Page Expired" screen to visitors. Return a clear retry message and
        // send browser forms back through a fresh GET/session.
        $exceptions->render(
            static function (HttpExceptionInterface $exception, Request $request) {
                $status = $exception->getStatusCode();

                if ($status === 419 && $request->isMethod('POST')) {
                    $message = __('Je sessie is vernieuwd. Probeer het opnieuw.');

                    if ($request->expectsJson() || $request->ajax()) {
                        return response()->json([
                            'message' => $message,
                            'refresh' => true,
                        ], 419, ['Cache-Control' => 'no-store']);
                    }

                    if ($request->is('contact')) {
                        return redirect()->route(
                            'contact',
                            ['session_expired' => '1'],
                            303
                        );
                    }

                    return redirect()->back(303)->with('status', $message);
                }

                // Convert uncaught Laravel 429 pages into one consistent,
                // friendly message. Route-specific security limits remain active.
                if ($status === 429) {
                    $message = __('Je doet dit iets te snel. Probeer het zo opnieuw.');

                    if ($request->expectsJson() || $request->ajax()) {
                        return response()->json([
                            'message' => $message,
                            'retry_after' => max(1, (int) ($exception->getHeaders()['Retry-After'] ?? 60)),
                        ], 429, ['Cache-Control' => 'no-store']);
                    }

                    return redirect()->back(303)->with('status', $message);
                }

                return null;
            }
        );
    })

    ->create();
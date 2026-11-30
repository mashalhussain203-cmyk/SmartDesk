<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final class SocialKitYouTubeController extends Controller
{
    private const SESSION_KEY = 'socialkit_ytd_jobs';

    public function start(Request $request): JsonResponse
    {
        $input = $request->validate([
            'url' => ['required', 'string', 'max:2048'],
            'format' => ['required', 'in:mp4,mp3'],
            'quality' => ['nullable', 'in:240p,360p,480p,720p,1080p'],
        ]);

        $url = $this->youtubeUrl($input['url']);
        if (!$url) {
            return response()->json(['message' => 'Plak een geldige openbare YouTube-video-, Shorts- of youtu.be-link.'], 422);
        }

        $key = trim((string) config('socialkit.api_key'));
        if ($key === '') {
            return response()->json([
                'message' => 'De YouTube-downloadservice is nog niet geactiveerd. De beheerder moet SOCIALKIT_API_KEY instellen in Railway → SmartDesk → Variables.',
                'code' => 'provider_not_configured',
            ], 503);
        }

        $payload = ['url' => $url, 'format' => $input['format']];
        if ($input['format'] === 'mp4') {
            $payload['quality'] = $input['quality'] ?? '480p';
        }

        try {
            $response = Http::acceptJson()
                ->withHeaders(['x-access-key' => $key])
                ->connectTimeout(10)->timeout(35)
                ->post('https://api.socialkit.dev/v2/youtube/download', $payload);

            if (!$response->successful()) {
                return $this->providerError($response->status(), $response->json());
            }

            $data = $response->json('data', []);
            $jobId = is_array($data) ? (string) ($data['jobId'] ?? '') : '';
            if (!preg_match('/^[A-Za-z0-9_-]{16,80}$/', $jobId)) {
                Log::warning('SocialKit YouTube start returned an invalid job id', ['http_status' => $response->status()]);
                return response()->json(['message' => 'De downloadservice gaf geen geldige opdracht terug. Probeer het later opnieuw.'], 502);
            }

            $jobs = $request->session()->get(self::SESSION_KEY, []);
            $jobs[$jobId] = time() + 3600;
            $request->session()->put(self::SESSION_KEY, array_slice($jobs, -10, null, true));

            return response()->json([
                'job_id' => $jobId,
                'status' => (string) ($data['status'] ?? 'queued'),
                'status_url' => route('youtube-downloader.status', ['jobId' => $jobId]),
            ], 202)->header('Cache-Control', 'private, no-store');
        } catch (\Throwable $e) {
            Log::warning('SocialKit YouTube start request failed', ['exception' => get_class($e)]);
            return response()->json(['message' => 'De externe downloadservice is tijdelijk niet bereikbaar. Probeer het later opnieuw.'], 503);
        }
    }

    public function status(Request $request, string $jobId): JsonResponse
    {
        if (!preg_match('/^[A-Za-z0-9_-]{16,80}$/', $jobId)) {
            return response()->json(['message' => 'Ongeldige downloadsessie.'], 404);
        }

        $jobs = $request->session()->get(self::SESSION_KEY, []);
        if (!is_array($jobs) || !isset($jobs[$jobId]) || (int) $jobs[$jobId] < time()) {
            return response()->json(['message' => 'Deze downloadsessie is verlopen. Start de download opnieuw.'], 404);
        }

        $key = trim((string) config('socialkit.api_key'));
        if ($key === '') {
            return response()->json(['message' => 'De YouTube-downloadservice is niet geconfigureerd.'], 503);
        }

        try {
            $response = Http::acceptJson()
                ->withHeaders(['x-access-key' => $key])
                ->connectTimeout(10)->timeout(25)
                ->get('https://api.socialkit.dev/v2/downloads/'.rawurlencode($jobId));

            if (!$response->successful()) {
                $providerBody = $response->json();
                $providerCode = is_array($providerBody) ? (string) ($providerBody['code'] ?? $providerBody['errorCode'] ?? '') : '';
                if ($response->status() === 403 && $providerCode === 'insufficient_credits') {
                    return response()->json(['status' => 'awaiting_credits', 'message' => 'Er is extra SocialKit-tegoed nodig. Vul tegoed aan; deze downloadopdracht blijft behouden en wordt daarna opnieuw gecontroleerd.'])->header('Cache-Control', 'private, no-store');
                }
                return $this->providerError($response->status(), $providerBody);
            }

            $data = $response->json('data', []);
            if (!is_array($data)) {
                return response()->json(['message' => 'De downloadservice gaf een ongeldige status terug.'], 502);
            }

            $status = (string) ($data['status'] ?? 'processing');
            if (!in_array($status, ['queued', 'processing', 'ready', 'failed'], true)) {
                $status = 'processing';
            }

            $result = ['status' => $status];
            if ($status === 'failed') {
                $code = (string) ($data['errorCode'] ?? '');
                $result['message'] = match ($code) {
                    'content_unavailable' => 'Deze video is niet openbaar beschikbaar of kan niet worden opgehaald.',
                    'media_not_ready' => 'Deze livestream heeft nog geen beschikbare opname.',
                    'unsupported_format' => 'Dit videoformaat is niet beschikbaar. Probeer MP4 of een andere kwaliteit.',
                    'file_too_large', 'duration_limit_exceeded' => 'Deze video overschrijdt de limiet van de downloadservice.',
                    'quality_unavailable' => 'De gekozen videokwaliteit is niet beschikbaar. Kies een lagere kwaliteit.',
                    'insufficient_credits' => 'Het SocialKit-tegoed is op. Vul tegoed aan en probeer daarna dezelfde opdracht opnieuw.',
                    default => 'De downloadservice kon deze video niet verwerken. Probeer een andere openbare video.',
                };
            }

            if ($status === 'ready') {
                $downloadUrl = (string) ($data['downloadUrl'] ?? '');
                $parts = parse_url($downloadUrl);
                if (!is_array($parts)
                    || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
                    || strtolower((string) ($parts['host'] ?? '')) !== 'socialkit-downloads.s3.amazonaws.com') {
                    return response()->json(['status' => 'failed', 'message' => 'De downloadservice gaf geen veilige downloadlink terug.'], 502);
                }

                $result['download_url'] = $downloadUrl;
                $result['title'] = mb_substr((string) ($data['title'] ?? 'YouTube-video'), 0, 180);
                $result['quality'] = (string) ($data['quality'] ?? '');
                $result['format'] = (string) ($data['format'] ?? '');
                $result['file_size'] = (string) ($data['fileSizeMB'] ?? '');
                $result['duration'] = (int) ($data['durationSeconds'] ?? 0);
                $result['expires_in'] = (int) ($data['expiresIn'] ?? 3600);
                $result['credits_cost'] = isset($data['creditsCost']) ? (int) $data['creditsCost'] : null;
            }

            return response()->json($result)->header('Cache-Control', 'private, no-store');
        } catch (\Throwable $e) {
            Log::warning('SocialKit YouTube status request failed', ['exception' => get_class($e)]);
            return response()->json(['message' => 'De downloadstatus kan tijdelijk niet worden opgehaald.'], 503);
        }
    }

    private function providerError(int $status, mixed $body): JsonResponse
    {
        $code = is_array($body) ? (string) ($body['code'] ?? $body['errorCode'] ?? '') : '';
        $message = match (true) {
            $status === 401, $status === 403 && $code !== 'insufficient_credits' => 'De API-sleutel is ongeldig of heeft geen toegang. Controleer SOCIALKIT_API_KEY in Railway.',
            $code === 'insufficient_credits' => 'Het SocialKit-tegoed is op. Vul tegoed aan voordat je opnieuw downloadt.',
            $status === 429 => 'De downloadservice ontvangt te veel verzoeken. Wacht even en probeer opnieuw.',
            $status >= 500 => 'De externe downloadservice heeft tijdelijk een storing.',
            default => 'De downloadservice heeft het verzoek geweigerd. Controleer de YouTube-link en probeer opnieuw.',
        };

        Log::warning('SocialKit YouTube provider returned an error', ['http_status' => $status, 'provider_code' => $code]);
        return response()->json(['message' => $message], $status === 429 ? 429 : ($status >= 500 ? 503 : 422));
    }

    private function youtubeUrl(string $input): ?string
    {
        $input = trim($input);
        $parts = parse_url($input);
        if (!is_array($parts) || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
            || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])) {
            return null;
        }

        $host = strtolower((string) ($parts['host'] ?? ''));
        if (!in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'music.youtube.com', 'youtu.be'], true)) {
            return null;
        }

        $path = (string) ($parts['path'] ?? '');
        $id = null;
        if ($host === 'youtu.be') {
            $id = trim($path, '/');
        } else {
            parse_str((string) ($parts['query'] ?? ''), $query);
            $id = $query['v'] ?? null;
            if (!$id && preg_match('~^/(?:shorts|embed|live)/([A-Za-z0-9_-]{11})(?:/|$)~', $path, $matches)) {
                $id = $matches[1];
            }
        }

        return is_string($id) && preg_match('/^[A-Za-z0-9_-]{11}$/', $id)
            ? 'https://www.youtube.com/watch?v='.$id
            : null;
    }
}

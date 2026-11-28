@extends('layouts.site-layout')

@section('title', 'Mashal Studio | ' . __('Contact'))

@push('styles')
<style>
    .ms-contact {
        --mc-bg: #080b09;
        --mc-panel: #101612;
        --mc-panel-soft: #131b16;
        --mc-line: rgba(224, 242, 228, .10);
        --mc-text: #f4f7f3;
        --mc-muted: #9aa79d;
        --mc-green: #8bd5a0;
        --mc-green-strong: #4ca96b;
        position: relative;
        isolation: isolate;
        overflow: hidden;
        min-height: 76vh;
        padding: clamp(52px, 7vw, 94px) 0 100px;
        color: var(--mc-text);
        background:
            radial-gradient(ellipse at 12% 0%, rgba(73, 156, 98, .17), transparent 34rem),
            radial-gradient(ellipse at 100% 34%, rgba(73, 156, 98, .08), transparent 30rem),
            var(--mc-bg);
    }

    .ms-contact::before {
        position: absolute;
        z-index: -1;
        inset: 0;
        content: "";
        pointer-events: none;
        opacity: .16;
        background-image: linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);
        background-size: 58px 58px;
        mask-image: linear-gradient(to bottom, black, transparent 75%);
    }

    .ms-contact-shell {
        width: min(1120px, calc(100% - 48px));
        margin: 0 auto;
    }

    .ms-contact-hero {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 30px;
        margin-bottom: 38px;
    }

    .ms-contact-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        color: var(--mc-green);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .19em;
        text-transform: uppercase;
    }

    .ms-contact-eyebrow::before {
        width: 26px;
        height: 1px;
        content: "";
        background: var(--mc-green);
    }

    .ms-contact-title {
        max-width: 760px;
        margin: 0;
        color: var(--mc-text);
        font-size: clamp(43px, 7vw, 78px);
        font-weight: 750;
        letter-spacing: -.065em;
        line-height: .98;
    }

    .ms-contact-title span {
        color: var(--mc-green);
    }

    .ms-contact-lead {
        max-width: 620px;
        margin: 20px 0 0;
        color: var(--mc-muted);
        font-size: 14px;
        line-height: 1.85;
    }

    .ms-contact-status {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        gap: 9px;
        margin-bottom: 7px;
        padding: 11px 15px;
        border: 1px solid rgba(139, 213, 160, .18);
        border-radius: 999px;
        background: rgba(139, 213, 160, .055);
        color: #c5e8ce;
        font-size: 11px;
        font-weight: 650;
        white-space: nowrap;
    }

    .ms-contact-status::before {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        content: "";
        background: #79ce91;
        box-shadow: 0 0 0 4px rgba(121, 206, 145, .11);
    }

    .ms-contact-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.55fr) minmax(260px, .75fr);
        align-items: start;
        gap: 20px;
    }

    .ms-contact-form-panel,
    .ms-contact-info-card {
        border: 1px solid var(--mc-line);
        border-radius: 25px;
        background: linear-gradient(145deg, rgba(255,255,255,.045), rgba(255,255,255,.014)), var(--mc-panel);
        box-shadow: 0 24px 70px rgba(0,0,0,.24), inset 0 1px 0 rgba(255,255,255,.025);
    }

    .ms-contact-form-panel {
        padding: clamp(23px, 4vw, 40px);
    }

    .ms-contact-form-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 28px;
    }

    .ms-contact-form-heading h2,
    .ms-contact-info-card h2 {
        margin: 0;
        color: var(--mc-text);
        font-size: 21px;
        font-weight: 700;
        letter-spacing: -.035em;
    }

    .ms-contact-form-heading p {
        margin: 8px 0 0;
        color: var(--mc-muted);
        font-size: 12px;
        line-height: 1.7;
    }

    .ms-contact-required {
        padding: 7px 10px;
        border: 1px solid var(--mc-line);
        border-radius: 999px;
        color: #aeb9b0;
        font-size: 10px;
        white-space: nowrap;
    }

    .ms-contact-alert {
        display: flex;
        gap: 11px;
        margin: 0 0 22px;
        padding: 14px 16px;
        border: 1px solid transparent;
        border-radius: 13px;
        font-size: 12px;
        line-height: 1.65;
    }

    .ms-contact-alert-success {
        border-color: rgba(92, 190, 119, .28);
        background: rgba(55, 142, 79, .12);
        color: #b7e9c2;
    }

    .ms-contact-alert-error {
        border-color: rgba(239, 100, 100, .25);
        background: rgba(170, 52, 52, .11);
        color: #ffb6b6;
    }

    .ms-contact-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 19px 16px;
    }

    .ms-contact-field-full {
        grid-column: 1 / -1;
    }

    .ms-contact-field label {
        display: block;
        margin: 0 0 9px;
        color: #dce5dd;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .015em;
    }

    .ms-contact-field label span {
        color: #829087;
        font-weight: 500;
    }

    .ms-contact-input,
    .ms-contact-textarea {
        display: block;
        width: 100%;
        box-sizing: border-box;
        border: 1px solid rgba(221, 239, 225, .12);
        border-radius: 13px;
        outline: none;
        background: rgba(4, 8, 5, .42);
        color: #f4f7f3;
        font: inherit;
        font-size: 13px;
        transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
    }

    .ms-contact-input {
        min-height: 51px;
        padding: 0 15px;
    }

    .ms-contact-textarea {
        min-height: 180px;
        padding: 15px;
        resize: vertical;
        line-height: 1.7;
    }

    .ms-contact-input::placeholder,
    .ms-contact-textarea::placeholder {
        color: #68756b;
    }

    .ms-contact-input:focus,
    .ms-contact-textarea:focus {
        border-color: rgba(139, 213, 160, .65);
        background: rgba(9, 17, 11, .8);
        box-shadow: 0 0 0 4px rgba(104, 190, 128, .10);
    }

    .ms-contact-input.is-invalid,
    .ms-contact-textarea.is-invalid {
        border-color: rgba(255, 112, 112, .72);
    }

    .ms-contact-error {
        margin-top: 7px;
        color: #ff9f9f;
        font-size: 11px;
        line-height: 1.5;
    }

    .ms-contact-form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-top: 22px;
    }

    .ms-contact-privacy-note {
        max-width: 290px;
        margin: 0;
        color: #87948a;
        font-size: 10px;
        line-height: 1.65;
    }

    .ms-contact-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 11px;
        min-height: 49px;
        padding: 0 21px;
        border: 1px solid rgba(177, 235, 190, .35);
        border-radius: 12px;
        background: linear-gradient(135deg, #9be0aa, #5fb87a);
        box-shadow: 0 10px 28px rgba(65, 159, 91, .18);
        color: #07120a;
        cursor: pointer;
        font-size: 12px;
        font-weight: 850;
        transition: transform .2s ease, box-shadow .2s ease, filter .2s ease;
    }

    .ms-contact-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 32px rgba(65, 159, 91, .25);
        filter: brightness(1.04);
    }

    .ms-contact-submit:active {
        transform: translateY(0);
    }

    .ms-contact-submit svg {
        width: 15px;
        height: 15px;
    }

    .ms-contact-aside {
        display: grid;
        gap: 16px;
    }

    .ms-contact-info-card {
        padding: 23px;
    }

    .ms-contact-info-card h2 {
        margin-bottom: 10px;
        font-size: 16px;
    }

    .ms-contact-info-card p {
        margin: 0;
        color: var(--mc-muted);
        font-size: 11px;
        line-height: 1.8;
    }

    .ms-contact-email {
        display: block;
        margin-top: 15px;
        color: var(--mc-green);
        font-size: 12px;
        font-weight: 700;
        overflow-wrap: anywhere;
        text-decoration: none;
    }

    .ms-contact-email:hover {
        color: #b8edc4;
        text-decoration: underline;
        text-underline-offset: 4px;
    }

    .ms-contact-divider {
        height: 1px;
        margin: 18px 0;
        background: var(--mc-line);
    }

    .ms-contact-help-list {
        display: grid;
        gap: 13px;
        margin: 16px 0 0;
        padding: 0;
        list-style: none;
    }

    .ms-contact-help-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: #c0cbc2;
        font-size: 11px;
        line-height: 1.55;
    }

    .ms-contact-help-list li::before {
        flex: 0 0 auto;
        width: 6px;
        height: 6px;
        margin-top: 5px;
        border-radius: 50%;
        content: "";
        background: var(--mc-green);
        box-shadow: 0 0 0 4px rgba(139, 213, 160, .08);
    }

    .ms-contact-security {
        border-color: rgba(139, 213, 160, .16);
        background: linear-gradient(145deg, rgba(72, 143, 91, .12), rgba(255,255,255,.015)), var(--mc-panel);
    }

    .ms-contact-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-top: 20px;
        padding: 18px 21px;
        border: 1px solid var(--mc-line);
        border-radius: 16px;
        color: #8e9b91;
        font-size: 10px;
        line-height: 1.7;
    }

    .ms-contact-bottom a {
        color: #b4e5bf;
        text-decoration: none;
        white-space: nowrap;
    }

    .ms-contact-bottom a:hover {
        text-decoration: underline;
        text-underline-offset: 4px;
    }

    @media (max-width: 850px) {
        .ms-contact-hero {
            display: block;
        }

        .ms-contact-status {
            margin-top: 22px;
        }

        .ms-contact-layout {
            grid-template-columns: 1fr;
        }

        .ms-contact-aside {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .ms-contact-security {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 600px) {
        .ms-contact {
            padding: 48px 0 68px;
        }

        .ms-contact-shell {
            width: min(100% - 28px, 1120px);
        }

        .ms-contact-title {
            font-size: clamp(42px, 13vw, 60px);
        }

        .ms-contact-lead {
            font-size: 13px;
        }

        .ms-contact-form-panel {
            padding: 21px 17px;
            border-radius: 19px;
        }

        .ms-contact-form-heading {
            display: block;
        }

        .ms-contact-required {
            display: inline-flex;
            margin-top: 14px;
        }

        .ms-contact-form-grid,
        .ms-contact-aside {
            grid-template-columns: 1fr;
        }

        .ms-contact-field-full,
        .ms-contact-security {
            grid-column: auto;
        }

        .ms-contact-form-footer,
        .ms-contact-bottom {
            align-items: stretch;
            flex-direction: column;
        }

        .ms-contact-submit {
            width: 100%;
        }

        .ms-contact-bottom a {
            white-space: normal;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .ms-contact *,
        .ms-contact *::before,
        .ms-contact *::after {
            scroll-behavior: auto !important;
            transition-duration: .01ms !important;
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
        }
    }
</style>
@endpush

@section('content')
<main class="ms-contact">
    <div class="ms-contact-shell">
        <header class="ms-contact-hero">
            <div>
                <span class="ms-contact-eyebrow">Mashal Studio · Support</span>
                <h1 class="ms-contact-title">{{ __('We horen') }} <span>{{ __('graag van je.') }}</span></h1>
                <p class="ms-contact-lead">
                    {{ __('Een vraag, idee of iets dat niet helemaal werkt? Stuur ons een bericht. We helpen je graag verder met je account, je privacy of alles rondom Mashal Studio.') }}
                </p>
            </div>
            <div class="ms-contact-status">{{ __('Ondersteuning voor Mashal Studio') }}</div>
        </header>

        <div class="ms-contact-layout">
            <section class="ms-contact-form-panel" aria-labelledby="ms-contact-form-title">
                <div class="ms-contact-form-heading">
                    <div>
                        <h2 id="ms-contact-form-title">{{ __('Stuur ons een bericht') }}</h2>
                        <p>{{ __('Vertel ons kort waar je hulp bij nodig hebt. We sturen een ontvangstbevestiging naar je e-mailadres.') }}</p>
                    </div>
                    <span class="ms-contact-required">{{ __('Alle velden zijn verplicht') }}</span>
                </div>

                @if (request()->query('session_expired') === '1')
                    <div class="ms-contact-alert ms-contact-alert-error" role="alert">
                        {{ __('Je sessie was verlopen. Het bericht is niet verzonden. Vul het formulier opnieuw in en probeer het nog een keer.') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="ms-contact-alert ms-contact-alert-success" role="status" aria-live="polite">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="ms-contact-alert ms-contact-alert-error" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="ms-contact-alert ms-contact-alert-error" role="alert">
                        {{ __('Controleer de ingevulde gegevens en probeer het opnieuw.') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.send') }}">
                    @csrf
                    <div class="ms-contact-form-grid">
                        <div class="ms-contact-field">
                            <label for="first_name">{{ __('Voornaam') }}</label>
                            <input
                                class="ms-contact-input @error('first_name') is-invalid @enderror"
                                id="first_name"
                                type="text"
                                name="first_name"
                                value="{{ old('first_name', auth()->user()?->first_name ?? auth()->user()?->name) }}"
                                maxlength="100"
                                autocomplete="given-name"
                                placeholder="{{ __('Je voornaam') }}"
                                required
                                @error('first_name') aria-invalid="true" aria-describedby="first_name_error" @enderror
                            >
                            @error('first_name')
                                <div class="ms-contact-error" id="first_name_error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="ms-contact-field">
                            <label for="last_name">{{ __('Achternaam') }}</label>
                            <input
                                class="ms-contact-input @error('last_name') is-invalid @enderror"
                                id="last_name"
                                type="text"
                                name="last_name"
                                value="{{ old('last_name', auth()->user()?->last_name) }}"
                                maxlength="100"
                                autocomplete="family-name"
                                placeholder="{{ __('Je achternaam') }}"
                                required
                                @error('last_name') aria-invalid="true" aria-describedby="last_name_error" @enderror
                            >
                            @error('last_name')
                                <div class="ms-contact-error" id="last_name_error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="ms-contact-field ms-contact-field-full">
                            <label for="email">{{ __('E-mailadres') }}</label>
                            <input
                                class="ms-contact-input @error('email') is-invalid @enderror"
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email', auth()->user()?->email) }}"
                                maxlength="255"
                                autocomplete="email"
                                placeholder="jij@example.com"
                                required
                                @error('email') aria-invalid="true" aria-describedby="email_error" @enderror
                            >
                            @error('email')
                                <div class="ms-contact-error" id="email_error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="ms-contact-field ms-contact-field-full">
                            <label for="message">{{ __('Waar kunnen we je mee helpen?') }}</label>
                            <textarea
                                class="ms-contact-textarea @error('message') is-invalid @enderror"
                                id="message"
                                name="message"
                                minlength="10"
                                maxlength="5000"
                                placeholder="{{ __('Omschrijf je vraag of probleem zo duidelijk mogelijk...') }}"
                                required
                                @error('message') aria-invalid="true" aria-describedby="message_error" @enderror
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <div class="ms-contact-error" id="message_error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="ms-contact-form-footer">
                        <p class="ms-contact-privacy-note">
                            {{ __('Je gegevens worden alleen gebruikt om je bericht te behandelen. Deel nooit je wachtwoord of verificatiecodes.') }}
                        </p>
                        <button class="ms-contact-submit" type="submit">
                            {{ __('Bericht versturen') }}
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M3.5 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </section>

            <aside class="ms-contact-aside">
                <section class="ms-contact-info-card">
                    <h2>{{ __('Liever rechtstreeks mailen?') }}</h2>
                    <p>{{ __('Je kunt ons ook rechtstreeks bereiken via e-mail. Vermeld bij voorkeur het e-mailadres van je Mashal Studio-account.') }}</p>
                    <a class="ms-contact-email" href="mailto:mashalhussain203@gmail.com">mashalhussain203@gmail.com</a>
                </section>

                <section class="ms-contact-info-card">
                    <h2>{{ __('Waarmee kunnen we helpen?') }}</h2>
                    <ul class="ms-contact-help-list">
                        <li>{{ __('Account, registratie en inloggen') }}</li>
                        <li>{{ __('TikTok-login, passkeys en beveiliging') }}</li>
                        <li>{{ __('Technische problemen en foutmeldingen') }}</li>
                        <li>{{ __('Privacy en persoonsgegevens') }}</li>
                        <li>{{ __('Feedback, ideeën en suggesties') }}</li>
                    </ul>
                </section>

                <section class="ms-contact-info-card ms-contact-security">
                    <h2>{{ __('Je veiligheid staat voorop') }}</h2>
                    <p>{{ __('Stuur nooit je wachtwoord, Authenticator-code, recoverycode of andere geheime beveiligingsgegevens mee. Voor privacyverzoeken kun je ook ons') }} <a class="ms-contact-email" href="{{ route('privacy') }}">{{ __('Privacybeleid bekijken') }}</a>.</p>
                    <div class="ms-contact-divider"></div>
                    <p>{{ __('We proberen ieder bericht zo snel mogelijk te beoordelen. De reactietijd kan afhangen van de aard van je vraag.') }}</p>
                </section>
            </aside>
        </div>

        <footer class="ms-contact-bottom">
            <span>{{ __('Door contact op te nemen ga je ermee akkoord dat we je gegevens gebruiken om op je verzoek te reageren.') }}</span>
            <a href="{{ route('terms') }}">{{ __('Gebruiksvoorwaarden') }} <span aria-hidden="true">↗</span></a>
        </footer>
    </div>
</main>
@endsection

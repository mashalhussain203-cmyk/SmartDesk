@extends('layouts.site-layout')

@php($pageMode = $pageMode ?? 'all')
@section('title', ($pageMode === 'mp3' ? 'YouTube naar MP3' : ($pageMode === 'mp4' ? 'YouTube naar MP4' : 'YouTube Downloader')).' | Mashal Studio')
@section('meta_description', 'Analyseer openbare YouTube-video’s en download beschikbare MP4-resoluties of MP3-audio.')

@push('styles')
<style>

.ytd-page{--bg:#17110d;--panel:#2a1e16;--line:rgba(207,163,122,.24);--gold:#bd8957;--cream:#f4e8dc;position:relative;isolation:isolate;min-height:100vh;overflow:hidden;padding:28px 22px 76px!important;background:radial-gradient(ellipse 65% 30% at 50% 0%,rgba(160,111,75,.22),transparent 75%),linear-gradient(180deg,#211710 0%,#17110d 58%,#100c09 100%)!important;color:var(--cream)!important}
.ytd-page:before{content:"";position:absolute;inset:0;z-index:-1;pointer-events:none;opacity:.13;background-image:linear-gradient(rgba(255,255,255,.025) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.025) 1px,transparent 1px);background-size:52px 52px;mask-image:linear-gradient(#000,transparent 78%)}
.ytd-wrap{max-width:1120px!important;margin:0 auto!important}
.ytd-sitebar{display:flex!important;align-items:center;justify-content:space-between;gap:18px;margin:0 auto 48px;padding:13px 16px;border:1px solid var(--line);border-radius:15px;background:rgba(35,26,19,.86);backdrop-filter:blur(14px)}
.ytd-brand{display:flex;align-items:center;gap:10px;color:#f2e5d7;text-decoration:none;font-size:10px;font-weight:850;letter-spacing:.13em;white-space:nowrap}
.ytd-brand-mark{display:grid;place-items:center;width:36px;height:36px;border:1px solid rgba(202,157,117,.42);border-radius:10px;background:linear-gradient(145deg,#a97950,#553923);color:#fff4e8;font-size:11px}
.ytd-brand small{display:block;margin-top:3px;color:#a98d73;font-size:8px;letter-spacing:.16em}
.ytd-site-links{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.ytd-site-links a{padding:9px 11px;border-radius:9px;color:#c6b19b;text-decoration:none;font-size:10px;font-weight:750;transition:.2s}
.ytd-site-links a:hover,.ytd-site-links a.active{background:rgba(189,137,87,.15);color:#f3dfc9}
.ytd-back{display:inline-flex;align-items:center;gap:8px;margin:0!important;padding:9px 12px;border:1px solid var(--line);border-radius:999px;background:rgba(57,39,28,.48);color:#d3b99f;text-decoration:none;font-size:10px;letter-spacing:.04em;white-space:nowrap}
.ytd-hero{position:relative;max-width:850px;margin:0 auto 34px!important;text-align:center!important}
.ytd-pill{display:inline-flex;align-items:center;gap:9px;padding:8px 14px;border:1px solid rgba(210,169,132,.3)!important;border-radius:99px;background:rgba(116,76,49,.19)!important;color:#e3c3a3!important;font-size:9px;font-weight:800;letter-spacing:.16em;text-transform:uppercase}
.ytd-hero .ytd-title{margin:21px 0 15px!important;color:#f5eadd!important;font-size:clamp(43px,7vw,78px)!important;font-weight:850!important;letter-spacing:-.07em!important;line-height:.98!important}
.ytd-hero .ytd-title span{display:block;background:linear-gradient(100deg,#f0dfcf 8%,#c99c73 55%,#896044 100%)!important;-webkit-background-clip:text!important;background-clip:text!important;color:transparent!important}
.ytd-sub{max-width:690px;margin:0 auto!important;color:#c5b19e!important;font-size:14px!important;line-height:1.85!important}
.ytd-panel{position:relative;overflow:hidden;max-width:960px!important;margin:0 auto!important;padding:clamp(22px,4vw,42px)!important;border:1px solid rgba(202,157,117,.32)!important;border-radius:24px!important;background:radial-gradient(ellipse 65% 70% at 100% 0%,rgba(161,111,73,.16),transparent 75%),linear-gradient(145deg,#3b291e,#251910 72%,#21160f)!important;box-shadow:0 28px 80px rgba(0,0,0,.35),inset 0 1px rgba(255,239,222,.08)!important;color:var(--cream)!important}
.ytd-panel:before{content:"";position:absolute;top:0;left:8%;right:8%;height:1px;background:linear-gradient(90deg,transparent,rgba(233,196,160,.65),transparent)}
.ytd-panel h2,.ytd-panel h3{color:#f4e7da!important}
.ytd-panel>h2{font-size:clamp(21px,3vw,29px)!important;letter-spacing:-.04em!important}
.ytd-panel>h2:before{content:"";display:inline-block;width:3px;height:22px;margin:0 12px 0 0;vertical-align:-3px;border-radius:3px;background:linear-gradient(#d7b18b,#81583b)}
.ytd-section-kicker{display:flex;align-items:center;gap:12px;margin:0 0 11px;color:#d0a47b;font-size:10px;font-weight:850;letter-spacing:.15em;text-transform:uppercase}
.ytd-section-kicker:after{content:"";height:1px;flex:1;background:linear-gradient(90deg,rgba(208,165,126,.28),transparent)}
.ytd-converter-tabs,.ytd-output-tabs{display:flex;gap:8px;margin:0 0 18px;padding:5px;border:1px solid rgba(204,157,116,.2);border-radius:13px;background:#17110d}
.ytd-tab,.ytd-output-tabs button{flex:1;min-height:43px;border:1px solid transparent;border-radius:9px;background:transparent;color:#c5b19e;font-size:11px;font-weight:800;letter-spacing:.04em;cursor:pointer}
.ytd-tab.active,.ytd-output-tabs button.active{border-color:rgba(204,157,116,.42);background:linear-gradient(135deg,rgba(174,123,78,.28),rgba(83,56,37,.38));color:#fff0df;box-shadow:inset 0 1px rgba(255,235,214,.08)}
#ytd-form{margin-top:22px}
.ytd-inputrow{display:flex;align-items:stretch;gap:9px}
.ytd-input{width:100%;min-width:0;min-height:55px;padding:0 16px!important;border:1px solid rgba(204,157,116,.38)!important;border-radius:12px!important;outline:none!important;background:#17100c!important;color:#fff7ee!important;font-size:14px!important;box-shadow:inset 0 1px 5px #0005!important}
.ytd-input::placeholder{color:#947c67!important}
.ytd-input:focus{border-color:#d0a47c!important;box-shadow:0 0 0 4px rgba(177,126,84,.14)!important}
.ytd-btn,.yd-download{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:51px;padding:0 23px!important;border:1px solid rgba(231,194,158,.42)!important;border-radius:12px!important;background:linear-gradient(135deg,#c2946c,#a57550 46%,#805538)!important;color:#fff8f1!important;font-size:11px!important;font-weight:850!important;letter-spacing:.07em!important;text-transform:uppercase;box-shadow:inset 0 1px 0 rgba(255,245,230,.18),0 8px 20px rgba(0,0,0,.2)!important;cursor:pointer}
.ytd-utility{min-height:51px;padding:0 15px!important;border:1px solid rgba(202,157,117,.35)!important;border-radius:12px!important;background:linear-gradient(145deg,#674a36,#493224)!important;color:#f1dfce!important;font-size:10px!important;font-weight:800!important;letter-spacing:.06em!important;text-transform:uppercase;cursor:pointer}
.ytd-hint{margin:12px 2px 0!important;color:#c3ae9b!important;font-size:11px!important;line-height:1.7!important}
.ytd-error{display:none;margin-top:14px;padding:13px 15px;border:1px solid rgba(210,115,96,.38);border-radius:12px;background:rgba(145,57,48,.16);color:#ffd0c5;font-size:12px;line-height:1.6}
.ytd-error.show{display:block}
#ytd-entry-stage{display:flex;align-items:center;justify-content:space-between;gap:15px;margin-top:20px;padding-top:17px;border-top:1px solid rgba(208,165,126,.2)}
#ytd-entry-stage:before{content:"PUBLIC VIDEO LINKS · SHORTS · YOUTUBE";color:#aa8d71;font-size:9px;font-weight:800;letter-spacing:.14em}
#ytd-entry-stage .ytd-hint{margin:0!important;color:#c6a889!important;font-size:10px!important}
.ytd-result{display:none!important;margin-top:26px;padding-top:27px;border-top:1px solid rgba(208,165,126,.22)!important}
.ytd-result.show{display:block!important}
.yd-card{max-width:800px;margin:0 auto}
.yd-review{display:flex;align-items:center;justify-content:space-between;gap:12px;margin:0 0 15px;color:#d4b99e!important;font-size:9px;font-weight:800;letter-spacing:.17em}
.yd-review span{color:#92785f!important;font-weight:600}
.yd-video-image{position:relative;overflow:hidden;aspect-ratio:16/9;border:1px solid rgba(208,165,126,.25)!important;border-radius:16px!important;background:#130e0a;box-shadow:0 15px 40px #0005}
.yd-video-image img{width:100%;height:100%;object-fit:cover}
.yd-play{display:grid;place-items:center;position:absolute;top:50%;left:50%;width:58px;height:58px;transform:translate(-50%,-50%);border:1px solid #fff8;border-radius:50%;background:#211710c9;color:white}
.yd-card .yd-title{margin:18px 0 13px!important;color:#f5e9dd!important;font-size:clamp(21px,3vw,30px)!important;font-weight:800!important;letter-spacing:-.04em!important;line-height:1.2}
.yd-stats{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:20px}
.yd-stat{padding:8px 12px;border:1px solid rgba(208,165,126,.22)!important;border-radius:99px;background:rgba(17,12,9,.5)!important;color:#d3b99f!important;font-size:10px!important;font-weight:700}
.ytd-output-tabs{margin:22px 0 12px}
.ytd-table-wrap{overflow:hidden;border:1px solid rgba(198,151,102,.22);border-radius:14px;background:#17120e}
.ytd-table{width:100%;border-collapse:collapse;text-align:left}
.ytd-table th{padding:14px 16px;background:#2b2119;color:#bba58e;font-size:10px;font-weight:850;letter-spacing:.12em;text-transform:uppercase}
.ytd-table td{padding:14px 16px;border-top:1px solid rgba(198,151,102,.14);color:#f2e7da;font-size:13px;font-weight:650}
.ytd-table td:nth-child(2){color:#bba58e;font-weight:750}
.ytd-table .ytd-row-download{min-height:42px;padding:0 17px;border:1px solid rgba(237,199,164,.4);border-radius:10px;background:linear-gradient(135deg,#b77d49,#86552f);color:#fff8ef;font-size:11px;font-weight:850;cursor:pointer;white-space:nowrap}
.ytd-table .ytd-row-download:disabled{opacity:.55;cursor:wait}
.ytd-quality-badge{display:inline-block;margin-left:7px;padding:3px 6px;border-radius:5px;background:linear-gradient(110deg,#d9a02e,#e77a24);color:#fff;font-size:9px;font-weight:900;vertical-align:2px}
.ytd-table-empty{padding:22px!important;text-align:center;color:#b09d89!important;font-weight:500!important}
.yd-select-wrap{position:relative;display:block;margin-bottom:11px}
.yd-select-wrap select{appearance:none;width:100%;height:55px;padding:0 18px;border:1px solid rgba(208,165,126,.3)!important;border-radius:12px!important;background:#17100c!important;color:#f5e9dd!important;font-size:14px!important;font-weight:750}
.yd-download-card{display:flex;align-items:center;justify-content:space-between;gap:15px;padding:16px;border:1px solid rgba(193,149,111,.28)!important;border-radius:15px!important;background:linear-gradient(110deg,rgba(75,51,35,.58),rgba(36,25,18,.62))!important}
.yd-download-info{display:flex;flex-direction:column;gap:7px;color:#ead7c5!important;font-size:13px}
.yd-process{align-self:flex-start;padding:5px 9px;border-radius:99px;background:rgba(120,83,54,.22)!important;color:#e2bd9c!important;font-size:9px;font-weight:850;letter-spacing:.12em;text-transform:uppercase}
.yd-download{min-height:46px!important;padding:0 20px!important}
.yd-another{width:100%;min-height:48px;margin-top:11px;border:1px solid rgba(208,165,126,.32)!important;border-radius:12px!important;background:linear-gradient(145deg,#59402f,#38271d)!important;color:#f0dfcf!important;font-size:10px!important;font-weight:800!important;letter-spacing:.08em;text-transform:uppercase;cursor:pointer}
.ytd-status{min-height:17px;margin:12px 2px 0!important;color:#c6ad98!important;font-size:11px!important}
.ytd-feature-section,.ytd-steps-section,.ytd-quality-section{max-width:960px;margin:46px auto 0!important;padding:clamp(22px,4vw,36px);border:1px solid rgba(198,151,102,.2);border-radius:22px;background:linear-gradient(145deg,rgba(42,32,24,.92),rgba(25,20,16,.96));box-shadow:0 20px 60px rgba(0,0,0,.18)}
.ytd-section-title{max-width:760px;margin:12px 0 22px;color:#f5eee5;font-size:clamp(25px,4vw,39px);font-weight:850;letter-spacing:-.05em;line-height:1.1}
.ytd-section-title span{display:block;color:#c49a73}
.ytd-feature-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:11px}
.ytd-feature-card,.ytd-steps-grid article,.ytd-quality-card{min-height:165px;padding:20px;border:1px solid rgba(198,151,102,.18);border-radius:14px;background:linear-gradient(145deg,#2b2119,#1c1712)}
.ytd-feature-icon,.ytd-quality-icon{display:grid;place-items:center;width:36px;height:36px;margin-bottom:17px;border:1px solid rgba(198,151,102,.28);border-radius:10px;color:#d7ad82;background:rgba(166,116,67,.12);font-size:18px}
.ytd-feature-card h3,.ytd-steps-grid h3,.ytd-quality-card h3{margin:0 0 8px;color:#f0e2d2;font-size:13px}
.ytd-feature-card p,.ytd-steps-grid p,.ytd-quality-card p{margin:0;color:#b09d89;font-size:11px;line-height:1.75}
.ytd-quality-grid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:9px}
.ytd-quality-card{min-height:125px;padding:15px}
.ytd-quality-card .ytd-quality-icon{width:31px;height:31px;margin-bottom:12px;font-size:14px}
.ytd-quality-card strong{display:block;margin-bottom:5px;color:#f1dfce;font-size:13px}
.ytd-steps-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}
.ytd-steps-grid article{min-height:145px}
.ytd-steps-grid b{display:block;margin-bottom:15px;color:#d1a77f;font-size:22px;letter-spacing:-.05em}
.ytd-cta{display:inline-flex;align-items:center;justify-content:space-between;gap:18px;max-width:270px;margin-top:20px;padding:13px 17px;border:1px solid rgba(198,151,102,.34);border-radius:11px;background:linear-gradient(135deg,#a97950,#68452e);color:#fff4e8;text-decoration:none;font-size:11px;font-weight:850}
.ytd-info{display:grid;grid-template-columns:repeat(3,1fr);max-width:960px;margin:20px auto 0!important;border:1px solid rgba(208,165,126,.2)!important;border-radius:15px;background:linear-gradient(145deg,rgba(58,41,30,.78),rgba(30,21,15,.88))!important;overflow:hidden}
.ytd-info article{min-height:85px;padding:17px 19px;border-right:1px solid rgba(208,165,126,.15)!important}
.ytd-info article:last-child{border:0!important}
.ytd-info strong{display:block;margin-bottom:7px;color:#f0dfcf!important;font-size:10px!important;letter-spacing:.1em;text-transform:uppercase}
.ytd-info span{color:#c3ae9b!important;font-size:11px!important;line-height:1.6}
.ytd-faq{display:grid;gap:8px;margin-top:20px!important}
.ytd-faq details{padding:16px 18px;border:1px solid rgba(188,143,105,.23)!important;border-radius:12px!important;background:linear-gradient(145deg,rgba(54,38,28,.76),rgba(28,20,14,.82))!important}
.ytd-faq details[open]{border-color:rgba(208,165,126,.45)!important}
.ytd-faq summary{color:#edddce!important;font-size:12px!important;font-weight:750!important;cursor:pointer;list-style:none}
.ytd-faq summary:after{content:"＋";float:right;color:#d1a77f}
.ytd-faq details[open] summary:after{content:"−"}
.ytd-faq p,.ytd-note{color:#bda994!important;font-size:11px!important;line-height:1.8!important}
#ytd-file-name{color:#f5e9dd!important}#ytd-file-meta{color:#b9a493!important}
#ytd-file-format,#ytd-file-quality{background:#17100c!important;color:#fff7ee!important;border:1px solid rgba(204,157,116,.38)!important;border-radius:12px!important}
.ytd-note{max-width:960px;margin:20px auto 0!important}
.ytd-download-overlay{display:none;position:fixed;inset:0;z-index:99990;align-items:center;justify-content:center;padding:20px;background:rgba(7,5,4,.78);backdrop-filter:blur(9px)}
.ytd-download-overlay.show{display:flex}
.ytd-download-dialog{width:min(100%,520px);overflow:hidden;border:1px solid rgba(210,169,132,.35);border-radius:20px;background:linear-gradient(145deg,#2c2018,#17110d);box-shadow:0 30px 100px #000b}
.ytd-download-dialog-head{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:17px 19px;border-bottom:1px solid rgba(210,169,132,.2);color:#f5eadd;font-size:13px;font-weight:800}
.ytd-download-dialog-title{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.ytd-download-dialog-close{display:grid;place-items:center;flex:0 0 34px;width:34px;height:34px;border:1px solid rgba(210,169,132,.24);border-radius:50%;background:#3a2a20;color:#f5eadd;font-size:22px;cursor:pointer}
.ytd-download-dialog-body{display:grid;justify-items:center;gap:13px;padding:35px 22px 30px;text-align:center}
.ytd-download-spinner{width:38px;height:38px;border:3px solid rgba(212,177,145,.2);border-top-color:#d0a47c;border-radius:50%;animation:ytd-spin .8s linear infinite}
.ytd-download-dialog-state{color:#f4e7da;font-size:17px;font-weight:850}
.ytd-download-dialog-note{max-width:390px;color:#bba58e;font-size:12px;line-height:1.7}
@keyframes ytd-spin{to{transform:rotate(360deg)}}
@media(max-width:760px){.ytd-sitebar{align-items:flex-start;flex-wrap:wrap;margin-bottom:30px;padding:12px}.ytd-site-links{order:3;width:100%;overflow-x:auto;flex-wrap:nowrap;border-top:1px solid rgba(198,151,102,.14);padding-top:8px}.ytd-site-links a{white-space:nowrap}.ytd-back{margin-left:auto!important}.ytd-hero{text-align:left!important;margin-bottom:25px!important}.ytd-feature-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.ytd-quality-grid{grid-template-columns:repeat(3,minmax(0,1fr))}.ytd-steps-grid{grid-template-columns:1fr}.ytd-feature-section,.ytd-steps-section,.ytd-quality-section{margin-top:25px!important;padding:20px 15px}.ytd-info{grid-template-columns:1fr!important}.ytd-info article{min-height:0;padding:14px 16px!important;border-right:0!important;border-bottom:1px solid rgba(208,165,126,.15)!important}.ytd-info article:last-child{border-bottom:0!important}.ytd-panel{padding:20px 15px!important;border-radius:19px!important}.ytd-inputrow{flex-wrap:wrap}.ytd-inputrow>.ytd-input,.ytd-inputrow .ytd-btn{flex:1 1 100%;width:100%}.ytd-inputrow .ytd-utility{flex:1 1 calc(50% - 5px)}#ytd-entry-stage{align-items:flex-start;flex-direction:column;gap:7px}.yd-download-card{align-items:stretch!important;flex-direction:column!important}.yd-download{width:100%!important}}
@media(max-width:440px){.ytd-page{padding:20px 12px 55px!important}.ytd-feature-grid,.ytd-quality-grid{grid-template-columns:1fr}.ytd-feature-card,.ytd-quality-card{min-height:0}.ytd-hero .ytd-title{font-size:clamp(42px,13vw,60px)!important}.yd-review{align-items:flex-start;flex-direction:column;gap:5px}.ytd-table th{padding:11px 9px;font-size:9px}.ytd-table td{padding:12px 9px;font-size:11px}.ytd-table .ytd-row-download{min-height:39px;padding:0 10px;font-size:10px}}
@media(prefers-reduced-motion:reduce){.ytd-download-spinner{animation:none}}

</style>
@endpush

@section('content')

<main class="ytd-page"><div class="ytd-wrap"><nav class="ytd-sitebar" aria-label="YouTube tools"><a class="ytd-brand" href="{{ route('youtube-downloader.index') }}"><span class="ytd-brand-mark">MS</span><span>MASHAL STUDIO<small>MEDIA TOOLS</small></span></a><div class="ytd-site-links"><a class="{{ $pageMode === 'all' ? 'active' : '' }}" href="{{ route('youtube-downloader.index') }}">Downloader</a><a class="{{ $pageMode === 'mp3' ? 'active' : '' }}" href="{{ route('youtube-downloader.mp3') }}">YouTube naar MP3</a><a class="{{ $pageMode === 'mp4' ? 'active' : '' }}" href="{{ route('youtube-downloader.mp4') }}">YouTube naar MP4</a></div><a class="ytd-back" href="{{ route('live-counts.index') }}">← CREATOR TOOLS</a></nav>
<header class="ytd-hero"><div class="ytd-pill">MASHAL STUDIO · CREATOR TOOLS / 02</div><h1 class="ytd-title">{{ $pageMode === 'mp3' ? 'YouTube naar' : ($pageMode === 'mp4' ? 'YouTube naar' : 'YouTube') }} <span>{{ $pageMode === 'mp3' ? 'MP3.' : ($pageMode === 'mp4' ? 'MP4.' : 'Downloader.') }}</span></h1><p class="ytd-sub">{{ $pageMode === 'mp3' ? 'Zet een openbare YouTube-video om naar MP3-audio. Plak de link, controleer de beschikbare audiobron en kies je gewenste bitrate.' : ($pageMode === 'mp4' ? 'Bekijk de beschikbare videokwaliteiten van een openbare YouTube-video en kies de gewenste MP4-resolutie.' : 'Plak een openbare YouTube-link. Bekijk de werkelijk beschikbare kwaliteiten en start je MP4- of MP3-download direct vanuit Mashal Studio.') }}</p></header>
<section class="ytd-panel" id="ytd-converter" aria-label="YouTube downloader"><div class="ytd-section-kicker">01 / VIDEO EXTRACTION · PUBLIC LINKS</div><h2 style="margin:0 0 16px;font-size:clamp(21px,3vw,28px)">{{ $pageMode === 'mp3' ? 'YouTube naar MP3 converteren' : ($pageMode === 'mp4' ? 'YouTube naar MP4 converteren' : 'YouTube-video downloaden') }}</h2><div class="ytd-converter-tabs" role="tablist" aria-label="Downloadformaat"><button type="button" class="ytd-tab {{ $pageMode !== 'mp3' ? 'active' : '' }}" data-mode="video" aria-pressed="{{ $pageMode !== 'mp3' ? 'true' : 'false' }}">MP4 · VIDEO</button><button type="button" class="ytd-tab {{ $pageMode === 'mp3' ? 'active' : '' }}" data-mode="mp3" aria-pressed="{{ $pageMode === 'mp3' ? 'true' : 'false' }}">MP3 · AUDIO</button></div><p class="ytd-hint" style="margin:0 0 13px!important">Plak een YouTube-video, Shorts- of youtu.be-link. Kies MP4 voor video of MP3 voor audio.</p>
<form id="ytd-form">@csrf<div class="ytd-inputrow"><label for="ytd-url" style="display:block;position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0)">YouTube link</label><input class="ytd-input" id="ytd-url" type="url" placeholder="https://www.youtube.com/watch?v=…" autocomplete="url" required><button class="ytd-utility" id="ytd-paste" type="button">Plakken</button><button class="ytd-utility" id="ytd-clear" type="button">Wissen</button><button class="ytd-btn" id="ytd-submit" type="submit">Download</button></div><p class="ytd-hint">YouTube-video’s · Shorts · youtu.be-links. Plak de URL en analyseer de beschikbare formaten.</p><p class="ytd-hint" style="text-align:center;margin-top:14px"></p></form>
<p class="ytd-error" id="ytd-error" role="alert"></p>
<div id="ytd-entry-stage"><p class="ytd-hint" style="margin:0;text-align:right">GEEN ACCOUNT NODIG · DIRECTE ANALYSE</p></div>
<div class="ytd-result" id="ytd-result">
 <div class="yd-card">
  <div class="yd-review"><span>MASHAL STUDIO / RESULT</span><span>MEDIA ANALYSIS · COMPLETE</span></div>
  <div class="yd-video-image"><img id="ytd-preview-image" alt="Videominiatuur" loading="lazy"><span class="yd-play">▶</span></div>
  <h2 class="yd-title" id="ytd-video-title"></h2>
  <div class="yd-stats" id="ytd-stats"></div>
  <div class="ytd-output-tabs" role="tablist" aria-label="Audio of video downloaden"><button type="button" class="active" data-ytd-output="video" aria-pressed="true">▣ Video · MP4</button><button type="button" data-ytd-output="audio" aria-pressed="false">♫ Audio · MP3</button></div>
  <div class="ytd-table-wrap"><table class="ytd-table"><thead><tr><th>Bestandstype</th><th>Formaat</th><th>Actie</th></tr></thead><tbody id="ytd-format-rows"><tr><td colspan="3" class="ytd-table-empty">Analyseer een video om de beschikbare formaten te zien.</td></tr></tbody></table></div>
  <label class="yd-select-wrap" style="display:none"><span class="yd-sr">Kies videokwaliteit of audio</span><select id="ytd-quality-select" aria-label="Videokwaliteit of audio"></select></label>
  <label class="yd-select-wrap" id="ytd-bitrate-wrap" style="display:none"><span class="yd-sr">Kies MP3-bitrate</span><select id="ytd-bitrate-select" aria-label="MP3-bitrate"><option value="320">320 kbps</option><option value="256">256 kbps</option><option value="192" selected>192 kbps</option><option value="128">128 kbps</option><option value="96">96 kbps</option><option value="64">64 kbps</option></select></label>
  <a id="ytd-thumbnail-download" class="yd-another" href="#" target="_blank" rel="noopener" style="display:none;text-align:center;text-decoration:none;padding-top:15px">↗ Thumbnail openen</a>
  <div class="yd-download-card" style="display:none"><div class="yd-download-info"><span class="yd-process" id="ytd-process">Klaar voor verwerking</span><span id="ytd-format-description">MP4 · HD</span></div><button class="yd-download" id="ytd-card-download" type="button">↓ Download</button></div>
  <p class="ytd-status" id="ytd-status" aria-live="polite"></p>
  <button type="button" class="yd-another" id="ytd-another">↗　← Andere video analyseren</button>
 </div>
</div>
</section>
<section class="ytd-feature-section" aria-label="Downloader voordelen">
  <div class="ytd-section-kicker">{{ $pageMode === 'mp3' ? 'MP3 CONVERTER · FEATURES' : ($pageMode === 'mp4' ? 'MP4 CONVERTER · FEATURES' : 'YT1S-STYLE · CREATOR TOOLS') }}</div>
  <h2 class="ytd-section-title">{{ $pageMode === 'mp3' ? 'Gratis online MP3 converter.' : ($pageMode === 'mp4' ? 'YouTube naar MP4 converter.' : 'YouTube Downloader.') }}<span>{{ $pageMode === 'mp3' ? 'Audio kiezen en converteren.' : ($pageMode === 'mp4' ? 'Kies de beschikbare videokwaliteit.' : 'Snel, overzichtelijk en mobielvriendelijk.') }}</span></h2>
  <div class="ytd-feature-grid">
   <article class="ytd-feature-card"><span class="ytd-feature-icon">↧</span><h3>{{ $pageMode === 'mp3' ? 'Snel audio converteren' : 'Eenvoudig en snel' }}</h3><p>Plak een openbare videolink, analyseer de bron en kies een beschikbare uitvoeroptie.</p></article>
   <article class="ytd-feature-card"><span class="ytd-feature-icon">∞</span><h3>{{ $pageMode === 'mp3' ? 'Bitrate selecteren' : 'Geen account nodig' }}</h3><p>{{ $pageMode === 'mp3' ? 'Kies een ondersteunde MP3-bitrate van 64 tot 320 kbps.' : 'De converter heeft geen registratie of accountaanmelding nodig.' }}</p></article>
   <article class="ytd-feature-card"><span class="ytd-feature-icon">◇</span><h3>Privacybewuste verwerking</h3><p>Gebruik alleen openbare content die je zelf bezit of waarvoor je toestemming hebt.</p></article>
   <article class="ytd-feature-card"><span class="ytd-feature-icon">◈</span><h3>{{ $pageMode === 'mp4' ? 'Video in HD' : 'Goede uitvoerkwaliteit' }}</h3><p>{{ $pageMode === 'mp4' ? 'Kies uit de resoluties die de bron daadwerkelijk beschikbaar stelt.' : 'De beschikbare audio- of videokwaliteit wordt eerst gecontroleerd.' }}</p></article>
   <article class="ytd-feature-card"><span class="ytd-feature-icon">▣</span><h3>Voor mobiel en desktop</h3><p>Een responsive pagina voor iPhone, Android, tablet en desktop.</p></article>
   <article class="ytd-feature-card"><span class="ytd-feature-icon">ϟ</span><h3>Directe voortgang</h3><p>Volg de analyse en verwerking en zie wanneer je bestand klaarstaat.</p></article>
  </div>
 </section>
 <section class="ytd-quality-section" aria-label="Beschikbare kwaliteit">
  <div class="ytd-section-kicker">{{ $pageMode === 'mp3' ? 'AUDIO QUALITY' : 'VIDEO QUALITY' }}</div>
  <h2 class="ytd-section-title">{{ $pageMode === 'mp3' ? 'Kies je audiokwaliteit.' : 'Kies de gewenste kwaliteit.' }}<span>De uiteindelijke opties hangen af van de bron.</span></h2>
  <div class="ytd-quality-grid">
   @if($pageMode === 'mp3')
    @foreach([['64','Klein bestand'],['96','Licht bestand'],['128','Standaard'],['192','Hoge kwaliteit'],['256','Premium'],['320','Hoogste bitrate']] as $q)
     <article class="ytd-quality-card"><span class="ytd-quality-icon">♫</span><strong>{{ $q[0] }} kbps</strong><p>{{ $q[1] }}</p></article>
    @endforeach
   @else
    @foreach([['144p','Laag'],['240p','Basis'],['360p','SD'],['480p','SD hoog'],['720p','HD'],['1080p','Full HD'],['1440p','2K'],['2160p','4K']] as $q)
     <article class="ytd-quality-card"><span class="ytd-quality-icon">▣</span><strong>{{ $q[0] }}</strong><p>{{ $q[1] }} · indien beschikbaar</p></article>
    @endforeach
   @endif
  </div>
  <p class="ytd-hint">Mashal Studio toont in de analyse alleen kwaliteiten die daadwerkelijk beschikbaar zijn. Een genoemde resolutie of bitrate is geen garantie dat iedere video deze ondersteunt.</p>
 </section>
 <section class="ytd-steps-section" aria-label="Zo werkt het">
  <div class="ytd-section-kicker">THREE SIMPLE STEPS</div><h2 class="ytd-section-title">Van link naar bestand.<span>In drie eenvoudige stappen.</span></h2>
  <div class="ytd-steps-grid"><article><b>01</b><h3>Plak de YouTube-link</h3><p>Kopieer de URL van een openbare YouTube-video of Short en plak deze in het invoerveld.</p></article><article><b>02</b><h3>Kies formaat en kwaliteit</h3><p>Bekijk de beschikbare MP4-resoluties of kies MP3-audio met de gewenste bitrate.</p></article><article><b>03</b><h3>Download je bestand</h3><p>Start de verwerking en sla het bestand op zodra de download gereed is.</p></article></div>
  <a class="ytd-cta" href="#ytd-converter">Start met converteren <span>↗</span></a>
 </section>
<section class="ytd-info"><article><strong>01 / Analyse</strong><span>De bron wordt gecontroleerd op beschikbare mediaformaten</span></article><article><strong>02 / Selectie</strong><span>Kies een beschikbare resolutie of MP3-audio</span></article><article><strong>03 / Export</strong><span>De server bereidt je download voor</span></article></section>

<section class="ytd-panel" style="margin:22px auto 0" aria-label="Eigen videobestand converteren">
 <div class="ytd-section-kicker">02 / LOCAL MEDIA · PRIVATE WORKFLOW</div>
 <h2 style="margin:12px 0 8px;font-size:clamp(21px,4vw,29px);letter-spacing:-.035em">Je eigen mediabestand converteren</h2>
 <p class="ytd-sub" style="text-align:left;margin:0 0 18px">Upload een video die van jou is of waarvoor je toestemming hebt. De bronresolutie wordt automatisch gelezen; de hoogste passende MP4-kwaliteit wordt voorgeselecteerd.</p>
 <div class="ytd-inputrow" style="align-items:center"><input class="ytd-input" id="ytd-file" type="file" accept="video/mp4,video/quicktime,video/webm,video/x-matroska,video/x-msvideo,audio/*"><button class="ytd-btn" id="ytd-file-analyze" type="button">Bestand analyseren →</button></div>
 <p class="ytd-hint">Maximaal 500 MB. De browser uploadt het bestand veilig naar je SmartDesk-server voor verwerking.</p>
 <div class="ytd-error" id="ytd-file-error" role="alert"></div>
 <div id="ytd-file-result" style="display:none;margin-top:18px;padding-top:18px;border-top:1px solid rgba(255,255,255,.08)">
  <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:14px"><div><strong id="ytd-file-name" style="display:block;color:#f5f6fa;font-size:14px;overflow-wrap:anywhere"></strong><span id="ytd-file-meta" class="ytd-hint"></span></div><span id="ytd-file-source" class="ytd-pill"></span></div>
  <div class="ytd-inputrow"><select id="ytd-file-format" class="ytd-input" aria-label="Bestandsformaat"><option value="mp4">MP4-video</option><option value="mp3">MP3-audio</option></select><select id="ytd-file-quality" class="ytd-input" aria-label="MP4-resolutie"></select><button class="ytd-btn" id="ytd-file-download" type="button">MP4 downloaden ↓</button></div>
  <p class="ytd-status" id="ytd-file-status" aria-live="polite"></p>
 </div>
</section>
<section class="ytd-panel" style="margin:22px auto 0" aria-label="Downloader informatie">
 <div class="ytd-section-kicker">03 / SUPPORT · INFORMATION</div>
 <h2 style="margin:13px 0 9px;font-size:clamp(21px,4vw,29px)">Alles over de downloader</h2>
 <p class="ytd-sub" style="text-align:left;margin:0">Mashal Studio biedt een eenvoudige downloader-interface voor video’s en audio. Plak een link, controleer de beschikbare formaten en kies zelf de kwaliteit. De werkelijke opties zijn afhankelijk van de bron en de technische beschikbaarheid.</p>
 <div class="ytd-info" style="margin-top:18px">
  <article><strong>Fast and simple</strong><span>Geen account of aparte software nodig om de link te analyseren.</span></article>
  <article><strong>Android and iOS</strong><span>De pagina past zich aan mobiele telefoons, tablets en desktop aan.</span></article>
  <article><strong>HD video options</strong><span>Beschikbare resoluties worden uit de broninformatie gelezen; niet iedere video biedt dezelfde kwaliteit.</span></article>
 </div>
 <h3 style="margin:25px 0 12px;color:#f5eadd;font-size:18px">Veelgestelde vragen</h3>
  <div class="ytd-faq">
   <details><summary>Is de YouTube-converter gratis te gebruiken?</summary><p>Je kunt de analysefunctie zonder account gebruiken. De beschikbaarheid van een download hangt af van de bron en de technische bereikbaarheid.</p></details>
   <details><summary>Welke formaten ondersteunt Mashal Studio?</summary><p>De downloader biedt MP4-video en MP3-audio wanneer de bron een geschikte stream bevat. Niet iedere video ondersteunt beide opties.</p></details>
   <details><summary>Kan ik YouTube Shorts gebruiken?</summary><p>Ja, je kunt een openbare Shorts-link plakken. De beschikbare uitvoeropties worden na analyse getoond.</p></details>
   <details><summary>Welke kwaliteit kan ik kiezen?</summary><p>Voor video worden beschikbare resoluties getoond. Voor audio kun je een ondersteunde MP3-bitrate kiezen. De bron bepaalt welke kwaliteit beschikbaar is.</p></details>
   <details><summary>Werkt de downloader op iPhone en Android?</summary><p>De pagina is geschikt voor mobiele browsers. De manier waarop een bestand wordt opgeslagen, hangt af van Safari, Chrome en je apparaat.</p></details>
   <details><summary>Waarom kan een video soms niet worden opgehaald?</summary><p>Privévideo's, livestreams, regiobeperkingen, verwijderde video's en blokkades van YouTube kunnen automatische toegang verhinderen.</p></details>
   <details><summary>Waar vind ik mijn download?</summary><p>Meestal in de map Downloads. Op iPhone kun je het bestand terugvinden in de Bestanden-app.</p></details>
   <details><summary>Worden mijn eigen bestanden bewaard?</summary><p>Eigen uploads worden tijdelijk verwerkt voor conversie. Gebruik geen privé- of vertrouwelijke bestanden.</p></details>
  </div>
 <h3 style="margin:25px 0 10px;color:#f5f6fa;font-size:18px">Belangrijke informatie</h3>
 <p class="ytd-hint" style="margin:0">Mashal Studio is geen onderdeel van YouTube en wordt niet door YouTube onderschreven. Download alleen materiaal dat van jou is of waarvoor je toestemming hebt. Auteursrechtelijk beschermde content waarvoor je geen toestemming hebt, is niet bedoeld om via deze tool te downloaden. De gebruiker is verantwoordelijk voor naleving van toepasselijke wetgeving en platformvoorwaarden.</p>
</section>

<footer class="ytd-footer" style="max-width:930px;margin:34px auto 0;padding:22px 4px 0;border-top:1px solid rgba(198,151,102,.2);display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap">
  <a class="ytd-brand" href="{{ route('youtube-downloader.index') }}"><span class="ytd-brand-mark">MS</span><span>MASHAL STUDIO<small>MEDIA TOOLS</small></span></a>
  <nav aria-label="Downloader footer links" style="display:flex;gap:16px;flex-wrap:wrap"><a href="{{ route('youtube-downloader.index') }}" style="color:#c6b19b;text-decoration:none;font-size:11px">Downloader</a><a href="{{ route('youtube-downloader.mp3') }}" style="color:#c6b19b;text-decoration:none;font-size:11px">YouTube naar MP3</a><a href="{{ route('youtube-downloader.mp4') }}" style="color:#c6b19b;text-decoration:none;font-size:11px">YouTube naar MP4</a></nav>
  <span style="color:#8f7a66;font-size:10px">© {{ date('Y') }} Mashal Studio</span>
 </footer>
 <p class="ytd-note">Gebruik downloads alleen voor content die van jou is of waarvoor je toestemming hebt. Privévideo’s, DRM en accountbeperkingen worden niet omzeild. Beschikbaarheid kan veranderen door YouTube.</p>
<div class="ytd-download-overlay" id="ytd-download-overlay" role="dialog" aria-modal="true" aria-labelledby="ytd-download-dialog-title" aria-hidden="true">
 <div class="ytd-download-dialog">
  <div class="ytd-download-dialog-head"><span class="ytd-download-dialog-title" id="ytd-download-dialog-title">Mashal Studio · Download</span><button type="button" class="ytd-download-dialog-close" id="ytd-download-dialog-close" aria-label="Venster sluiten">×</button></div>
  <div class="ytd-download-dialog-body"><span class="ytd-download-spinner" id="ytd-download-spinner" aria-hidden="true"></span><strong class="ytd-download-dialog-state" id="ytd-download-dialog-state">Download voorbereiden…</strong><p class="ytd-download-dialog-note" id="ytd-download-dialog-note">Je gekozen formaat wordt klaargemaakt. Houd deze pagina open.</p></div>
 </div>
</div>
</div></main>
@endsection

@push('scripts')
<script>
(() => {
 const form=document.getElementById('ytd-form'), input=document.getElementById('ytd-url'), submit=document.getElementById('ytd-submit');
 const error=document.getElementById('ytd-error'), result=document.getElementById('ytd-result'), entryStage=document.getElementById('ytd-entry-stage'), rows=document.getElementById('ytd-rows'), empty=document.getElementById('ytd-empty'), status=document.getElementById('ytd-status');
 let csrf=(document.querySelector('meta[name="csrf-token"]')?.content)||form.querySelector('input[name="_token"]').value;
 async function fetchWithCsrf(url,options){
  options=options||{};options.credentials='same-origin';options.cache='no-store';
  options.headers=Object.assign({},options.headers||{},{'X-CSRF-TOKEN':csrf});
  let response=await window['fetch'](url,options);
  if(response.status===419&&options.method==='POST'){
   const page=await window['fetch'](window.location.pathname+window.location.search,{credentials:'same-origin',cache:'no-store',headers:{'Accept':'text/html'}});
   if(page.ok){
    const html=await page.text(),doc=new DOMParser().parseFromString(html,'text/html');
    const fresh=doc.querySelector('meta[name="csrf-token"]')?.content||doc.querySelector('input[name="_token"]')?.value;
    if(fresh){csrf=fresh;const hidden=form.querySelector('input[name="_token"]');if(hidden)hidden.value=fresh;
     if(options.body instanceof FormData)options.body.set('_token',fresh);
     options.headers=Object.assign({},options.headers,{'X-CSRF-TOKEN':fresh});
     response=await window['fetch'](url,options);
    }
   }
  }
  return response;
 }
 const pasteButton=document.getElementById('ytd-paste'),clearButton=document.getElementById('ytd-clear'),anotherButton=document.getElementById('ytd-another');
 pasteButton.addEventListener('click',async()=>{try{const value=await navigator.clipboard.readText();if(value){input.value=value;input.focus();}}catch(_){showError('Plakken is niet beschikbaar. Houd het invoerveld ingedrukt en kies Plak.');}});
 clearButton.addEventListener('click',()=>{input.value='';input.focus();error.classList.remove('show');result.classList.remove('show');entryStage.style.display='block';status.textContent='';});
 anotherButton.addEventListener('click',()=>{input.value='';token=null;qualities=[];result.classList.remove('show');entryStage.style.display='block';form.style.display='block';document.querySelector('.ytd-hint').style.display='block';error.classList.remove('show');status.textContent='';submit.disabled=false;submit.textContent='Download';input.focus();window.scrollTo({top:0,behavior:'smooth'});});
 const bestWrap=document.getElementById('ytd-best-wrap'), bestButton=document.getElementById('ytd-best-button'), bestLabel=document.getElementById('ytd-best-label');
 document.querySelectorAll('.ytd-site-links a[data-ytd-mode]').forEach(link=>link.addEventListener('click',()=>{mode=link.dataset.ytdMode==='mp3'?'mp3':'mp4';}));

 const fileInput=document.getElementById('ytd-file'), fileAnalyze=document.getElementById('ytd-file-analyze');
 const fileError=document.getElementById('ytd-file-error'), fileResult=document.getElementById('ytd-file-result');
 const fileQuality=document.getElementById('ytd-file-quality'), fileFormat=document.getElementById('ytd-file-format'), fileDownload=document.getElementById('ytd-file-download');
 const fileStatus=document.getElementById('ytd-file-status');
 const syncFileFormat=()=>{const mp4=fileFormat.value==='mp4';fileQuality.style.display=mp4?'':'none';fileDownload.textContent=mp4?'MP4 downloaden ↓':'MP3 downloaden ↓';};
 fileFormat.addEventListener('change',syncFileFormat);
 let uploadToken=null, uploadBusy=false;
 const fileFail=(message)=>{fileError.textContent=message;fileError.classList.add('show');};
 fileAnalyze.addEventListener('click',async()=>{
  fileError.classList.remove('show');fileResult.style.display='none';
  const file=fileInput.files&&fileInput.files[0];
  if(!file){fileFail('Kies eerst een video- of audiobestand.');return;}
  if(file.size>500*1024*1024){fileFail('Dit bestand is groter dan 500 MB.');return;}
  fileAnalyze.disabled=true;fileAnalyze.textContent='Analyseren…';
  try{
   const body=new FormData();body.append('_token',csrf);body.append('media',file);
   const response=await fetchWithCsrf(@json(route('youtube-downloader.upload')),{method:'POST',headers:{'Accept':'application/json','X-CSRF-TOKEN':csrf},body});
   const data=await response.json();if(!response.ok)throw new Error(data.message||'Bestand kon niet worden geanalyseerd.');
   uploadToken=data.token;
   document.getElementById('ytd-file-name').textContent=data.name||file.name;
   document.getElementById('ytd-file-meta').textContent=data.width&&data.height?data.width+' × '+data.height+' px':'Audiobestand';
   document.getElementById('ytd-file-source').textContent=data.width&&data.height?'BRON '+Math.min(data.width,data.height)+'p':'AUDIO';
   fileQuality.innerHTML='';fileFormat.innerHTML='';
   const qualities=(data.qualities||[]).slice().sort((a,b)=>b-a), hasVideo=Boolean(data.has_video&&qualities.length), hasAudio=Boolean(data.has_audio);
   if(!hasVideo&&!hasAudio)throw new Error('Dit bestand bevat geen ondersteunde video- of audiostream.');
   if(hasVideo){const mp4=document.createElement('option');mp4.value='mp4';mp4.textContent='MP4-video';fileFormat.appendChild(mp4);}
   if(hasAudio){const mp3=document.createElement('option');mp3.value='mp3';mp3.textContent='MP3-audio';fileFormat.appendChild(mp3);}
   qualities.forEach((q,index)=>{
    const option=document.createElement('option');option.value=String(q);option.textContent=q+'p MP4'+(index===0?' · hoogste bronkwaliteit':'');fileQuality.appendChild(option);
   });
   fileFormat.value=hasVideo?'mp4':'mp3';
   if(qualities.length)fileQuality.value=String(Math.max(...qualities));
   syncFileFormat();
   fileResult.style.display='block';fileStatus.textContent=hasVideo?'Bron gecontroleerd. Kies MP4 of MP3 en selecteer de gewenste resolutie.':'Audiobestand herkend. MP3-conversie is beschikbaar.';
  }catch(e){fileFail(e.message||'Analyseren mislukt.');}
  finally{fileAnalyze.disabled=false;fileAnalyze.textContent='Bestand analyseren →';}
 });
 fileDownload.addEventListener('click',async()=>{
  if(!uploadToken||uploadBusy)return;uploadBusy=true;fileDownload.disabled=true;fileDownload.textContent='Converteren…';fileError.classList.remove('show');
  try{
   const format=fileFormat.value||'mp4';
   const body=new FormData();body.append('_token',csrf);body.append('token',uploadToken);body.append('format',format);if(format==='mp4')body.append('quality',fileQuality.value);
   fileStatus.textContent=(format==='mp4'?'MP4':'MP3')+' wordt opgebouwd en gecontroleerd…';
   const response=await fetchWithCsrf(@json(route('youtube-downloader.convert')),{method:'POST',headers:{'Accept':'application/json','X-CSRF-TOKEN':csrf},body});
   if(!response.ok){let data={};try{data=await response.json();}catch(_){}throw new Error(data.message||'Conversie mislukt.');}
   const blob=await response.blob();if(!blob.size)throw new Error('De server heeft een leeg bestand teruggegeven.');
   const disposition=response.headers.get('Content-Disposition')||'';const match=disposition.match(/filename="?([^";]+)"?/i);
   const name=match?match[1]:(format==='mp3'?'mashal-studio-audio.mp3':'mashal-studio-'+fileQuality.value+'p.mp4');
   const objectUrl=URL.createObjectURL(blob),link=document.createElement('a');link.href=objectUrl;link.download=name;document.body.appendChild(link);link.click();link.remove();setTimeout(()=>URL.revokeObjectURL(objectUrl),60000);
   fileStatus.textContent='Klaar. '+format.toUpperCase()+'-bestand is gegenereerd en de download is gestart.';
  }catch(e){fileFail(e.message||'Download mislukt.');fileStatus.textContent='';}
  finally{uploadBusy=false;fileDownload.disabled=false;syncFileFormat();}
 });

 let token=null, qualities=[], hasAudio=false, mode=@json($pageMode === 'mp3' ? 'mp3' : 'video'), busy=false, currentDuration=0, currentViews=null, currentLikes=null, currentComments=null, currentSizes={};
 const showError=(message)=>{error.textContent=message;error.classList.add('show');};
 const duration=(s)=>{s=Number(s||0);if(!s)return '';const h=Math.floor(s/3600),m=Math.floor((s%3600)/60),sec=s%60;return [h,m,sec].map((n,i)=>i===0&&h===0?null:String(n).padStart(2,'0')).filter(Boolean).join(':');};
 const qualitySelect=document.getElementById('ytd-quality-select'), cardDownload=document.getElementById('ytd-card-download'), formatDescription=document.getElementById('ytd-format-description');
 const bitrateWrap=document.getElementById('ytd-bitrate-wrap'), bitrateSelect=document.getElementById('ytd-bitrate-select'), thumbnailDownload=document.getElementById('ytd-thumbnail-download');
 const render=()=>{
  qualitySelect.innerHTML='';
  qualities.slice().sort((a,b)=>b-a).forEach(q=>{const option=document.createElement('option');option.value=String(q);const size=currentSizes[q];option.textContent=q+'p · MP4'+(size&&size.bytes?' · '+(size.approx?'~':'')+(Number(size.bytes)/1000000).toFixed(2)+' MB':'');qualitySelect.appendChild(option);});
  if(hasAudio){const audio=document.createElement('option');audio.value='audio';audio.textContent='Audio · MP3';qualitySelect.appendChild(audio);}
  if(mode==='mp3'&&hasAudio)qualitySelect.value='audio';else if(qualities.length)qualitySelect.value=String(Math.max(...qualities));
  updateSelected();
  const stats=document.getElementById('ytd-stats');stats.innerHTML='';
  [[ '◷',duration(currentDuration) ],[ '◉',formatCount(currentViews) ],[ '♡',formatCount(currentLikes) ],[ '◯',formatCount(currentComments) ]].forEach(([icon,value])=>{if(!value)return;const item=document.createElement('span');item.className='yd-stat';item.textContent=icon+' '+value;stats.appendChild(item);});
  renderFormatRows();
 };
 function renderFormatRows(){
  const body=document.getElementById('ytd-format-rows');body.innerHTML='';
  const isAudio=mode==='mp3';
  document.querySelectorAll('[data-ytd-output]').forEach(tab=>{const active=(tab.dataset.ytdOutput==='audio')===isAudio;tab.classList.toggle('active',active);tab.setAttribute('aria-pressed',active?'true':'false');});
  const options=isAudio?(hasAudio?[320,256,192,128,96,64]:[]):qualities.slice().sort((a,b)=>b-a);
  if(!options.length){const tr=document.createElement('tr'),td=document.createElement('td');td.colSpan=3;td.className='ytd-table-empty';td.textContent=isAudio?'Deze video heeft geen beschikbare audiostream.':'Er zijn geen videokwaliteiten beschikbaar.';tr.appendChild(td);body.appendChild(tr);return;}
  options.forEach(value=>{
   const tr=document.createElement('tr'),type=document.createElement('td'),format=document.createElement('td'),action=document.createElement('td'),button=document.createElement('button');
   if(isAudio){type.textContent='Audio · '+value+' kbps';format.textContent='mp3';}
   else{type.textContent=value+'p';if(value>=1080){const badge=document.createElement('span');badge.className='ytd-quality-badge';badge.textContent=value>=2160?'4K':value>=1440?'2K':'HD';type.appendChild(badge);}format.textContent='mp4';}
   button.type='button';button.className='ytd-row-download';button.textContent='↓ Download';
   button.addEventListener('click',()=>startDownload(isAudio?{label:'MP3 '+value+' kbps',format:'mp3',quality:null,bitrate:value}:{label:value+'p',format:'mp4',quality:value},button));
   action.appendChild(button);tr.append(type,format,action);body.appendChild(tr);
  });
 }
 document.querySelectorAll('[data-ytd-output]').forEach(tab=>tab.addEventListener('click',()=>{
  const next=tab.dataset.ytdOutput==='audio'?'mp3':'video';
  if(next==='mp3'&&!hasAudio){showError('Deze video biedt geen beschikbare audiostream voor MP3-conversie.');return;}
  mode=next;error.classList.remove('show');render();status.textContent=mode==='mp3'?'MP3-audio geselecteerd. Kies een bitrate.':'MP4-video geselecteerd. Kies een resolutie.';
 }));
 function formatCount(value){const n=Number(value||0);if(!n)return '';if(n>=1000000)return (n/1000000).toFixed(1).replace('.0','')+'M';if(n>=1000)return (n/1000).toFixed(1).replace('.0','')+'K';return String(n);}
 function updateSelected(){
  const value=qualitySelect.value;
  if(value==='audio'){bitrateWrap.style.display='none';formatDescription.textContent='MP3 · '+bitrateSelect.value+' kbps';cardDownload.onclick=()=>startDownload({label:'MP3 '+bitrateSelect.value+' kbps',format:'mp3',quality:null,bitrate:Number(bitrateSelect.value)},cardDownload);return;}
  bitrateWrap.style.display='none';
  const q=Number(value||qualities[0]||0),label=q>=2160?'4K':q>=1440?'2K':q>=1080?'FHD':q>=720?'HD':q+'p';
  const size=currentSizes[q];formatDescription.textContent='MP4 · '+label+(size&&size.bytes?' · '+(size.approx?'~':'')+(Number(size.bytes)/1000000).toFixed(2)+' MB':'');
  cardDownload.onclick=()=>startDownload({label:q+'p',format:'mp4',quality:q},cardDownload);
 }
 qualitySelect.addEventListener('change',updateSelected);
 bitrateSelect.addEventListener('change',updateSelected);

 document.querySelectorAll('.ytd-tab').forEach(t=>t.addEventListener('click',()=>{
  const requested=t.dataset.mode==='mp3'?'mp3':'video';
  if(requested==='mp3'&&token&&!hasAudio){showError('Deze video biedt geen beschikbare audiostream voor MP3-conversie.');return;}
  mode=requested;
  document.querySelectorAll('.ytd-tab').forEach(tab=>{const active=tab===t;tab.classList.toggle('active',active);tab.setAttribute('aria-pressed',active?'true':'false');});
  error.classList.remove('show');
  if(token){render();status.textContent=mode==='mp3'?'MP3-audio geselecteerd. Kies de gewenste bitrate.':'MP4-video geselecteerd. Kies de gewenste resolutie.';}
 }));
 const downloadOverlay=document.getElementById('ytd-download-overlay');
 const dialogTitle=document.getElementById('ytd-download-dialog-title');
 const dialogState=document.getElementById('ytd-download-dialog-state');
 const dialogNote=document.getElementById('ytd-download-dialog-note');
 const dialogSpinner=document.getElementById('ytd-download-spinner');
 const closeDialog=()=>{downloadOverlay.classList.remove('show');downloadOverlay.setAttribute('aria-hidden','true');};
 const updateDialog=(title,state,note,finished=false)=>{
  dialogTitle.textContent=title||'Mashal Studio · Download';dialogState.textContent=state;dialogNote.textContent=note||'';dialogSpinner.style.display=finished?'none':'block';
 };
 document.getElementById('ytd-download-dialog-close').addEventListener('click',closeDialog);
 downloadOverlay.addEventListener('click',event=>{if(event.target===downloadOverlay)closeDialog();});
 document.addEventListener('keydown',event=>{if(event.key==='Escape'&&downloadOverlay.classList.contains('show'))closeDialog();});
 const openDialog=item=>{
  updateDialog((document.getElementById('ytd-video-title').textContent||'YouTube-video')+' · '+item.label,'Download voorbereiden…','Je gekozen formaat wordt klaargemaakt. Houd deze pagina open.');
  downloadOverlay.classList.add('show');downloadOverlay.setAttribute('aria-hidden','false');
 };
 async function startDownload(item,button){
  if(busy||!token)return;busy=true;cardDownload.disabled=true;button.textContent='Starten…';status.textContent='Download wordt voorbereid…';document.getElementById('ytd-process').textContent='Bezig';openDialog(item);
  try{
   const body=new FormData();body.append('_token',csrf);body.append('token',token);body.append('format',item.format);if(item.quality)body.append('quality',String(item.quality));if(item.bitrate)body.append('bitrate',String(item.bitrate));
   const response=await fetchWithCsrf(@json(route('youtube-downloader.prepare')),{method:'POST',headers:{'Accept':'application/json','X-CSRF-TOKEN':csrf},body});
   const data=await response.json();if(!response.ok)throw new Error(data.message||'Download kon niet starten.');
   status.textContent='Video wordt verwerkt. Dit kan even duren…';document.getElementById('ytd-process').textContent='Bezig';updateDialog(dialogTitle.textContent,'Download wordt verwerkt…','De server bereidt '+item.label+' voor. Dit kan even duren.');
   let finished=false;
   for(let i=0;i<180;i++){
    await new Promise(resolve=>setTimeout(resolve,2000));
    const poll=await fetchWithCsrf(data.status_url,{headers:{'Accept':'application/json'},credentials:'same-origin',cache:'no-store'});
    let state={};try{state=await poll.json();}catch(_){throw new Error('De server gaf geen geldige downloadstatus terug (HTTP '+poll.status+').');}
    if(!poll.ok)throw new Error(state.message||'Downloadstatus kon niet worden opgehaald (HTTP '+poll.status+').');
    if(state.status==='failed')throw new Error(state.message||'Download mislukt.');
    if(state.status==='queued'||state.status==='processing'){
     status.textContent=state.status==='queued'?'Download staat in de wachtrij…':'Video wordt verwerkt…';
     document.getElementById('ytd-process').textContent=state.status==='queued'?'Wachtrij':'Bezig';updateDialog(dialogTitle.textContent,state.status==='queued'?'Wachten op verwerking…':'Download wordt verwerkt…',state.status==='queued'?'Je download staat in de wachtrij.':'Je gekozen bestand wordt klaargemaakt.');
    }
    if(state.status==='ready'&&state.download_url){updateDialog(dialogTitle.textContent,'Download gereed','Je browser opent nu het bestand. Controleer Downloads of Bestanden op je apparaat.',true);status.textContent='Bestand klaar — de download wordt geopend.';document.getElementById('ytd-process').textContent='Gereed';finished=true;setTimeout(()=>{closeDialog();window.location.assign(state.download_url);},450);break;}
   }
   if(!finished)throw new Error('De download duurt te lang. Probeer het opnieuw.');
  }catch(e){
   const message=e&&e.message?e.message:'Download mislukt.';
   status.textContent=message;
   document.getElementById('ytd-process').textContent='Mislukt';
   updateDialog(dialogTitle.textContent,'Download niet gelukt',message,true);
   showError(message);
   error.scrollIntoView({behavior:'smooth',block:'center'});
  }
  finally{busy=false;cardDownload.disabled=false;button.textContent='↓ Opnieuw proberen';}
 }
 form.addEventListener('submit',async e=>{
  e.preventDefault();error.classList.remove('show');result.classList.remove('show');status.textContent='YouTube-formaten ophalen…';submit.disabled=true;submit.textContent='Analyseren…';token=null;
  try{
   const response=await fetchWithCsrf(@json(route('youtube-downloader.analyze')),{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},body:JSON.stringify({url:input.value.trim()})});
   const data=await response.json();if(!response.ok){const serverMessage=data.message||'De YouTube-link kon niet worden geanalyseerd.';if(/sign in|bot|automatische toegang|aanmelding/i.test(serverMessage))throw new Error('YouTube blokkeert momenteel automatische toegang vanaf de downloadserver. Deze link kan daarom nu niet worden opgehaald.');throw new Error(serverMessage);}
   token=data.token;qualities=data.qualities||[];hasAudio=!!data.has_audio;currentDuration=Number(data.duration||0);currentViews=data.view_count;currentLikes=data.like_count;currentComments=data.comment_count;currentSizes=data.quality_sizes||{};
   const previewImage=document.getElementById('ytd-preview-image');
   const videoId=(data.watch_url||'').match(/[?&]v=([A-Za-z0-9_-]{11})/)?.[1]||'';
   const thumbnailCandidates=[data.thumbnail,...(videoId?[
    'https://i.ytimg.com/vi/'+videoId+'/hqdefault.jpg',
    'https://img.youtube.com/vi/'+videoId+'/hqdefault.jpg',
    'https://i.ytimg.com/vi/'+videoId+'/0.jpg',
    'https://img.youtube.com/vi/'+videoId+'/0.jpg'
   ]:[])].filter((url,index,array)=>typeof url==='string'&&url&&array.indexOf(url)===index);
   let thumbnailIndex=0;
   previewImage.onerror=()=>{
    thumbnailIndex++;
    if(thumbnailIndex<thumbnailCandidates.length){previewImage.src=thumbnailCandidates[thumbnailIndex];return;}
    previewImage.onerror=null;
    previewImage.removeAttribute('src');
    previewImage.alt='Videominiatuur kon niet worden geladen';
   };
   previewImage.alt='Videominiatuur van '+(data.title||'YouTube-video');
   previewImage.src=thumbnailCandidates[0]||'';
   document.getElementById('ytd-video-title').textContent=data.title||'YouTube-video';
   thumbnailDownload.style.display=thumbnailCandidates.length?'block':'none';thumbnailDownload.href=thumbnailCandidates[0]||'#';thumbnailDownload.download='mashal-studio-youtube-thumbnail.jpg';
   document.querySelectorAll('.ytd-tab').forEach(tab=>{const active=(mode==='mp3'&&tab.dataset.mode==='mp3')||(mode!=='mp3'&&tab.dataset.mode==='video');tab.classList.toggle('active',active);tab.setAttribute('aria-pressed',active?'true':'false');});
   render();entryStage.style.display='none';form.style.display='none';document.querySelector('.ytd-hint').style.display='none';result.classList.add('show');status.textContent=qualities.length+' beschikbare videokwaliteiten gevonden'+(hasAudio?' · audio beschikbaar':'');result.scrollIntoView({behavior:'smooth',block:'start'});
  }catch(e){status.textContent='';showError(e.message||'Er ging iets mis.');}
  finally{submit.disabled=false;submit.textContent='Download';}
 });
})();
</script>
@endpush

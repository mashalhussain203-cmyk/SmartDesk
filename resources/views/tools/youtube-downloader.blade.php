@extends('layouts.site-layout')

@php($pageMode = $pageMode ?? 'all')
@section('title', ($pageMode === 'mp3' ? 'YouTube naar MP3' : ($pageMode === 'mp4' ? 'YouTube naar MP4' : 'YouTube Downloader')).' | Mashal Studio')
@section('meta_description', 'Analyseer openbare YouTube-video’s en download beschikbare MP4-resoluties of MP3-audio.')

@push('styles')
<style>
:root{color-scheme:dark}
.ytd-page{--gold:#c99a69;--gold2:#e4c29b;--ink:#11100e;--panel:#1b1815;--line:rgba(222,185,145,.17);position:relative;isolation:isolate;min-height:calc(100vh - 70px);padding:clamp(34px,6vw,76px) 18px 90px;background:radial-gradient(ellipse at 50% -12%,rgba(191,139,87,.19),transparent 38rem),radial-gradient(ellipse at 100% 45%,rgba(129,91,55,.09),transparent 30rem),#100e0c;color:#f5eee6}
.ytd-wrap{width:min(100%,940px);margin:0 auto}
.ytd-hero{max-width:820px;margin:0 auto 30px;text-align:center}
.ytd-pill{display:inline-flex;align-items:center;gap:9px;padding:8px 13px;border:1px solid rgba(201,154,105,.3);border-radius:999px;background:rgba(201,154,105,.09);color:#e0bb91;font-size:10px;font-weight:800;letter-spacing:.16em;text-transform:uppercase}
.ytd-pill:before{content:"";width:6px;height:6px;border-radius:50%;background:var(--gold);box-shadow:0 0 12px rgba(201,154,105,.75)}
.ytd-title{margin:19px 0 12px;color:#fbf4ec!important;font-size:clamp(36px,6.6vw,64px);font-weight:850;letter-spacing:-.06em;line-height:1.04}
.ytd-title span{color:var(--gold2);background:linear-gradient(110deg,#f1d7b6,#b77d4e);background-clip:text;-webkit-background-clip:text;-webkit-text-fill-color:transparent}
.ytd-sub{max-width:680px;margin:0 auto;color:#b9aa9b;font-size:14px;line-height:1.8}
.ytd-panel,.ytd-page .yd-howto{position:relative;overflow:hidden;max-width:900px;margin:0 auto;padding:clamp(19px,4vw,32px);border:1px solid var(--line)!important;border-radius:24px!important;background:linear-gradient(145deg,rgba(37,29,23,.98),rgba(24,20,17,.99))!important;box-shadow:0 28px 80px rgba(0,0,0,.32),inset 0 1px rgba(255,235,211,.035);color:#f5eee6}
.ytd-panel:before{content:"";position:absolute;top:0;left:12%;right:12%;height:1px;background:linear-gradient(90deg,transparent,rgba(228,194,155,.75),transparent)}
.ytd-panel h2,.ytd-panel h3,.ytd-video-meta h3,.yd-title,.yd-howto h2{color:#f5eee6!important}
.ytd-inputrow{display:flex;gap:10px;align-items:stretch}
.ytd-input{box-sizing:border-box;min-width:0;flex:1;height:56px;padding:0 17px;border:1px solid rgba(222,185,145,.22)!important;border-radius:14px!important;outline:none;background:#120f0d!important;color:#fff8f0!important;font-size:14px;transition:border-color .2s,box-shadow .2s}
.ytd-input::placeholder{color:#8e7d6c}
.ytd-input:focus{border-color:var(--gold)!important;box-shadow:0 0 0 4px rgba(201,154,105,.13)}
.ytd-utility,.ytd-btn{display:inline-flex;align-items:center;justify-content:center;min-height:56px;padding:0 19px;border-radius:14px;font-size:12px;font-weight:850;cursor:pointer;transition:transform .2s,filter .2s,border-color .2s}
.ytd-utility{border:1px solid rgba(222,185,145,.22);background:#292019;color:#e7d4c1}
.ytd-utility:hover{border-color:var(--gold);color:#fff}
.ytd-btn{border:1px solid rgba(237,198,155,.38);background:linear-gradient(135deg,#d0a477,#98643d);color:#1b130d;box-shadow:0 9px 24px rgba(119,76,43,.22)}
.ytd-btn:hover,.ytd-download:hover{filter:brightness(1.09);transform:translateY(-1px)}
.ytd-btn:disabled,.ytd-download:disabled{opacity:.55;cursor:wait;transform:none}
.ytd-hint{margin:12px 2px 0;color:#a99784;font-size:11px;line-height:1.7}
.ytd-error{display:none;margin-top:14px;padding:13px 15px;border:1px solid rgba(226,116,107,.3);border-radius:13px;background:rgba(155,57,51,.13);color:#ffb5ad;font-size:12px;line-height:1.55}
.ytd-error.show{display:block}
.ytd-result{display:none;margin-top:24px;padding-top:22px;border-top:1px solid var(--line)}
.ytd-result.show{display:block}
.ytd-result-grid{display:grid;grid-template-columns:minmax(0,1.12fr) minmax(280px,.88fr);gap:18px;align-items:start}
.ytd-preview-panel,.ytd-format-panel{min-width:0;padding:16px;border:1px solid var(--line);border-radius:18px;background:rgba(12,10,9,.48)}
.ytd-videohead{display:flex;gap:16px;align-items:center;margin-bottom:20px}
.ytd-thumb{display:block;width:190px;aspect-ratio:16/9;object-fit:cover;border:1px solid var(--line);border-radius:13px;background:#211912}
.ytd-videohead h3{margin:0 0 7px;font-size:15px;line-height:1.45}
.ytd-videohead p{margin:0;color:#ae9e8d;font-size:12px}
.ytd-tabs{display:flex;gap:8px;margin:18px 0 13px}
.ytd-tab{display:inline-flex;align-items:center;justify-content:center;min-height:42px;padding:0 16px;border:1px solid var(--line);border-radius:12px;background:#211a15;color:#c5b19d;font-size:12px;font-weight:800;cursor:pointer}
.ytd-tab.active{border-color:rgba(201,154,105,.6);background:rgba(201,154,105,.16);color:#ffe7ca}
.ytd-table-wrap{overflow:auto;border:1px solid var(--line);border-radius:14px;background:#100e0c}
.ytd-table{width:100%;border-collapse:collapse;color:#f0e5d9}
.ytd-table th{padding:13px 14px;background:#251d17;color:#b9a58f;font-size:10px;font-weight:850;letter-spacing:.1em;text-align:left}
.ytd-table td{padding:13px 14px;border-top:1px solid rgba(222,185,145,.12);font-size:13px}
.ytd-table tbody tr:hover{background:rgba(201,154,105,.08)}
.ytd-download{display:inline-flex;align-items:center;justify-content:center;min-width:116px;min-height:40px;padding:0 15px;border:1px solid rgba(230,190,145,.35);border-radius:11px;background:linear-gradient(135deg,#bd8b5a,#85552f);color:#fff8ef;font-size:11px;font-weight:850;cursor:pointer;transition:transform .2s,filter .2s}
.ytd-status{position:relative;display:flex;align-items:center;gap:9px;min-height:22px;margin:12px 2px 0;color:#d4b895;font-size:11px}
.ytd-status:empty{display:none}
.ytd-status:not(:empty):before{content:"";width:7px;height:7px;flex:0 0 7px;border-radius:50%;background:var(--gold);box-shadow:0 0 11px rgba(201,154,105,.65);animation:ytdPulse 1.3s infinite}
.ytd-info{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:13px;margin-top:19px}
.ytd-info article{min-height:100px;padding:17px;border:1px solid var(--line);border-radius:16px;background:linear-gradient(145deg,#211a15,#171310)}
.ytd-info strong{display:flex;align-items:center;gap:9px;margin-bottom:8px;color:#f0dfcd;font-size:12px}
.ytd-info strong:before{content:"";width:6px;height:6px;border-radius:50%;background:var(--gold)}
.ytd-info span,.ytd-faq p{color:#ad9c89;font-size:11px;line-height:1.75}
.ytd-faq{display:grid;gap:9px}
.ytd-faq details{padding:15px 16px;border:1px solid var(--line);border-radius:13px;background:rgba(12,10,9,.35)}
.ytd-faq summary{color:#f0dfcd;font-size:13px;font-weight:750;cursor:pointer}
.ytd-faq p{margin:10px 0 0}
.ytd-note{max-width:850px;margin:18px auto 0;color:#8f7e6d;font-size:10px;line-height:1.8;text-align:center}
.yd-card{padding:5px 0 0}
.yd-review{display:flex;gap:12px;align-items:center;margin:0 0 22px;color:#c2ad97;font-size:13px;line-height:1.5}
.yd-video-image{position:relative;overflow:hidden;border:1px solid var(--line);border-radius:17px;background:#211912;aspect-ratio:16/9}
.yd-video-image img{display:block;width:100%;height:100%;object-fit:cover}
.yd-play{position:absolute;top:50%;left:50%;display:grid;width:58px;height:58px;place-items:center;transform:translate(-50%,-50%);border:1px solid #ffffff55;border-radius:50%;background:#130f0bcc;color:#fff;font-size:21px}
.yd-title{margin:17px 0;color:#f5eee6;font-size:clamp(21px,4vw,28px);font-weight:850;letter-spacing:-.035em;line-height:1.25}
.yd-stats{display:flex;gap:8px;flex-wrap:wrap;margin:0 0 23px}
.yd-stat{display:inline-flex;align-items:center;gap:7px;padding:8px 12px;border:1px solid var(--line);border-radius:99px;background:#211a15;color:#ddc8b1;font-size:12px;font-weight:750}
.yd-select-wrap{position:relative;display:block;margin-bottom:12px}
.yd-select-wrap select{appearance:none;width:100%;height:62px;padding:0 48px 0 20px;border:1px solid var(--line);border-radius:15px;background:#120f0d;color:#f5e8d9;font-size:18px;font-weight:800}
.yd-chevron{position:absolute;top:50%;right:20px;transform:translateY(-50%);color:var(--gold2);font-size:22px;pointer-events:none}
.yd-download-card{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:16px;border:1px solid var(--line);border-radius:15px;background:#241c16}
.yd-download-info{display:flex;flex-direction:column;gap:8px;color:#e4d1bd;font-size:14px}
.yd-process{align-self:flex-start;padding:6px 11px;border-radius:99px;background:rgba(201,154,105,.13);color:#e2b98e;font-size:11px;font-weight:800}
.yd-download{min-height:48px;padding:0 22px;border:0;border-radius:12px;background:linear-gradient(135deg,#d0a477,#98643d);color:#1b130d;font-size:14px;font-weight:850;white-space:nowrap;cursor:pointer}
.yd-another{width:100%;min-height:58px;margin-top:18px;border:1px solid var(--line);border-radius:15px;background:#211a15;color:#f0dfcd;font-size:15px;font-weight:800;cursor:pointer}
.yd-another:hover{border-color:var(--gold)}
.yd-sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0)}
.yd-howto{margin:22px auto 0}
.yd-howto h2{margin:0 0 15px;font-size:22px}
.yd-howto p{color:#b9aa9b;line-height:1.7}
#ytd-file{padding:10px 12px}
#ytd-file::file-selector-button{margin-right:12px;padding:9px 12px;border:0;border-radius:9px;background:#3a2a1e;color:#f3dfc9;font-weight:700}
#ytd-file-result{border-color:var(--line)!important}
@keyframes ytdPulse{50%{opacity:.35;transform:scale(.8)}}
@media(max-width:760px){.ytd-result-grid{grid-template-columns:1fr}.ytd-preview-panel,.ytd-format-panel{padding:13px}}
@media(max-width:620px){.ytd-page{padding:30px 13px 60px}.ytd-hero{margin-bottom:22px}.ytd-title{font-size:clamp(34px,10vw,46px)}.ytd-inputrow{flex-wrap:wrap}.ytd-inputrow>.ytd-input{flex-basis:100%}.ytd-inputrow>.ytd-btn{flex:1}.ytd-utility{flex:1}.ytd-btn{min-height:52px}.ytd-info{grid-template-columns:1fr;gap:9px}.ytd-info article{min-height:0;padding:14px}.yd-download-card{padding:13px}.yd-download{padding:0 15px}.yd-videohead{align-items:flex-start}.yd-thumb{width:120px}.ytd-tabs{display:grid;grid-template-columns:1fr 1fr}.ytd-tab{padding:0 9px}.ytd-table th,.ytd-table td{padding:10px 8px;font-size:11px}}
@media(max-width:390px){.ytd-inputrow{gap:7px}.ytd-utility{padding:0 10px}.yd-download-card{align-items:flex-start;flex-direction:column}.yd-download{width:100%}}
@media(prefers-reduced-motion:reduce){.ytd-status:not(:empty):before{animation:none}.ytd-btn,.ytd-download{transition:none}}

/* MASHAL STUDIO — editorial luxury interface */
.ytd-page{padding-top:22px;background-color:#100d0b;background-image:radial-gradient(ellipse at 82% 9%,rgba(179,119,68,.16),transparent 31rem),radial-gradient(ellipse at 8% 32%,rgba(104,76,51,.13),transparent 26rem),linear-gradient(180deg,#100d0b 0%,#15100c 48%,#100e0c 100%)}
.ytd-wrap{width:min(100%,1080px)}
.ytd-sitebar{position:relative;display:flex;align-items:center;justify-content:space-between;gap:22px;min-height:74px;margin:0 auto 62px;padding:13px 0 18px;border-bottom:1px solid rgba(218,180,137,.16)}
.ytd-brand{display:flex;align-items:center;gap:12px;color:#f5e8d8!important;text-decoration:none;font-size:12px;font-weight:900;letter-spacing:.18em}
.ytd-brand-mark{display:grid;width:42px;height:42px;place-items:center;border:1px solid rgba(218,180,137,.5);border-radius:13px;background:linear-gradient(145deg,#38271b,#17110d);box-shadow:inset 0 1px rgba(255,255,255,.1),0 8px 26px #0005;color:#e5bd91;font-size:13px;letter-spacing:-.05em}
.ytd-brand small{display:block;margin-top:5px;color:#947c65;font-size:8px;letter-spacing:.24em}
.ytd-site-links{display:flex;align-items:center;gap:5px;padding:5px;border:1px solid rgba(218,180,137,.13);border-radius:999px;background:rgba(255,255,255,.025)}
.ytd-site-links a{padding:10px 15px;border-radius:999px;color:#a99785!important;text-decoration:none;font-size:10px;font-weight:800;letter-spacing:.06em;transition:.2s}
.ytd-site-links a:hover,.ytd-site-links a.active{background:rgba(206,157,107,.14);color:#f2d5b3!important}
.ytd-back{padding:10px 13px;border:1px solid rgba(218,180,137,.17);border-radius:10px;color:#c5a17c!important;text-decoration:none;font-size:9px;font-weight:850;letter-spacing:.13em}
.ytd-hero{max-width:900px;margin:0 auto 34px;text-align:left}
.ytd-hero .ytd-pill{padding:9px 14px;font-size:9px;letter-spacing:.2em}
.ytd-title{max-width:850px;margin:25px 0 16px;font-size:clamp(48px,8.5vw,88px);letter-spacing:-.075em;line-height:.96}
.ytd-title span{display:inline-block}
.ytd-sub{max-width:630px;margin:0;color:#b6a28d;font-size:15px;line-height:1.9}
.ytd-panel{max-width:none;padding:clamp(22px,4vw,42px);border-radius:28px!important;background:linear-gradient(135deg,rgba(39,29,21,.98),rgba(22,18,15,.99))!important;box-shadow:0 36px 100px rgba(0,0,0,.4),inset 0 1px rgba(255,236,215,.05)}
.ytd-section-kicker{display:flex;align-items:center;gap:12px;margin-bottom:16px;color:#c49a70;font-size:9px;font-weight:900;letter-spacing:.2em}
.ytd-section-kicker:after{content:"";width:48px;height:1px;background:linear-gradient(90deg,#bd8d60,transparent)}
.ytd-panel h2{margin-bottom:20px!important;font-size:clamp(24px,4vw,34px)!important;letter-spacing:-.045em}
.ytd-converter-tabs{display:flex;gap:8px;margin:0 0 18px;padding:5px;width:max-content;max-width:100%;border:1px solid rgba(218,180,137,.14);border-radius:14px;background:#120f0d}
.ytd-converter-tabs .ytd-tab{min-width:125px;min-height:43px;border:1px solid transparent;border-radius:10px;background:transparent;color:#9e8a75;letter-spacing:.08em;font-size:10px}
.ytd-converter-tabs .ytd-tab.active{border-color:rgba(217,171,122,.35);background:linear-gradient(135deg,rgba(201,154,105,.24),rgba(119,78,48,.15));color:#f3d4b0;box-shadow:inset 0 1px rgba(255,255,255,.05)}
.ytd-panel>.ytd-hint{margin-bottom:14px!important;color:#9e8c79}
.ytd-inputrow{display:grid;grid-template-columns:minmax(0,1fr) auto auto auto;gap:9px;padding:8px;border:1px solid rgba(218,180,137,.23);border-radius:18px;background:rgba(9,8,7,.56);box-shadow:inset 0 2px 8px #0005}
.ytd-inputrow .ytd-input{height:56px;border:0!important;background:transparent!important;box-shadow:none!important;font-size:14px}
.ytd-inputrow .ytd-input:focus{outline:0}
.ytd-utility{min-height:48px;padding:0 17px;border-color:rgba(218,180,137,.17);border-radius:12px;background:#2a2119;color:#d9c2a9;font-size:10px;letter-spacing:.04em}
.ytd-btn{min-height:48px;padding:0 25px;border:1px solid #e1b98e;border-radius:12px;background:linear-gradient(120deg,#e1bd96 0%,#b77f50 100%);box-shadow:0 7px 22px rgba(164,105,58,.2),inset 0 1px rgba(255,255,255,.3);font-size:11px;letter-spacing:.1em;text-transform:uppercase}
.ytd-btn:after{content:"↗";margin-left:10px;font-size:14px}
.ytd-panel #ytd-entry-stage{margin-top:13px}
#ytd-entry-stage .ytd-hint{color:#8f7a64;font-size:9px;letter-spacing:.12em}
.ytd-result{margin-top:28px;padding-top:28px}
.yd-review{justify-content:space-between;margin-bottom:15px;color:#b9946e;font-size:9px;font-weight:900;letter-spacing:.15em}
.yd-video-image{max-height:430px;border-radius:20px;background:#0a0807;box-shadow:0 20px 50px #0007}
.yd-play{width:66px;height:66px;border:1px solid rgba(255,255,255,.45);background:rgba(14,11,9,.78);box-shadow:0 5px 25px #0008}
.yd-title{font-size:clamp(24px,4vw,34px)}
.yd-stats{gap:9px}
.yd-stat{border-color:rgba(218,180,137,.17);background:#201811;color:#d9c2a9}
.ytd-output-tabs{display:flex;gap:8px;margin:24px 0 13px}
.ytd-output-tabs button{flex:1;min-height:48px;border:1px solid rgba(218,180,137,.17);border-radius:12px;background:#17120e;color:#a9957f;font-size:11px;font-weight:850;letter-spacing:.06em;cursor:pointer;transition:.2s}
.ytd-output-tabs button.active{border-color:rgba(220,177,130,.55);background:linear-gradient(120deg,rgba(201,154,105,.22),rgba(103,69,42,.16));color:#f2d4b1}
.ytd-table-wrap{border-color:rgba(218,180,137,.17);border-radius:15px}
.ytd-table th{background:#241b14;color:#c5a17c;font-size:9px;letter-spacing:.15em}
.ytd-table td{color:#e6d9ca}
.ytd-table-empty{color:#9e8a75!important;text-align:center}
.yd-select-wrap select{border-color:rgba(218,180,137,.2);background:#130f0c}
.yd-another{min-height:50px;border-color:rgba(218,180,137,.18);background:#211811;color:#d9c2a9;font-size:11px;letter-spacing:.06em}
.ytd-feature-section,.ytd-quality-section,.ytd-steps-section{margin:76px 0 0}
.ytd-section-title{max-width:760px;margin:15px 0 27px;color:#f5eee6;font-size:clamp(32px,5vw,52px);font-weight:850;letter-spacing:-.06em;line-height:1.06}
.ytd-section-title span{display:block;margin-top:10px;color:#a9947d;font-size:.48em;font-weight:500;letter-spacing:-.025em;line-height:1.5}
.ytd-feature-grid,.ytd-quality-grid,.ytd-steps-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}
.ytd-feature-card,.ytd-quality-card{position:relative;overflow:hidden;min-height:190px;padding:22px;border:1px solid rgba(218,180,137,.15);border-radius:19px;background:linear-gradient(145deg,#211912,#15110e);transition:transform .25s,border-color .25s,background .25s}
.ytd-feature-card:after,.ytd-quality-card:after{content:"";position:absolute;right:-34px;bottom:-48px;width:110px;height:110px;border:1px solid rgba(218,180,137,.1);border-radius:50%;box-shadow:0 0 0 14px rgba(218,180,137,.025),0 0 0 28px rgba(218,180,137,.018)}
.ytd-feature-card:hover,.ytd-quality-card:hover{transform:translateY(-4px);border-color:rgba(218,180,137,.36);background:linear-gradient(145deg,#2b2017,#17120e)}
.ytd-feature-icon,.ytd-quality-icon{display:grid;width:42px;height:42px;place-items:center;margin-bottom:25px;border:1px solid rgba(218,180,137,.24);border-radius:13px;background:rgba(201,154,105,.1);color:#e2bb91;font-size:19px}
.ytd-feature-card h3,.ytd-quality-card h3{margin:0 0 9px;color:#f0dfcd;font-size:14px;font-weight:800}
.ytd-feature-card p,.ytd-quality-card p{margin:0;color:#a99784;font-size:11px;line-height:1.8}
.ytd-steps-grid{grid-template-columns:repeat(3,minmax(0,1fr))}
.ytd-steps-grid>*{padding:21px;border-top:1px solid rgba(218,180,137,.28);background:linear-gradient(180deg,rgba(201,154,105,.06),transparent)}
.ytd-cta{margin:70px 0 0;padding:clamp(25px,5vw,48px);border:1px solid rgba(218,180,137,.25);border-radius:24px;background:radial-gradient(ellipse at 90% 0,rgba(201,154,105,.16),transparent 50%),#211811;text-align:center}
.ytd-info{gap:12px}
.ytd-info article{min-height:130px;padding:21px;border-color:rgba(218,180,137,.14);background:linear-gradient(145deg,#211912,#15110e)}
.ytd-info strong{font-size:13px}
.ytd-info span{font-size:12px}
.ytd-faq{gap:10px}
.ytd-faq details{padding:19px 20px;border-color:rgba(218,180,137,.15);border-radius:15px;background:linear-gradient(120deg,#1d1712,#15110e)}
.ytd-faq summary{font-size:13px}
.ytd-faq details[open]{border-color:rgba(218,180,137,.34)}
.ytd-faq p{font-size:12px}
.ytd-footer{margin:60px 0 0;padding:25px 0;border-top:1px solid rgba(218,180,137,.14);color:#8e7a65}
.ytd-note{margin-top:25px;color:#8d7b69}
.ytd-download-overlay{backdrop-filter:blur(14px);background:rgba(7,6,5,.82)}
.ytd-download-dialog{border:1px solid rgba(218,180,137,.3)!important;border-radius:24px!important;background:linear-gradient(145deg,#2b2118,#15110e)!important;box-shadow:0 30px 100px #000b}
.ytd-download-dialog-head{border-bottom:1px solid rgba(218,180,137,.15)}
.ytd-download-dialog-title{color:#f1dfca}
.ytd-download-dialog-close{color:#d7b895}
.ytd-download-dialog-note{color:#a9947e}
@media(max-width:850px){.ytd-sitebar{margin-bottom:48px}.ytd-site-links a{padding:9px 10px}.ytd-feature-grid,.ytd-quality-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:620px){.ytd-page{padding:12px 13px 55px}.ytd-wrap{width:100%}.ytd-sitebar{min-height:0;margin-bottom:42px;padding:8px 0 13px;gap:10px;flex-wrap:wrap}.ytd-brand{font-size:10px}.ytd-brand-mark{width:37px;height:37px}.ytd-site-links{order:3;width:100%;justify-content:space-between}.ytd-site-links a{flex:1;padding:10px 5px;text-align:center;font-size:9px}.ytd-back{padding:9px 10px;font-size:8px}.ytd-hero{margin-bottom:25px}.ytd-title{margin:20px 0 13px;font-size:clamp(47px,13vw,68px)}.ytd-sub{font-size:13px;line-height:1.75}.ytd-panel{padding:19px 15px;border-radius:21px!important}.ytd-section-kicker{font-size:8px}.ytd-converter-tabs{width:100%}.ytd-converter-tabs .ytd-tab{flex:1;min-width:0}.ytd-inputrow{grid-template-columns:1fr 1fr;padding:7px;gap:7px}.ytd-inputrow .ytd-input{grid-column:1/-1;width:100%;height:52px;padding:0 10px}.ytd-inputrow .ytd-utility{min-height:43px}.ytd-inputrow .ytd-btn{grid-column:1/-1;min-height:50px}.ytd-feature-section,.ytd-quality-section,.ytd-steps-section{margin-top:55px}.ytd-section-title{font-size:36px}.ytd-feature-grid,.ytd-quality-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}.ytd-feature-card,.ytd-quality-card{min-height:172px;padding:16px}.ytd-feature-icon,.ytd-quality-icon{margin-bottom:20px}.ytd-steps-grid{grid-template-columns:1fr;gap:8px}.ytd-info{grid-template-columns:1fr}.ytd-info article{min-height:0}.ytd-faq details{padding:16px}.yd-review{font-size:8px}.yd-video-image{border-radius:14px}.yd-title{font-size:23px}.ytd-output-tabs button{min-height:45px;font-size:10px}.ytd-table th,.ytd-table td{padding:11px 8px;font-size:10px}}
@media(max-width:370px){.ytd-brand{letter-spacing:.1em}.ytd-back{font-size:7px}.ytd-title{font-size:45px}.ytd-feature-card,.ytd-quality-card{padding:13px}.ytd-feature-card h3,.ytd-quality-card h3{font-size:12px}}

/* MASHAL STUDIO — CREATOR STUDIO SIGNATURE REFRESH */
.ytd-page{
 --gold:#d8b48a;--gold2:#f0d7b8;--line:rgba(222,190,157,.17);
 padding:18px 22px 110px;
 background:
  radial-gradient(ellipse at 50% 0%,rgba(190,139,91,.18),transparent 34rem),
  radial-gradient(ellipse at 100% 42%,rgba(104,76,53,.13),transparent 32rem),
  linear-gradient(180deg,#100d0b 0%,#15100c 52%,#0d0b09 100%);
}
.ytd-page:before{content:"";position:absolute;inset:0;z-index:-1;pointer-events:none;opacity:.16;background-image:linear-gradient(rgba(230,204,176,.045) 1px,transparent 1px),linear-gradient(90deg,rgba(230,204,176,.045) 1px,transparent 1px);background-size:74px 74px;mask-image:linear-gradient(to bottom,#000,transparent 75%)}
.ytd-wrap{width:min(100%,1120px)}
.ytd-sitebar{margin-bottom:70px;padding:15px 0 20px;border-color:rgba(222,190,157,.2)}
.ytd-brand{font-size:11px;letter-spacing:.22em}
.ytd-brand-mark{width:46px;height:46px;border-radius:15px;background:linear-gradient(145deg,#493322,#21170f);border-color:rgba(231,194,153,.55);box-shadow:0 10px 35px #0007,inset 0 1px #fff2}
.ytd-site-links{padding:5px;background:rgba(255,255,255,.035);backdrop-filter:blur(16px)}
.ytd-site-links a{padding:11px 17px;font-size:9px;letter-spacing:.12em}
.ytd-back{border-radius:999px;padding:12px 17px;transition:.2s}
.ytd-back:hover{background:rgba(218,180,137,.1);border-color:rgba(218,180,137,.4)}
.ytd-hero{max-width:970px;margin-bottom:43px}
.ytd-hero .ytd-pill{background:rgba(206,157,107,.1);border-color:rgba(222,190,157,.34);box-shadow:inset 0 1px #fff1}
.ytd-title{max-width:940px;margin:29px 0 20px;font-size:clamp(54px,8.2vw,96px);line-height:.93;letter-spacing:-.085em}
.ytd-title span{background:linear-gradient(105deg,#f3dfc7 4%,#d9ad7e 48%,#a9784e 100%);background-clip:text;-webkit-background-clip:text}
.ytd-sub{max-width:650px;color:#c0ae9b;font-size:15px;line-height:1.9}
.ytd-panel{padding:clamp(24px,4.5vw,48px);border:1px solid rgba(222,190,157,.22)!important;border-radius:30px!important;background:linear-gradient(145deg,rgba(39,30,23,.97),rgba(20,16,13,.985))!important;box-shadow:0 38px 110px #0008,inset 0 1px rgba(255,240,221,.07)}
.ytd-panel:before{left:8%;right:8%;height:1px;background:linear-gradient(90deg,transparent,#e0bd98,transparent);opacity:.85}
.ytd-section-kicker{font-size:9px;letter-spacing:.24em}
.ytd-panel h2{font-size:clamp(26px,4vw,38px)!important;letter-spacing:-.06em}
.ytd-converter-tabs{padding:6px;border-radius:15px;background:#100d0b;border-color:rgba(222,190,157,.19)}
.ytd-converter-tabs .ytd-tab{min-height:46px;border-radius:11px;font-size:10px;letter-spacing:.13em}
.ytd-inputrow{grid-template-columns:minmax(0,1fr) auto auto auto;gap:8px;padding:9px;border-radius:19px;border-color:rgba(222,190,157,.27);background:rgba(8,7,6,.72);box-shadow:0 14px 36px #0004,inset 0 1px #fff08}
.ytd-inputrow .ytd-input{height:58px;font-size:14px;letter-spacing:.01em}
.ytd-inputrow .ytd-input::placeholder{color:#8e7c69}
.ytd-utility{min-height:50px;border-radius:12px;background:linear-gradient(180deg,#30251b,#211912);color:#e1cbb2}
.ytd-utility:hover{background:#3a2a1c;transform:translateY(-1px)}
.ytd-btn{min-height:50px;padding:0 27px;border-radius:12px;background:linear-gradient(115deg,#f0d2ae,#c08b5b 68%,#9e6d43);border-color:#f0d2ae;color:#20150d;box-shadow:0 10px 28px rgba(168,112,65,.27),inset 0 1px #fff9;font-size:10px;font-weight:950;letter-spacing:.15em}
.ytd-btn:hover{filter:brightness(1.08);transform:translateY(-2px);box-shadow:0 15px 32px rgba(168,112,65,.32)}
.ytd-hint{color:#9e8a75;font-size:10px;letter-spacing:.035em}
.ytd-status:not(:empty){padding:11px 14px;border:1px solid rgba(218,180,137,.15);border-radius:12px;background:rgba(201,154,105,.07)}
.ytd-result{border-color:rgba(222,190,157,.18)}
.ytd-preview-panel,.ytd-format-panel{padding:20px;border-color:rgba(222,190,157,.18);border-radius:21px;background:linear-gradient(145deg,rgba(13,11,9,.78),rgba(23,17,13,.8))}
.yd-video-image{border-color:rgba(222,190,157,.22);border-radius:17px}
.yd-title{letter-spacing:-.045em}
.yd-stat{padding:9px 13px;border-radius:10px;background:rgba(201,154,105,.08);font-size:11px}
.ytd-output-tabs button{border-radius:12px}
.ytd-output-tabs button.active{box-shadow:inset 0 1px #fff1,0 8px 20px #0003}
.ytd-table-wrap{border-radius:15px;background:#100d0b}
.ytd-table th{padding:15px 14px}
.ytd-table td{padding:14px}
.ytd-row-download{border-radius:10px!important}
.ytd-feature-section,.ytd-quality-section,.ytd-steps-section{margin-top:88px}
.ytd-section-title{font-size:clamp(36px,5.4vw,58px);letter-spacing:-.07em}
.ytd-section-title span{color:#b7a18a}
.ytd-feature-grid,.ytd-quality-grid{gap:14px}
.ytd-feature-card,.ytd-quality-card{min-height:205px;padding:25px;border-color:rgba(222,190,157,.17);border-radius:21px;background:linear-gradient(145deg,rgba(43,32,23,.9),rgba(20,16,13,.98));box-shadow:0 12px 35px #0002}
.ytd-feature-card:hover,.ytd-quality-card:hover{transform:translateY(-5px);border-color:rgba(222,190,157,.42);box-shadow:0 22px 45px #0005}
.ytd-feature-icon,.ytd-quality-icon{width:46px;height:46px;border-radius:14px;background:linear-gradient(145deg,rgba(216,180,138,.18),rgba(216,180,138,.045));font-size:20px}
.ytd-feature-card h3,.ytd-quality-card h3{font-size:15px;letter-spacing:-.02em}
.ytd-feature-card p,.ytd-quality-card p{font-size:12px;line-height:1.85}
.ytd-steps-grid{gap:14px}
.ytd-steps-grid>*{border:1px solid rgba(222,190,157,.15);border-radius:17px;padding:24px;background:linear-gradient(145deg,rgba(201,154,105,.08),rgba(18,14,11,.4))}
.ytd-cta{border-radius:28px;box-shadow:0 24px 70px #0004}
.ytd-info article{border-radius:18px}
.ytd-faq details{border-radius:16px;transition:border-color .2s,background .2s}
.ytd-faq summary{list-style:none;display:flex;align-items:center;justify-content:space-between;gap:18px}
.ytd-faq summary::-webkit-details-marker{display:none}
.ytd-faq summary:after{content:"＋";color:#d8b48a;font-size:17px;font-weight:400}
.ytd-faq details[open] summary:after{content:"−"}
.ytd-download-dialog{backdrop-filter:blur(20px)}
@media(max-width:850px){.ytd-sitebar{margin-bottom:52px}.ytd-feature-card,.ytd-quality-card{min-height:185px}}
@media(max-width:620px){
 .ytd-page{padding:10px 13px 70px}
 .ytd-sitebar{margin-bottom:43px}
 .ytd-title{font-size:clamp(48px,13vw,68px);line-height:.96}
 .ytd-sub{font-size:13px}
 .ytd-panel{padding:20px 14px;border-radius:22px!important}
 .ytd-inputrow{grid-template-columns:1fr 1fr;padding:7px}
 .ytd-inputrow .ytd-input{grid-column:1/-1;height:52px}
 .ytd-inputrow .ytd-utility{min-height:43px}
 .ytd-inputrow .ytd-btn{grid-column:1/-1;min-height:51px}
 .ytd-feature-section,.ytd-quality-section,.ytd-steps-section{margin-top:60px}
 .ytd-feature-card,.ytd-quality-card{min-height:175px;padding:17px;border-radius:17px}
 .ytd-feature-icon,.ytd-quality-icon{margin-bottom:19px}
 .ytd-preview-panel,.ytd-format-panel{padding:13px;border-radius:16px}
 .ytd-table td{padding:11px 8px}
}
@media(prefers-reduced-motion:reduce){.ytd-feature-card,.ytd-quality-card,.ytd-btn,.ytd-utility{transition:none}}


/* GLASSMORPHISM — translucent creator workspace */
.ytd-page{
 --gold:#c8b8ff;--gold2:#e1d8ff;--line:rgba(207,198,255,.2);
 color:#f7f5ff;
 background:
  radial-gradient(ellipse at 16% 8%,rgba(110,88,255,.25),transparent 34rem),
  radial-gradient(ellipse at 87% 24%,rgba(45,190,224,.16),transparent 32rem),
  radial-gradient(ellipse at 50% 100%,rgba(115,82,191,.13),transparent 38rem),
  linear-gradient(135deg,#090d1b 0%,#10152b 48%,#0a1020 100%);
}
.ytd-page:before{background-image:linear-gradient(rgba(220,225,255,.045) 1px,transparent 1px),linear-gradient(90deg,rgba(220,225,255,.045) 1px,transparent 1px);opacity:.2}
.ytd-sitebar{border-color:rgba(211,216,255,.15)}
.ytd-brand{color:#f5f4ff!important}
.ytd-brand-mark{border:1px solid rgba(204,195,255,.32);background:linear-gradient(145deg,rgba(137,118,255,.32),rgba(67,81,151,.15));box-shadow:0 10px 35px #02061780,inset 0 1px rgba(255,255,255,.25);color:#e2dcff;backdrop-filter:blur(18px)}
.ytd-site-links{border-color:rgba(210,218,255,.15);background:rgba(255,255,255,.055);backdrop-filter:blur(22px);box-shadow:inset 0 1px rgba(255,255,255,.08)}
.ytd-site-links a{color:#b8c0df!important}
.ytd-site-links a:hover,.ytd-site-links a.active{background:rgba(158,145,255,.2);color:#fff!important}
.ytd-back{border-color:rgba(210,218,255,.19);color:#d7d4ff!important;background:rgba(255,255,255,.045);backdrop-filter:blur(16px)}
.ytd-hero .ytd-pill{border-color:rgba(184,175,255,.3);background:rgba(139,124,255,.12);color:#d8d2ff;box-shadow:0 8px 30px rgba(87,75,180,.12),inset 0 1px rgba(255,255,255,.12)}
.ytd-pill:before{background:#a99aff;box-shadow:0 0 14px #9d8aff}
.ytd-title{color:#fff!important;text-shadow:0 8px 50px rgba(119,103,255,.2)}
.ytd-title span{background:linear-gradient(105deg,#fff 0%,#c9c1ff 45%,#8fe7f1 100%);background-clip:text;-webkit-background-clip:text;-webkit-text-fill-color:transparent}
.ytd-sub{color:#b9c3e1}
.ytd-panel,.ytd-page .yd-howto{
 border:1px solid rgba(209,216,255,.2)!important;
 border-radius:28px!important;
 background:linear-gradient(135deg,rgba(255,255,255,.105),rgba(255,255,255,.035))!important;
 box-shadow:0 30px 90px rgba(0,0,0,.32),inset 0 1px rgba(255,255,255,.16);
 backdrop-filter:blur(28px) saturate(145%);
 -webkit-backdrop-filter:blur(28px) saturate(145%);
}
.ytd-panel:before{background:linear-gradient(90deg,transparent,rgba(220,222,255,.75),transparent)}
.ytd-section-kicker{color:#bdb3ff}
.ytd-section-kicker:after{background:linear-gradient(90deg,#a79aff,transparent)}
.ytd-panel h2,.ytd-panel h3,.ytd-video-meta h3,.yd-title,.yd-howto h2{color:#f7f7ff!important}
.ytd-converter-tabs{border-color:rgba(210,218,255,.15);background:rgba(5,10,26,.42);backdrop-filter:blur(16px)}
.ytd-converter-tabs .ytd-tab{color:#aeb8d9}
.ytd-converter-tabs .ytd-tab.active{border-color:rgba(180,169,255,.42);background:linear-gradient(120deg,rgba(142,125,255,.28),rgba(69,182,214,.12));color:#fff;box-shadow:inset 0 1px rgba(255,255,255,.16),0 8px 24px #090e2470}
.ytd-inputrow{border-color:rgba(211,219,255,.2);border-radius:18px;background:rgba(5,10,25,.4);box-shadow:inset 0 1px rgba(255,255,255,.07),0 14px 40px #02061735;backdrop-filter:blur(18px)}
.ytd-inputrow .ytd-input{color:#fff!important}
.ytd-inputrow .ytd-input::placeholder{color:#8794b8}
.ytd-inputrow .ytd-input:focus{box-shadow:0 0 0 3px rgba(159,145,255,.18)!important}
.ytd-utility{border-color:rgba(205,213,255,.18);background:rgba(255,255,255,.075);color:#dce1ff;backdrop-filter:blur(14px)}
.ytd-utility:hover{border-color:rgba(186,177,255,.48);background:rgba(151,137,255,.16)}
.ytd-btn,.yd-download{border:1px solid rgba(225,220,255,.55);background:linear-gradient(115deg,#a99aff,#7d8eff 55%,#64cce0);color:#10152b;box-shadow:0 10px 28px rgba(111,111,255,.25),inset 0 1px rgba(255,255,255,.55)}
.ytd-btn:hover,.yd-download:hover{filter:brightness(1.09);box-shadow:0 14px 34px rgba(111,111,255,.34)}
.ytd-hint{color:#9eabd0}
.ytd-error{border-color:rgba(255,139,159,.3);background:rgba(194,64,100,.12);color:#ffc1cf}
.ytd-status:not(:empty){border-color:rgba(187,178,255,.18);background:rgba(143,127,255,.09);color:#d9d4ff}
.ytd-status:not(:empty):before{background:#b4a7ff;box-shadow:0 0 12px #a99aff}
.ytd-result{border-color:rgba(211,219,255,.17)}
.ytd-preview-panel,.ytd-format-panel{border-color:rgba(211,219,255,.17);border-radius:20px;background:rgba(5,10,25,.3);backdrop-filter:blur(16px)}
.yd-video-image{border-color:rgba(211,219,255,.2)}
.yd-play{border-color:rgba(255,255,255,.55);background:rgba(18,23,48,.65);backdrop-filter:blur(12px)}
.yd-stat{border-color:rgba(211,219,255,.16);background:rgba(255,255,255,.065);color:#dce2ff}
.ytd-output-tabs button{border-color:rgba(211,219,255,.16);background:rgba(255,255,255,.045);color:#b0bbdf}
.ytd-output-tabs button.active{border-color:rgba(185,174,255,.48);background:linear-gradient(120deg,rgba(143,126,255,.24),rgba(75,194,221,.12));color:#fff;box-shadow:inset 0 1px rgba(255,255,255,.12)}
.ytd-table-wrap{border-color:rgba(211,219,255,.16);background:rgba(5,10,25,.3)}
.ytd-table{color:#eef0ff}
.ytd-table th{background:rgba(125,115,214,.15);color:#c8c4ff}
.ytd-table td{border-color:rgba(211,219,255,.1);color:#e4e9ff}
.ytd-table tbody tr:hover{background:rgba(147,134,255,.09)}
.yd-select-wrap select{border-color:rgba(211,219,255,.2);background:rgba(5,10,25,.62);color:#f5f5ff}
.yd-download-card{border-color:rgba(211,219,255,.17);background:rgba(255,255,255,.065);backdrop-filter:blur(16px)}
.yd-download-info{color:#e6e9ff}
.yd-process{background:rgba(151,137,255,.16);color:#d2caff}
.yd-another{border-color:rgba(211,219,255,.18);background:rgba(255,255,255,.055);color:#e3e5ff}
.yd-another:hover{border-color:rgba(180,170,255,.48)}
.ytd-feature-card,.ytd-quality-card{border-color:rgba(211,219,255,.16);border-radius:21px;background:linear-gradient(145deg,rgba(255,255,255,.09),rgba(255,255,255,.025));box-shadow:0 18px 48px rgba(0,0,0,.18),inset 0 1px rgba(255,255,255,.09);backdrop-filter:blur(20px)}
.ytd-feature-card:after,.ytd-quality-card:after{border-color:rgba(198,191,255,.14);box-shadow:0 0 0 14px rgba(198,191,255,.035),0 0 0 28px rgba(198,191,255,.02)}
.ytd-feature-card:hover,.ytd-quality-card:hover{border-color:rgba(185,174,255,.4);background:linear-gradient(145deg,rgba(147,133,255,.15),rgba(255,255,255,.035));box-shadow:0 24px 55px #02061770}
.ytd-feature-icon,.ytd-quality-icon{border-color:rgba(192,183,255,.25);background:linear-gradient(145deg,rgba(158,144,255,.22),rgba(79,192,218,.08));color:#d7d1ff}
.ytd-feature-card h3,.ytd-quality-card h3{color:#f0f1ff}
.ytd-feature-card p,.ytd-quality-card p,.ytd-info span,.ytd-faq p{color:#aeb9d9}
.ytd-section-title{color:#f4f4ff}
.ytd-section-title span{color:#aeb9d9}
.ytd-steps-grid>*{border-color:rgba(211,219,255,.16);border-radius:17px;background:linear-gradient(145deg,rgba(145,131,255,.1),rgba(255,255,255,.025))}
.ytd-info article{border-color:rgba(211,219,255,.15);background:linear-gradient(145deg,rgba(255,255,255,.085),rgba(255,255,255,.025));backdrop-filter:blur(16px)}
.ytd-info strong{color:#e9e9ff}
.ytd-info strong:before{background:#a99aff}
.ytd-faq details{border-color:rgba(211,219,255,.15);background:rgba(255,255,255,.045);backdrop-filter:blur(16px)}
.ytd-faq summary{color:#eceeff}
.ytd-faq details[open]{border-color:rgba(185,174,255,.42)}
.ytd-faq summary:after{color:#bdb3ff}
.ytd-cta{border-color:rgba(196,188,255,.24);background:radial-gradient(ellipse at 90% 0,rgba(143,126,255,.2),transparent 52%),linear-gradient(135deg,rgba(255,255,255,.09),rgba(255,255,255,.025));backdrop-filter:blur(20px)}
.ytd-footer{border-color:rgba(211,219,255,.14);color:#8794b8}
.ytd-note{color:#8794b8}
.ytd-download-overlay{background:rgba(4,7,18,.72);backdrop-filter:blur(18px)}
.ytd-download-dialog{border-color:rgba(211,219,255,.23)!important;background:linear-gradient(145deg,rgba(35,42,76,.96),rgba(13,19,40,.98))!important;box-shadow:0 35px 100px #000b}
.ytd-download-dialog-head{border-color:rgba(211,219,255,.15)}
.ytd-download-dialog-title{color:#f4f3ff}
.ytd-download-dialog-close{color:#d7d4ff}
.ytd-download-dialog-note{color:#aeb9d9}
@supports not ((backdrop-filter:blur(2px))){.ytd-panel,.ytd-feature-card,.ytd-quality-card,.ytd-faq details{background:#171d35!important}}
@media(max-width:620px){
 .ytd-page{background-attachment:scroll}
 .ytd-panel{border-radius:22px!important}
 .ytd-inputrow{background:rgba(5,10,25,.55)}
 .ytd-feature-card,.ytd-quality-card{background:linear-gradient(145deg,rgba(255,255,255,.1),rgba(255,255,255,.035))}
}


/* GLASSMORPHISM — full-page design system refinement */
.ytd-page{min-height:100vh;padding:18px 22px 100px;color:#f5f6ff;background-color:#080d1b;background-image:radial-gradient(ellipse at 12% 0%,rgba(108,91,255,.25),transparent 38rem),radial-gradient(ellipse at 90% 15%,rgba(47,197,224,.17),transparent 34rem),radial-gradient(ellipse at 50% 70%,rgba(111,83,205,.10),transparent 42rem),linear-gradient(145deg,#080d1b,#10172d 52%,#090f20);background-attachment:fixed}
.ytd-wrap{width:min(100%,1120px)}
.ytd-sitebar{min-height:78px;margin-bottom:clamp(42px,6vw,76px);padding:12px 0 17px;border-bottom:1px solid rgba(208,216,255,.14)}
.ytd-brand{font-size:12px;letter-spacing:.2em}
.ytd-brand-mark{width:44px;height:44px;border-radius:15px}
.ytd-site-links a{font-size:10px;letter-spacing:.08em}
.ytd-back{transition:background .2s,border-color .2s}
.ytd-back:hover{border-color:rgba(177,168,255,.5);background:rgba(151,139,255,.12)}
.ytd-hero{max-width:940px;margin-bottom:clamp(30px,4vw,48px)}
.ytd-hero .ytd-pill{font-size:9px}
.ytd-title{font-size:clamp(48px,8vw,86px);line-height:.99;letter-spacing:-.078em}
.ytd-sub{font-size:15px;line-height:1.85}
.ytd-panel,.ytd-page .yd-howto{border:1px solid rgba(207,216,255,.19)!important;border-radius:28px!important;background:linear-gradient(135deg,rgba(255,255,255,.105),rgba(255,255,255,.035))!important;box-shadow:0 30px 90px rgba(0,0,0,.3),inset 0 1px rgba(255,255,255,.16);backdrop-filter:blur(28px) saturate(145%);-webkit-backdrop-filter:blur(28px) saturate(145%)}
.ytd-panel{padding:clamp(22px,4vw,42px)}
.ytd-section-kicker{font-size:9px;letter-spacing:.2em}
.ytd-panel h2{font-size:clamp(25px,3.8vw,34px)!important;letter-spacing:-.045em}
.ytd-converter-tabs{margin-bottom:20px}
.ytd-inputrow{grid-template-columns:minmax(0,1fr) auto auto auto;gap:8px;padding:8px;border-radius:17px}
.ytd-inputrow .ytd-input{height:56px;padding:0 14px;font-size:14px}
.ytd-utility,.ytd-btn,.ytd-row-download,.ytd-download,.yd-download,.yd-another{transition:transform .2s ease,filter .2s ease,border-color .2s ease,background .2s ease}
.ytd-utility{min-height:48px}
.ytd-btn{min-height:48px}
.ytd-btn:hover,.ytd-row-download:hover,.ytd-download:hover,.yd-download:hover{transform:translateY(-2px)}
.ytd-hint{font-size:11px;line-height:1.75}
.ytd-error{border-radius:14px;backdrop-filter:blur(12px)}
.ytd-status:not(:empty){padding:12px 14px;border:1px solid rgba(187,178,255,.18);border-radius:13px}
.ytd-result{margin-top:30px;padding-top:28px}
.ytd-result-grid{gap:16px}
.ytd-preview-panel,.ytd-format-panel{padding:18px;border:1px solid rgba(211,219,255,.17);border-radius:20px;background:rgba(5,10,25,.32);backdrop-filter:blur(18px)}
.ytd-videohead{gap:17px}
.ytd-thumb{border-radius:14px}
.ytd-videohead h3{font-size:15px;line-height:1.5}
.ytd-videohead p{color:#aeb9d9}
.ytd-output-tabs{gap:9px;margin:22px 0 14px}
.ytd-output-tabs button{min-height:47px;border-radius:13px}
.ytd-table-wrap{border-radius:15px}
.ytd-table th{padding:14px 15px}
.ytd-table td{padding:14px 15px}
.ytd-row-download{min-height:39px;padding:0 14px;border:1px solid rgba(193,185,255,.28);border-radius:10px;background:linear-gradient(110deg,rgba(158,145,255,.2),rgba(88,194,220,.13));color:#f3f4ff;font-size:11px;font-weight:800;cursor:pointer}
.ytd-row-download:hover{border-color:rgba(192,184,255,.65);background:rgba(155,143,255,.26)}
.ytd-feature-section,.ytd-quality-section,.ytd-steps-section{margin-top:clamp(60px,8vw,92px)}
.ytd-section-title{font-size:clamp(34px,5.4vw,56px);letter-spacing:-.065em}
.ytd-section-title span{font-size:.46em;line-height:1.55}
.ytd-feature-grid,.ytd-quality-grid{gap:14px}
.ytd-feature-card,.ytd-quality-card{min-height:205px;padding:23px;border:1px solid rgba(211,219,255,.16);border-radius:21px;background:linear-gradient(145deg,rgba(255,255,255,.09),rgba(255,255,255,.025));box-shadow:0 18px 48px rgba(0,0,0,.18),inset 0 1px rgba(255,255,255,.09);backdrop-filter:blur(20px)}
.ytd-feature-card h3,.ytd-quality-card h3{font-size:15px;letter-spacing:-.02em}
.ytd-feature-card p,.ytd-quality-card p{font-size:12px;line-height:1.8}
.ytd-feature-icon,.ytd-quality-icon{width:44px;height:44px;border-radius:14px}
.ytd-steps-grid{gap:13px}
.ytd-steps-grid>*{min-height:155px;padding:20px;border:1px solid rgba(211,219,255,.16);border-radius:18px;background:linear-gradient(145deg,rgba(145,131,255,.1),rgba(255,255,255,.025));backdrop-filter:blur(18px)}
.ytd-info{gap:13px;margin-top:22px}
.ytd-info article{min-height:120px;padding:19px;border-radius:18px}
.ytd-info strong{font-size:12px}
.ytd-info span{font-size:11px;line-height:1.8}
.ytd-faq{gap:11px}
.ytd-faq details{padding:18px 19px;border-radius:16px}
.ytd-faq summary{font-size:13px;line-height:1.6}
.ytd-faq p{font-size:12px;line-height:1.85}
.ytd-cta{padding:clamp(22px,4vw,38px);border:1px solid rgba(196,188,255,.24);border-radius:24px}
.ytd-footer{margin-top:60px;padding-top:24px;border-top:1px solid rgba(211,219,255,.14)}
.ytd-note{font-size:10px;line-height:1.8}
#ytd-file{width:100%;min-height:54px;padding:10px 12px;border:1px solid rgba(211,219,255,.2)!important;border-radius:13px;background:rgba(5,10,25,.42)!important;color:#e8ebff!important}
#ytd-file::file-selector-button{margin-right:12px;padding:10px 14px;border:1px solid rgba(193,185,255,.25);border-radius:10px;background:rgba(151,137,255,.18);color:#e6e3ff;font-weight:750}
#ytd-file-result{border:1px solid rgba(211,219,255,.18)!important;border-radius:20px!important;background:linear-gradient(135deg,rgba(255,255,255,.09),rgba(255,255,255,.025))!important;backdrop-filter:blur(20px)}
#ytd-file-quality,#ytd-file-format,.yd-select-wrap select{border:1px solid rgba(211,219,255,.2)!important;border-radius:13px!important;background:rgba(5,10,25,.62)!important;color:#f5f5ff!important}
#ytd-file-status,#ytd-file-error{line-height:1.7}
.yd-video-image{border-radius:20px;box-shadow:0 20px 55px rgba(0,0,0,.3)}
.yd-title{letter-spacing:-.045em}
.yd-stats{gap:9px}
.yd-stat{padding:9px 13px;border-radius:999px}
.yd-select-wrap select{height:58px;font-size:16px}
.yd-download-card{padding:18px;border:1px solid rgba(211,219,255,.17);border-radius:17px;background:rgba(255,255,255,.065);backdrop-filter:blur(16px)}
.yd-download{min-height:48px;border-radius:12px}
.yd-another{min-height:52px;border-radius:14px}
.ytd-download-overlay{z-index:1000}
.ytd-download-dialog{border:1px solid rgba(211,219,255,.23)!important;border-radius:24px!important;backdrop-filter:blur(28px)}
.ytd-download-dialog-close{border-radius:10px}
.ytd-page :focus-visible{outline:2px solid rgba(143,224,242,.85);outline-offset:3px}
.ytd-page ::selection{background:rgba(151,137,255,.4);color:#fff}
@media(max-width:900px){.ytd-feature-grid,.ytd-quality-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.ytd-sitebar{margin-bottom:48px}}
@media(max-width:620px){
 .ytd-page{padding:12px 13px 70px;background-attachment:scroll}
 .ytd-sitebar{display:grid;grid-template-columns:1fr auto;gap:12px;margin-bottom:40px;padding-bottom:14px}
 .ytd-site-links{grid-column:1/-1;grid-row:2;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));width:100%;gap:3px;padding:4px}
 .ytd-site-links a{padding:10px 5px;text-align:center;font-size:9px;letter-spacing:0}
 .ytd-back{justify-self:end;padding:9px 10px;font-size:8px}
 .ytd-title{font-size:clamp(43px,12vw,62px)}
 .ytd-sub{font-size:13px}
 .ytd-panel{padding:18px 14px;border-radius:21px!important}
 .ytd-inputrow{grid-template-columns:1fr 1fr;gap:7px;padding:8px}
 .ytd-inputrow .ytd-input{grid-column:1/-1;width:100%;height:53px}
 .ytd-inputrow .ytd-utility{min-width:0;padding:0 10px}
 .ytd-inputrow .ytd-btn{grid-column:1/-1;width:100%;min-height:51px}
 .ytd-result-grid{grid-template-columns:1fr}
 .ytd-preview-panel,.ytd-format-panel{padding:13px}
 .ytd-videohead{align-items:flex-start}
 .ytd-thumb{width:112px}
 .ytd-feature-grid,.ytd-quality-grid,.ytd-steps-grid{grid-template-columns:1fr}
 .ytd-feature-card,.ytd-quality-card{min-height:0;padding:19px}
 .ytd-feature-icon,.ytd-quality-icon{margin-bottom:17px}
 .ytd-info{grid-template-columns:1fr}
 .ytd-info article{min-height:0}
 .ytd-faq details{padding:15px}
 .ytd-feature-section,.ytd-quality-section,.ytd-steps-section{margin-top:58px}
 .ytd-section-title{font-size:37px}
 .ytd-output-tabs button{font-size:10px}
 .ytd-table th,.ytd-table td{padding:11px 8px}
 .yd-download-card{align-items:flex-start;flex-direction:column}
 .yd-download{width:100%}
}
@media(prefers-reduced-motion:reduce){.ytd-page *{scroll-behavior:auto!important;transition:none!important;animation:none!important}}


/* GLASSMORPHISM — align every real page component */
/* Result state uses the real .yd-card markup, not placeholder panel classes. */
.ytd-result{border-top-color:rgba(207,216,255,.16)}
.yd-card{padding:clamp(16px,3vw,28px);border:1px solid rgba(207,216,255,.18);border-radius:24px;background:linear-gradient(145deg,rgba(255,255,255,.085),rgba(255,255,255,.025));box-shadow:0 24px 70px rgba(0,0,0,.24),inset 0 1px rgba(255,255,255,.12);backdrop-filter:blur(24px) saturate(140%);-webkit-backdrop-filter:blur(24px) saturate(140%)}
.yd-review{color:#b9c5e8}
.yd-video-image{border-color:rgba(207,216,255,.2);background:rgba(4,8,20,.55)}
.yd-play{border-color:rgba(225,229,255,.4);background:rgba(12,18,38,.78);box-shadow:0 10px 32px rgba(0,0,0,.35)}
.yd-title{color:#f5f6ff!important}
.yd-stat{border-color:rgba(207,216,255,.17);background:rgba(255,255,255,.055);color:#d8def6}
.ytd-output-tabs button{border-color:rgba(207,216,255,.17);background:rgba(4,9,24,.4);color:#aeb9d9}
.ytd-output-tabs button.active{border-color:rgba(164,151,255,.58);background:linear-gradient(110deg,rgba(142,126,255,.25),rgba(57,193,221,.12));color:#f0efff;box-shadow:inset 0 1px rgba(255,255,255,.1)}
.ytd-table-wrap{border-color:rgba(207,216,255,.17);background:rgba(5,10,25,.42)}
.ytd-table{color:#edf0ff}
.ytd-table th{background:rgba(145,133,255,.12);color:#c4c9eb}
.ytd-table td{border-top-color:rgba(207,216,255,.12);color:#e2e7fb}
.ytd-table tbody tr:hover{background:rgba(137,126,255,.08)}
.ytd-row-download{min-height:39px;padding:0 14px;border:1px solid rgba(164,151,255,.35);border-radius:10px;background:linear-gradient(110deg,rgba(142,126,255,.24),rgba(57,193,221,.14));color:#f2f2ff;font-size:11px;font-weight:800;cursor:pointer}
.ytd-row-download:hover{border-color:rgba(174,167,255,.7);background:rgba(145,132,255,.3)}
.yd-another{border-color:rgba(207,216,255,.18);background:rgba(255,255,255,.045);color:#d9def5}
.yd-another:hover{border-color:rgba(164,151,255,.55);background:rgba(145,132,255,.1)}
.yd-download-card{border-color:rgba(207,216,255,.18);background:rgba(255,255,255,.06)}
.yd-download{border:1px solid rgba(164,151,255,.42);background:linear-gradient(115deg,#a295ff,#5bc6d8);color:#10152b;box-shadow:0 10px 26px rgba(89,109,225,.2)}
.yd-process{background:rgba(145,132,255,.16);color:#dcd8ff}
.yd-select-wrap select{border-color:rgba(207,216,255,.2);background:rgba(5,10,25,.7);color:#f2f4ff}
.ytd-feature-section,.ytd-quality-section,.ytd-steps-section{position:relative}
.ytd-section-kicker{color:#a9a0ff}
.ytd-section-kicker:after{background:linear-gradient(90deg,rgba(145,132,255,.8),transparent)}
.ytd-section-title{color:#f3f5ff}
.ytd-section-title span{display:block;color:#9eabc9;font-size:clamp(13px,1.8vw,17px);font-weight:500;letter-spacing:0;line-height:1.8}
.ytd-feature-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
.ytd-feature-card,.ytd-quality-card{position:relative;overflow:hidden;min-height:190px;padding:23px;border:1px solid rgba(207,216,255,.16);border-radius:21px;background:linear-gradient(145deg,rgba(255,255,255,.085),rgba(255,255,255,.025));box-shadow:0 18px 48px rgba(0,0,0,.18),inset 0 1px rgba(255,255,255,.1);backdrop-filter:blur(20px) saturate(135%);-webkit-backdrop-filter:blur(20px) saturate(135%)}
.ytd-feature-card:before,.ytd-quality-card:before{content:"";position:absolute;inset:0 15% auto;height:1px;background:linear-gradient(90deg,transparent,rgba(180,173,255,.6),transparent)}
.ytd-feature-icon,.ytd-quality-icon{display:grid;width:44px;height:44px;place-items:center;margin-bottom:20px;border:1px solid rgba(164,151,255,.24);border-radius:14px;background:linear-gradient(145deg,rgba(145,132,255,.2),rgba(57,193,221,.09));color:#d5d1ff;font-size:19px}
.ytd-feature-card h3{margin:0 0 9px;color:#eff1ff;font-size:15px;letter-spacing:-.02em}
.ytd-feature-card p,.ytd-quality-card p{margin:0;color:#aab5d3;font-size:12px;line-height:1.8}
.ytd-quality-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}
.ytd-quality-card{min-height:145px;padding:19px}
.ytd-quality-icon{width:38px;height:38px;margin-bottom:14px;font-size:16px}
.ytd-quality-card strong{display:block;margin-bottom:7px;color:#f1f2ff;font-size:17px}
.ytd-steps-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:13px}
.ytd-steps-grid article{min-height:165px;padding:21px;border:1px solid rgba(207,216,255,.16);border-radius:19px;background:linear-gradient(145deg,rgba(145,132,255,.11),rgba(255,255,255,.025));backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px)}
.ytd-steps-grid article>b{display:grid;width:35px;height:35px;place-items:center;margin-bottom:18px;border:1px solid rgba(164,151,255,.3);border-radius:11px;background:rgba(145,132,255,.15);color:#d8d3ff;font-size:11px}
.ytd-steps-grid h3{margin:0 0 8px;color:#f0f2ff;font-size:14px}
.ytd-steps-grid p{margin:0;color:#aab5d3;font-size:12px;line-height:1.8}
.ytd-cta{display:flex;align-items:center;justify-content:space-between;gap:14px;margin-top:16px;padding:19px 22px;border:1px solid rgba(164,151,255,.27);border-radius:17px;background:linear-gradient(105deg,rgba(145,132,255,.17),rgba(57,193,221,.08));color:#e9eaff;text-decoration:none;font-size:13px;font-weight:800}
.ytd-cta span{color:#a9a0ff;font-size:19px}
.ytd-info article{border:1px solid rgba(207,216,255,.15);background:linear-gradient(145deg,rgba(255,255,255,.075),rgba(255,255,255,.02));backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px)}
.ytd-info strong{color:#e9ecff}
.ytd-info strong:before{background:#9e91ff}
.ytd-info span,.ytd-faq p{color:#aab5d3}
.ytd-faq details{border-color:rgba(207,216,255,.15);background:rgba(255,255,255,.04);backdrop-filter:blur(16px)}
.ytd-faq summary{color:#edf0ff}
.ytd-panel #ytd-file{border-color:rgba(207,216,255,.2)!important;background:rgba(5,10,25,.42)!important;color:#e8ebff!important}
.ytd-panel #ytd-file::file-selector-button{border:1px solid rgba(164,151,255,.25);background:rgba(145,132,255,.18);color:#e6e3ff}
.ytd-panel #ytd-file-result{border-color:rgba(207,216,255,.18)!important;background:linear-gradient(135deg,rgba(255,255,255,.09),rgba(255,255,255,.025))!important;backdrop-filter:blur(20px)}
.ytd-panel #ytd-file-quality,.ytd-panel #ytd-file-format{border-color:rgba(207,216,255,.2)!important;background:rgba(5,10,25,.62)!important;color:#f5f5ff!important}
.ytd-error{border-color:rgba(255,133,145,.28);background:rgba(133,43,66,.15);color:#ffc2cb}
.ytd-status:not(:empty){border-color:rgba(164,151,255,.18);background:rgba(145,132,255,.06);color:#d8dcf5}
.ytd-note{color:#8794b6}
@media(max-width:900px){.ytd-feature-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.ytd-quality-grid{grid-template-columns:repeat(4,minmax(0,1fr))}}
@media(max-width:620px){
 .ytd-page{padding:12px 13px 70px}
 .ytd-sitebar{margin-bottom:38px}
 .ytd-hero{margin-bottom:28px}
 .ytd-title{font-size:clamp(43px,12vw,62px)}
 .ytd-panel{padding:18px 14px;border-radius:21px!important}
 .ytd-inputrow{grid-template-columns:1fr 1fr;gap:7px;padding:8px}
 .ytd-inputrow .ytd-input{grid-column:1/-1;width:100%;height:53px}
 .ytd-inputrow .ytd-utility{min-width:0;padding:0 10px}
 .ytd-inputrow .ytd-btn{grid-column:1/-1;width:100%;min-height:51px}
 .yd-card{padding:14px;border-radius:19px}
 .yd-video-image{border-radius:15px}
 .yd-review{font-size:8px;letter-spacing:.08em}
 .ytd-feature-grid,.ytd-quality-grid,.ytd-steps-grid{grid-template-columns:1fr}
 .ytd-feature-card,.ytd-quality-card{min-height:0;padding:19px}
 .ytd-feature-icon,.ytd-quality-icon{margin-bottom:14px}
 .ytd-quality-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
 .ytd-quality-card{min-height:125px}
 .ytd-steps-grid article{min-height:0}
 .ytd-section-title{font-size:37px}
 .ytd-output-tabs button{font-size:10px}
 .ytd-table th,.ytd-table td{padding:11px 8px}
 .ytd-info{grid-template-columns:1fr}
 .ytd-info article{min-height:0}
 .yd-download-card{align-items:flex-start;flex-direction:column}
 .yd-download{width:100%}
}


/* FINAL OVERRIDE — actual screenshot-led glass interface */
.ytd-page{
 --glass-border:rgba(205,211,255,.22);
 --glass-fill:rgba(255,255,255,.075);
 position:relative!important;isolation:isolate!important;overflow:hidden!important;
 padding:clamp(22px,4vw,48px) 20px 96px!important;
 background:
 radial-gradient(ellipse at 50% 4%,rgba(119,103,255,.30),transparent 34rem),
 radial-gradient(ellipse at 8% 42%,rgba(48,167,210,.16),transparent 30rem),
 radial-gradient(ellipse at 95% 66%,rgba(128,87,224,.13),transparent 28rem),
 linear-gradient(145deg,#090d1d 0%,#10152c 48%,#090e20 100%)!important;
 color:#f4f5ff!important
}
.ytd-page:before,.ytd-page:after{content:"";position:absolute;z-index:-1;pointer-events:none;border-radius:50%;filter:blur(2px)}
.ytd-page:before{width:360px;height:360px;top:230px;left:-230px;background:rgba(86,105,255,.10);box-shadow:0 0 100px 55px rgba(86,105,255,.08)}
.ytd-page:after{width:420px;height:420px;right:-270px;top:760px;background:rgba(44,191,218,.08);box-shadow:0 0 120px 55px rgba(44,191,218,.07)}
.ytd-page .ytd-wrap{width:min(100%,1040px)!important;position:relative;z-index:1}
.ytd-page .ytd-sitebar{margin-bottom:clamp(42px,6vw,76px)!important;border-bottom-color:rgba(211,219,255,.15)!important}
.ytd-page .ytd-brand{color:#f4f5ff!important}
.ytd-page .ytd-brand-mark{border-color:rgba(178,171,255,.45)!important;background:linear-gradient(145deg,rgba(148,130,255,.3),rgba(50,189,218,.12))!important;color:#e4e0ff!important;box-shadow:0 8px 32px rgba(89,91,225,.2)!important}
.ytd-page .ytd-site-links{border-color:var(--glass-border)!important;background:rgba(255,255,255,.045)!important;backdrop-filter:blur(18px)!important}
.ytd-page .ytd-site-links a{color:#b8c0df!important}
.ytd-page .ytd-site-links a.active,.ytd-page .ytd-site-links a:hover{background:rgba(154,142,255,.18)!important;color:#fff!important}
.ytd-page .ytd-back{border-color:var(--glass-border)!important;color:#d9dcff!important;background:rgba(255,255,255,.045)!important}
.ytd-page .ytd-hero{max-width:820px!important;margin:0 auto 36px!important;text-align:center!important}
.ytd-page .ytd-pill{border:1px solid rgba(171,162,255,.38)!important;background:rgba(138,124,255,.13)!important;color:#dcd8ff!important;box-shadow:0 8px 35px rgba(100,91,230,.16),inset 0 1px rgba(255,255,255,.13)!important}
.ytd-page .ytd-title{max-width:900px!important;margin:23px auto 16px!important;color:#fff!important;font-size:clamp(46px,8vw,82px)!important;font-weight:850!important;letter-spacing:-.075em!important;line-height:.98!important;text-align:center!important}
.ytd-page .ytd-title span{background:linear-gradient(100deg,#c7c0ff 0%,#8cddf4 52%,#c2b7ff 100%)!important;background-clip:text!important;-webkit-background-clip:text!important;-webkit-text-fill-color:transparent!important}
.ytd-page .ytd-sub{max-width:650px!important;margin:0 auto!important;color:#b8c2e1!important;font-size:14px!important;line-height:1.85!important;text-align:center!important}
.ytd-page .ytd-panel,.ytd-page .yd-howto{
 border:1px solid var(--glass-border)!important;border-radius:27px!important;
 background:linear-gradient(135deg,rgba(255,255,255,.115),rgba(255,255,255,.035))!important;
 box-shadow:0 28px 90px rgba(0,0,0,.32),inset 0 1px rgba(255,255,255,.18)!important;
 backdrop-filter:blur(28px) saturate(155%)!important;-webkit-backdrop-filter:blur(28px) saturate(155%)!important;
 color:#f4f5ff!important
}
.ytd-page .ytd-panel:before{background:linear-gradient(90deg,transparent,rgba(205,207,255,.8),transparent)!important}
.ytd-page .ytd-section-kicker{color:#b9b0ff!important}
.ytd-page .ytd-section-kicker:after{background:linear-gradient(90deg,#9c91ff,transparent)!important}
.ytd-page .ytd-panel h2,.ytd-page .ytd-panel h3{color:#f6f7ff!important}
.ytd-page .ytd-converter-tabs{border-color:rgba(204,211,255,.17)!important;background:rgba(5,9,24,.42)!important}
.ytd-page .ytd-converter-tabs .ytd-tab{border-color:transparent!important;background:transparent!important;color:#b8c2e1!important}
.ytd-page .ytd-converter-tabs .ytd-tab.active{border-color:rgba(170,159,255,.48)!important;background:linear-gradient(110deg,rgba(143,126,255,.28),rgba(54,190,220,.13))!important;color:#fff!important}
.ytd-page .ytd-inputrow{border-color:rgba(202,211,255,.2)!important;background:rgba(4,8,22,.55)!important;box-shadow:inset 0 2px 12px rgba(0,0,0,.25)!important}
.ytd-page .ytd-input{border-color:rgba(205,213,255,.18)!important;background:rgba(5,10,26,.55)!important;color:#f5f6ff!important}
.ytd-page .ytd-input::placeholder{color:#8490b4!important}
.ytd-page .ytd-utility{border-color:rgba(205,213,255,.19)!important;background:rgba(255,255,255,.07)!important;color:#e1e5ff!important}
.ytd-page .ytd-btn,.ytd-page .yd-download{border:1px solid rgba(220,219,255,.48)!important;background:linear-gradient(110deg,#a69aff,#67d3e6)!important;color:#10152b!important;box-shadow:0 10px 28px rgba(91,113,225,.25),inset 0 1px rgba(255,255,255,.38)!important}
.ytd-page .ytd-hint{color:#9eabd0!important}
.ytd-page .ytd-error{border-color:rgba(255,135,157,.35)!important;background:rgba(138,45,73,.18)!important;color:#ffc6d1!important}
.ytd-page .ytd-status:not(:empty){padding:12px 14px!important;border:1px solid rgba(171,162,255,.2)!important;border-radius:12px!important;background:rgba(138,124,255,.07)!important;color:#dce1ff!important}
.ytd-page .yd-card{border:1px solid var(--glass-border)!important;border-radius:22px!important;background:linear-gradient(145deg,rgba(255,255,255,.09),rgba(255,255,255,.025))!important;box-shadow:0 22px 65px rgba(0,0,0,.25),inset 0 1px rgba(255,255,255,.12)!important;backdrop-filter:blur(24px)!important}
.ytd-page .yd-review{color:#b9c3e3!important}
.ytd-page .yd-video-image{border-color:rgba(205,213,255,.2)!important;background:rgba(5,9,25,.5)!important}
.ytd-page .yd-title{color:#f7f8ff!important}
.ytd-page .yd-stat{border-color:rgba(205,213,255,.17)!important;background:rgba(255,255,255,.06)!important;color:#dce2ff!important}
.ytd-page .ytd-output-tabs button{border-color:rgba(205,213,255,.18)!important;background:rgba(5,10,26,.42)!important;color:#b9c3e3!important}
.ytd-page .ytd-output-tabs button.active{border-color:rgba(170,159,255,.55)!important;background:linear-gradient(110deg,rgba(143,126,255,.27),rgba(54,190,220,.13))!important;color:#fff!important}
.ytd-page .ytd-table-wrap{border-color:rgba(205,213,255,.17)!important;background:rgba(5,10,26,.42)!important}
.ytd-page .ytd-table th{background:rgba(143,126,255,.14)!important;color:#d4d7f6!important}
.ytd-page .ytd-table td{border-top-color:rgba(205,213,255,.12)!important;color:#e8ebff!important}
.ytd-page .ytd-row-download{border:1px solid rgba(170,159,255,.4)!important;border-radius:10px!important;background:linear-gradient(110deg,rgba(143,126,255,.28),rgba(54,190,220,.18))!important;color:#fff!important}
.ytd-page .yd-another,.ytd-page .yd-download-card{border-color:rgba(205,213,255,.18)!important;background:rgba(255,255,255,.055)!important;color:#e3e7ff!important}
.ytd-page .ytd-feature-card,.ytd-page .ytd-quality-card,.ytd-page .ytd-steps-grid article,.ytd-page .ytd-info article{
 border:1px solid rgba(205,213,255,.17)!important;border-radius:20px!important;
 background:linear-gradient(145deg,rgba(255,255,255,.09),rgba(255,255,255,.028))!important;
 box-shadow:0 18px 48px rgba(0,0,0,.18),inset 0 1px rgba(255,255,255,.12)!important;
 backdrop-filter:blur(20px) saturate(145%)!important;-webkit-backdrop-filter:blur(20px) saturate(145%)!important
}
.ytd-page .ytd-feature-card h3,.ytd-page .ytd-quality-card strong,.ytd-page .ytd-steps-grid h3,.ytd-page .ytd-info strong{color:#f2f4ff!important}
.ytd-page .ytd-feature-card p,.ytd-page .ytd-quality-card p,.ytd-page .ytd-steps-grid p,.ytd-page .ytd-info span,.ytd-page .ytd-faq p{color:#aeb9d9!important}
.ytd-page .ytd-feature-icon,.ytd-page .ytd-quality-icon,.ytd-page .ytd-steps-grid article>b{border-color:rgba(170,159,255,.3)!important;background:linear-gradient(145deg,rgba(143,126,255,.22),rgba(54,190,220,.1))!important;color:#e0ddff!important}
.ytd-page .ytd-section-title{color:#f4f5ff!important}
.ytd-page .ytd-section-title span{color:#aeb9d9!important}
.ytd-page .ytd-faq details{border-color:rgba(205,213,255,.16)!important;background:rgba(255,255,255,.045)!important;backdrop-filter:blur(16px)!important}
.ytd-page .ytd-faq summary{color:#edf0ff!important}
.ytd-page #ytd-file,.ytd-page #ytd-file-quality,.ytd-page #ytd-file-format{border-color:rgba(205,213,255,.2)!important;background:rgba(5,10,26,.55)!important;color:#f5f6ff!important}
.ytd-page #ytd-file-result{border-color:rgba(205,213,255,.18)!important;background:rgba(255,255,255,.055)!important}
.ytd-page .ytd-note{color:#8794b6!important}
@media(max-width:620px){
 .ytd-page{padding:14px 13px 64px!important}
 .ytd-page .ytd-hero{text-align:center!important;margin-bottom:25px!important}
 .ytd-page .ytd-title{font-size:clamp(42px,12vw,60px)!important}
 .ytd-page .ytd-panel{border-radius:21px!important;padding:18px 14px!important}
 .ytd-page .ytd-sitebar{margin-bottom:36px!important}
 .ytd-page .ytd-feature-grid,.ytd-page .ytd-steps-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}
 .ytd-page .ytd-quality-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}
 .ytd-page .ytd-steps-grid article{min-height:0!important;padding:16px!important}
 .ytd-page .ytd-feature-card,.ytd-page .ytd-quality-card{min-height:0!important;padding:17px!important}
}
@media(max-width:390px){.ytd-page .ytd-feature-grid,.ytd-page .ytd-steps-grid{grid-template-columns:1fr!important}}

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

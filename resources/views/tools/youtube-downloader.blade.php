@extends('layouts.site-layout')

@php($pageMode = $pageMode ?? 'all')
@section('title', ($pageMode === 'mp3' ? 'YouTube naar MP3' : ($pageMode === 'mp4' ? 'YouTube naar MP4' : 'YouTube Downloader')).' | Mashal Studio')
@section('meta_description', 'Analyseer openbare YouTube-video’s en download beschikbare MP4-resoluties of MP3-audio.')

@push('styles')
<style>
:root{color-scheme:dark}
.ytd-page{--violet:#a99aff;--cyan:#68d4e8;--ink:#090e20;--muted:#aeb9d9;--line:rgba(207,216,255,.19);position:relative;isolation:isolate;min-height:100vh;overflow:hidden;padding:22px 22px 100px;color:#f5f6ff;background:radial-gradient(ellipse at 50% 0%,rgba(119,103,255,.27),transparent 36rem),radial-gradient(ellipse at 7% 36%,rgba(48,167,210,.16),transparent 31rem),radial-gradient(ellipse at 96% 60%,rgba(128,87,224,.13),transparent 30rem),linear-gradient(145deg,#080d1b 0%,#10172f 52%,#090f20 100%)}
.ytd-page:before,.ytd-page:after{content:"";position:absolute;z-index:-1;pointer-events:none;border-radius:50%;filter:blur(2px)}
.ytd-page:before{width:370px;height:370px;top:230px;left:-250px;background:rgba(86,105,255,.12);box-shadow:0 0 120px 55px rgba(86,105,255,.09)}
.ytd-page:after{width:430px;height:430px;right:-290px;top:780px;background:rgba(44,191,218,.09);box-shadow:0 0 130px 55px rgba(44,191,218,.08)}
.ytd-wrap{position:relative;z-index:1;width:min(100%,1080px);margin:0 auto}
.ytd-sitebar{display:flex;align-items:center;justify-content:space-between;gap:22px;min-height:76px;margin:0 auto clamp(42px,6vw,72px);padding:12px 0 17px;border-bottom:1px solid rgba(211,219,255,.14)}
.ytd-brand{display:flex;align-items:center;gap:12px;color:#f5f4ff!important;text-decoration:none;font-size:12px;font-weight:900;letter-spacing:.2em}
.ytd-brand-mark{display:grid;width:44px;height:44px;place-items:center;border:1px solid rgba(178,171,255,.4);border-radius:15px;background:linear-gradient(145deg,rgba(148,130,255,.3),rgba(50,189,218,.12));box-shadow:0 8px 32px rgba(89,91,225,.2),inset 0 1px rgba(255,255,255,.2);color:#e4e0ff;font-size:13px}
.ytd-brand small{display:block;margin-top:5px;color:#8f9abc;font-size:8px;letter-spacing:.24em}
.ytd-site-links{display:flex;align-items:center;gap:5px;padding:5px;border:1px solid var(--line);border-radius:999px;background:rgba(255,255,255,.045);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);box-shadow:inset 0 1px rgba(255,255,255,.08)}
.ytd-site-links a{padding:10px 15px;border-radius:999px;color:#b8c0df!important;text-decoration:none;font-size:10px;font-weight:800;letter-spacing:.05em;transition:.2s}
.ytd-site-links a:hover,.ytd-site-links a.active{background:rgba(154,142,255,.19);color:#fff!important}
.ytd-back{padding:11px 15px;border:1px solid var(--line);border-radius:999px;background:rgba(255,255,255,.045);color:#d9dcff!important;text-decoration:none;font-size:9px;font-weight:850;letter-spacing:.1em;backdrop-filter:blur(16px)}
.ytd-hero{max-width:900px;margin:0 auto 38px;text-align:center}
.ytd-pill{display:inline-flex;align-items:center;gap:9px;padding:9px 14px;border:1px solid rgba(171,162,255,.35);border-radius:999px;background:rgba(138,124,255,.12);color:#dcd8ff;font-size:9px;font-weight:850;letter-spacing:.18em;text-transform:uppercase;box-shadow:0 8px 35px rgba(100,91,230,.14),inset 0 1px rgba(255,255,255,.12)}
.ytd-pill:before{content:"";width:6px;height:6px;border-radius:50%;background:#a99aff;box-shadow:0 0 14px #9d8aff}
.ytd-title{max-width:900px;margin:23px auto 16px;color:#fff!important;font-size:clamp(48px,8vw,84px);font-weight:850;letter-spacing:-.078em;line-height:.98;text-align:center;text-shadow:0 8px 50px rgba(119,103,255,.18)}
.ytd-title span{background:linear-gradient(100deg,#c7c0ff 0%,#8cddf4 52%,#c2b7ff 100%);background-clip:text;-webkit-background-clip:text;-webkit-text-fill-color:transparent}
.ytd-sub{max-width:650px;margin:0 auto;color:#b8c2e1;font-size:14px;line-height:1.85;text-align:center}
.ytd-panel,.ytd-page .yd-howto{position:relative;overflow:hidden;max-width:none;margin:0 auto;padding:clamp(22px,4vw,42px);border:1px solid rgba(207,216,255,.2)!important;border-radius:28px!important;background:linear-gradient(135deg,rgba(255,255,255,.115),rgba(255,255,255,.035))!important;box-shadow:0 30px 90px rgba(0,0,0,.32),inset 0 1px rgba(255,255,255,.17)!important;backdrop-filter:blur(28px) saturate(155%);-webkit-backdrop-filter:blur(28px) saturate(155%);color:#f4f5ff}
.ytd-panel:before{content:"";position:absolute;top:0;left:8%;right:8%;height:1px;background:linear-gradient(90deg,transparent,rgba(205,207,255,.8),transparent)}
.ytd-section-kicker{display:flex;align-items:center;gap:12px;margin-bottom:16px;color:#b9b0ff;font-size:9px;font-weight:900;letter-spacing:.2em}
.ytd-section-kicker:after{content:"";width:48px;height:1px;background:linear-gradient(90deg,#9c91ff,transparent)}
.ytd-panel h2,.ytd-panel h3,.ytd-video-meta h3,.yd-title,.yd-howto h2{color:#f6f7ff!important}
.ytd-panel>h2{margin:0 0 18px!important;font-size:clamp(25px,3.8vw,34px)!important;letter-spacing:-.045em}
.ytd-converter-tabs{display:flex;gap:8px;width:max-content;max-width:100%;margin:0 0 18px;padding:5px;border:1px solid rgba(204,211,255,.17);border-radius:15px;background:rgba(5,9,24,.42);backdrop-filter:blur(16px)}
.ytd-tab{display:inline-flex;align-items:center;justify-content:center;min-height:43px;padding:0 16px;border:1px solid transparent;border-radius:10px;background:transparent;color:#b8c2e1;font-size:10px;font-weight:850;letter-spacing:.09em;cursor:pointer}
.ytd-tab.active{border-color:rgba(170,159,255,.48);background:linear-gradient(110deg,rgba(143,126,255,.28),rgba(54,190,220,.13));color:#fff;box-shadow:inset 0 1px rgba(255,255,255,.14)}
.ytd-inputrow{display:grid;grid-template-columns:minmax(0,1fr) auto auto auto;gap:8px;align-items:center;padding:8px;border:1px solid rgba(202,211,255,.2);border-radius:18px;background:rgba(4,8,22,.48);box-shadow:inset 0 2px 12px rgba(0,0,0,.25),0 12px 36px rgba(0,0,0,.12);backdrop-filter:blur(18px)}
.ytd-input{box-sizing:border-box;min-width:0;width:100%;height:54px;padding:0 15px;border:1px solid rgba(205,213,255,.14)!important;border-radius:12px!important;outline:none;background:rgba(5,10,26,.42)!important;color:#f5f6ff!important;font-size:14px;transition:border-color .2s,box-shadow .2s}
.ytd-input::placeholder{color:#8490b4}
.ytd-input:focus{border-color:rgba(169,154,255,.7)!important;box-shadow:0 0 0 3px rgba(159,145,255,.17)!important}
.ytd-utility,.ytd-btn{display:inline-flex;align-items:center;justify-content:center;min-height:48px;padding:0 17px;border-radius:12px;font-size:10px;font-weight:850;letter-spacing:.06em;cursor:pointer;transition:transform .2s,filter .2s,border-color .2s}
.ytd-utility{border:1px solid rgba(205,213,255,.19);background:rgba(255,255,255,.07);color:#e1e5ff;backdrop-filter:blur(14px)}
.ytd-utility:hover{border-color:rgba(186,177,255,.48);background:rgba(151,137,255,.16);transform:translateY(-1px)}
.ytd-btn,.yd-download{border:1px solid rgba(220,219,255,.48);background:linear-gradient(110deg,#a69aff,#67d3e6);color:#10152b;box-shadow:0 10px 28px rgba(91,113,225,.25),inset 0 1px rgba(255,255,255,.38);font-weight:900}
.ytd-btn:hover,.yd-download:hover{filter:brightness(1.08);transform:translateY(-2px);box-shadow:0 14px 34px rgba(91,113,225,.32)}
.ytd-btn:disabled,.ytd-download:disabled{opacity:.55;cursor:wait;transform:none}
.ytd-hint{margin:12px 2px 0;color:#9eabd0;font-size:11px;line-height:1.75}
.ytd-error{display:none;margin-top:14px;padding:13px 15px;border:1px solid rgba(255,135,157,.35);border-radius:14px;background:rgba(138,45,73,.18);color:#ffc6d1;font-size:12px;line-height:1.6;backdrop-filter:blur(12px)}
.ytd-error.show{display:block}
.ytd-status{display:flex;align-items:center;gap:9px;min-height:22px;margin:12px 2px 0;color:#dce1ff;font-size:11px}
.ytd-status:empty{display:none}
.ytd-status:not(:empty){padding:12px 14px;border:1px solid rgba(171,162,255,.2);border-radius:12px;background:rgba(138,124,255,.07)}
.ytd-status:not(:empty):before{content:"";width:7px;height:7px;flex:0 0 7px;border-radius:50%;background:#b4a7ff;box-shadow:0 0 12px #a99aff;animation:ytdPulse 1.3s infinite}
.ytd-result{display:none;margin-top:28px;padding-top:28px;border-top:1px solid rgba(207,216,255,.16)}
.ytd-result.show{display:block}
.yd-card{padding:clamp(16px,3vw,28px);border:1px solid rgba(207,216,255,.18);border-radius:24px;background:linear-gradient(145deg,rgba(255,255,255,.09),rgba(255,255,255,.025));box-shadow:0 24px 70px rgba(0,0,0,.24),inset 0 1px rgba(255,255,255,.12);backdrop-filter:blur(24px) saturate(140%)}
.yd-review{display:flex;justify-content:space-between;gap:12px;align-items:center;margin:0 0 18px;color:#b9c3e8;font-size:9px;font-weight:900;letter-spacing:.13em}
.yd-video-image{position:relative;overflow:hidden;border:1px solid rgba(207,216,255,.2);border-radius:18px;background:rgba(4,8,20,.55);aspect-ratio:16/9;box-shadow:0 20px 55px rgba(0,0,0,.3)}
.yd-video-image img{display:block;width:100%;height:100%;object-fit:cover}
.yd-play{position:absolute;top:50%;left:50%;display:grid;width:64px;height:64px;place-items:center;transform:translate(-50%,-50%);border:1px solid rgba(225,229,255,.4);border-radius:50%;background:rgba(12,18,38,.78);color:#fff;font-size:21px;box-shadow:0 10px 32px rgba(0,0,0,.35);backdrop-filter:blur(12px)}
.yd-title{margin:18px 0 14px;color:#f7f8ff!important;font-size:clamp(22px,3.5vw,32px);font-weight:850;letter-spacing:-.045em;line-height:1.2}
.yd-stats{display:flex;gap:9px;flex-wrap:wrap;margin:0 0 22px}
.yd-stat{display:inline-flex;align-items:center;gap:7px;padding:9px 13px;border:1px solid rgba(207,216,255,.17);border-radius:999px;background:rgba(255,255,255,.06);color:#dce2ff;font-size:11px;font-weight:750}
.ytd-output-tabs{display:flex;gap:9px;margin:22px 0 14px}
.ytd-output-tabs button{flex:1;min-height:47px;border:1px solid rgba(207,216,255,.17);border-radius:13px;background:rgba(4,9,24,.4);color:#b0bbdf;font-size:11px;font-weight:850;letter-spacing:.05em;cursor:pointer;transition:.2s}
.ytd-output-tabs button.active{border-color:rgba(164,151,255,.58);background:linear-gradient(110deg,rgba(142,126,255,.25),rgba(57,193,221,.12));color:#f0efff;box-shadow:inset 0 1px rgba(255,255,255,.1)}
.ytd-table-wrap{overflow:auto;border:1px solid rgba(207,216,255,.17);border-radius:15px;background:rgba(5,10,25,.42)}
.ytd-table{width:100%;border-collapse:collapse;color:#edf0ff}
.ytd-table th{padding:14px 15px;background:rgba(145,133,255,.12);color:#c4c9eb;font-size:9px;font-weight:850;letter-spacing:.12em;text-align:left}
.ytd-table td{padding:14px 15px;border-top:1px solid rgba(207,216,255,.12);color:#e2e7fb;font-size:12px}
.ytd-table tbody tr:hover{background:rgba(137,126,255,.08)}
.ytd-row-download{min-height:39px;padding:0 14px;border:1px solid rgba(164,151,255,.35);border-radius:10px;background:linear-gradient(110deg,rgba(142,126,255,.24),rgba(57,193,221,.14));color:#f2f2ff;font-size:11px;font-weight:800;cursor:pointer}
.ytd-row-download:hover{border-color:rgba(174,167,255,.7);background:rgba(145,132,255,.3);transform:translateY(-1px)}
.ytd-table-empty{color:#aeb9d9!important;text-align:center}
.yd-select-wrap{position:relative;display:block;margin-bottom:12px}
.yd-select-wrap select{appearance:none;width:100%;height:58px;padding:0 48px 0 20px;border:1px solid rgba(207,216,255,.2);border-radius:13px;background:rgba(5,10,25,.7);color:#f2f4ff;font-size:16px;font-weight:800}
.yd-chevron{position:absolute;top:50%;right:20px;transform:translateY(-50%);color:#c7c0ff;font-size:22px;pointer-events:none}
.yd-download-card{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:18px;border:1px solid rgba(207,216,255,.18);border-radius:17px;background:rgba(255,255,255,.06);backdrop-filter:blur(16px)}
.yd-download-info{display:flex;flex-direction:column;gap:8px;color:#e6e9ff;font-size:14px}
.yd-process{align-self:flex-start;padding:6px 11px;border-radius:99px;background:rgba(145,132,255,.16);color:#dcd8ff;font-size:11px;font-weight:800}
.yd-download{min-height:48px;padding:0 22px;border-radius:12px;font-size:13px;white-space:nowrap;cursor:pointer}
.yd-another{width:100%;min-height:52px;margin-top:18px;border:1px solid rgba(207,216,255,.18);border-radius:14px;background:rgba(255,255,255,.045);color:#d9def5;font-size:11px;font-weight:850;letter-spacing:.06em;cursor:pointer}
.yd-another:hover{border-color:rgba(164,151,255,.55);background:rgba(145,132,255,.1)}
.ytd-feature-section,.ytd-quality-section,.ytd-steps-section{position:relative;margin:clamp(60px,8vw,90px) 0 0}
.ytd-section-title{max-width:760px;margin:15px 0 27px;color:#f3f5ff;font-size:clamp(34px,5.4vw,56px);font-weight:850;letter-spacing:-.065em;line-height:1.06}
.ytd-section-title span{display:block;margin-top:10px;color:#9eabc9;font-size:clamp(13px,1.8vw,17px);font-weight:500;letter-spacing:0;line-height:1.8}
.ytd-feature-grid,.ytd-quality-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
.ytd-feature-card,.ytd-quality-card{position:relative;overflow:hidden;min-height:190px;padding:23px;border:1px solid rgba(207,216,255,.16);border-radius:21px;background:linear-gradient(145deg,rgba(255,255,255,.085),rgba(255,255,255,.025));box-shadow:0 18px 48px rgba(0,0,0,.18),inset 0 1px rgba(255,255,255,.1);backdrop-filter:blur(20px) saturate(135%);-webkit-backdrop-filter:blur(20px) saturate(135%);transition:transform .25s,border-color .25s}
.ytd-feature-card:before,.ytd-quality-card:before{content:"";position:absolute;inset:0 15% auto;height:1px;background:linear-gradient(90deg,transparent,rgba(180,173,255,.6),transparent)}
.ytd-feature-card:hover,.ytd-quality-card:hover{transform:translateY(-4px);border-color:rgba(185,174,255,.4)}
.ytd-feature-icon,.ytd-quality-icon{display:grid;width:44px;height:44px;place-items:center;margin-bottom:20px;border:1px solid rgba(164,151,255,.24);border-radius:14px;background:linear-gradient(145deg,rgba(145,132,255,.2),rgba(57,193,221,.09));color:#d5d1ff;font-size:19px}
.ytd-feature-card h3,.ytd-quality-card h3{margin:0 0 9px;color:#eff1ff;font-size:15px;letter-spacing:-.02em}
.ytd-feature-card p,.ytd-quality-card p{margin:0;color:#aab5d3;font-size:12px;line-height:1.8}
.ytd-quality-grid{grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}
.ytd-quality-card{min-height:145px;padding:19px}
.ytd-quality-icon{width:38px;height:38px;margin-bottom:14px;font-size:16px}
.ytd-quality-card strong{display:block;margin-bottom:7px;color:#f1f2ff;font-size:17px}
.ytd-steps-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:13px}
.ytd-steps-grid article{min-height:165px;padding:21px;border:1px solid rgba(207,216,255,.16);border-radius:19px;background:linear-gradient(145deg,rgba(145,132,255,.11),rgba(255,255,255,.025));backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px)}
.ytd-steps-grid article>b{display:grid;width:35px;height:35px;place-items:center;margin-bottom:18px;border:1px solid rgba(164,151,255,.3);border-radius:11px;background:rgba(145,132,255,.15);color:#d8d3ff;font-size:11px}
.ytd-steps-grid h3{margin:0 0 8px;color:#f0f2ff;font-size:14px}
.ytd-steps-grid p{margin:0;color:#aab5d3;font-size:12px;line-height:1.8}
.ytd-info{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:13px;margin-top:22px}
.ytd-info article{min-height:120px;padding:19px;border:1px solid rgba(207,216,255,.15);border-radius:18px;background:linear-gradient(145deg,rgba(255,255,255,.075),rgba(255,255,255,.02));backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px)}
.ytd-info strong{display:flex;align-items:center;gap:9px;margin-bottom:8px;color:#e9ecff;font-size:12px}
.ytd-info strong:before{content:"";width:6px;height:6px;border-radius:50%;background:#9e91ff}
.ytd-info span,.ytd-faq p{color:#aab5d3;font-size:11px;line-height:1.8}
.ytd-faq{display:grid;gap:11px}
.ytd-faq details{padding:18px 19px;border:1px solid rgba(207,216,255,.15);border-radius:16px;background:rgba(255,255,255,.04);backdrop-filter:blur(16px)}
.ytd-faq summary{display:flex;align-items:center;justify-content:space-between;gap:18px;color:#edf0ff;font-size:13px;font-weight:750;cursor:pointer;list-style:none}
.ytd-faq summary::-webkit-details-marker{display:none}
.ytd-faq summary:after{content:"＋";color:#bdb3ff;font-size:17px}
.ytd-faq details[open] summary:after{content:"−"}
.ytd-faq p{margin:10px 0 0;font-size:12px}
.ytd-cta{display:flex;align-items:center;justify-content:space-between;gap:14px;margin:16px 0 0;padding:19px 22px;border:1px solid rgba(164,151,255,.27);border-radius:17px;background:linear-gradient(105deg,rgba(145,132,255,.17),rgba(57,193,221,.08));color:#e9eaff;text-decoration:none;font-size:13px;font-weight:800}
.ytd-cta span{color:#a9a0ff;font-size:19px}
.ytd-footer{margin:60px 0 0;padding:25px 0;border-top:1px solid rgba(211,219,255,.14);color:#8794b8}
.ytd-note{max-width:850px;margin:25px auto 0;color:#8794b6;font-size:10px;line-height:1.8;text-align:center}
.ytd-download-overlay{z-index:1000;background:rgba(4,7,18,.72);backdrop-filter:blur(18px)}
.ytd-download-dialog{border:1px solid rgba(211,219,255,.23)!important;border-radius:24px!important;background:linear-gradient(145deg,rgba(35,42,76,.96),rgba(13,19,40,.98))!important;box-shadow:0 35px 100px #000b;backdrop-filter:blur(28px)}
.ytd-download-dialog-head{border-color:rgba(211,219,255,.15)}
.ytd-download-dialog-title{color:#f4f3ff}
.ytd-download-dialog-close{color:#d7d4ff}
.ytd-download-dialog-note{color:#aeb9d9}
.ytd-page #ytd-file{width:100%;min-height:54px;padding:10px 12px;border:1px solid rgba(211,219,255,.2)!important;border-radius:13px;background:rgba(5,10,25,.42)!important;color:#e8ebff!important}
.ytd-page #ytd-file::file-selector-button{margin-right:12px;padding:10px 14px;border:1px solid rgba(193,185,255,.25);border-radius:10px;background:rgba(151,137,255,.18);color:#e6e3ff;font-weight:750}
.ytd-page #ytd-file-result{border:1px solid rgba(211,219,255,.18)!important;border-radius:20px!important;background:linear-gradient(135deg,rgba(255,255,255,.09),rgba(255,255,255,.025))!important;backdrop-filter:blur(20px)}
.ytd-page #ytd-file-quality,.ytd-page #ytd-file-format{border:1px solid rgba(211,219,255,.2)!important;border-radius:13px!important;background:rgba(5,10,25,.62)!important;color:#f5f5ff!important}
.ytd-page :focus-visible{outline:2px solid rgba(143,224,242,.85);outline-offset:3px}
.ytd-page ::selection{background:rgba(151,137,255,.4);color:#fff}
@keyframes ytdPulse{50%{opacity:.35;transform:scale(.8)}}
@media(max-width:900px){.ytd-feature-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.ytd-quality-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.ytd-sitebar{margin-bottom:48px}}
@media(max-width:620px){
 .ytd-page{padding:12px 13px 70px;background-attachment:scroll}
 .ytd-sitebar{display:grid;grid-template-columns:1fr auto;gap:12px;margin-bottom:36px;padding-bottom:14px}
 .ytd-site-links{grid-column:1/-1;grid-row:2;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));width:100%;gap:3px;padding:4px}
 .ytd-site-links a{padding:10px 5px;text-align:center;font-size:9px;letter-spacing:0}
 .ytd-back{justify-self:end;padding:9px 10px;font-size:8px}
 .ytd-hero{margin-bottom:28px}
 .ytd-title{font-size:clamp(43px,12vw,62px);line-height:1}
 .ytd-sub{font-size:13px}
 .ytd-panel{padding:18px 14px;border-radius:21px!important}
 .ytd-converter-tabs{width:100%}
 .ytd-converter-tabs .ytd-tab{flex:1;min-width:0;padding:0 8px}
 .ytd-inputrow{grid-template-columns:1fr 1fr;gap:7px;padding:8px}
 .ytd-inputrow .ytd-input{grid-column:1/-1;width:100%;height:53px}
 .ytd-inputrow .ytd-utility{min-width:0;padding:0 10px}
 .ytd-inputrow .ytd-btn{grid-column:1/-1;width:100%;min-height:51px}
 .yd-card{padding:14px;border-radius:19px}
 .yd-video-image{border-radius:15px}
 .yd-review{font-size:8px;letter-spacing:.08em}
 .ytd-feature-grid,.ytd-steps-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
 .ytd-quality-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
 .ytd-feature-card,.ytd-quality-card{min-height:0;padding:17px}
 .ytd-feature-icon,.ytd-quality-icon{margin-bottom:14px}
 .ytd-steps-grid article{min-height:0;padding:16px}
 .ytd-info{grid-template-columns:1fr}
 .ytd-info article{min-height:0}
 .ytd-faq details{padding:15px}
 .ytd-section-title{font-size:37px}
 .ytd-output-tabs button{font-size:10px}
 .ytd-table th,.ytd-table td{padding:11px 8px}
 .yd-download-card{align-items:flex-start;flex-direction:column}
 .yd-download{width:100%}
}
@media(max-width:390px){.ytd-feature-grid,.ytd-steps-grid{grid-template-columns:1fr}}
@media(prefers-reduced-motion:reduce){.ytd-page *{scroll-behavior:auto!important;transition:none!important;animation:none!important}}


/* Screenshot-matched compact downloader layout */
html,body{background:#080b1b!important}
body:has(.ytd-page) .studio-header,
body:has(.ytd-page) .studio-footer,
body:has(.ytd-page) .studio-progress,
body:has(.ytd-page) .studio-atmosphere,
body:has(.ytd-page) .studio-skip-link{display:none!important}
body:has(.ytd-page) .studio-main{width:100%!important;max-width:none!important;margin:0!important;padding:0!important;overflow:visible!important}
body:has(.ytd-page) .ytd-page{min-height:100vh!important;width:100%!important;margin:0!important;padding:18px 20px 70px!important;overflow:hidden!important;background:radial-gradient(ellipse at 82% 18%,rgba(0,175,190,.25),transparent 42%),radial-gradient(ellipse at 19% 73%,rgba(100,58,190,.32),transparent 47%),linear-gradient(125deg,#0d0b1c 0%,#111b36 52%,#062b38 100%)!important;color:#f5f5f5!important}
body:has(.ytd-page) .ytd-page:before{inset:0!important;width:100%!important;height:100%!important;border-radius:0!important;filter:none!important;opacity:.85!important;background-image:radial-gradient(1.5px 1.5px at 8% 12%,#ffffff99 45%,transparent 55%),radial-gradient(1px 1px at 27% 31%,#ffffff88 45%,transparent 55%),radial-gradient(1.4px 1.4px at 71% 17%,#ffffff88 45%,transparent 55%),radial-gradient(1px 1px at 91% 40%,#ffffff99 45%,transparent 55%),radial-gradient(1.2px 1.2px at 53% 62%,#ffffff99 45%,transparent 55%),radial-gradient(1px 1px at 16% 83%,#ffffff99 45%,transparent 55%),radial-gradient(1px 1px at 83% 88%,#ffffff99 45%,transparent 55%),radial-gradient(1px 1px at 44% 9%,#ffffff88 45%,transparent 55%),radial-gradient(1px 1px at 62% 38%,#ffffff88 45%,transparent 55%);background-size:380px 330px;pointer-events:none}
body:has(.ytd-page) .ytd-page:after{display:none!important}
body:has(.ytd-page) .ytd-wrap{width:min(100%,820px)!important;margin:0 auto!important}
body:has(.ytd-page) .ytd-sitebar{display:none!important}
body:has(.ytd-page) .ytd-hero{max-width:760px!important;margin:0 auto 34px!important;padding-top:0!important}
body:has(.ytd-page) .ytd-pill{display:none!important}
body:has(.ytd-page) .ytd-title{margin:0 auto 8px!important;font-size:clamp(38px,6vw,54px)!important;font-weight:800!important;letter-spacing:-.045em!important;line-height:1.12!important;text-shadow:none!important;background:linear-gradient(100deg,#6677ef,#28c4dc)!important;background-clip:text!important;-webkit-background-clip:text!important;-webkit-text-fill-color:transparent!important}
body:has(.ytd-page) .ytd-title span{background:linear-gradient(100deg,#6677ef,#28c4dc)!important;background-clip:text!important;-webkit-background-clip:text!important;-webkit-text-fill-color:transparent!important}
body:has(.ytd-page) .ytd-sub{max-width:600px!important;margin:0 auto!important;color:#c4c6d0!important;font-size:14px!important;line-height:1.55!important;text-align:center!important}
body:has(.ytd-page) .ytd-hero:after{content:"ⓘ  For educational purposes only. Respect copyright laws.";display:inline-block;margin-top:8px;padding:3px 10px;border:1px solid rgba(246,204,76,.4);border-radius:99px;background:rgba(70,58,18,.26);color:#e9cf68;font-size:9px;line-height:1.4}
body:has(.ytd-page) .ytd-panel#ytd-converter{width:min(100%,640px)!important;margin:0 auto!important;padding:23px!important;border:1px solid rgba(255,255,255,.18)!important;border-radius:17px!important;background:#080808!important;box-shadow:0 18px 60px rgba(0,0,0,.32)!important;backdrop-filter:none!important;-webkit-backdrop-filter:none!important;color:#f4f4f4!important}
body:has(.ytd-page) #ytd-converter:before{display:none!important}
body:has(.ytd-page) #ytd-converter .ytd-section-kicker,
body:has(.ytd-page) #ytd-converter>h2,
body:has(.ytd-page) #ytd-converter>.ytd-hint{display:none!important}
body:has(.ytd-page) #ytd-converter .ytd-converter-tabs{grid-column:1!important;display:flex!important;width:100%!important;margin:0!important;padding:0!important;border:0!important;border-radius:0!important;background:transparent!important;gap:7px!important}
body:has(.ytd-page) #ytd-converter .ytd-tab{flex:1!important;min-height:39px!important;padding:0 10px!important;border:1px solid #25252b!important;border-radius:8px!important;background:#0b0b0d!important;color:#c6c6ca!important;font-size:11px!important;font-weight:650!important;letter-spacing:0!important}
body:has(.ytd-page) #ytd-converter .ytd-tab.active{border-color:transparent!important;background:linear-gradient(105deg,#9847df,#17b6a8)!important;color:white!important;box-shadow:none!important}
body:has(.ytd-page) #ytd-form{display:grid!important;grid-template-columns:1fr!important;gap:14px!important}
body:has(.ytd-page) #ytd-form .ytd-inputrow{display:grid!important;grid-template-columns:1fr!important;gap:10px!important;padding:0!important;border:0!important;border-radius:0!important;background:transparent!important;box-shadow:none!important;backdrop-filter:none!important}
body:has(.ytd-page) #ytd-url{height:41px!important;padding:0 12px!important;border:1px solid #29292d!important;border-radius:8px!important;background:#0b0b0d!important;color:#f5f5f5!important;font-size:12px!important}
body:has(.ytd-page) #ytd-url::placeholder{color:#77777f!important}
body:has(.ytd-page) #ytd-paste,body:has(.ytd-page) #ytd-clear{display:none!important}
body:has(.ytd-page) #ytd-submit{width:100%!important;min-height:46px!important;border:0!important;border-radius:9px!important;background:linear-gradient(100deg,#6931a2,#12a996)!important;color:#fff!important;font-size:13px!important;font-weight:700!important;box-shadow:none!important}
body:has(.ytd-page) #ytd-submit:disabled{opacity:.55!important}
body:has(.ytd-page) #ytd-form:before{content:"YouTube URL";display:block;margin:0 0 -7px;color:#dedee2;font-size:11px}
body:has(.ytd-page) #ytd-form:after{content:"Format                                      Quality";white-space:pre;display:block;grid-row:3;grid-column:1;color:#dedee2;font-size:11px}
body:has(.ytd-page) #ytd-form .ytd-inputrow:after{content:"";display:none}
body:has(.ytd-page) #ytd-converter .ytd-converter-tabs{order:1}
body:has(.ytd-page) #ytd-form{order:2}
body:has(.ytd-page) #ytd-entry-stage{display:none!important}
body:has(.ytd-page) #ytd-result{margin-top:22px!important;padding-top:20px!important;border-color:#29292d!important}
body:has(.ytd-page) .yd-card{padding:17px!important;border:1px solid #28282d!important;border-radius:14px!important;background:#09090b!important;box-shadow:none!important;backdrop-filter:none!important}
body:has(.ytd-page) .yd-review{color:#999!important}
body:has(.ytd-page) .yd-video-image{border-color:#29292d!important;border-radius:10px!important}
body:has(.ytd-page) .ytd-output-tabs button{border-color:#29292d!important;border-radius:8px!important;background:#101014!important;color:#c5c5ca!important}
body:has(.ytd-page) .ytd-output-tabs button.active{border-color:transparent!important;background:linear-gradient(105deg,#6931a2,#12a996)!important;color:white!important}
body:has(.ytd-page) .ytd-table-wrap{border-color:#29292d!important;border-radius:9px!important;background:#0b0b0d!important}
body:has(.ytd-page) .ytd-table th{background:#141419!important;color:#bcbcc4!important}
body:has(.ytd-page) .ytd-table td{border-color:#24242a!important;color:#e4e4e8!important}
body:has(.ytd-page) .ytd-row-download{border:0!important;background:linear-gradient(105deg,#6931a2,#12a996)!important;color:white!important}
body:has(.ytd-page) .ytd-error{border-color:#63323b!important;background:#28171b!important;color:#ffc5cc!important}
body:has(.ytd-page) .ytd-status:not(:empty){border-color:#34313f!important;background:#15121d!important}
body:has(.ytd-page) .ytd-feature-section,
body:has(.ytd-page) .ytd-quality-section,
body:has(.ytd-page) .ytd-steps-section,
body:has(.ytd-page) .ytd-info,
body:has(.ytd-page) .ytd-page> .ytd-wrap> .ytd-panel:not(#ytd-converter),
body:has(.ytd-page) .ytd-footer,
body:has(.ytd-page) .ytd-note{display:none!important}
body:has(.ytd-page) .ytd-author-card{display:block!important;width:min(100%,320px);margin:23px auto 0;padding:17px 18px 19px;border:1px solid rgba(255,255,255,.17);border-radius:13px;background:#080808;text-align:center;box-shadow:0 18px 50px rgba(0,0,0,.24)}
body:has(.ytd-page) .ytd-author-avatar{display:grid;width:56px;height:56px;place-items:center;margin:0 auto 11px;border-radius:50%;background:linear-gradient(130deg,#a64de4,#16b9ae);color:white;font-size:24px}
body:has(.ytd-page) .ytd-author-card strong{display:block;color:#f4f4f5;font-size:14px}
body:has(.ytd-page) .ytd-author-card small{display:block;margin-top:7px;color:#aaa;font-size:11px}
body:has(.ytd-page) .ytd-author-links{display:flex;justify-content:center;gap:9px;margin-top:14px}
body:has(.ytd-page) .ytd-author-links span{padding:5px 10px;border:1px solid #28282d;border-radius:7px;color:#c7c7cb;font-size:10px}
@media(max-width:600px){body:has(.ytd-page) .ytd-page{padding:22px 14px 50px!important}body:has(.ytd-page) .ytd-hero{margin-bottom:26px!important}body:has(.ytd-page) .ytd-title{font-size:clamp(36px,10vw,48px)!important}body:has(.ytd-page) .ytd-panel#ytd-converter{padding:18px!important;border-radius:14px!important}}


body:has(.ytd-page) #ytd-form:before{content:none!important}
body:has(.ytd-page) #ytd-form:after{content:none!important}
body:has(.ytd-page) #ytd-converter .ytd-inputrow{gap:13px!important}
body:has(.ytd-page) .ytd-choice-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;align-items:end}
body:has(.ytd-page) .ytd-choice-field{min-width:0}
body:has(.ytd-page) .ytd-choice-field>label:first-child{display:block;margin-bottom:8px;color:#dedee2;font-size:11px}
body:has(.ytd-page) .ytd-choice-field .ytd-converter-tabs{margin:0!important}
body:has(.ytd-page) .ytd-choice-field .yd-select-wrap{margin:0!important}
body:has(.ytd-page) #ytd-quality-select{width:100%;height:39px;padding:0 12px;border:1px solid #29292d;border-radius:8px;background:#0b0b0d;color:#e5e5e9;font-size:11px}
body:has(.ytd-page) #ytd-quality-wrap .yd-sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0)}
body:has(.ytd-page) #ytd-bitrate-wrap{display:none!important}
@media(max-width:520px){body:has(.ytd-page) .ytd-choice-grid{grid-template-columns:1fr 1fr;gap:8px}body:has(.ytd-page) .ytd-choice-field>label:first-child{font-size:10px}}

/* Premium responsive refinement */
body:has(.ytd-page) .ytd-page{
  min-height:100svh!important;
  padding:clamp(34px,6vh,76px) clamp(16px,4vw,36px) 64px!important;
  background:
    radial-gradient(ellipse at 50% 4%,rgba(96,105,255,.25),transparent 34rem),
    radial-gradient(ellipse at 12% 72%,rgba(25,190,202,.13),transparent 28rem),
    radial-gradient(ellipse at 88% 58%,rgba(127,75,220,.13),transparent 30rem),
    linear-gradient(135deg,#080b17 0%,#111a35 52%,#071d29 100%)!important;
}
body:has(.ytd-page) .ytd-wrap{width:min(100%,920px)!important}
body:has(.ytd-page) .ytd-hero{margin-bottom:clamp(28px,4vw,42px)!important}
body:has(.ytd-page) .ytd-title{
  font-size:clamp(39px,6.1vw,68px)!important;
  letter-spacing:-.055em!important;
  line-height:1.04!important;
  filter:drop-shadow(0 10px 28px rgba(49,135,231,.12));
}
body:has(.ytd-page) .ytd-sub{font-size:clamp(13px,1.5vw,16px)!important;color:#c5ccdf!important}
body:has(.ytd-page) .ytd-hero:after{margin-top:15px!important;padding:6px 12px!important;font-size:10px!important;letter-spacing:.015em}
body:has(.ytd-page) .ytd-panel#ytd-converter{
  width:min(100%,700px)!important;
  padding:clamp(20px,3vw,30px)!important;
  border:1px solid rgba(255,255,255,.13)!important;
  border-radius:22px!important;
  background:linear-gradient(145deg,rgba(17,19,29,.97),rgba(7,9,15,.98))!important;
  box-shadow:0 28px 90px rgba(0,0,0,.46),0 1px 0 rgba(255,255,255,.07) inset,0 0 55px rgba(80,104,224,.08)!important;
}
body:has(.ytd-page) #ytd-form{gap:16px!important}
body:has(.ytd-page) #ytd-converter .ytd-inputrow{gap:17px!important}
body:has(.ytd-page) #ytd-url{
  height:56px!important;padding:0 17px!important;
  border:1px solid rgba(169,184,220,.2)!important;border-radius:12px!important;
  background:rgba(4,7,14,.86)!important;
  font-size:14px!important;letter-spacing:.005em;
  box-shadow:0 2px 0 rgba(255,255,255,.025) inset,0 8px 22px rgba(0,0,0,.13)!important;
  transition:border-color .2s,box-shadow .2s,background .2s;
}
body:has(.ytd-page) #ytd-url:focus{
  outline:none!important;border-color:rgba(112,145,255,.8)!important;
  background:#080d19!important;box-shadow:0 0 0 4px rgba(99,119,255,.14)!important;
}
body:has(.ytd-page) .ytd-choice-grid{gap:16px!important}
body:has(.ytd-page) .ytd-choice-field>label:first-child{margin-bottom:9px!important;color:#c8ccda!important;font-size:11px!important;font-weight:700;letter-spacing:.07em;text-transform:uppercase}
body:has(.ytd-page) #ytd-converter .ytd-tab{
  min-height:46px!important;border-radius:10px!important;
  background:rgba(255,255,255,.035)!important;border-color:rgba(255,255,255,.09)!important;
  font-size:11px!important;letter-spacing:.035em!important;transition:transform .18s,border-color .18s,filter .18s;
}
body:has(.ytd-page) #ytd-converter .ytd-tab:hover{transform:translateY(-1px);border-color:rgba(255,255,255,.25)!important}
body:has(.ytd-page) #ytd-converter .ytd-tab.active{
  background:linear-gradient(105deg,#7944d5 0%,#4c70df 52%,#12a99e 100%)!important;
  box-shadow:0 7px 22px rgba(86,91,220,.22),0 1px 0 rgba(255,255,255,.2) inset!important;
}
body:has(.ytd-page) #ytd-quality-select{
  height:46px!important;padding:0 14px!important;border-radius:10px!important;
  border-color:rgba(255,255,255,.12)!important;background-color:#0b0e18!important;
  font-size:13px!important;cursor:pointer;
}
body:has(.ytd-page) #ytd-submit{
  min-height:54px!important;border-radius:12px!important;
  background:linear-gradient(100deg,#7542d4 0%,#4d73e5 52%,#10a99c 100%)!important;
  box-shadow:0 12px 30px rgba(62,95,215,.24),0 1px 0 rgba(255,255,255,.22) inset!important;
  font-size:14px!important;letter-spacing:.025em;transition:transform .2s,filter .2s,box-shadow .2s;
}
body:has(.ytd-page) #ytd-submit:hover:not(:disabled){
  transform:translateY(-2px);filter:brightness(1.09);
  box-shadow:0 17px 36px rgba(62,95,215,.32),0 1px 0 rgba(255,255,255,.24) inset!important;
}
body:has(.ytd-page) #ytd-submit:active{transform:translateY(0)}
body:has(.ytd-page) .ytd-author-card{
  width:min(100%,360px)!important;margin:26px auto 0!important;padding:19px 22px!important;
  border:1px solid rgba(255,255,255,.12)!important;border-radius:17px!important;
  background:linear-gradient(145deg,rgba(15,18,29,.88),rgba(7,9,15,.92))!important;
  box-shadow:0 18px 55px rgba(0,0,0,.2),0 1px 0 rgba(255,255,255,.05) inset!important;
}
body:has(.ytd-page) .ytd-author-avatar{
  width:48px!important;height:48px!important;border:1px solid rgba(255,255,255,.28);
  box-shadow:0 7px 22px rgba(94,90,221,.25);font-weight:800;
}
body:has(.ytd-page) .ytd-author-card strong{font-size:13px!important;letter-spacing:.015em}
body:has(.ytd-page) .ytd-author-card small{font-size:10px!important;color:#929bad!important}
body:has(.ytd-page) .ytd-author-links span{border-color:rgba(255,255,255,.1)!important;background:rgba(255,255,255,.025);font-size:9px!important}
body:has(.ytd-page) #ytd-error:not(:empty){width:min(100%,700px);margin:14px auto 0!important;border-radius:12px!important}
body:has(.ytd-page) #ytd-result{width:min(100%,700px);margin:24px auto 0!important}
body:has(.ytd-page) .yd-card{border-radius:18px!important;background:linear-gradient(145deg,#111521,#090c14)!important;border-color:rgba(255,255,255,.12)!important;box-shadow:0 20px 60px rgba(0,0,0,.24)!important}
body:has(.ytd-page) .ytd-table-wrap{overflow-x:auto}
body:has(.ytd-page) button:focus-visible,
body:has(.ytd-page) a:focus-visible,
body:has(.ytd-page) select:focus-visible{outline:2px solid #8a9bff!important;outline-offset:3px}
@media(max-width:600px){
 body:has(.ytd-page) .ytd-page{padding:30px 14px 42px!important}
 body:has(.ytd-page) .ytd-hero{margin-bottom:24px!important}
 body:has(.ytd-page) .ytd-title{font-size:clamp(36px,10.5vw,49px)!important;line-height:1.06!important}
 body:has(.ytd-page) .ytd-sub{max-width:340px!important;font-size:13px!important}
 body:has(.ytd-page) .ytd-panel#ytd-converter{padding:19px 16px!important;border-radius:18px!important}
 body:has(.ytd-page) #ytd-url{height:52px!important;font-size:13px!important}
 body:has(.ytd-page) .ytd-choice-grid{gap:9px!important}
 body:has(.ytd-page) #ytd-converter .ytd-tab{min-height:44px!important;padding:0 5px!important;font-size:10px!important}
 body:has(.ytd-page) #ytd-quality-select{height:44px!important;padding:0 8px!important;font-size:12px!important}
 body:has(.ytd-page) #ytd-submit{min-height:51px!important}
 body:has(.ytd-page) .ytd-author-card{margin-top:19px!important;padding:16px!important}
}
@media(max-width:360px){
 body:has(.ytd-page) .ytd-page{padding-right:11px!important;padding-left:11px!important}
 body:has(.ytd-page) .ytd-panel#ytd-converter{padding:16px 12px!important}
 body:has(.ytd-page) .ytd-choice-grid{grid-template-columns:1fr!important}
}
@media(prefers-reduced-motion:reduce){
 body:has(.ytd-page) #ytd-submit,body:has(.ytd-page) #ytd-converter .ytd-tab{transition:none!important}
}

</style>
@endpush

@section('content')

<main class="ytd-page"><div class="ytd-wrap"><nav class="ytd-sitebar" aria-label="YouTube tools"><a class="ytd-brand" href="{{ route('youtube-downloader.index') }}"><span class="ytd-brand-mark">MS</span><span>MASHAL STUDIO<small>MEDIA TOOLS</small></span></a><div class="ytd-site-links"><a class="{{ $pageMode === 'all' ? 'active' : '' }}" href="{{ route('youtube-downloader.index') }}">Downloader</a><a class="{{ $pageMode === 'mp3' ? 'active' : '' }}" href="{{ route('youtube-downloader.mp3') }}">YouTube naar MP3</a><a class="{{ $pageMode === 'mp4' ? 'active' : '' }}" href="{{ route('youtube-downloader.mp4') }}">YouTube naar MP4</a></div><a class="ytd-back" href="{{ route('live-counts.index') }}">← CREATOR TOOLS</a></nav>
<header class="ytd-hero"><div class="ytd-pill">MASHAL STUDIO · CREATOR TOOLS / 02</div><h1 class="ytd-title">{{ $pageMode === 'mp3' ? 'YouTube naar' : ($pageMode === 'mp4' ? 'YouTube naar' : 'YouTube') }} <span>{{ $pageMode === 'mp3' ? 'MP3.' : ($pageMode === 'mp4' ? 'MP4.' : 'Downloader') }}</span></h1><p class="ytd-sub">{{ $pageMode === 'mp3' ? 'Zet een openbare YouTube-video om naar MP3-audio. Plak de link, controleer de beschikbare audiobron en kies je gewenste bitrate.' : ($pageMode === 'mp4' ? 'Bekijk de beschikbare videokwaliteiten van een openbare YouTube-video en kies de gewenste MP4-resolutie.' : 'Download je favoriete video’s in hoge kwaliteit.') }}</p></header>
<section class="ytd-panel" id="ytd-converter" aria-label="YouTube downloader"><div class="ytd-section-kicker">01 / VIDEO EXTRACTION · PUBLIC LINKS</div><h2 style="margin:0 0 16px;font-size:clamp(21px,3vw,28px)">{{ $pageMode === 'mp3' ? 'YouTube naar MP3 converteren' : ($pageMode === 'mp4' ? 'YouTube naar MP4 converteren' : 'YouTube-video downloaden') }}</h2><p class="ytd-hint" style="margin:0 0 13px!important">Plak een YouTube-video, Shorts- of youtu.be-link. Kies MP4 voor video of MP3 voor audio.</p>
<form id="ytd-form">@csrf<div class="ytd-inputrow"><label for="ytd-url" style="display:block;position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0)">YouTube link</label><input class="ytd-input" id="ytd-url" type="url" placeholder="https://www.youtube.com/watch?v=…" autocomplete="url" required><div class="ytd-choice-grid"><div class="ytd-choice-field"><label>Format</label><div class="ytd-converter-tabs" role="tablist" aria-label="Downloadformaat"><button type="button" class="ytd-tab {{ $pageMode !== 'mp3' ? 'active' : '' }}" data-mode="video" aria-pressed="{{ $pageMode !== 'mp3' ? 'true' : 'false' }}">MP4 · VIDEO</button><button type="button" class="ytd-tab {{ $pageMode === 'mp3' ? 'active' : '' }}" data-mode="mp3" aria-pressed="{{ $pageMode === 'mp3' ? 'true' : 'false' }}">MP3 · AUDIO</button></div></div><div class="ytd-choice-field"><label for="ytd-quality-select">Quality</label><label class="yd-select-wrap" id="ytd-quality-wrap"><span class="yd-sr">Kies videokwaliteit of audio</span><select id="ytd-quality-select" aria-label="Videokwaliteit of audio"><option value="720">720p</option></select></label></div></div><button class="ytd-utility" id="ytd-paste" type="button">Plakken</button><button class="ytd-utility" id="ytd-clear" type="button">Wissen</button><button class="ytd-btn" id="ytd-submit" type="submit">Download</button></div><p class="ytd-hint">YouTube-video’s · Shorts · youtu.be-links. Plak de URL en analyseer de beschikbare formaten.</p><p class="ytd-hint" style="text-align:center;margin-top:14px"></p></form>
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
<section class="ytd-author-card" aria-label="Over Mashal Studio"><div class="ytd-author-avatar" aria-hidden="true">M</div><strong>Mashal Hussain</strong><small>Creator · Mashal Studio</small><div class="ytd-author-links"><span>Creator tools</span><span>Made with care</span></div></section>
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

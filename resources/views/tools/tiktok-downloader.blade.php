@extends('layouts.site-layout')

@section('title', 'TikTok Downloader | Mashal Studio')
@section('meta_description', 'Download je openbare TikTok-video als MP4 of MP3 en sla beschikbare fotoposts op via Mashal Studio.')

@push('styles')
<style>
    .ttd { min-height: 82vh; padding: 58px 20px 100px; color: #f6f7fc; background: radial-gradient(ellipse 58% 32% at 50% 4%, rgba(75,88,221,.14),transparent 90%); }
    .ttd * { box-sizing: border-box; }
    .ttd-shell { max-width: 1120px; margin: 0 auto; }
    .ttd-back { display: inline-flex; gap: 9px; align-items: center; text-decoration: none; font-size: 13px; color: #aeb6c9; margin-bottom: 32px; transition: color .2s; }
    .ttd-back:hover { color: #fff; }
    .ttd-hero { text-align: center; max-width: 780px; margin: 0 auto 36px; }
    .ttd-kicker { display: inline-flex; align-items: center; gap: 9px; border: 1px solid rgba(147,161,255,.2); background: rgba(91,104,234,.08); border-radius: 40px; padding: 8px 16px; font-size: 12px; letter-spacing: .07em; font-weight: 750; color: #b8c2ff; text-transform: uppercase; }
    .ttd-pulse { height: 7px; width: 7px; border-radius: 50%; background: #89edda; box-shadow: 0 0 10px #54d4d1; }
    .ttd h1 { margin: 21px 0 14px; font-size: clamp(38px,6vw,68px); line-height: 1.04; letter-spacing: -.052em; font-weight: 850; }
    .ttd h1 span { background: linear-gradient(100deg,#b9b4ff 4%,#79dff5 85%); color: transparent; background-clip: text; -webkit-background-clip: text; }
    .ttd-sub { color: #a5acc1; font-size: clamp(15px,2vw,17px); line-height: 1.7; margin: 0; }
    .ttd-panel { max-width: 885px; margin: 0 auto; background: linear-gradient(145deg,rgba(30,34,55,.98),rgba(15,18,30,.99)); border: 1px solid rgba(171,180,230,.17); padding: clamp(22px,4vw,40px); border-radius: 27px; box-shadow: 0 25px 85px rgba(0,0,0,.32), inset 0 1px 0 rgba(255,255,255,.05); }
    .ttd-label { display: block; margin-bottom: 11px; font-size: 13px; font-weight: 750; color: #e6e9f9; }
    .ttd-field { display: flex; align-items: stretch; gap: 8px; padding: 8px; background: rgba(8,11,21,.75); border: 1px solid rgba(190,199,255,.19); border-radius: 16px; }
    .ttd-field:focus-within { border-color: #938eff; box-shadow: 0 0 0 3px rgba(123,112,241,.13); }
    .ttd-input { flex: 1; min-width: 0; min-height: 49px; background: transparent; color: white; border: 0; outline: 0; font-size: 15px; padding: 0 12px; direction: ltr; text-align: left; }
    .ttd-input::placeholder { color: #6f788b; }
    .ttd-btn { display: inline-flex; justify-content: center; align-items: center; gap: 10px; background: linear-gradient(120deg,#8985ff,#6278ed); color: white; border: 0; cursor: pointer; border-radius: 11px; padding: 13px 22px; font-weight: 800; font-size: 14px; text-decoration: none; transition: filter .2s, transform .2s; }
    .ttd-btn:hover { filter: brightness(1.11); transform: translateY(-1px); }
    .ttd-btn:disabled { opacity: .55; cursor: progress; transform: none; }
    .ttd-btn.secondary { background: #22283c; border: 1px solid #3f4760; color: #e5e8ff; font-weight: 650; }
    .ttd-btn.secondary:hover { background: #2a3350; }
    .ttd-note { margin: 15px 0 0; font-size: 12px; line-height: 1.6; color: #8690a9; }
    .ttd-steps { display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: 15px; margin: 42px 0 28px; }
    .ttd-step, .ttd-info { padding: 23px; border: 1px solid rgba(161,178,243,.12); background: rgba(22,26,41,.65); border-radius: 19px; }
    .ttd-number { display: inline-flex; height: 35px; width: 35px; border: 1px solid rgba(134,153,253,.32); border-radius: 10px; align-items: center; justify-content: center; font-weight: 800; font-size: 13px; color: #a6acff; margin-bottom: 14px; }
    .ttd-step h3 { font-size: 16px; font-weight: 750; margin: 0 0 9px; color: #f4f6ff; }
    .ttd-step p, .ttd-info p { font-size: 13px; color: #9fa9bc; line-height: 1.7; margin: 0; }
    .ttd-info { margin-top: 20px; }
    .ttd-info h2 { font-size: 19px; margin: 0 0 10px; }
    .ttd-feedback { margin-top: 20px; color: #dce3ff; background: rgba(95,110,223,.1); border: 1px solid rgba(128,144,245,.19); border-radius: 12px; padding: 13px 16px; line-height: 1.6; }
    .ttd-feedback.error { background: rgba(220,74,91,.09); border-color: rgba(255,114,135,.3); color: #ffc2cd; }
    .ttd-result { margin-top: 24px; padding: 19px; border: 1px solid rgba(146,165,228,.15); border-radius: 16px; background: rgba(5,8,18,.5); }
    .ttd-media { display: flex; align-items: center; gap: 18px; }
    .ttd-cover { width: 91px; height: 118px; object-fit: cover; border-radius: 11px; background: #171a2c; flex: 0 0 auto; }
    .ttd-media-text { min-width: 0; }
    .ttd-media-title { font-size: 16px; font-weight: 770; line-height: 1.5; margin: 0 0 6px; overflow-wrap: anywhere; }
    .ttd-media-meta { font-size: 13px; color: #99a5bc; }
    .ttd-formats { display: flex; flex-wrap: wrap; gap: 11px; margin-top: 20px; }
    .ttd-formats .ttd-btn { flex: 1 1 155px; }
    .ttd-result-heading { font-size: 13px; color: #b8c1d5; font-weight: 720; margin: 24px 0 0; }
    .ttd-save { margin-top: 18px; display: inline-flex; }
    .ttd-hint { color: #9aa4b9; font-size: 12px; margin-top: 10px; }
    [hidden].ttd-result, [hidden].ttd-feedback, [hidden].ttd-save { display: none !important; }
    @media (max-width: 660px) {
        .ttd { padding: 32px 14px 64px; }
        .ttd-panel { border-radius: 19px; padding: 18px; }
        .ttd-steps { grid-template-columns: 1fr; margin-top: 25px; gap: 11px; }
        .ttd-field { flex-wrap: wrap; }
        .ttd-field .ttd-input { flex: 1 1 calc(100% - 130px); }
        .ttd-field .ttd-submit { flex: 1 1 100%; }
        .ttd-field .ttd-paste { flex: 0 0 auto; }
        .ttd-media { gap: 12px; }
        .ttd-cover { width: 75px; height: 100px; }
    }

    /* Mashal Studio — warm brown creator-tools theme (page scoped) */
    .ttd { color:#f5eee7; background:radial-gradient(ellipse 62% 34% at 50% 3%,rgba(139,94,60,.22),transparent 78%),radial-gradient(ellipse 38% 28% at 90% 40%,rgba(92,59,39,.12),transparent 85%); }
    .ttd-back { color:#c6ad98; } .ttd-back:hover { color:#f4dfca; }
    .ttd-kicker { border-color:rgba(190,145,105,.30); background:rgba(115,75,48,.18); color:#dfbd9e; }
    .ttd-pulse { background:#c99a70; box-shadow:0 0 10px rgba(201,154,112,.55); }
    .ttd h1 span { background:linear-gradient(105deg,#f0d7bd 0%,#c99a70 52%,#9b6b49 100%); color:transparent; background-clip:text; -webkit-background-clip:text; }
    .ttd-sub { color:#c4b4a5; }
    .ttd-panel { background:linear-gradient(145deg,rgba(48,34,27,.98),rgba(27,21,18,.99)); border-color:rgba(190,145,105,.24); box-shadow:0 25px 85px rgba(0,0,0,.34),inset 0 1px 0 rgba(255,230,207,.06); }
    .ttd-label { color:#f0e2d5; }
    .ttd-field { background:rgba(18,14,12,.78); border-color:rgba(190,145,105,.30); }
    .ttd-field:focus-within { border-color:#bd8c63; box-shadow:0 0 0 3px rgba(189,140,99,.17); }
    .ttd-input { color:#fff8f1; } .ttd-input::placeholder { color:#927d6d; }
    .ttd-btn { background:linear-gradient(120deg,#a97953,#805638); color:#fff8f1; box-shadow:inset 0 1px 0 rgba(255,235,215,.15); }
    .ttd-btn:hover { filter:brightness(1.12); }
    .ttd-btn:focus-visible { outline:2px solid #e0b58f; outline-offset:3px; }
    .ttd-btn.secondary { background:linear-gradient(145deg,#463329,#33251e); border-color:#73533d; color:#ead8c7; }
    .ttd-btn.secondary:hover { background:linear-gradient(145deg,#59402f,#3e2d23); border-color:#a77a57; }
    .ttd-note { color:#ad9a89; }
    .ttd-step,.ttd-info { border-color:rgba(177,132,94,.22); background:linear-gradient(145deg,rgba(49,36,29,.78),rgba(31,24,20,.78)); }
    .ttd-number { border-color:rgba(190,145,105,.42); color:#d7ad88; background:rgba(120,78,50,.13); }
    .ttd-step h3,.ttd-info h2 { color:#f2e5d9; }
    .ttd-step p,.ttd-info p { color:#c0ad9d; }
    .ttd-feedback { color:#ead5c1; background:rgba(139,94,60,.16); border-color:rgba(190,145,105,.30); }
    .ttd-feedback.error { background:rgba(145,57,48,.16); border-color:rgba(210,115,96,.38); color:#ffd0c5; }
    .ttd-result { border-color:rgba(177,132,94,.28); background:rgba(17,13,11,.58); }
    .ttd-cover { background:#2b211b; }
    .ttd-media-meta,.ttd-result-heading,.ttd-hint { color:#b9a493; }


    /* Final walnut palette: remove the remaining cool blue tones from this page. */
    .ttd {
        color: #f4e8dc !important;
        background:
            radial-gradient(ellipse 70% 38% at 50% 0%, rgba(151, 105, 70, .25), transparent 76%),
            linear-gradient(180deg, #211812 0%, #17110e 58%, #130e0b 100%) !important;
    }
    .ttd h1 { color: #f5e9dd; }
    .ttd h1 span {
        background: linear-gradient(105deg, #f3dfca 0%, #d2a77f 52%, #986b4a 100%) !important;
        -webkit-background-clip: text !important;
        background-clip: text !important;
    }
    .ttd-panel {
        background: linear-gradient(145deg, #38271d 0%, #241912 58%, #1c140f 100%) !important;
        border-color: rgba(195, 151, 112, .34) !important;
    }
    .ttd-field {
        background: #17100c !important;
        border-color: rgba(183, 135, 96, .42) !important;
    }
    .ttd-input { color: #fff7ef !important; }
    .ttd-btn:not(.secondary) {
        background: linear-gradient(135deg, #b08059 0%, #8b5e3c 55%, #68452f 100%) !important;
        border: 1px solid rgba(224, 185, 148, .36) !important;
        color: #fff8f1 !important;
    }
    .ttd-btn.secondary {
        background: linear-gradient(145deg, #59402f, #38271d) !important;
        border-color: #896447 !important;
        color: #f0dfcf !important;
    }
    .ttd-kicker, .ttd-number {
        background: rgba(139, 94, 60, .18) !important;
        border-color: rgba(195, 151, 112, .4) !important;
        color: #e2bd9c !important;
    }
    .ttd-step, .ttd-info {
        background: linear-gradient(145deg, rgba(55, 39, 29, .92), rgba(31, 22, 16, .94)) !important;
        border-color: rgba(177, 132, 94, .3) !important;
    }
    .ttd-step h3, .ttd-info h2, .ttd-label { color: #f3e5d8 !important; }
    .ttd-step p, .ttd-info p, .ttd-sub, .ttd-note { color: #c6b09c !important; }
    .ttd-feedback, .ttd-result {
        background: rgba(25, 17, 12, .88) !important;
        border-color: rgba(177, 132, 94, .36) !important;
        color: #ead7c5 !important;
    }


    /* Hard override: TikTok link/download card must never inherit the global green theme. */
    main.ttd section.ttd-panel,
    main.ttd .ttd-panel {
        background: linear-gradient(145deg, #3b291e 0%, #291b13 58%, #1c130e 100%) !important;
        background-color: #291b13 !important;
        border: 1px solid rgba(195,151,112,.42) !important;
        box-shadow: 0 25px 85px rgba(0,0,0,.38), inset 0 1px 0 rgba(255,230,207,.07) !important;
    }
    main.ttd section.ttd-panel .ttd-field,
    main.ttd .ttd-field {
        background: #17100c !important;
        background-color: #17100c !important;
        border: 1px solid rgba(183,135,96,.48) !important;
    }
    main.ttd section.ttd-panel .ttd-btn.secondary,
    main.ttd .ttd-btn.secondary {
        background: linear-gradient(145deg,#59402f,#38271d) !important;
        background-color: #463126 !important;
        border: 1px solid #896447 !important;
        color: #f0dfcf !important;
    }
    main.ttd section.ttd-panel .ttd-btn:not(.secondary),
    main.ttd .ttd-btn:not(.secondary) {
        background: linear-gradient(135deg,#b08059 0%,#8b5e3c 55%,#68452f 100%) !important;
        background-color: #8b5e3c !important;
        border: 1px solid rgba(224,185,148,.42) !important;
        color: #fff8f1 !important;
    }
    main.ttd section.ttd-panel .ttd-label,
    main.ttd section.ttd-panel .ttd-note {
        color: #ead7c5 !important;
    }


    /* EXPERT EDITORIAL REDESIGN — walnut / champagne, CSS only */
    main.ttd {
        position: relative;
        isolation: isolate;
        padding-top: clamp(42px, 6vw, 76px);
        background:
            radial-gradient(ellipse 52% 25% at 50% 12%, rgba(181,129,87,.19), transparent 78%),
            radial-gradient(ellipse 28% 22% at 8% 52%, rgba(106,70,46,.13), transparent 80%),
            linear-gradient(180deg,#211710 0%,#18110d 48%,#120d0a 100%) !important;
    }
    main.ttd .ttd-shell { max-width: 1160px; }
    main.ttd .ttd-back {
        padding: 9px 14px;
        border: 1px solid rgba(196,157,122,.19);
        border-radius: 999px;
        background: rgba(57,39,28,.48);
        color: #d3b99f !important;
        letter-spacing: .015em;
    }
    main.ttd .ttd-back:hover {
        background: rgba(105,72,49,.48);
        border-color: rgba(213,171,132,.42);
        transform: translateX(-2px);
    }
    main.ttd .ttd-hero { margin-bottom: clamp(28px,4vw,48px); }
    main.ttd .ttd-kicker {
        padding: 9px 17px;
        border: 1px solid rgba(211,169,130,.32) !important;
        background: linear-gradient(110deg,rgba(116,76,49,.34),rgba(57,39,28,.46)) !important;
        color: #e5c7a8 !important;
        box-shadow: inset 0 1px rgba(255,244,232,.06), 0 8px 28px rgba(0,0,0,.14);
        letter-spacing: .13em;
        font-size: 10px;
    }
    main.ttd .ttd-pulse {
        background: #d0a47b !important;
        box-shadow: 0 0 0 4px rgba(208,164,123,.12),0 0 14px rgba(208,164,123,.45) !important;
    }
    main.ttd .ttd h1,
    main.ttd h1 {
        font-size: clamp(43px,7vw,76px);
        letter-spacing: -.065em;
        line-height: .98;
        text-shadow: 0 8px 36px rgba(0,0,0,.25);
    }
    main.ttd .ttd-sub {
        max-width: 690px;
        margin-inline: auto;
        color: #c9b6a4 !important;
        line-height: 1.8;
    }
    main.ttd .ttd-panel {
        position: relative;
        overflow: hidden;
        max-width: 930px;
        padding: clamp(24px,4.6vw,48px);
        border-radius: 30px !important;
        background:
            radial-gradient(ellipse 80% 65% at 100% 0%,rgba(157,108,72,.17),transparent 70%),
            linear-gradient(145deg,#3b291e 0%,#2b1d15 48%,#21160f 100%) !important;
        border: 1px solid rgba(208,165,126,.38) !important;
        box-shadow: 0 32px 90px rgba(0,0,0,.43), inset 0 1px 0 rgba(255,239,222,.10), inset 0 0 0 1px rgba(255,255,255,.018) !important;
    }
    main.ttd .ttd-panel::before {
        content: "";
        position: absolute;
        inset: 0 9% auto;
        height: 1px;
        background: linear-gradient(90deg,transparent,rgba(232,194,158,.68),transparent);
        pointer-events: none;
    }
    main.ttd .ttd-label {
        margin: 0 0 13px 3px;
        color: #f0dfcf !important;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .095em;
        text-transform: uppercase;
    }
    main.ttd .ttd-field {
        gap: 10px;
        padding: 9px;
        border-radius: 19px !important;
        background: linear-gradient(180deg,#17100c,#1d140f) !important;
        border: 1px solid rgba(204,157,116,.42) !important;
        box-shadow: inset 0 2px 8px rgba(0,0,0,.38),0 1px 0 rgba(255,239,220,.035);
        transition: border-color .22s ease, box-shadow .22s ease, transform .22s ease;
    }
    main.ttd .ttd-field:focus-within {
        border-color: rgba(222,178,137,.86) !important;
        box-shadow: 0 0 0 4px rgba(177,126,84,.16),inset 0 2px 8px rgba(0,0,0,.35) !important;
    }
    main.ttd .ttd-input {
        min-height: 56px;
        padding-inline: 16px;
        color: #fff7ee !important;
        font-size: 14px;
        letter-spacing: .01em;
    }
    main.ttd .ttd-input::placeholder { color: #907965 !important; }
    main.ttd .ttd-btn {
        min-height: 50px;
        padding: 0 23px;
        border-radius: 13px !important;
        font-size: 12px;
        font-weight: 850;
        letter-spacing: .045em;
        text-transform: uppercase;
        box-shadow: inset 0 1px 0 rgba(255,241,225,.19),0 8px 20px rgba(0,0,0,.20);
        transition: transform .2s ease,filter .2s ease,box-shadow .2s ease;
    }
    main.ttd .ttd-btn:not(:disabled):hover {
        transform: translateY(-2px);
        filter: brightness(1.12);
        box-shadow: inset 0 1px 0 rgba(255,241,225,.23),0 12px 25px rgba(0,0,0,.28);
    }
    main.ttd .ttd-btn:not(.secondary) {
        min-width: 158px;
        background: linear-gradient(135deg,#c2946c 0%,#a57550 46%,#805538 100%) !important;
        border: 1px solid rgba(237,199,164,.48) !important;
        color: #fffaf5 !important;
    }
    main.ttd .ttd-btn.secondary {
        background: linear-gradient(145deg,#674a36,#493224) !important;
        border: 1px solid rgba(194,148,108,.55) !important;
        color: #f1dfce !important;
    }
    main.ttd .ttd-note {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin: 17px 2px 0;
        padding: 13px 15px;
        border: 1px solid rgba(188,143,105,.18);
        border-radius: 13px;
        background: rgba(18,12,8,.27);
        color: #c7b19d !important;
        font-size: 12px;
        line-height: 1.7;
    }
    main.ttd .ttd-note::before {
        content: "i";
        flex: 0 0 19px;
        width: 19px;
        height: 19px;
        display: grid;
        place-items: center;
        border: 1px solid rgba(210,169,130,.48);
        border-radius: 50%;
        color: #e3bd98;
        font: 700 11px Georgia,serif;
    }
    main.ttd .ttd-feedback,
    main.ttd .ttd-result {
        border-radius: 16px;
        background: rgba(17,12,9,.76) !important;
        border-color: rgba(194,148,108,.32) !important;
        color: #edddce !important;
    }
    main.ttd .ttd-steps { gap: 16px; margin-top: 30px; }
    main.ttd .ttd-step,
    main.ttd .ttd-info {
        position: relative;
        overflow: hidden;
        border-radius: 20px;
        padding: 25px;
        background: linear-gradient(145deg,rgba(58,41,30,.82),rgba(30,21,15,.88)) !important;
        border: 1px solid rgba(188,143,105,.23) !important;
        box-shadow: inset 0 1px 0 rgba(255,240,222,.055),0 15px 40px rgba(0,0,0,.14);
    }
    main.ttd .ttd-step::after,
    main.ttd .ttd-info::after {
        content: "";
        position: absolute;
        top: 0; right: 0;
        width: 90px; height: 90px;
        background: radial-gradient(circle at top right,rgba(198,151,110,.12),transparent 72%);
        pointer-events: none;
    }
    main.ttd .ttd-number {
        width: 39px; height: 39px;
        border-radius: 12px;
        background: linear-gradient(145deg,rgba(164,113,75,.25),rgba(74,49,33,.3)) !important;
        border: 1px solid rgba(208,165,126,.48) !important;
        color: #e2bd9a !important;
    }
    main.ttd .ttd-step h3,
    main.ttd .ttd-info h2 { color: #f2e4d7 !important; letter-spacing: -.02em; }
    main.ttd .ttd-step p,
    main.ttd .ttd-info p { color: #c3ae9b !important; line-height: 1.75; }
    main.ttd .ttd-info { margin-top: 18px; }
    @media (max-width: 660px) {
        main.ttd { padding: 30px 13px 62px; }
        main.ttd .ttd-panel { padding: 19px 15px; border-radius: 22px !important; }
        main.ttd .ttd-field { gap: 8px; }
        main.ttd .ttd-input { min-height: 48px; }
        main.ttd .ttd-field .ttd-paste { min-height: 45px; }
        main.ttd .ttd-field .ttd-submit { min-height: 49px; width: 100%; }
        main.ttd .ttd-steps { margin-top: 24px; }
        main.ttd .ttd-step { padding: 20px; }
    }
    @media (prefers-reduced-motion: reduce) {
        main.ttd .ttd-back, main.ttd .ttd-btn, main.ttd .ttd-field { transition: none; }
    }


    /* Extended studio layout — refined walnut editorial system */
    main.ttd .ttd-shell { max-width: 1200px; }
    main.ttd .ttd-hero { position:relative; padding: 18px 0 10px; }
    main.ttd .ttd-hero:after {
        content:"MS / CREATOR DESK";
        display:block; width:max-content; margin:25px auto 0;
        padding:8px 13px; border-top:1px solid rgba(202,160,121,.32);
        color:#a98a70; font:700 9px/1.2 ui-monospace,monospace;
        letter-spacing:.22em;
    }
    main.ttd .ttd-hero h1 { margin-top:25px; }
    main.ttd .ttd-panel { margin-bottom:22px; }
    main.ttd .ttd-steps { margin-top:25px; }
    main.ttd .ttd-step { min-height:190px; padding:27px 25px; }
    main.ttd .ttd-step h3 { font-size:17px; }
    main.ttd .ttd-info { padding:29px 30px; margin-top:24px; }
    main.ttd .ttd-info h2 { font-size:21px; }
    .ttd-capabilities {
        display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px;
        max-width:930px; margin:0 auto 28px;
    }
    .ttd-capability {
        display:flex; align-items:center; gap:13px; min-height:76px;
        padding:15px 17px; border-radius:16px;
        background:linear-gradient(145deg,rgba(58,41,30,.62),rgba(30,21,15,.72));
        border:1px solid rgba(188,143,105,.23);
        box-shadow:inset 0 1px 0 rgba(255,240,222,.045);
    }
    .ttd-capability-mark {
        display:grid; place-items:center; flex:0 0 35px; height:35px;
        border:1px solid rgba(208,165,126,.38); border-radius:11px;
        color:#dfb991; background:rgba(164,113,75,.15);
        font:700 11px ui-monospace,monospace;
    }
    .ttd-capability strong {
        display:block; color:#f0dfcf; font-size:11px;
        letter-spacing:.075em; text-transform:uppercase;
    }
    .ttd-capability small { display:block; margin-top:4px; color:#b9a28e; font-size:11px; line-height:1.45; }
    .ttd-faq { max-width:930px; margin:22px auto 0; }
    .ttd-faq-head { display:flex; justify-content:space-between; align-items:end; gap:20px; margin-bottom:13px; }
    .ttd-faq-eyebrow { color:#b58d6b; font:700 9px ui-monospace,monospace; letter-spacing:.2em; }
    .ttd-faq h2 { color:#f1e2d4; font-size:clamp(22px,3vw,29px); letter-spacing:-.04em; margin:8px 0 0; }
    .ttd-faq-intro { color:#bda994; font-size:12px; }
    .ttd-faq details {
        margin-top:9px; border:1px solid rgba(188,143,105,.23);
        border-radius:15px; background:linear-gradient(145deg,rgba(54,38,28,.76),rgba(28,20,14,.82));
        overflow:hidden;
    }
    .ttd-faq summary {
        list-style:none; cursor:pointer; padding:17px 19px; color:#edddce;
        font-size:13px; font-weight:750; display:flex; justify-content:space-between; gap:15px;
    }
    .ttd-faq summary::-webkit-details-marker { display:none; }
    .ttd-faq summary:after { content:"＋"; color:#d1a77f; font-size:17px; line-height:1; }
    .ttd-faq details[open] summary:after { content:"−"; }
    .ttd-faq details p { padding:0 19px 18px; margin:0; color:#bda994; font-size:12px; line-height:1.8; }
    .ttd-faq summary:focus-visible { outline:2px solid #c99a70; outline-offset:-3px; border-radius:13px; }
    @media(max-width:700px) {
        .ttd-capabilities { grid-template-columns:1fr; gap:9px; margin-bottom:22px; }
        .ttd-capability { min-height:65px; }
        main.ttd .ttd-step { min-height:0; }
        main.ttd .ttd-info { padding:22px 19px; }
        .ttd-faq-head { display:block; }
        .ttd-faq-intro { margin-top:8px; }
    }


    /* Result / export studio — bespoke editorial media console */
    main.ttd .ttd-result {
        position:relative; overflow:hidden; margin-top:26px;
        padding:clamp(18px,3vw,30px); border-radius:23px !important;
        background:
          radial-gradient(ellipse 70% 55% at 100% 0%,rgba(166,117,78,.15),transparent 72%),
          linear-gradient(145deg,#211710 0%,#17100c 100%) !important;
        border:1px solid rgba(204,159,119,.34) !important;
        box-shadow:inset 0 1px 0 rgba(255,239,222,.07),0 18px 48px rgba(0,0,0,.24);
    }
    main.ttd .ttd-result:before {
        content:""; position:absolute; top:0; left:8%; right:8%; height:1px;
        background:linear-gradient(90deg,transparent,rgba(226,188,151,.65),transparent);
    }
    main.ttd .ttd-result-top,.ttd-format-head {
        display:flex; align-items:center; justify-content:space-between; gap:18px;
    }
    main.ttd .ttd-result-kicker,.ttd-media-label {
        display:block; color:#b68d6a; font:800 9px/1.4 ui-monospace,monospace;
        letter-spacing:.19em;
    }
    main.ttd .ttd-result-title {
        margin:8px 0 0; color:#f0e2d5; font-size:clamp(18px,2.5vw,25px);
        line-height:1.15; letter-spacing:-.045em; font-weight:760;
    }
    main.ttd .ttd-result-title span { color:#c99a70; }
    main.ttd .ttd-result-status {
        display:inline-flex; align-items:center; gap:8px; flex:0 0 auto;
        padding:9px 11px; border:1px solid rgba(177,145,111,.27);
        border-radius:999px; background:rgba(120,83,54,.15);
        color:#d5b697; font:700 8px ui-monospace,monospace; letter-spacing:.11em;
    }
    main.ttd .ttd-result-status i {
        width:6px; height:6px; border-radius:50%; background:#b9a17c;
        box-shadow:0 0 9px rgba(201,170,127,.65);
    }
    main.ttd .ttd-media {
        position:relative; display:grid; grid-template-columns:104px minmax(0,1fr) auto;
        align-items:center; gap:19px; margin-top:23px; padding:16px;
        border:1px solid rgba(193,149,111,.23); border-radius:17px;
        background:linear-gradient(110deg,rgba(75,51,35,.58),rgba(36,25,18,.62));
    }
    main.ttd .ttd-cover-wrap {
        position:relative; width:104px; height:122px; overflow:hidden;
        display:grid; place-items:center; border-radius:11px;
        background:linear-gradient(145deg,#6a4a34,#241811);
        border:1px solid rgba(219,180,143,.25);
    }
    main.ttd .ttd-cover { width:100%; height:100%; object-fit:cover; border-radius:0; }
    main.ttd .ttd-cover[hidden] { display:none !important; }
    main.ttd .ttd-cover-placeholder {
        position:absolute; color:#f1ddc8; font-size:23px; opacity:.72;
        text-shadow:0 2px 12px #160e09; pointer-events:none;
    }
    main.ttd .ttd-cover-wrap:has(.ttd-cover:not([hidden])) .ttd-cover-placeholder { display:none; }
    main.ttd .ttd-cover-tag {
        position:absolute; z-index:2; top:8px; left:8px; padding:5px 7px;
        border-radius:5px; background:rgba(22,14,9,.78); color:#f0d7bd;
        font:800 7px ui-monospace,monospace; letter-spacing:.12em;
    }
    main.ttd .ttd-media-text { min-width:0; }
    main.ttd .ttd-media-label { margin-bottom:9px; color:#a98769; }
    main.ttd .ttd-media-title {
        margin:0 0 8px; color:#f4e7db; font-size:15px; line-height:1.5;
        font-weight:750; letter-spacing:-.015em; overflow-wrap:anywhere;
    }
    main.ttd .ttd-media-meta { color:#bda58f; font-size:11px; letter-spacing:.025em; }
    main.ttd .ttd-media-index {
        align-self:start; color:rgba(211,174,139,.55);
        font:italic 24px Georgia,serif;
    }
    main.ttd .ttd-format-head { margin:25px 1px 12px; align-items:end; }
    main.ttd .ttd-result-heading {
        margin:6px 0 0; color:#f0dfd0; font-size:16px;
        font-weight:760; letter-spacing:-.025em;
    }
    main.ttd .ttd-format-count {
        color:#9e8269; font:700 8px ui-monospace,monospace;
        letter-spacing:.13em; text-align:right;
    }
    main.ttd .ttd-formats { display:grid; grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); gap:10px; margin-top:0; }
    main.ttd .ttd-formats .ttd-btn {
        position:relative; justify-content:space-between; min-height:67px;
        padding:13px 15px; border-radius:13px !important;
        text-align:left; font-size:10px; letter-spacing:.08em;
        background:linear-gradient(145deg,#4b3526,#2c1e15) !important;
        border:1px solid rgba(194,148,108,.34) !important;
        box-shadow:inset 0 1px 0 rgba(255,239,222,.06);
    }
    main.ttd .ttd-formats .ttd-btn:after {
        content:"↗"; color:#d8b18d; font-size:15px; font-weight:400;
    }
    main.ttd .ttd-formats .ttd-btn:hover {
        border-color:rgba(223,181,140,.72) !important;
        background:linear-gradient(145deg,#684832,#3b281b) !important;
    }
    main.ttd .ttd-save {
        width:100%; margin-top:15px; min-height:54px;
        justify-content:center; border-radius:13px !important;
    }
    main.ttd .ttd-hint {
        padding:10px 12px; border-left:2px solid #a77a57;
        background:rgba(139,94,60,.11); color:#c4ad98 !important;
        line-height:1.7;
    }
    @media(max-width:600px) {
        main.ttd .ttd-result { padding:17px 13px; border-radius:19px !important; }
        main.ttd .ttd-result-top { align-items:flex-start; flex-direction:column; gap:12px; }
        main.ttd .ttd-media { grid-template-columns:78px minmax(0,1fr); gap:13px; padding:11px; }
        main.ttd .ttd-cover-wrap { width:78px; height:100px; }
        main.ttd .ttd-media-index { display:none; }
        main.ttd .ttd-media-title { font-size:13px; }
        main.ttd .ttd-format-count { display:none; }
        main.ttd .ttd-formats { grid-template-columns:1fr; }
        main.ttd .ttd-formats .ttd-btn { min-height:58px; }
    }


    /* ART DIRECTION 02 — editorial extraction suite */
    main.ttd{
      --ink:#160f0b;--panel:#241810;--panel2:#302116;--line:rgba(207,166,126,.25);
      min-height:100vh;padding:34px clamp(14px,4vw,54px) 110px!important;
      background:
        linear-gradient(90deg,transparent 0,transparent calc(50% - .5px),rgba(194,148,108,.045) 50%,transparent calc(50% + .5px)),
        radial-gradient(ellipse at 50% 12%,rgba(164,112,72,.19),transparent 42%),
        linear-gradient(180deg,#1d140e 0%,#120c08 100%)!important;
    }
    main.ttd .ttd-shell{max-width:1320px}
    main.ttd .ttd-back{font:700 9px ui-monospace,monospace;letter-spacing:.16em;text-transform:uppercase;border-radius:2px;background:transparent;border:0;border-bottom:1px solid var(--line);padding:10px 0;color:#c5a487!important}
    main.ttd .ttd-hero{max-width:none;text-align:left;display:grid;grid-template-columns:minmax(0,1.3fr) minmax(230px,.7fr);align-items:end;column-gap:5vw;margin:clamp(48px,8vw,108px) 0 42px;padding-bottom:30px;border-bottom:1px solid var(--line);position:relative}
    main.ttd .ttd-hero:before{content:"MS—TOOL / 004";position:absolute;top:-35px;left:0;color:#98785d;font:700 9px ui-monospace,monospace;letter-spacing:.2em}
    main.ttd .ttd-kicker{grid-column:1/-1;justify-self:start;margin-bottom:24px;border-radius:2px;padding:8px 11px;font-size:9px;letter-spacing:.19em}
    main.ttd .ttd-hero h1{font-family:Georgia,'Times New Roman',serif;font-size:clamp(58px,9vw,124px)!important;font-weight:400!important;letter-spacing:-.085em!important;line-height:.82!important;margin:0!important;max-width:820px}
    main.ttd .ttd-hero h1 span{font-style:italic;font-weight:400}
    main.ttd .ttd-sub{justify-self:end;max-width:360px;margin:0 0 5px!important;font-size:13px;line-height:1.9;text-align:left;color:#c0a991!important}
    main.ttd .ttd-panel{max-width:none!important;display:grid;grid-template-columns:minmax(0,1fr) 250px;column-gap:34px;align-items:start;padding:clamp(22px,3vw,42px)!important;border-radius:3px!important;background:linear-gradient(130deg,#342319,#21160f 72%)!important;border:1px solid rgba(202,157,116,.36)!important;box-shadow:0 34px 90px rgba(0,0,0,.4),inset 0 1px rgba(255,235,214,.08)!important}
    main.ttd #ttd-form{grid-column:1;grid-row:1}
    main.ttd .ttd-note{grid-column:1;grid-row:2;margin-top:12px}
    main.ttd #ttd-feedback,main.ttd #ttd-result{grid-column:1/-1}
    main.ttd .ttd-panel:after{content:"PRIVATE MEDIA\A WORKFLOW";white-space:pre;grid-column:2;grid-row:1/3;align-self:stretch;display:flex;align-items:center;justify-content:center;text-align:center;border-left:1px solid var(--line);padding:20px;color:#98785e;font:italic 24px/1.5 Georgia,serif;letter-spacing:-.04em}
    main.ttd .ttd-label{font:700 9px ui-monospace,monospace!important;letter-spacing:.19em!important;color:#d9b795!important}
    main.ttd .ttd-field{border-radius:2px!important;padding:7px!important;background:#140e0a!important;border-color:rgba(202,157,116,.42)!important}
    main.ttd .ttd-input{font:13px ui-monospace,monospace!important;min-height:59px!important}
    main.ttd .ttd-btn{border-radius:2px!important;letter-spacing:.14em!important;font:800 9px ui-monospace,monospace!important;min-height:49px}
    main.ttd .ttd-btn:not(.secondary){background:linear-gradient(110deg,#c59b72,#8c5e3d)!important}
    main.ttd .ttd-btn.secondary{background:#38271b!important;border-color:#78583e!important}
    main.ttd .ttd-note{background:transparent!important;border:0!important;padding:8px 0!important;font-size:11px!important}
    main.ttd .ttd-note:before{border-radius:2px!important}
    main.ttd .ttd-capabilities{max-width:none;margin:17px 0 70px;display:grid;grid-template-columns:repeat(3,1fr);border-top:1px solid var(--line);border-bottom:1px solid var(--line);background:rgba(39,26,17,.42)}
    main.ttd .ttd-capability{padding:21px 24px;min-height:88px;border-right:1px solid var(--line);display:flex;align-items:center;gap:15px}
    main.ttd .ttd-capability:last-child{border-right:0}
    main.ttd .ttd-capability-mark{font:italic 23px Georgia,serif;color:#c99c73}
    main.ttd .ttd-capability strong{font:700 11px ui-monospace,monospace;letter-spacing:.08em;text-transform:uppercase;color:#f0dfcf}
    main.ttd .ttd-capability small{color:#aa927b;font-size:10px}
    main.ttd .ttd-steps{grid-template-columns:repeat(3,minmax(0,1fr));gap:0;margin:0 0 24px;border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
    main.ttd .ttd-step{border:0!important;border-right:1px solid var(--line)!important;border-radius:0!important;background:transparent!important;box-shadow:none!important;padding:28px 25px!important}
    main.ttd .ttd-step:last-child{border-right:0!important}
    main.ttd .ttd-number{border-radius:2px!important;background:transparent!important}
    main.ttd .ttd-step h3{font:italic 21px Georgia,serif!important}
    main.ttd .ttd-step p{font-size:11px!important}
    main.ttd .ttd-info{border-radius:2px!important;background:#241810!important;padding:28px 30px!important}
    main.ttd .ttd-info h2{font:italic 25px Georgia,serif!important}
    main.ttd .ttd-faq{max-width:none;margin-top:70px}
    main.ttd .ttd-faq h2{font:italic 34px Georgia,serif;letter-spacing:-.05em}
    main.ttd .ttd-faq details{border-radius:2px!important;background:rgba(39,26,17,.6)!important}
    main.ttd .ttd-faq summary{font:600 12px ui-monospace,monospace;letter-spacing:.02em}
    /* Result view: gallery-led, not a generic download card */
    main.ttd .ttd-result{border-radius:2px!important;padding:clamp(18px,3vw,34px)!important;background:linear-gradient(135deg,#261a12,#130d09)!important}
    main.ttd .ttd-result-top{padding-bottom:22px;border-bottom:1px solid var(--line)}
    main.ttd .ttd-result-title{font:italic 31px Georgia,serif!important;letter-spacing:-.045em!important}
    main.ttd .ttd-result-status{border-radius:2px!important}
    main.ttd .ttd-media{grid-template-columns:minmax(120px,190px) minmax(0,1fr) auto!important;gap:25px!important;padding:20px!important;margin-top:22px!important;border-radius:2px!important;background:linear-gradient(110deg,rgba(86,57,37,.55),rgba(30,20,13,.4))!important}
    main.ttd .ttd-cover-wrap{width:100%!important;height:220px!important;border-radius:2px!important}
    main.ttd .ttd-media-label{font:700 9px ui-monospace,monospace!important;letter-spacing:.2em!important}
    main.ttd .ttd-media-title{font:italic clamp(20px,3vw,30px) Georgia,serif!important;line-height:1.22!important}
    main.ttd .ttd-media-meta{font:10px ui-monospace,monospace!important}
    main.ttd .ttd-media-index{font:italic 42px Georgia,serif!important;color:#b38a66!important}
    main.ttd .ttd-format-head{margin-top:30px!important;padding-top:20px;border-top:1px solid var(--line)}
    main.ttd .ttd-result-heading{font:italic 23px Georgia,serif!important}
    main.ttd .ttd-formats{grid-template-columns:repeat(auto-fit,minmax(190px,1fr))!important;gap:8px!important}
    main.ttd .ttd-formats .ttd-btn{min-height:76px!important;padding:18px!important;border-radius:2px!important;background:linear-gradient(135deg,#4a3322,#2b1d13)!important;text-transform:none!important;font:700 10px ui-monospace,monospace!important;letter-spacing:.12em!important}
    main.ttd .ttd-formats .ttd-btn:after{font-size:19px;color:#e0bb98}
    main.ttd .ttd-save{border-radius:2px!important}
    @media(max-width:760px){
      main.ttd .ttd-hero{grid-template-columns:1fr;gap:18px;margin-top:65px}
      main.ttd .ttd-hero h1{font-size:clamp(55px,15vw,86px)!important}
      main.ttd .ttd-sub{justify-self:start;max-width:520px}
      main.ttd .ttd-panel{grid-template-columns:1fr}
      main.ttd .ttd-panel:after{display:none}
      main.ttd .ttd-capabilities{grid-template-columns:1fr;margin-bottom:42px}
      main.ttd .ttd-capability{border-right:0;border-bottom:1px solid var(--line);padding:15px 18px;min-height:68px}
      main.ttd .ttd-capability:last-child{border-bottom:0}
      main.ttd .ttd-steps{grid-template-columns:1fr}
      main.ttd .ttd-step{border-right:0!important;border-bottom:1px solid var(--line)!important;padding:22px 18px!important}
      main.ttd .ttd-step:last-child{border-bottom:0!important}
      main.ttd .ttd-media{grid-template-columns:90px minmax(0,1fr)!important;gap:14px!important;padding:12px!important}
      main.ttd .ttd-cover-wrap{height:122px!important}
      main.ttd .ttd-media-index{display:none}
      main.ttd .ttd-result-top{align-items:flex-start}
      main.ttd .ttd-result-status{font-size:7px}
      main.ttd .ttd-formats{grid-template-columns:1fr!important}
    }
    @media(prefers-reduced-motion:no-preference){
      main.ttd .ttd-hero h1{animation:ttdReveal .75s cubic-bezier(.2,.7,.2,1) both}
      @keyframes ttdReveal{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}
    }

</style>
@endpush

@section('content')
<main class="ttd">
    <div class="ttd-shell">
        <a href="{{ route('live-counts.index') }}" class="ttd-back">← {{ __('Terug naar Live Counts') }}</a>
        <div class="ttd-hero">
            <span class="ttd-kicker"><i class="ttd-pulse"></i> Mashal Studio · Creator tools</span>
            <h1>TikTok <span>Downloader.</span></h1>
            <p class="ttd-sub">{{ __('Plak de link van een openbare TikTok-post. Bekijk de beschikbare opties en download een MP4-video, MP3-audio of foto’s wanneer beschikbaar.') }}</p>
        </div>

        <section class="ttd-panel" aria-label="TikTok download tool">
            <form id="ttd-form">
                <label class="ttd-label" for="ttd-url">{{ __('TikTok videolink') }}</label>
                <div class="ttd-field">
                    <input class="ttd-input" id="ttd-url" name="url" type="text" inputmode="url" autocomplete="off" spellcheck="false" required placeholder="https://www.tiktok.com/@creator/video/..." maxlength="2000">
                    <button class="ttd-btn secondary ttd-paste" id="ttd-paste" type="button">{{ __('Plakken') }}</button>
                    <button class="ttd-btn ttd-submit" id="ttd-analyze" type="submit">{{ __('Download') }} <span aria-hidden="true">→</span></button>
                </div>
            </form>
            <p class="ttd-note">{{ __('Ondersteunt openbare TikTok-video- en fotolinks, inclusief vm.tiktok.com en vt.tiktok.com. Geen account of API-sleutel nodig.') }}</p>
            <div class="ttd-feedback" role="status" aria-live="polite" id="ttd-feedback" hidden></div>
            <div class="ttd-result" id="ttd-result" hidden>
                <div class="ttd-result-top">
                    <div><span class="ttd-result-kicker">MEDIA ANALYSIS / COMPLETE</span><h2 class="ttd-result-title">Your download is ready to prepare<span>.</span></h2></div>
                    <span class="ttd-result-status"><i></i> LINK VERIFIED</span>
                </div>
                <div class="ttd-media">
                    <div class="ttd-cover-wrap">
                        <span class="ttd-cover-tag">TIKTOK</span>
                        <img class="ttd-cover" id="ttd-cover" alt="TikTok preview" hidden>
                        <span class="ttd-cover-placeholder" aria-hidden="true">▶</span>
                    </div>
                    <div class="ttd-media-text">
                        <span class="ttd-media-label">SOURCE VIDEO</span>
                        <p class="ttd-media-title" id="ttd-title"></p>
                        <span class="ttd-media-meta" id="ttd-meta"></span>
                    </div>
                    <span class="ttd-media-index">01</span>
                </div>
                <div class="ttd-format-head">
                    <div><span class="ttd-result-kicker">EXPORT OPTIONS</span><div class="ttd-result-heading">{{ __('Kies je downloadformaat') }}</div></div>
                    <span class="ttd-format-count">AVAILABLE FORMATS</span>
                </div>
                <div class="ttd-formats" id="ttd-formats"></div>
                <a class="ttd-btn ttd-save" id="ttd-save" hidden>{{ __('Bestand opslaan') }} ↓</a>
                <p class="ttd-hint" id="ttd-save-hint" hidden>{{ __('Op iPhone: tik op Bestand opslaan. Kies vervolgens Bewaar in Bestanden indien Safari dit vraagt.') }}</p>
            </div>
        </section>

        <div class="ttd-capabilities" aria-label="Downloader eigenschappen">
            <div class="ttd-capability"><span class="ttd-capability-mark">01</span><div><strong>Publieke links</strong><small>Voor openbaar beschikbare TikTok-posts</small></div></div>
            <div class="ttd-capability"><span class="ttd-capability-mark">02</span><div><strong>Meerdere formaten</strong><small>MP4, MP3 en foto's wanneer beschikbaar</small></div></div>
            <div class="ttd-capability"><span class="ttd-capability-mark">03</span><div><strong>Direct opslaan</strong><small>Bewaar het resultaat op je eigen apparaat</small></div></div>
        </div>

        <div class="ttd-steps">
            <article class="ttd-step"><span class="ttd-number">01</span><h3>{{ __('Kopieer de TikTok-link') }}</h3><p>{{ __('Open TikTok, kies de openbare video en tik op Delen → Link kopiëren.') }}</p></article>
            <article class="ttd-step"><span class="ttd-number">02</span><h3>{{ __('Plak en analyseer') }}</h3><p>{{ __('Plak de link hierboven. We tonen de beschikbare bestandsformaten, zonder verzonnen kwaliteitsopties.') }}</p></article>
            <article class="ttd-step"><span class="ttd-number">03</span><h3>{{ __('Download je bestand') }}</h3><p>{{ __('Kies MP4, MP3 of foto’s als ZIP als deze beschikbaar zijn en bewaar het bestand op je apparaat.') }}</p></article>
        </div>

        <div class="ttd-info">
            <h2>{{ __('Hoe werkt dit?') }}</h2>
            <p>{{ __('Mashal Studio gebruikt een eigen downloader voor publiek toegankelijke TikTok-media. Beschikbare kwaliteit en een versie zonder watermerk hangen af van de oorspronkelijke TikTok-bron. Sommige posts of geluiden zijn technisch niet beschikbaar. Download alleen materiaal waarvoor je toestemming of gebruiksrechten hebt. Mashal Studio is niet verbonden aan TikTok of SSSTik.') }}</p>
        </div>

        <section class="ttd-faq" aria-label="Veelgestelde vragen">
            <div class="ttd-faq-head">
                <div><span class="ttd-faq-eyebrow">GOOD TO KNOW / 04</span><h2>Veelgestelde vragen</h2></div>
                <p class="ttd-faq-intro">Helder uitgelegd, zonder kleine lettertjes.</p>
            </div>
            <details><summary>Waarom werkt niet iedere TikTok-link?</summary><p>Alleen openbare posts die technisch bereikbaar zijn, kunnen worden verwerkt. Privéaccounts, verwijderde posts, regiobeperkingen of tijdelijk geblokkeerde bronnen kunnen een download verhinderen.</p></details>
            <details><summary>Welke kwaliteit kan ik downloaden?</summary><p>Je ziet alleen formaten die voor de gekozen post beschikbaar zijn. HD of een versie zonder watermerk is niet voor iedere video gegarandeerd.</p></details>
            <details><summary>Waar vind ik mijn download op iPhone?</summary><p>Tik op Bestand opslaan. Als Safari daarom vraagt, kies je Bewaar in Bestanden. Daarna vind je het bestand terug in de Bestanden-app.</p></details>
        </section>
    </div>
</main>
@endsection

@push('scripts')
<script>
(function () {
    'use strict';
    var form = document.getElementById('ttd-form');
    if (!form) return;
    var input = document.getElementById('ttd-url');
    var feedback = document.getElementById('ttd-feedback');
    var result = document.getElementById('ttd-result');
    var analyzeButton = document.getElementById('ttd-analyze');
    var formats = document.getElementById('ttd-formats');
    var save = document.getElementById('ttd-save');
    var saveHint = document.getElementById('ttd-save-hint');
    var currentToken = null;
    var polling = null;
    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var csrf = csrfMeta ? csrfMeta.getAttribute('content') : @json(csrf_token());
    var analyzeUrl = @json(route('tiktok-downloader.analyze'));
    var prepareUrl = @json(route('tiktok-downloader.prepare'));
    var labelMap = {
        video_hd: 'HD MP4 ↓',
        video: 'MP4 video ↓',
        audio: 'MP3 audio ↓',
        photos: "Foto's (ZIP) ↓"
    };
    function showMessage(message, error) {
        feedback.textContent = message;
        feedback.classList.toggle('error', !!error);
        feedback.hidden = !message;
    }
    function resetDownload() {
        if (polling) clearTimeout(polling);
        polling = null;
        currentToken = null;
        result.hidden = true;
        formats.replaceChildren();
        save.hidden = true;
        save.removeAttribute('href');
        saveHint.hidden = true;
    }
    function busy(value) {
        analyzeButton.disabled = value;
        input.disabled = value;
        document.getElementById('ttd-paste').disabled = value;
        formats.querySelectorAll('button').forEach(function (button) { button.disabled = value; });
    }
    async function refreshCsrfToken() {
        var response = await fetch(window.location.pathname + window.location.search, {
            method: 'GET',
            credentials: 'same-origin',
            cache: 'no-store',
            headers: {'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest'}
        });

        if (!response.ok) return false;

        var html = await response.text();
        var parsed = new DOMParser().parseFromString(html, 'text/html');
        var freshMeta = parsed.querySelector('meta[name="csrf-token"]');
        var freshToken = freshMeta ? freshMeta.getAttribute('content') : null;

        if (!freshToken) return false;

        csrf = freshToken;
        if (csrfMeta) csrfMeta.setAttribute('content', freshToken);
        return true;
    }

    async function request(url, body, retryAfterRefresh) {
        var response = await fetch(url, {
            method: body ? 'POST' : 'GET',
            credentials: 'same-origin',
            cache: 'no-store',
            headers: Object.assign(
                {'Accept': 'application/json'},
                body ? {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf} : {}
            ),
            body: body ? JSON.stringify(body) : undefined
        });

        if (response.status === 419 && body && retryAfterRefresh !== false) {
            var refreshed = false;
            try { refreshed = await refreshCsrfToken(); } catch (_) { refreshed = false; }

            if (refreshed) {
                return request(url, body, false);
            }

            throw new Error('Je sessie is verlopen. Vernieuw de pagina en probeer opnieuw.');
        }

        var data;
        try { data = await response.json(); }
        catch (_) { throw new Error('De aanvraag kon niet worden verwerkt. Probeer het opnieuw.'); }

        if (!response.ok) {
            if (response.status === 419) {
                throw new Error('Je sessie is vernieuwd. Tik nog een keer op Download.');
            }
            throw new Error(data.message || 'Dat lukte niet. Probeer het zo opnieuw.');
        }

        return data;
    }
    function render(data) {
        currentToken = data.token;
        document.getElementById('ttd-title').textContent = data.title || 'TikTok video';
        var meta = [];
        if (data.creator) meta.push(data.creator);
        if (Number.isFinite(data.duration)) meta.push(Math.floor(data.duration / 60) + ':' + String(data.duration % 60).padStart(2, '0'));
        if (data.photo_count) meta.push(data.photo_count + ' foto’s');
        document.getElementById('ttd-meta').textContent = meta.join(' · ') || 'Publieke TikTok-post';
        var cover = document.getElementById('ttd-cover');
        cover.hidden = !data.thumbnail;
        if (data.thumbnail && /^https:\/\//i.test(data.thumbnail)) cover.src = data.thumbnail;
        else cover.removeAttribute('src');
        formats.replaceChildren();
        (data.modes || []).forEach(function (mode) {
            if (!labelMap[mode]) return;
            var button = document.createElement('button');
            button.className = 'ttd-btn secondary';
            button.type = 'button';
            button.textContent = labelMap[mode];
            button.addEventListener('click', function () { prepare(mode); });
            formats.append(button);
        });
        result.hidden = false;
    }
    async function prepare(mode) {
        if (!currentToken) return;
        busy(true);
        save.hidden = true;
        saveHint.hidden = true;
        showMessage('Bestand wordt voorbereid…', false);
        try {
            var response = await request(prepareUrl, {token: currentToken, format: mode});
            await check(response.status_url, 0);
        } catch (error) {
            showMessage(error.message, true);
            busy(false);
        }
    }
    async function check(url, attempts) {
        if (attempts > 120) {
            busy(false);
            showMessage('De download duurt te lang. Probeer het opnieuw.', true);
            return;
        }
        try {
            var response = await request(url);
            if (response.status === 'ready' && response.download_url) {
                busy(false);
                showMessage('Je bestand staat klaar. Tik op Bestand opslaan.', false);
                save.href = response.download_url;
                save.hidden = false;
                saveHint.hidden = false;
                save.focus();
                return;
            }
            if (response.status === 'failed') throw new Error(response.message || 'Download mislukt.');
            showMessage(attempts < 3 ? 'Video wordt opgehaald…' : 'Download wordt voorbereid, dit kan even duren…', false);
            polling = setTimeout(function () { check(url, attempts + 1); }, 1800);
        } catch (error) {
            busy(false);
            showMessage(error.message, true);
        }
    }
    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        resetDownload();
        busy(true);
        showMessage('Openbare TikTok-post wordt geanalyseerd…', false);
        try {
            var response = await request(analyzeUrl, {url: input.value.trim()});
            render(response);
            showMessage('Video gevonden. Kies het formaat dat je wilt opslaan.', false);
        } catch (error) {
            showMessage(error.message, true);
        } finally {
            busy(false);
        }
    });
    document.getElementById('ttd-paste').addEventListener('click', async function () {
        try {
            input.value = await navigator.clipboard.readText();
            input.focus();
        } catch (_) {
            showMessage('Plakken is geblokkeerd. Houd het tekstveld ingedrukt en kies Plak.', true);
            input.focus();
        }
    });
})();
</script>
@endpush

@extends('layouts.site-layout')

@section('title', 'YouTube Downloader | Mashal Studio')
@section('meta_description', 'Analyseer openbare YouTube-video’s en download beschikbare MP4-resoluties of MP3-audio.')

@push('styles')
<style>
.ytd-page{background:radial-gradient(ellipse 58% 30% at 50% 2%,rgba(151,105,70,.24),transparent 78%),linear-gradient(180deg,#211710,#18110d 52%,#120d0a)!important;color:#f4e8dc!important;padding:48px 20px 90px!important}
.ytd-wrap{max-width:1160px!important;margin:0 auto!important}.ytd-hero{text-align:center!important;max-width:800px!important;margin:0 auto 38px!important}
.ytd-title{color:#f5e9dd!important;font-size:clamp(43px,7vw,76px)!important;font-weight:850!important;letter-spacing:-.065em!important}.ytd-title span{background:linear-gradient(105deg,#f3dfca,#d2a77f 52%,#986b4a)!important;-webkit-background-clip:text!important;background-clip:text!important;color:transparent!important}
.ytd-hero .ytd-pill,.ytd-panel .ytd-pill{background:rgba(116,76,49,.24)!important;border:1px solid rgba(211,169,130,.32)!important;color:#e5c7a8!important}
.ytd-sub{color:#c9b6a4!important;line-height:1.8!important}
.ytd-panel{position:relative!important;overflow:hidden!important;max-width:930px!important;padding:clamp(22px,4vw,42px)!important;border:1px solid rgba(208,165,126,.38)!important;border-radius:26px!important;background:radial-gradient(ellipse 80% 65% at 100% 0%,rgba(157,108,72,.17),transparent 70%),linear-gradient(145deg,#3b291e,#2b1d15 48%,#21160f)!important;box-shadow:0 32px 90px #0006,inset 0 1px 0 rgba(255,239,222,.09)!important}
.ytd-panel h2{color:#f3e5d8!important}.ytd-input{background:linear-gradient(180deg,#17100c,#1d140f)!important;border:1px solid rgba(204,157,116,.42)!important;border-radius:14px!important;color:#fff7ee!important}.ytd-input::placeholder{color:#907965!important}.ytd-input:focus{border-color:#deb289!important;box-shadow:0 0 0 4px rgba(177,126,84,.16)!important}
.ytd-btn,.yd-download{background:linear-gradient(135deg,#b08059,#8b5e3c 55%,#68452f)!important;border:1px solid rgba(224,185,148,.38)!important;color:#fff8f1!important;border-radius:13px!important;font-weight:850!important}.ytd-utility{background:linear-gradient(145deg,#59402f,#38271d)!important;border:1px solid #896447!important;color:#f0dfcf!important;border-radius:13px!important}
.ytd-hint,.ytd-status,.yd-review{color:#c6ad98!important}.ytd-error.show{background:rgba(145,57,48,.16)!important;border-color:rgba(210,115,96,.38)!important;color:#ffd0c5!important}
.ytd-result{border-top:1px solid rgba(208,165,126,.22)!important}.yd-video-image{border:1px solid rgba(208,165,126,.25)!important;border-radius:17px!important}.yd-title{color:#f5e9dd!important}.yd-stat{background:rgba(17,12,9,.5)!important;border:1px solid rgba(208,165,126,.2)!important;color:#d3b99f!important}.yd-select-wrap select{background:#17100c!important;color:#f5e9dd!important;border:1px solid rgba(208,165,126,.28)!important}.yd-download-card{background:rgba(17,12,9,.55)!important;border:1px solid rgba(208,165,126,.2)!important}.yd-download-info{color:#ead7c5!important}.yd-process{background:rgba(139,94,60,.25)!important;color:#e2bd9c!important}.yd-another{background:linear-gradient(145deg,#59402f,#38271d)!important;border:1px solid rgba(208,165,126,.25)!important;color:#f0dfcf!important}
.ytd-info{background:rgba(39,26,17,.42)!important;border-color:rgba(208,165,126,.22)!important}.ytd-info article{border-color:rgba(208,165,126,.2)!important;background:transparent!important}.ytd-info strong{color:#f0dfcf!important}.ytd-info span,.ytd-faq p,.ytd-note{color:#c0ad9d!important}.ytd-faq details{background:rgba(39,26,17,.6)!important;border-color:rgba(208,165,126,.2)!important}.ytd-faq summary{color:#f0dfcf!important}
#ytd-file-name{color:#f5e9dd!important}#ytd-file-meta{color:#b9a493!important}#ytd-file-format,#ytd-file-quality{background:#17100c!important;color:#fff7ee!important;border:1px solid rgba(204,157,116,.42)!important}
@media(max-width:700px){.ytd-page{padding:30px 14px 65px!important}.ytd-hero{text-align:left!important;margin-bottom:26px!important}.ytd-sub{margin:0!important}.ytd-panel{padding:19px!important;border-radius:20px!important}.ytd-info{grid-template-columns:1fr!important}.ytd-info article{border-right:0!important;border-bottom:1px solid rgba(208,165,126,.2)!important;padding:15px 17px!important}.yd-download-card{align-items:stretch!important;flex-direction:column!important}.yd-download{width:100%!important}}
</style>
@endpush

@section('content')

<main class="ytd-page"><div class="ytd-wrap">
<header class="ytd-hero"><div class="ytd-pill">MASHAL STUDIO · VIDEO TOOLS</div><h1 class="ytd-title">YouTube Video Downloader</h1><p class="ytd-sub">Plak een openbare YouTube-link. Bekijk de werkelijk beschikbare kwaliteiten en start je MP4- of MP3-download direct vanuit Mashal Studio.</p></header>
<section class="ytd-panel" aria-label="YouTube downloader"><h2 style="margin:0 0 16px;color:#f5f6fa;font-size:clamp(21px,3vw,28px)">Download a YouTube video</h2>
<form id="ytd-form">@csrf<div class="ytd-inputrow"><label for="ytd-url" style="display:block;position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0)">YouTube link</label><input class="ytd-input" id="ytd-url" type="url" placeholder="YouTube link" autocomplete="url" required><button class="ytd-utility" id="ytd-paste" type="button">Plakken</button><button class="ytd-utility" id="ytd-clear" type="button">Wissen</button><button class="ytd-btn" id="ytd-submit" type="submit">Download</button></div><p class="ytd-hint">Videos, Shorts and YouTube Music links work. Paste the link, then press Download.</p><p class="ytd-hint" style="text-align:center;margin-top:14px"></p></form>
<p class="ytd-error" id="ytd-error" role="alert"></p>
<div id="ytd-entry-stage"><p class="ytd-hint" style="margin:15px 2px 0;text-align:center">Free · No signup · Download now</p></div>
<div class="ytd-result" id="ytd-result">
 <div class="yd-card">
  <div class="yd-review">MASHAL STUDIO <span>· MEDIA ANALYSIS / COMPLETE</span></div>
  <div class="yd-video-image"><img id="ytd-preview-image" alt="Videominiatuur" loading="lazy"><span class="yd-play">▶</span></div>
  <h2 class="yd-title" id="ytd-video-title"></h2>
  <div class="yd-stats" id="ytd-stats"></div>
  <label class="yd-select-wrap"><span class="yd-sr">Kies videokwaliteit</span><select id="ytd-quality-select" aria-label="Videokwaliteit"></select><span class="yd-chevron">⌄</span></label>
  <div class="yd-download-card"><div class="yd-download-info"><span class="yd-process" id="ytd-process">Needs processing</span><span id="ytd-format-description">MP4 · HD</span></div><button class="yd-download" id="ytd-card-download" type="button">↓ Download</button></div>
  <p class="ytd-status" id="ytd-status" aria-live="polite"></p>
  <button type="button" class="yd-another" id="ytd-another">↗　Download another video</button>
 </div>
</div>
</section>
<section class="ytd-info"><article><strong>1. Link plakken</strong><span>Gebruik een YouTube- of Shorts-link.</span></article><article><strong>2. Kwaliteit ophalen</strong><span>De backend leest de beschikbare streamformaten uit.</span></article><article><strong>3. Downloaden</strong><span>Kies een echte beschikbare resolutie of MP3-audio.</span></article></section>

<section class="ytd-panel" style="margin:22px auto 0" aria-label="Eigen videobestand converteren">
 <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px"><span class="ytd-pill">MASHAL STUDIO · LOCAL FILE</span></div>
 <h2 style="margin:12px 0 8px;color:#f5f6fa;font-size:clamp(21px,4vw,29px);letter-spacing:-.035em">Download je eigen videobestand</h2>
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
 <div class="ytd-pill">YTDOWN-STYLE · NOTICES</div>
 <h2 style="margin:13px 0 9px;color:#f5f6fa;font-size:clamp(21px,4vw,29px)">Best YouTube Downloader</h2>
 <p class="ytd-sub" style="text-align:left;margin:0">Mashal Studio biedt een eenvoudige downloader-interface voor video’s en audio. Plak een link, controleer de beschikbare formaten en kies zelf de kwaliteit. De werkelijke opties zijn afhankelijk van de bron en de technische beschikbaarheid.</p>
 <div class="ytd-info" style="margin-top:18px">
  <article><strong>Fast and simple</strong><span>Geen account of aparte software nodig om de link te analyseren.</span></article>
  <article><strong>Android and iOS</strong><span>De pagina past zich aan mobiele telefoons, tablets en desktop aan.</span></article>
  <article><strong>HD video options</strong><span>Beschikbare resoluties worden uit de broninformatie gelezen; niet iedere video biedt dezelfde kwaliteit.</span></article>
 </div>
 <h3 style="margin:25px 0 12px;color:#f5f6fa;font-size:18px">Frequently Asked Questions</h3>
 <div class="ytd-faq">
  <details><summary>Where are downloads saved?</summary><p>Downloads worden doorgaans opgeslagen in de standaard Downloads-map van je browser of apparaat. Op iPhone kun je ze terugvinden in Bestanden, afhankelijk van je browserinstellingen.</p></details>
  <details><summary>How do I download audio?</summary><p>Plak de link, druk op Download en kies daarna Audio (MP3), als de bron een geschikte audiostream aanbiedt.</p></details>
  <details><summary>How long does processing take?</summary><p>Dat hangt af van de lengte, kwaliteit, bestandsgrootte en de bereikbaarheid van de bron. De voortgang verschijnt tijdens de verwerking.</p></details>
  <details><summary>Why is a video or quality unavailable?</summary><p>Niet elke video biedt dezelfde formaten. Leeftijdsbeperkingen, privacy-instellingen, regiobeperkingen, auteursrechtelijke beperkingen of weigering door de bron kunnen downloads verhinderen.</p></details>
  <details><summary>Can I use this on iPhone or Android?</summary><p>Ja, de interface is responsive. De browser bepaalt hoe het bestand na een succesvolle download wordt opgeslagen.</p></details>
 </div>
 <h3 style="margin:25px 0 10px;color:#f5f6fa;font-size:18px">Notices</h3>
 <p class="ytd-hint" style="margin:0">Mashal Studio is geen onderdeel van YouTube en wordt niet door YouTube onderschreven. Download alleen materiaal dat van jou is of waarvoor je toestemming hebt. Auteursrechtelijk beschermde content waarvoor je geen toestemming hebt, is niet bedoeld om via deze tool te downloaden. De gebruiker is verantwoordelijk voor naleving van toepasselijke wetgeving en platformvoorwaarden.</p>
</section>
<section class="yd-howto"><h2>How to download a YouTube video</h2><p>1. Open YouTube and copy the link of a public video.</p><p>2. Paste the link in the downloader above and press Download.</p><p>3. Choose an available resolution and press Download to process your file.</p></section>
<p class="ytd-note">Gebruik downloads alleen voor content die van jou is of waarvoor je toestemming hebt. Privévideo’s, DRM en accountbeperkingen worden niet omzeild. Beschikbaarheid kan veranderen door YouTube.</p>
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

 let token=null, qualities=[], hasAudio=false, mode='video', busy=false, currentDuration=0, currentViews=null, currentLikes=null, currentComments=null, currentSizes={};
 const showError=(message)=>{error.textContent=message;error.classList.add('show');};
 const duration=(s)=>{s=Number(s||0);if(!s)return '';const h=Math.floor(s/3600),m=Math.floor((s%3600)/60),sec=s%60;return [h,m,sec].map((n,i)=>i===0&&h===0?null:String(n).padStart(2,'0')).filter(Boolean).join(':');};
 document.getElementById('yd-theme').addEventListener('click',()=>document.querySelector('.ytd-page').classList.toggle('yd-dark'));
 document.getElementById('yd-menu').addEventListener('click',()=>document.querySelector('.yd-howto')?.scrollIntoView({behavior:'smooth'}));
 const qualitySelect=document.getElementById('ytd-quality-select'), cardDownload=document.getElementById('ytd-card-download'), formatDescription=document.getElementById('ytd-format-description');
 const render=()=>{
  qualitySelect.innerHTML='';
  qualities.slice().sort((a,b)=>b-a).forEach(q=>{const option=document.createElement('option');option.value=String(q);const size=currentSizes[q];option.textContent=q+'p · MP4'+(q>=2160?' · 4K':q>=1440?' · 2K':q>=1080?' · FHD':q>=720?' · HD':'')+(size&&size.bytes?' · '+(size.approx?'~':'')+(Number(size.bytes)/1000000).toFixed(2)+' MB':'');qualitySelect.appendChild(option);});
  if(hasAudio){const audio=document.createElement('option');audio.value='audio';audio.textContent='Audio · MP3';qualitySelect.appendChild(audio);}
  updateSelected();
  const stats=document.getElementById('ytd-stats');stats.innerHTML='';
  [[ '◷',duration(currentDuration) ],[ '◉',formatCount(currentViews) ],[ '♡',formatCount(currentLikes) ],[ '◯',formatCount(currentComments) ]].forEach(([icon,value])=>{if(!value)return;const item=document.createElement('span');item.className='yd-stat';item.textContent=icon+' '+value;stats.appendChild(item);});
 };
 function formatCount(value){const n=Number(value||0);if(!n)return '';if(n>=1000000)return (n/1000000).toFixed(1).replace('.0','')+'M';if(n>=1000)return (n/1000).toFixed(1).replace('.0','')+'K';return String(n);}
 function updateSelected(){
  const value=qualitySelect.value;
  if(value==='audio'){formatDescription.textContent='MP3 · Audio';cardDownload.onclick=()=>startDownload({label:'Audio',format:'mp3',quality:null},cardDownload);return;}
  const q=Number(value||qualities[0]||0),label=q>=2160?'4K':q>=1440?'2K':q>=1080?'FHD':q>=720?'HD':q+'p';
  const size=currentSizes[q];formatDescription.textContent='MP4 · '+label+(size&&size.bytes?' · '+(size.approx?'~':'')+(Number(size.bytes)/1000000).toFixed(2)+' MB':'');
  cardDownload.onclick=()=>startDownload({label:q+'p',format:'mp4',quality:q},cardDownload);
 }
 qualitySelect.addEventListener('change',updateSelected);

 document.querySelectorAll('.ytd-tab').forEach(t=>t.addEventListener('click',()=>{mode=t.dataset.mode;render();}));
 async function startDownload(item,button){
  if(busy||!token)return;busy=true;cardDownload.disabled=true;button.textContent='Starten…';status.textContent='Download wordt voorbereid…';document.getElementById('ytd-process').textContent='Needs processing';
  try{
   const body=new FormData();body.append('_token',csrf);body.append('token',token);body.append('format',item.format);if(item.quality)body.append('quality',String(item.quality));
   const response=await fetchWithCsrf(@json(route('youtube-downloader.prepare')),{method:'POST',headers:{'Accept':'application/json','X-CSRF-TOKEN':csrf},body});
   const data=await response.json();if(!response.ok)throw new Error(data.message||'Download kon niet starten.');
   status.textContent='Video wordt verwerkt. Dit kan even duren…';document.getElementById('ytd-process').textContent='Processing…';
   let finished=false;
   for(let i=0;i<180;i++){
    await new Promise(resolve=>setTimeout(resolve,2000));
    const poll=await fetchWithCsrf(data.status_url,{headers:{'Accept':'application/json'},credentials:'same-origin',cache:'no-store'});
    let state={};try{state=await poll.json();}catch(_){throw new Error('De server gaf geen geldige downloadstatus terug (HTTP '+poll.status+').');}
    if(!poll.ok)throw new Error(state.message||'Downloadstatus kon niet worden opgehaald (HTTP '+poll.status+').');
    if(state.status==='failed')throw new Error(state.message||'Download mislukt.');
    if(state.status==='queued'||state.status==='processing'){
     status.textContent=state.status==='queued'?'Download staat in de wachtrij…':'Video wordt verwerkt…';
     document.getElementById('ytd-process').textContent=state.status==='queued'?'Queued…':'Processing…';
    }
    if(state.status==='ready'&&state.download_url){window.location.assign(state.download_url);status.textContent='Bestand klaar — de download wordt geopend.';document.getElementById('ytd-process').textContent='Ready';finished=true;break;}
   }
   if(!finished)throw new Error('De download duurt te lang. Probeer het opnieuw.');
  }catch(e){
   const message=e&&e.message?e.message:'Download mislukt.';
   status.textContent=message;
   document.getElementById('ytd-process').textContent='Download mislukt';
   showError(message);
   error.scrollIntoView({behavior:'smooth',block:'center'});
  }
  finally{busy=false;cardDownload.disabled=false;button.textContent='↓ Opnieuw proberen';}
 }
 form.addEventListener('submit',async e=>{
  e.preventDefault();error.classList.remove('show');result.classList.remove('show');status.textContent='YouTube-formaten ophalen…';submit.disabled=true;submit.textContent='Analyseren…';token=null;
  try{
   const response=await fetchWithCsrf(@json(route('youtube-downloader.analyze')),{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},body:JSON.stringify({url:input.value.trim()})});
   const data=await response.json();if(!response.ok)throw new Error(data.message||'De YouTube-link kon niet worden geanalyseerd.');
   token=data.token;qualities=data.qualities||[];hasAudio=!!data.has_audio;currentDuration=Number(data.duration||0);currentViews=data.view_count;currentLikes=data.like_count;currentComments=data.comment_count;currentSizes=data.quality_sizes||{};
   document.getElementById('ytd-preview-image').src=data.thumbnail||'';document.getElementById('ytd-video-title').textContent=data.title||'YouTube-video';
   mode='video';render();entryStage.style.display='none';form.style.display='none';document.querySelector('.ytd-hint').style.display='none';result.classList.add('show');status.textContent=qualities.length+' beschikbare videokwaliteiten gevonden'+(hasAudio?' · audio beschikbaar':'');result.scrollIntoView({behavior:'smooth',block:'start'});
  }catch(e){status.textContent='';showError(e.message||'Er ging iets mis.');}
  finally{submit.disabled=false;submit.textContent='Download';}
 });
})();
</script>
@endpush

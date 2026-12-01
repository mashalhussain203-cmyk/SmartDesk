#!/usr/bin/env python3
"""Public YouTube media analyser/downloader for Mashal Studio.
Uses yt-dlp and FFmpeg; does not use login cookies, DRM circumvention, or private-video access.
"""
import json
import os
import re
import shutil
import subprocess
import sys
import time
from pathlib import Path
from urllib.parse import urlsplit, urljoin
from urllib.request import HTTPRedirectHandler, Request, build_opener, urlopen

MAX_BYTES = 10 * 1024 * 1024 * 1024
ALLOWED_HOSTS = {"youtube.com", "www.youtube.com", "m.youtube.com", "music.youtube.com", "youtu.be", "www.youtube-nocookie.com"}


def emit(data):
    print(json.dumps(data, ensure_ascii=False), flush=True)


def normalize_url(value):
    """Accept standard YouTube share URLs and strip tracking parameters."""
    try:
        p = urlsplit(value.strip())
        host = (p.hostname or "").lower()
        if p.scheme not in {"https", "http"} or host not in ALLOWED_HOSTS or p.username or p.password or p.port:
            return None
        video_id = None
        if host in {"youtu.be", "www.youtu.be"}:
            video_id = p.path.strip("/").split("/")[0]
        elif p.path == "/watch":
            from urllib.parse import parse_qs
            video_id = (parse_qs(p.query).get("v") or [None])[0]
        else:
            match = re.fullmatch(r"/(?:shorts|embed|live)/([A-Za-z0-9_-]{11})/?", p.path)
            if match:
                video_id = match.group(1)
        if not video_id or not re.fullmatch(r"[A-Za-z0-9_-]{11}", video_id):
            return None
        return "https://www.youtube.com/watch?v=" + video_id
    except (ValueError, TypeError):
        return None


def valid_url(value):
    return normalize_url(value) is not None

def write_status(directory, status, **extra):
    data = {"status": status, "updated_at": int(time.time()), **extra}
    temp = directory / "status.json.tmp"
    temp.write_text(json.dumps(data, ensure_ascii=False), encoding="utf-8")
    os.replace(temp, directory / "status.json")


def youtube_client_variants():
    """Use yt-dlp's documented PO-token-capable client order first.

    The combined first attempt mirrors the current bgutil provider guidance:
    mweb,tv,web_safari. Keep individual clients as fallbacks so a client
    capability change does not prevent other public clients from being tried.
    """
    return [
        ["mweb", "tv", "web_safari"],
        ["mweb"],
        ["tv"],
        ["web_safari"],
        ["android_vr"],
        ["ios"],
    ]


def is_bot_challenge(error):
    message = (repr(error) + " " + str(error)).lower()
    return (
        "sign in to confirm" in message
        or "not a bot" in message
        or "confirm you’re not a bot" in message
        or "login_required" in message
    )


def extract_info(url):
    import yt_dlp

    last_error = None
    for player_clients in youtube_client_variants():
        opts = {
            "quiet": True,
            "no_warnings": True,
            "noplaylist": True,
            "skip_download": True,
            "cachedir": False,
            "socket_timeout": 8,
            "force_ipv4": True,
            "retries": 0,
            "extractor_retries": 0,
            "ignoreerrors": False,
            "js_runtimes": {"node": {}} if shutil.which("node") else {},
            "remote_components": ["ejs:github"],
            "extractor_args": pot_extractor_args(player_clients),
        }
        try:
            with yt_dlp.YoutubeDL(opts) as ydl:
                info = ydl.extract_info(url, download=False)
            if isinstance(info, dict):
                return info
            raise RuntimeError("YouTube gaf geen videogegevens terug.")
        except Exception as exc:
            last_error = exc
            # A bot challenge is not helped by retrying six player clients.
            # Move directly to the public Invidious metadata fallback.
            if is_bot_challenge(exc):
                break
            break

    exc = last_error or RuntimeError("YouTube gaf geen videogegevens terug.")
    if is_bot_challenge(exc) or "403" in str(exc).lower() or "forbidden" in str(exc).lower():
        try:
            return invidious_as_ytdlp_info(invidious_video(url))
        except Exception as fallback_error:
            exc = RuntimeError(str(fallback_error))
    message = str(exc).lower()
    if "sign in to confirm" in message or "not a bot" in message or "login_required" in message:
        raise RuntimeError(
            "YouTube weigert automatische toegang vanaf deze server. "
            "De beschikbare openbare clientopties zijn geprobeerd; deze video kan hier niet worden opgehaald."
        ) from exc
    if "403" in message or "forbidden" in message:
        raise RuntimeError(
            "YouTube weigert toegang vanaf deze server (HTTP 403). "
            "Deze video is niet beschikbaar via een toegestane downloadroute."
        ) from exc
    raise exc


def pot_extractor_args(player_clients=None):
    """Configure both PO-token providers and optionally select a public client."""
    server_home = Path(os.getenv(
        "BGUTIL_POT_SERVER_HOME",
        "/app/bgutil-ytdlp-pot-provider/server",
    )).resolve()
    script = server_home / "build" / "generate_once.js"
    if not script.is_file():
        raise RuntimeError(
            "De bgutil PO-token-generator ontbreekt op de server; "
            "de download wordt veilig afgebroken in plaats van zonder PO-token te proberen."
        )
    chromium = os.getenv("CHROMIUM_PATH", "/usr/bin/chromium")
    args = {
        "youtubepot-wpc": {"browser_path": [chromium]},
        "youtubepot-bgutilscript": {"server_home": [str(server_home)]},
    }
    if player_clients:
        args["youtube"] = {"player_client": list(player_clients)}
    return args



INVIDIOUS_INSTANCES = (
    "https://yt.chocolatemoo53.com",
    "https://inv.nadeko.net",
    "https://invidious.nerdvpn.de",
    "https://invidious.tiekoetter.com",
)


def invidious_video(url):
    video_id = normalize_url(url).rsplit("v=", 1)[-1]
    failures = []
    for instance in INVIDIOUS_INSTANCES:
        try:
            request = Request(
                instance + "/api/v1/videos/" + video_id + "?local=true&region=NL",
                headers={"User-Agent": "Mozilla/5.0 (compatible; MashalStudio/1.0)", "Accept": "application/json"},
            )
            with urlopen(request, timeout=7) as response:
                if (urlsplit(response.geturl()).hostname or "").lower() != (urlsplit(instance).hostname or "").lower():
                    raise RuntimeError("Unexpected instance redirect")
                payload = response.read(8 * 1024 * 1024 + 1)
            if len(payload) > 8 * 1024 * 1024:
                raise RuntimeError("Invidious response too large")
            info = json.loads(payload.decode("utf-8"))
            if not isinstance(info, dict) or info.get("videoId") != video_id:
                raise RuntimeError("Invalid Invidious response")
            info["_mashal_instance"] = instance
            return info
        except Exception as exc:
            failures.append(instance + ": " + str(exc)[:100])
    raise RuntimeError("YouTube blokkeert de directe serverroute; de gecontroleerde Invidious-instanties zijn ook niet bereikbaar. " + " | ".join(failures[:2]))


def invidious_as_ytdlp_info(info):
    formats = []
    for item in (info.get("formatStreams") or []) + (info.get("adaptiveFormats") or []):
        if not isinstance(item, dict):
            continue
        mime = str(item.get("type") or "")
        resolution = str(item.get("resolution") or item.get("qualityLabel") or item.get("quality") or "")
        match = re.search(r"(?:x)?(\d{3,4})p?$", resolution) or re.search(r"(\d{3,4})p", resolution)
        if mime.startswith("video/") or (item in (info.get("formatStreams") or [])):
            if match:
                formats.append({"height": int(match.group(1)), "vcodec": "invidious", "acodec": "invidious" if item in (info.get("formatStreams") or []) else "none"})
        elif mime.startswith("audio/"):
            formats.append({"vcodec": "none", "acodec": "invidious"})
    thumbs = info.get("videoThumbnails") or []
    # hqdefault is consistently available where maxresdefault may be a
    # black/empty placeholder for videos without a genuine max-resolution image.
    video_id = str(info.get("videoId") or "")
    thumb = "https://i.ytimg.com/vi/" + video_id + "/hqdefault.jpg" if re.fullmatch(r"[A-Za-z0-9_-]{11}", video_id) else None
    return {
        "title": info.get("title") or "YouTube-video",
        "channel": info.get("author") or "YouTube",
        "thumbnail": thumb,
        "duration": info.get("lengthSeconds") or 0,
        "view_count": info.get("viewCount"),
        "like_count": info.get("likeCount"),
        "comment_count": None,
        "formats": formats,
    }


class _SafeInvidiousRedirectHandler(HTTPRedirectHandler):
    """Allow only the Invidious instance and YouTube media hosts at every hop."""
    def __init__(self, instance_host):
        super().__init__()
        self.instance_host = (instance_host or "").lower()

    @staticmethod
    def _is_youtube_media_host(host):
        host = (host or "").lower().rstrip(".")
        # This is the verified Companion host returned by the configured
        # yt.chocolatemoo53.com Invidious instance. Keep it exact: do not
        # allow every subdomain of chocolatemoo53.com.
        return (
            host == "googlevideo.com"
            or host.endswith(".googlevideo.com")
            or host == "c.youtube.com"
            or host.endswith(".c.youtube.com")
            or host == "yt-comp1.chocolatemoo53.com"
        )

    def redirect_request(self, req, fp, code, msg, headers, newurl):
        target = urlsplit(urljoin(req.full_url, newurl))
        host = (target.hostname or "").lower()
        if target.scheme != "https" or not (
            host == self.instance_host or self._is_youtube_media_host(host)
        ):
            raise RuntimeError("Unapproved stream redirect host: " + (host or "unknown"))
        return super().redirect_request(req, fp, code, msg, headers, newurl)


def _invidious_stream(instance, item, target):
    raw = item.get("url")
    if not isinstance(raw, str) or not raw:
        raise RuntimeError("Geen Invidious-stream beschikbaar")
    url = urljoin(instance + "/", raw)
    host = (urlsplit(url).hostname or "").lower()
    if urlsplit(url).scheme != "https" or host != (urlsplit(instance).hostname or "").lower():
        raise RuntimeError("Stream is niet via de gecontroleerde Invidious-instantie geproxied")
    request = Request(url, headers={"User-Agent": "Mozilla/5.0", "Referer": instance + "/", "Accept": "*/*"})
    written = 0
    # Invidious' own videoplayback route can redirect to googlevideo.com or
    # c.youtube.com media hosts. Validate every hop instead of rejecting the
    # legitimate c.youtube.com CDN or blindly following arbitrary redirects.
    opener = build_opener(_SafeInvidiousRedirectHandler(host))
    with opener.open(request, timeout=45) as response, open(target, "wb") as output:
        final_url = urlsplit(response.geturl())
        final_host = (final_url.hostname or "").lower()
        if final_url.scheme != "https" or not (
            final_host == host or _SafeInvidiousRedirectHandler._is_youtube_media_host(final_host)
        ):
            raise RuntimeError("Unexpected stream redirect to an unapproved host: " + (final_host or "unknown"))
        length = response.headers.get("Content-Length")
        if length and int(length) > MAX_BYTES:
            raise RuntimeError("Stream overschrijdt de maximale bestandsgrootte")
        while True:
            chunk = response.read(4 * 1024 * 1024)
            if not chunk:
                break
            written += len(chunk)
            if written > MAX_BYTES:
                raise RuntimeError("Stream overschrijdt de maximale bestandsgrootte")
            output.write(chunk)
    if written < 1024:
        Path(target).unlink(missing_ok=True)
        raise RuntimeError("Invidious-stream is leeg")
    return Path(target)


def download_via_invidious(url, mode, quality, directory):
    ffmpeg = shutil.which("ffmpeg")
    if not ffmpeg:
        raise RuntimeError("FFmpeg ontbreekt voor Invidious-fallback")
    info = invidious_video(url)
    instance = info["_mashal_instance"]
    if mode == "mp4":
        wanted = int(quality)
        combined = []
        for item in info.get("formatStreams") or []:
            label = str(item.get("qualityLabel") or item.get("quality") or item.get("resolution") or "")
            match = re.search(r"(\d{3,4})p", label) or re.search(r"x(\d{3,4})", label)
            if match and int(match.group(1)) <= wanted:
                combined.append((int(match.group(1)), item))
        if combined:
            _, chosen = max(combined, key=lambda x: x[0])
            return _invidious_stream(instance, chosen, directory / "source.mp4")
        videos, audios = [], []
        for item in info.get("adaptiveFormats") or []:
            if not isinstance(item, dict):
                continue
            mime = str(item.get("type") or item.get("mimeType") or "").lower()
            # Some Invidious instances populate qualityLabel but omit resolution.
            label = " ".join(str(item.get(key) or "") for key in ("resolution", "qualityLabel", "quality"))
            match = re.search(r"x(\d{3,4})", label, re.IGNORECASE) or re.search(r"(\d{3,4})p(?:\d+)?", label, re.IGNORECASE)
            if mime.startswith("video/") and match and int(match.group(1)) <= wanted:
                if isinstance(item.get("url"), str) and item["url"]:
                    videos.append((int(match.group(1)), item))
            elif mime.startswith("audio/") and isinstance(item.get("url"), str) and item["url"]:
                audios.append(item)
        if not videos or not audios:
            raise RuntimeError("Geen passende geproxiede MP4-streams bij Invidious")
        _, video = max(videos, key=lambda x: x[0])
        audio = max(audios, key=lambda x: int(x.get("bitrate") or 0))
        vp = _invidious_stream(instance, video, directory / "invidious-video.bin")
        ap = _invidious_stream(instance, audio, directory / "invidious-audio.bin")
        target = directory / "source.mp4"
        result = subprocess.run([ffmpeg, "-y", "-i", str(vp), "-i", str(ap), "-map", "0:v:0", "-map", "1:a:0", "-c", "copy", "-shortest", str(target)], capture_output=True, text=True, timeout=300)
        vp.unlink(missing_ok=True); ap.unlink(missing_ok=True)
        if result.returncode or not target.is_file() or target.stat().st_size < 1024:
            target.unlink(missing_ok=True)
            raise RuntimeError("Invidious-video en audio konden niet worden samengevoegd")
        return target
    audios = [x for x in (info.get("adaptiveFormats") or []) if isinstance(x, dict) and str(x.get("type") or "").startswith("audio/")]
    if not audios:
        raise RuntimeError("Geen geproxiede audiostream bij Invidious")
    audio = max(audios, key=lambda x: int(x.get("bitrate") or 0))
    ext = ".m4a" if "mp4" in str(audio.get("type") or "") else ".webm"
    ap = _invidious_stream(instance, audio, directory / ("invidious-audio" + ext))
    target = directory / "source.mp3"
    bitrate = int(quality) if int(quality) in {64, 96, 128, 192, 256, 320} else 192
    result = subprocess.run([ffmpeg, "-y", "-i", str(ap), "-vn", "-codec:a", "libmp3lame", "-b:a", str(bitrate) + "k", str(target)], capture_output=True, text=True, timeout=300)
    ap.unlink(missing_ok=True)
    if result.returncode or not target.is_file() or target.stat().st_size < 1024:
        target.unlink(missing_ok=True)
        raise RuntimeError("Invidious-audio kon niet naar MP3 worden omgezet")
    return target

def video_heights(info):
    heights = set()
    has_audio = False
    for fmt in info.get("formats") or []:
        if not isinstance(fmt, dict):
            continue
        if fmt.get("acodec") not in (None, "none"):
            has_audio = True
        if fmt.get("vcodec") not in (None, "none"):
            try:
                h = int(fmt.get("height") or 0)
                if h > 0:
                    heights.add(h)
            except (TypeError, ValueError):
                pass
    if not has_audio and info.get("acodec") not in (None, "none"):
        has_audio = True
    return sorted(heights, reverse=True), has_audio




def estimate_quality_sizes(info):
    sizes = {}
    formats = [f for f in (info.get("formats") or []) if isinstance(f, dict)]
    audio_sizes = [int(f.get("filesize") or f.get("filesize_approx") or 0) for f in formats
                   if f.get("vcodec") in (None, "none") and f.get("acodec") not in (None, "none")]
    audio_size = max(audio_sizes, default=0)
    for height in {int(f.get("height") or 0) for f in formats if f.get("vcodec") not in (None, "none")}:
        candidates = [f for f in formats if int(f.get("height") or 0) == height and f.get("vcodec") not in (None, "none")]
        if not candidates:
            continue
        chosen = max(candidates, key=lambda f: int(f.get("filesize") or f.get("filesize_approx") or 0))
        size = int(chosen.get("filesize") or chosen.get("filesize_approx") or 0)
        approximate = chosen.get("filesize") is None
        if chosen.get("acodec") in (None, "none") and audio_size:
            size += audio_size
            approximate = True
        if size > 0:
            sizes[str(height)] = {"bytes": size, "approx": approximate}
    return sizes


def download(url, mode, quality, directory):
    import yt_dlp

    output = str(directory / "source.%(ext)s")
    if mode == "mp3" and not shutil.which("ffmpeg"):
        raise RuntimeError("MP3-conversie vereist FFmpeg, dat niet beschikbaar is.")

    if mode == "mp3":
        formats = ["bestaudio/best"]
    else:
        height = int(quality)
        formats = [
            f"bv*[height={height}]+ba/b[height={height}]",
            f"bv*[height<={height}]+ba/b[height<={height}]",
        ]

    last_error = None
    network_block_error = None
    last_attempt = "onbekend formaat"
    succeeded = False

    for player_clients in youtube_client_variants():
        if succeeded:
            break
        for format_selector in formats:
            last_attempt = format_selector
            for old in directory.glob("source.*"):
                old.unlink(missing_ok=True)

            common = {
                "quiet": True,
                "no_warnings": True,
                "noplaylist": True,
                "cachedir": False,
                "socket_timeout": 45,
                "force_ipv4": True,
                "retries": 3,
                "fragment_retries": 5,
                "concurrent_fragment_downloads": 4,
                "extractor_retries": 3,
                "file_access_retries": 3,
                "outtmpl": output,
                "max_filesize": MAX_BYTES,
                "overwrites": True,
                "continuedl": False,
                "js_runtimes": {"node": {}} if shutil.which("node") else {},
                "remote_components": ["ejs:github"],
                "extractor_args": pot_extractor_args(player_clients),
                "format": format_selector,
            }

            if mode == "mp3":
                common["postprocessors"] = [{
                    "key": "FFmpegExtractAudio",
                    "preferredcodec": "mp3",
                    "preferredquality": str(int(quality) if int(quality) in {64, 96, 128, 192, 256, 320} else 192),
                }]
            else:
                common["merge_output_format"] = "mp4"
                common["postprocessors"] = [{
                    "key": "FFmpegVideoRemuxer",
                    "preferedformat": "mp4",
                }]

            try:
                with yt_dlp.YoutubeDL(common) as ydl:
                    ydl.download([url])
                produced = [
                    p for p in directory.glob("source.*")
                    if p.is_file()
                    and p.suffix.lower() in {".mp4", ".mkv", ".webm", ".mov", ".mp3", ".m4a", ".opus", ".ogg"}
                    and p.stat().st_size >= 1024
                ]
                if not produced:
                    raise RuntimeError("yt-dlp beëindigde de poging zonder een bruikbaar mediabestand te maken.")
                succeeded = True
                break
            except Exception as exc:
                last_error = exc
                message = (repr(exc) + " " + str(exc)).lower()
                if "403" in message or "forbidden" in message:
                    network_block_error = exc
                bot_challenge = (
                    "sign in to confirm" in message
                    or "not a bot" in message
                    or "confirm you’re not a bot" in message
                    or "login_required" in message
                )
                format_unavailable = (
                    "requested format is not available" in message
                    or "no video formats found" in message
                    or "format is not available" in message
                    or "requested format not available" in message
                )
                if not bot_challenge and not format_unavailable and "403" not in message and "forbidden" not in message:
                    raise
                time.sleep(1)

        if succeeded:
            break

    if not succeeded:
        effective_error = network_block_error or last_error
        if effective_error and (is_bot_challenge(effective_error) or "403" in str(effective_error).lower() or "forbidden" in str(effective_error).lower()):
            try:
                download_via_invidious(url, mode, quality, directory)
                succeeded = True
            except Exception as fallback_error:
                last_error = fallback_error
        if not succeeded:
            effective_error = last_error or effective_error
            raw_detail = str(effective_error) if effective_error else "Geen foutdetails ontvangen."
            detail = raw_detail.lower()
            if "sign in to confirm" in detail or "not a bot" in detail or "login_required" in detail:
                reason = (
                    "YouTube vereist aanmelding of blokkeert automatische toegang. "
                    "Gebruik YouTube Studio of Google Takeout voor je eigen video's."
                )
            elif "403" in detail or "forbidden" in detail:
                reason = (
                    "YouTube weigert toegang vanaf deze server (HTTP 403). "
                    "De video is niet beschikbaar via een toegestane downloadroute."
                )
            elif "requested format is not available" in detail or "no video formats found" in detail:
                reason = "Geen passende MP4-stream beschikbaar (" + last_attempt + ")."
            else:
                reason = "Download mislukt (" + last_attempt + "): " + raw_detail[:220]
            raise RuntimeError(reason) from last_error


    extension = "mp3" if mode == "mp3" else "mp4"
    if mode == "mp4":
        # Always create a standards-compatible MP4 instead of assuming that
        # a remuxed source file is already H.264/AAC and browser compatible.
        ffmpeg = shutil.which("ffmpeg")
        if not ffmpeg:
            raise RuntimeError("FFmpeg ontbreekt op de downloadserver; MP4-conversie kan niet worden uitgevoerd.")
        sources = [
            p for p in directory.glob("source.*")
            if p.is_file()
            and p.suffix.lower() in {".mp4", ".mkv", ".webm", ".mov", ".m4v"}
            and p.stat().st_size >= 1024
        ]
        if not sources:
            raise RuntimeError("YouTube heeft geen videobestand geleverd; er is niets om naar MP4 om te zetten.")
        source = max(sources, key=lambda p: p.stat().st_size)
        target = directory / "download.mp4"
        # Probe codecs first. Most YouTube MP4 streams are already H.264/AAC;
        # copying those streams avoids a costly full video re-encode.
        probe = shutil.which("ffprobe")
        if not probe:
            raise RuntimeError("FFprobe ontbreekt; de MP4 kan niet veilig worden gecontroleerd.")
        probed = subprocess.run([
            probe, "-v", "error", "-show_entries", "stream=codec_type,codec_name",
            "-of", "json", str(source)
        ], capture_output=True, text=True, timeout=30)
        if probed.returncode != 0:
            raise RuntimeError("De codecs van de gedownloade video konden niet worden gecontroleerd.")
        try:
            streams = json.loads(probed.stdout).get("streams") or []
        except (ValueError, TypeError):
            streams = []
        video_stream = next((s for s in streams if s.get("codec_type") == "video"), None)
        video_codec = video_stream.get("codec_name") if video_stream else None
        audio_codec = next((s.get("codec_name") for s in streams if s.get("codec_type") == "audio"), None)
        if not video_codec:
            raise RuntimeError("De bron bevat geen videostream. YouTube of de openbare streamserver heeft geen videobeeld geleverd.")
        # Verify that the source actually contains video packets before
        # starting a potentially expensive 4K transcode. Some blocked or
        # interrupted public streams leave a container with stream headers
        # but zero decodable frames.
        packet_check = subprocess.run([
            probe, "-v", "error", "-select_streams", "v:0",
            "-count_packets", "-show_entries", "stream=nb_read_packets",
            "-of", "default=noprint_wrappers=1:nokey=1", str(source)
        ], capture_output=True, text=True, timeout=90)
        try:
            video_packets = int(packet_check.stdout.strip().splitlines()[0])
        except (ValueError, IndexError):
            video_packets = 0
        if packet_check.returncode != 0 or video_packets < 1:
            raise RuntimeError(
                "De videobron bevat geen leesbare videoframes. YouTube of de openbare streamserver "
                "heeft een onvolledige/geblokkeerde stream geleverd; er is geen geldige MP4 gemaakt."
            )
        # MP4 files must be broadly playable on iPhone/iPad as well as browsers.
        # VP9/AV1/HEVC inside an MP4 container is not reliably supported by
        # Apple playback, even when the file extension is .mp4. Keep H.264
        # unchanged; transcode every other video codec to H.264/4:2:0.
        video_args = (
            ["-c:v", "copy"] if video_codec == "h264"
            else ["-c:v", "libx264", "-preset", "ultrafast", "-crf", "23",
                  "-pix_fmt", "yuv420p", "-threads", "1", "-tag:v", "avc1"]
        )
        # AAC is the most compatible MP4 audio format. Convert Opus/MP3/etc.
        # rather than muxing them into an MP4 that some players cannot decode.
        audio_args = (
            ["-c:a", "copy"] if audio_codec == "aac"
            else ["-c:a", "aac", "-b:a", "192k"] if audio_codec
            else ["-an"]
        )
        result = subprocess.run([
            ffmpeg, "-y", "-i", str(source),
            "-map", "0:v:0", "-map", "0:a:0?",
            *video_args, *audio_args,
            "-movflags", "+faststart", "-f", "mp4", str(target)
        ], capture_output=True, text=True, timeout=1800)
        if result.returncode != 0 or not target.is_file() or target.stat().st_size < 1024:
            target.unlink(missing_ok=True)
            detail = (result.stderr or result.stdout or "onbekende FFmpeg-fout")[-1800:]
            raise RuntimeError("FFmpeg kon de gedownloade video niet naar MP4 omzetten: " + detail)
        for item in sources:
            if item != target:
                item.unlink(missing_ok=True)
        source = target
    else:
        candidates = list(directory.glob("source.mp3"))
        if not candidates:
            raise RuntimeError("YouTube heeft het gevraagde MP3-bestand niet geleverd.")
        source = candidates[0]
        target = directory / "download.mp3"
        if source != target:
            os.replace(source, target)
        source = target
    if mode == "mp4":
        probe = shutil.which("ffprobe")
        if not probe:
            raise RuntimeError("FFprobe ontbreekt; de MP4 kan niet veilig worden gecontroleerd.")
        checked = subprocess.run(
            [probe, "-v", "error", "-select_streams", "v:0",
             "-show_entries", "stream=height", "-of", "csv=p=0", str(source)],
            capture_output=True, text=True, timeout=30,
        )
        if checked.returncode != 0:
            raise RuntimeError("Het gemaakte videobestand kon niet worden gecontroleerd.")
        try:
            actual_height = int(checked.stdout.strip().splitlines()[0])
        except (ValueError, IndexError):
            raise RuntimeError("Het gemaakte MP4-bestand bevat geen geldige videostream.")
        if actual_height < 1 or actual_height > int(quality):
            raise RuntimeError("De server heeft een andere resolutie geleverd dan gevraagd; het bestand wordt niet aangeboden.")
    target = directory / ("download." + extension)
    if source != target:
        os.replace(source, target)
    return target

def main():
    if len(sys.argv) < 3 or not valid_url(sys.argv[2]):
        emit({"success": False, "message": "Ongeldige YouTube-link."})
        return 2
    action, raw_url = sys.argv[1:3]
    url = normalize_url(raw_url)
    if not url:
        emit({"success": False, "message": "Ongeldige YouTube-link."})
        return 2
    try:
        if action == "info":
            info = extract_info(url)
            heights, has_audio = video_heights(info)
            emit({
                "success": True,
                "title": str(info.get("title") or "YouTube-video")[:180],
                "author": str(info.get("channel") or info.get("uploader") or "YouTube")[:120],
                # Prefer YouTube's standard thumbnail; maxresdefault can
                # resolve to a black placeholder when the video has no max-res art.
                "thumbnail": "https://i.ytimg.com/vi/" + url.rsplit("v=", 1)[-1] + "/hqdefault.jpg",
                "duration": int(info.get("duration") or 0),
                "qualities": heights,
                "has_audio": has_audio,
                "view_count": info.get("view_count"),
                "like_count": info.get("like_count"),
                "comment_count": info.get("comment_count"),
                "quality_sizes": estimate_quality_sizes(info),
            })
            return 0

        if action != "download" or len(sys.argv) != 6:
            return 2
        mode, raw_quality, raw_directory = sys.argv[3:6]
        if mode not in {"mp4", "mp3"}:
            raise RuntimeError("Ongeldig downloadformaat.")
        quality = int(raw_quality)
        if mode == "mp3" and quality not in {64, 96, 128, 192, 256, 320}:
            raise RuntimeError("Ongeldige MP3-bitrate.")
        directory = Path(raw_directory).resolve()
        if not re.fullmatch(r"[a-f0-9]{40}", directory.name) or not directory.is_dir():
            raise RuntimeError("Ongeldige downloadmap.")
        write_status(directory, "processing")
        output = download(url, mode, quality, directory)
        write_status(directory, "ready", file=output.name, size=output.stat().st_size)
        return 0
    except SystemExit as exc:
        # Some extractor/plugin paths may terminate the interpreter directly.
        # Do not let SystemExit(0) look like a successful, empty analysis.
        detail = "yt-dlp beëindigde het analyseproces onverwacht (SystemExit: " + repr(exc.code) + ")."
        if action == "info":
            emit({"success": False, "message": detail})
        else:
            try:
                directory = Path(sys.argv[5]).resolve()
                if re.fullmatch(r"[a-f0-9]{40}", directory.name) and directory.is_dir():
                    write_status(directory, "failed", message=detail, detail=detail)
            except Exception:
                pass
        print(detail, file=sys.stderr)
        return 1
    except Exception as exc:
        if action == "info":
            detail = str(exc).strip()
            lowered = detail.lower()
            if detail.startswith(("YouTube weigert toegang", "YouTube weigert automatische toegang", "YouTube vereist aanmelding")):
                safe_message = detail
            elif any(term in lowered for term in (
                "private video", "this video is private", "video is private",
                "members-only", "members only", "join this channel",
                "video unavailable", "this video is unavailable",
                "has been removed", "account associated with this video has been terminated",
                "not available in your country", "geo-restricted",
                "age-restricted", "confirm your age",
            )):
                safe_message = (
                    "YouTube meldt dat deze video privé, verwijderd, regiogeblokkeerd "
                    "of leeftijdsbeperkt is. Alleen video's die zonder account toegankelijk "
                    "zijn, worden ondersteund."
                )
            elif "requested format" in lowered or "no video formats found" in lowered:
                safe_message = (
                    "YouTube heeft geen bruikbare openbare videostreams teruggegeven. "
                    "Probeer het later opnieuw of controleer of de video openbaar is."
                )
            elif "timed out" in lowered or "timeout" in lowered:
                safe_message = "YouTube reageert niet op tijd. Probeer het over een paar minuten opnieuw."
            else:
                safe_message = (
                    "YouTube kon de video niet analyseren. Dit bewijst niet dat de video privé is; "
                    "de server kan tijdelijk door YouTube zijn geblokkeerd of geen videogegevens ontvangen."
                )
            emit({"success": False, "message": safe_message[:300]})
        else:
            try:
                directory = Path(sys.argv[5]).resolve()
                if re.fullmatch(r"[a-f0-9]{40}", directory.name) and directory.is_dir():
                    write_status(directory, "failed", message=str(exc)[:300], detail=(type(exc).__name__ + ": " + repr(exc))[:700])
            except Exception:
                pass
        print(type(exc).__name__ + ": " + str(exc)[:500], file=sys.stderr)
        return 1


if __name__ == "__main__":
    sys.exit(main())

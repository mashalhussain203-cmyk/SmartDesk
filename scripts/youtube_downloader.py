#!/usr/bin/env python3
"""Browser-driven YouTube downloader bridge for Mashal Studio.

Uses the public Vyroli website through Playwright's visible UI, similar to the
existing Live Counts browser-fetch workers. No provider API key or direct API
integration is used. Only download videos the user owns or is authorised to save.
"""
import json
import os
import re
import shutil
import sys
import time
from pathlib import Path
from urllib.parse import urlsplit, parse_qs

PROVIDER_URL = "https://vyroli.online/"
MAX_BYTES = 520 * 1024 * 1024
ALLOWED_HOSTS = {
    "youtube.com", "www.youtube.com", "m.youtube.com",
    "music.youtube.com", "youtu.be", "www.youtube-nocookie.com",
}


def emit(data, code=0):
    print(json.dumps(data, ensure_ascii=False), flush=True)
    raise SystemExit(code)


def normalize_url(value):
    try:
        parts = urlsplit(value.strip())
        host = (parts.hostname or "").lower()
        if parts.scheme not in {"https", "http"} or host not in ALLOWED_HOSTS:
            return None
        if parts.username or parts.password or parts.port:
            return None
        video_id = None
        if host in {"youtu.be"}:
            video_id = parts.path.strip("/").split("/")[0]
        elif parts.path == "/watch":
            video_id = (parse_qs(parts.query).get("v") or [None])[0]
        else:
            match = re.fullmatch(r"/(?:shorts|embed|live)/([A-Za-z0-9_-]{11})/?", parts.path)
            if match:
                video_id = match.group(1)
        if not video_id or not re.fullmatch(r"[A-Za-z0-9_-]{11}", video_id):
            return None
        return "https://www.youtube.com/watch?v=" + video_id
    except (ValueError, TypeError):
        return None


def write_status(directory, status, **extra):
    data = {"status": status, "updated_at": int(time.time()), **extra}
    temporary = directory / "status.json.tmp"
    temporary.write_text(json.dumps(data, ensure_ascii=False), encoding="utf-8")
    os.replace(temporary, directory / "status.json")


def launch_browser():
    try:
        from playwright.sync_api import sync_playwright
    except Exception as exc:
        raise RuntimeError("Playwright ontbreekt op de server: " + str(exc)[:160])
    chromium = (
        os.getenv("CHROMIUM_PATH")
        or shutil.which("chromium")
        or shutil.which("chromium-browser")
        or shutil.which("google-chrome")
    )
    playwright = sync_playwright().start()
    options = {
        "headless": True,
        "args": [
            "--no-sandbox", "--disable-dev-shm-usage", "--disable-gpu",
            "--disable-background-networking", "--disable-default-apps",
            "--disable-extensions", "--mute-audio",
        ],
    }
    if chromium:
        options["executable_path"] = chromium
    try:
        browser = playwright.chromium.launch(**options)
    except Exception:
        playwright.stop()
        raise
    context = browser.new_context(
        accept_downloads=True,
        viewport={"width": 1280, "height": 900},
        locale="en-US",
        user_agent=(
            "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 "
            "(KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36"
        ),
    )
    page = context.new_page()
    page.set_default_timeout(20000)
    page.set_default_navigation_timeout(35000)
    return playwright, browser, context, page


def visible_text(page):
    try:
        return page.locator("body").inner_text(timeout=5000)
    except Exception:
        return ""


def find_video_input(page):
    inputs = page.locator("input")
    for index in range(inputs.count()):
        item = inputs.nth(index)
        try:
            if not item.is_visible():
                continue
            attrs = item.evaluate("(el) => ({type:el.type,placeholder:el.placeholder,aria:el.getAttribute('aria-label')||''})")
            kind = (attrs.get("type") or "").lower()
            hint = ((attrs.get("placeholder") or "") + " " + (attrs.get("aria") or "")).lower()
            if kind in {"url", "text", "search"} or "youtube" in hint or "video" in hint:
                return item
        except Exception:
            continue
    raise RuntimeError("Het invoerveld van de downloadpagina is niet gevonden.")


def click_button(page, pattern, required=True):
    regex = re.compile(pattern, re.I)
    candidates = page.get_by_role("button", name=regex)
    try:
        for index in range(candidates.count()):
            item = candidates.nth(index)
            if item.is_visible() and item.is_enabled():
                item.click()
                return True
    except Exception:
        pass
    candidates = page.locator("button").filter(has_text=regex)
    try:
        for index in range(candidates.count()):
            item = candidates.nth(index)
            if item.is_visible() and item.is_enabled():
                item.click()
                return True
    except Exception:
        pass
    if required:
        raise RuntimeError("De knop '" + pattern + "' is niet beschikbaar op de downloadpagina.")
    return False


def read_page_options(page):
    try:
        return page.locator("select").evaluate_all(
            "(sels) => sels.flatMap(s => Array.from(s.options).map(o => ({value:o.value,text:(o.textContent||'').trim(),disabled:o.disabled})))"
        )
    except Exception:
        return []


def prepare_page(page, url):
    response = page.goto(PROVIDER_URL, wait_until="domcontentloaded")
    if response and response.status >= 400:
        raise RuntimeError("De externe downloadpagina is niet bereikbaar (HTTP " + str(response.status) + ").")
    field = find_video_input(page)
    field.fill(url)
    if not click_button(page, r"check video|check link|analyse|fetch video", required=False):
        field.press("Enter")
    deadline = time.time() + 45
    last_text = ""
    while time.time() < deadline:
        page.wait_for_timeout(600)
        last_text = visible_text(page)
        low = last_text.lower()
        if any(term in low for term in (
            "captcha", "verify you are human", "checking your browser",
            "access denied", "temporarily blocked",
        )):
            raise RuntimeError("De externe downloadpagina blokkeert de browsercontrole. Probeer het later opnieuw.")
        if re.search(r"video (not found|unavailable)|could not (load|find)|invalid url|unsupported video", low):
            raise RuntimeError("De externe downloadpagina kan deze video niet verwerken.")
        options = read_page_options(page)
        labels = " ".join((o.get("text") or "") + " " + (o.get("value") or "") for o in options).lower()
        format_ready = "mp4" in labels or "mp3" in labels
        quality_ready = bool(re.search(r"\b\d{3,4}\s*p\b|\b\d{2,3}\s*kbps\b", labels, re.I))
        loading = "checking video" in low or "getting things ready" in low
        prepare_ready = False
        for pattern in (r"prepare\s+mp4", r"prepare\s+mp3"):
            buttons = page.get_by_role("button", name=re.compile(pattern, re.I))
            try:
                if buttons.count() and buttons.first.is_visible() and buttons.first.is_enabled():
                    prepare_ready = True
                    break
            except Exception:
                pass
        if not loading and format_ready and (quality_ready or "download file" in low or prepare_ready):
            return last_text
        if "download file" in low:
            return last_text
    raise RuntimeError("De externe downloadpagina gaf geen downloadopties terug. Probeer het later opnieuw.")


def select_controls(page, mode, quality):
    selects = page.locator("select")
    found_format = False
    found_quality = False
    quality_values = []
    for index in range(selects.count()):
        select = selects.nth(index)
        try:
            if not select.is_visible():
                continue
            options = select.locator("option").evaluate_all(
                "(els) => els.map(el => ({value:el.value,text:(el.textContent||'').trim(),disabled:el.disabled}))"
            )
            labels = " ".join((o.get("text") or "") + " " + (o.get("value") or "") for o in options).lower()
            if mode in labels and not found_format:
                match = next((o for o in options if mode in ((o.get("text") or "") + " " + (o.get("value") or "")).lower() and not o.get("disabled")), None)
                if match:
                    select.select_option(match["value"])
                    found_format = True
                    continue
            for option in options:
                match = re.search(r"(\d{3,4})\s*p?", (option.get("text") or "") + " " + (option.get("value") or ""), re.I)
                if match:
                    q = int(match.group(1))
                    if q in {144, 240, 360, 480, 720, 1080, 1440, 2160, 4320}:
                        quality_values.append(q)
            if mode == "mp4" and not found_quality and re.search(r"\d{3,4}\s*p?", labels):
                desired = int(quality)
                candidates = []
                for option in options:
                    match = re.search(r"(\d{3,4})\s*p?", (option.get("text") or "") + " " + (option.get("value") or ""), re.I)
                    if match and not option.get("disabled"):
                        candidates.append((int(match.group(1)), option["value"]))
                eligible = [entry for entry in candidates if entry[0] <= desired]
                chosen = max(eligible, default=None)
                if chosen:
                    select.select_option(chosen[1])
                    found_quality = True
            if mode == "mp3" and not found_quality and re.search(r"\d{2,3}\s*kbps", labels, re.I):
                desired = int(quality)
                candidates = []
                for option in options:
                    match = re.search(r"(\d{2,3})\s*kbps", (option.get("text") or "") + " " + (option.get("value") or ""), re.I)
                    if match and not option.get("disabled"):
                        candidates.append((int(match.group(1)), option["value"]))
                eligible = [entry for entry in candidates if entry[0] <= desired]
                chosen = max(eligible, default=None)
                if chosen:
                    select.select_option(chosen[1])
                    found_quality = True
        except Exception:
            continue
    return found_format, found_quality, sorted(set(quality_values), reverse=True)


def extract_metadata(page, url):
    metadata = page.evaluate("""() => {
      const clean = v => String(v || '').replace(/\s+/g, ' ').trim();
      const meta = selector => document.querySelector(selector)?.getAttribute('content') || null;
      const title = clean(document.querySelector('h1')?.textContent)
        || meta('meta[property="og:title"]') || document.title || 'YouTube-video';
      const thumbnail = meta('meta[property="og:image"]')
        || document.querySelector('img')?.currentSrc || null;
      const body = document.body?.innerText || '';
      const durationMatch = body.match(/(?:duration|length|video length)\s*:?\s*(\d{1,2}:\d{2}(?::\d{2})?)/i);
      let duration = 0;
      if (durationMatch) {
        const parts = durationMatch[1].split(':').map(Number);
        duration = parts.reduce((total, part) => total * 60 + part, 0);
      }
      return {title, thumbnail, duration};
    }""")
    return metadata if isinstance(metadata, dict) else {}


def inspect(url):
    playwright, browser, context, page = launch_browser()
    try:
        text = prepare_page(page, url)
        found_format, found_quality, qualities = select_controls(page, "mp4", 1080)
        metadata = extract_metadata(page, url)
        options = read_page_options(page)
        option_labels = " ".join((o.get("text") or "") + " " + (o.get("value") or "") for o in options).lower()
        lower = (text + " " + visible_text(page)).lower()
        has_audio = "mp3" in option_labels
        if not qualities:
            qualities = []
            for match in re.finditer(r"\b(144|240|360|480|720|1080|1440|2160|4320)\s*p\b", text, re.I):
                qualities.append(int(match.group(1)))
            qualities = sorted(set(qualities), reverse=True)
        if not found_format and not has_audio:
            raise RuntimeError("De downloadpagina bood geen herkenbare MP4- of MP3-opties.")
        if not qualities and not has_audio:
            raise RuntimeError("De downloadpagina gaf geen beschikbare videokwaliteiten terug.")
        emit({
            "success": True,
            "title": str(metadata.get("title") or "YouTube-video")[:180],
            "author": "YouTube",
            "thumbnail": metadata.get("thumbnail"),
            "duration": int(metadata.get("duration") or 0),
            "qualities": qualities,
            "has_audio": has_audio,
            "view_count": None,
            "like_count": None,
            "comment_count": None,
            "quality_sizes": {},
            "source": "vyroli-public-browser-ui",
        })
    finally:
        context.close()
        browser.close()
        playwright.stop()


def download(url, mode, quality, directory):
    playwright, browser, context, page = launch_browser()
    try:
        write_status(directory, "processing", stage="provider_page")
        prepare_page(page, url)
        has_format, has_quality, _ = select_controls(page, mode, quality)
        if not has_format:
            raise RuntimeError("De externe downloadpagina biedt het gekozen formaat niet aan.")
        if mode == "mp4" and not has_quality:
            raise RuntimeError("De gekozen videokwaliteit is niet beschikbaar op de externe downloadpagina.")

        action = "MP4" if mode == "mp4" else "MP3"
        if not click_button(page, r"prepare\s+" + action, required=False):
            if not click_button(page, r"prepare|convert", required=False):
                raise RuntimeError("De knop om het bestand voor te bereiden is niet beschikbaar.")

        write_status(directory, "processing", stage="provider_prepare")
        deadline = time.time() + 150
        download_button = None
        while time.time() < deadline:
            page.wait_for_timeout(750)
            text = visible_text(page).lower()
            if any(term in text for term in ("captcha", "verify you are human", "access denied")):
                raise RuntimeError("De externe downloadpagina blokkeert de downloadcontrole.")
            if "download file" in text or "download ready" in text:
                candidates = page.get_by_role("link", name=re.compile(r"download file", re.I))
                if candidates.count():
                    download_button = candidates.first
                    break
                candidates = page.get_by_role("button", name=re.compile(r"download file", re.I))
                if candidates.count():
                    download_button = candidates.first
                    break
            links = page.locator("a[href]")
            for index in range(links.count()):
                link = links.nth(index)
                try:
                    href = link.get_attribute("href") or ""
                    label = (link.inner_text(timeout=500) or "").lower()
                    if link.is_visible() and (mode in href.lower() or "download" in href.lower() or "download" in label):
                        download_button = link
                        break
                except Exception:
                    continue
            if download_button:
                break
        if not download_button:
            raise RuntimeError("De externe downloadpagina heeft binnen de wachttijd geen downloadbestand klaargezet.")

        target = directory / ("download." + mode)
        write_status(directory, "processing", stage="file_transfer")
        try:
            with page.expect_download(timeout=120000) as download_info:
                download_button.click()
            item = download_info.value
            failure = item.failure()
            if failure:
                raise RuntimeError("De browserdownload is mislukt: " + str(failure)[:180])
            item.save_as(str(target))
        except Exception as exc:
            if target.exists():
                target.unlink(missing_ok=True)
            raise RuntimeError("Het bestand kon niet via de browser worden overgedragen: " + str(exc)[:220])
        if not target.is_file() or target.stat().st_size < 1024:
            target.unlink(missing_ok=True)
            raise RuntimeError("De downloadpagina leverde geen bruikbaar bestand op.")
        if target.stat().st_size > MAX_BYTES:
            target.unlink(missing_ok=True)
            raise RuntimeError("Het bestand is groter dan de limiet van 520 MB.")
        expected = ".mp4" if mode == "mp4" else ".mp3"
        if target.suffix.lower() != expected:
            target.unlink(missing_ok=True)
            raise RuntimeError("De downloadpagina leverde niet het gevraagde bestandsformaat.")
        write_status(directory, "ready", file=target.name, size=target.stat().st_size)
        return target
    finally:
        context.close()
        browser.close()
        playwright.stop()


def main():
    if len(sys.argv) < 3:
        emit({"success": False, "message": "YouTube-link ontbreekt."}, 2)
    action, raw_url = sys.argv[1:3]
    url = normalize_url(raw_url)
    if not url:
        emit({"success": False, "message": "Ongeldige YouTube-link."}, 2)
    try:
        if action == "info" and len(sys.argv) == 3:
            inspect(url)
            return 0
        if action == "download" and len(sys.argv) == 6:
            mode, raw_quality, raw_directory = sys.argv[3:6]
            if mode not in {"mp4", "mp3"}:
                raise RuntimeError("Ongeldig downloadformaat.")
            quality = int(raw_quality)
            if mode == "mp4" and quality not in {144, 240, 360, 480, 720, 1080, 1440, 2160, 4320}:
                raise RuntimeError("Ongeldige videokwaliteit.")
            if mode == "mp3" and quality not in {64, 96, 128, 192, 256, 320}:
                raise RuntimeError("Ongeldige MP3-bitrate.")
            directory = Path(raw_directory).resolve()
            if not re.fullmatch(r"[a-f0-9]{40}", directory.name) or not directory.is_dir():
                raise RuntimeError("Ongeldige downloadmap.")
            download(url, mode, quality, directory)
            return 0
        raise RuntimeError("Ongeldige downloadopdracht.")
    except SystemExit:
        raise
    except Exception as exc:
        message = str(exc)[:300]
        if action == "info":
            emit({"success": False, "message": message}, 1)
        else:
            try:
                directory = Path(sys.argv[5]).resolve()
                if re.fullmatch(r"[a-f0-9]{40}", directory.name) and directory.is_dir():
                    write_status(directory, "failed", message=message, detail=(type(exc).__name__ + ": " + repr(exc))[:700])
            except Exception:
                pass
            print(type(exc).__name__ + ": " + message, file=sys.stderr)
            return 1


if __name__ == "__main__":
    sys.exit(main())

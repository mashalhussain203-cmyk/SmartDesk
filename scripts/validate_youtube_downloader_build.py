from pathlib import Path
import os
import shutil
import subprocess
import sys

root = Path("/app")
env = dict(os.environ)
env["PYTHONPATH"] = "/app/.tiktok-python:/app/scripts"

# Verify the actual runtime dependency, not just the Python import. A successful
# import does not prove that Railway has a usable Chromium executable.
subprocess.run(
    [sys.executable, "-c",
     "import sys; sys.path.insert(0, '/app/scripts'); "
     "from playwright.sync_api import sync_playwright; "
     "from youtube_downloader import normalize_url; "
     "assert normalize_url('https://youtu.be/dQw4w9WgXcQ') == "
     "'https://www.youtube.com/watch?v=dQw4w9WgXcQ'; "
     "assert normalize_url('https://example.com/video') is None; "
     "import os, shutil; "
     "browser=os.getenv('CHROMIUM_PATH') or shutil.which('chromium') or shutil.which('chromium-browser') or shutil.which('google-chrome'); "
     "assert browser and os.path.exists(browser), 'Chromium executable not found'; "
     "p=sync_playwright().start(); "
     "b=p.chromium.launch(headless=True, executable_path=browser, args=['--no-sandbox','--disable-dev-shm-usage']); "
     "page=b.new_page(); page.set_content('<title>Mashal Studio browser check</title>'); "
     "assert page.title() == 'Mashal Studio browser check'; "
     "b.close(); p.stop(); "
     "print('Playwright + Chromium runtime check passed')"],
    check=True,
    env=env,
)
subprocess.run(
    [sys.executable, "-m", "py_compile", str(root / "scripts/youtube_downloader.py")],
    check=True,
)
subprocess.run(
    ["php", "-l", str(root / "app/Http/Controllers/YouTubeDownloaderController.php")],
    check=True,
)
print("YouTube browser downloader build validation passed.")

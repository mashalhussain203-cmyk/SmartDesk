from pathlib import Path
import os
import subprocess
import sys

root = Path("/app")
env = dict(os.environ)
env["PYTHONPATH"] = "/app/.tiktok-python:/app/scripts"

subprocess.run(
    [sys.executable, "-c",
     "import sys; sys.path.insert(0, '/app/scripts'); "
     "from playwright.sync_api import sync_playwright; "
     "from youtube_downloader import normalize_url; "
     "assert normalize_url('https://youtu.be/dQw4w9WgXcQ') == "
     "'https://www.youtube.com/watch?v=dQw4w9WgXcQ'; "
     "assert normalize_url('https://example.com/video') is None; "
     "print('Playwright browser downloader dependencies and URL validation passed')"],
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

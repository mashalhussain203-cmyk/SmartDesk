from pathlib import Path
import os
import shutil
import subprocess
import sys

root = Path("/app")
env = dict(os.environ)
env["PYTHONPATH"] = "/app/.tiktok-python:/app/scripts"

# The downloader uses yt-dlp and FFmpeg directly. No external downloader
# website, provider API, or API key is required.
subprocess.run(
    [sys.executable, "-c",
     "import sys; sys.path.insert(0, '/app/scripts'); "
     "import yt_dlp; "
     "from youtube_downloader import normalize_url, pot_extractor_args; "
     "assert normalize_url('https://youtu.be/dQw4w9WgXcQ') == "
     "'https://www.youtube.com/watch?v=dQw4w9WgXcQ'; "
     "assert normalize_url('https://example.com/video') is None; "
     "assert pot_extractor_args()['youtube']['player_client'] == ['android_vr', 'web_safari', 'web_embedded', 'mweb']; ""assert pot_extractor_args()['youtubepot-wpc']['browser_path'] == ['/usr/bin/chromium']; ""import yt_dlp_plugins.extractor.getpot_wpc as wpc; ""assert 'headless=True' in open(wpc.__file__, encoding='utf-8').read(); "
     "print('Native yt-dlp runtime check passed')"],
    check=True,
    env=env,
)
if not shutil.which("ffmpeg"):
    raise SystemExit("FFmpeg executable not found")
subprocess.run(
    [sys.executable, "-m", "py_compile", str(root / "scripts/youtube_downloader.py")],
    check=True,
)
subprocess.run(
    ["php", "-l", str(root / "app/Http/Controllers/YouTubeDownloaderController.php")],
    check=True,
)
print("YouTube native downloader build validation passed.")

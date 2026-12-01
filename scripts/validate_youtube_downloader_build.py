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
runtime_check = """
import sys
sys.path.insert(0, '/app/scripts')
import yt_dlp
from youtube_downloader import normalize_url, pot_extractor_args, youtube_client_variants, INVIDIOUS_INSTANCES, invidious_video, download_via_invidious

assert normalize_url('https://youtu.be/dQw4w9WgXcQ') == 'https://www.youtube.com/watch?v=dQw4w9WgXcQ'
assert normalize_url('https://example.com/video') is None
assert len(INVIDIOUS_INSTANCES) >= 3
assert all(instance.startswith('https://') for instance in INVIDIOUS_INSTANCES)
assert callable(invidious_video) and callable(download_via_invidious)
assert 'player_client' not in pot_extractor_args().get('youtube', {})
clients = youtube_client_variants()
assert clients, 'No YouTube client variants configured'
assert clients[0] == ['mweb', 'tv', 'web_safari'], f'Unexpected primary YouTube clients: {clients[0]!r}'
assert ['mweb'] in clients and ['tv'] in clients and ['web_safari'] in clients, f'Missing PO-token-capable fallbacks: {clients!r}'
assert ['web_embedded'] not in clients, 'Embeddable-only client must not be used as a general fallback'
assert pot_extractor_args(['web_embedded'])['youtube']['player_client'] == ['web_embedded']
assert pot_extractor_args()['youtubepot-wpc']['browser_path'] == ['/usr/bin/chromium']
import yt_dlp_plugins.extractor.getpot_wpc as wpc
assert 'headless=True' in open(wpc.__file__, encoding='utf-8').read()
print('Native yt-dlp runtime check passed')
"""

subprocess.run([sys.executable, "-c", runtime_check], check=True, env=env)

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

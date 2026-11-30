from pathlib import Path

plugin = Path("/app/.tiktok-python/yt_dlp_plugins/extractor/getpot_wpc.py")
if not plugin.is_file():
    raise SystemExit("yt-dlp-getpot-wpc plugin was not installed")

source = plugin.read_text(encoding="utf-8")
if "headless=False," not in source or "browser_args = []" not in source:
    raise SystemExit("Unexpected WPC provider version; refusing an unsafe runtime patch")

source = source.replace("headless=False,", "headless=True,", 1)
source = source.replace(
    "browser_args = []",
    'browser_args = ["--no-sandbox", "--disable-dev-shm-usage"]',
    1,
)
plugin.write_text(source, encoding="utf-8")
print("Configured WPC Chromium provider for Railway's headless container.")

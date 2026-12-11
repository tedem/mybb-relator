# Brand assets

- `../logo.svg`: the plugin icon (64x64).
- `banner.html`: the source of `../banner.jpg` (2560x1280, the README banner) and `../social-preview.png` (1280x640, GitHub → Settings → Social preview).
- `fonts/`: Barlow (OFL-1.1, see `fonts/LICENSE.txt`).

Render them again after editing, from this folder:

```bash
CHROME="/Applications/Google Chrome.app/Contents/MacOS/Google Chrome"
"$CHROME" --headless --hide-scrollbars --allow-file-access-from-files --window-size=1280,640 --force-device-scale-factor=1 --screenshot=../social-preview.png "file://$PWD/banner.html"
"$CHROME" --headless --hide-scrollbars --allow-file-access-from-files --window-size=1280,640 --force-device-scale-factor=2 --screenshot=banner.png "file://$PWD/banner.html"
sips -s format jpeg -s formatOptions 88 banner.png --out ../banner.jpg && rm banner.png
```

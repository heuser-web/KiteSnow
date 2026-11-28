#!/bin/bash
# Re-render every logo PNG from logo/_logo.html at a tight, measured canvas.
cd "$(dirname "$0")/.." || exit 1
CHROME="/Applications/Google Chrome.app/Contents/MacOS/Google Chrome"
size() {  # print WxH of the lockup for a variant
  P=$(mktemp -d)
  "$CHROME" --headless=new --disable-gpu --user-data-dir="$P" --virtual-time-budget=4000 \
    --window-size=2400,800 --dump-dom "file://$PWD/logo/_logo.html?v=$1&fit=1" 2>/dev/null \
    | grep -o 'data-size="[0-9]*x[0-9]*"' | grep -o '[0-9]*x[0-9]*'
  rm -rf "$P"
}
render() {  # variant outfile scale
  WH=$(size "$1"); W=${WH%x*}; H=${WH#*x}
  python3 build/render.py shot "file://$PWD/logo/_logo.html?v=$1&fit=1" "$PWD/logo/$2" "$W" "$H" "$3" transparent @4000
}
render full          kite-snow-logo.png               2
render full-light    kite-snow-logo-light.png         2
render compact       kite-snow-logo-compact.png       2
render compact-light kite-snow-logo-compact-light.png 2
python3 build/render.py shot "file://$PWD/logo/_logo.html?v=mark" "$PWD/logo/kite-snow-mark.png" 340 510 2 transparent @3000
python3 build/render.py shot "file://$PWD/logo/_logo.html?v=mark-light" "$PWD/logo/kite-snow-mark-light.png" 340 510 2 transparent @3000
python3 build/render.py shot "file://$PWD/logo/_logo.html?v=icon" "$PWD/logo/site-icon-512.png" 512 512 1 transparent @3000

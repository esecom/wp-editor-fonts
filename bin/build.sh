#!/usr/bin/env bash
# Builds the release folder dist/esecom-editor-fonts and dist/esecom-editor-fonts.zip
# (for WordPress.org SVN and manual installation).
set -euo pipefail
cd "$(dirname "$0")/.."


rm -rf dist
mkdir -p dist/esecom-editor-fonts
rsync -a --exclude-from=.distignore ./ dist/esecom-editor-fonts/

( cd dist && zip -rq esecom-editor-fonts.zip esecom-editor-fonts )
echo "dist/esecom-editor-fonts.zip: $(du -h dist/esecom-editor-fonts.zip | cut -f1)"

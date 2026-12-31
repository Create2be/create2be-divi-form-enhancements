#!/usr/bin/env bash
# Builds the installable ZIP in dist/. The folder name inside it must never change:
# WordPress uses it to recognize the plugin when updating.
set -euo pipefail
cd "$(dirname "$0")/.."
folder=create2be-divi-form-enhancements
mkdir -p "dist/$folder"
cp -R assets create2be-divi-form-enhancements.php readme.txt LICENSE "dist/$folder/"
cd dist
zip -qrX create2be-divi-form-enhancements.zip "$folder"
echo "dist/create2be-divi-form-enhancements.zip"

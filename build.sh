#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"

version=$(sed -n 's:.*<version>\(.*\)</version>.*:\1:p' pkg_pzs.xml | head -n1)
out="$PWD/dist/pkg_pzs-${version}.zip"
stage=$(mktemp -d)
trap 'rm -rf "$stage"' EXIT

mkdir -p dist
rm -f "$out"

for ext in com_pzs mod_pzs_section plg_finder_pzs; do
  (cd "$ext" && zip -r -q "$stage/$ext.zip" . -x '*.DS_Store' -x '._*')
done

cp pkg_pzs.xml script.php LICENSE.txt "$stage/"
cp -R language "$stage/language"

(cd "$stage" && zip -r -q "$out" . -x '*.DS_Store' -x '._*')

sha256=$(shasum -a 256 "$out" | awk '{print $1}')
echo "Built: $out"
echo "SHA256: $sha256"

#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"

SITE_ROOT="${1:-/Volumes/Work/Server/www/pzs}"
if [ ! -d "$SITE_ROOT/administrator/components/com_pzs" ]; then
  echo "Site root not found: $SITE_ROOT" >&2
  exit 1
fi

mkdir -p com_pzs/admin com_pzs/site com_pzs/media mod_pzs_section plg_finder_pzs
rsync -a --delete --exclude='.DS_Store' --exclude='._*' --exclude='pzs.xml' "$SITE_ROOT/administrator/components/com_pzs/" com_pzs/admin/
cp "$SITE_ROOT/administrator/components/com_pzs/pzs.xml" com_pzs/pzs.xml
rsync -a --delete --exclude='.DS_Store' --exclude='._*' "$SITE_ROOT/components/com_pzs/" com_pzs/site/
rsync -a --delete --exclude='.DS_Store' --exclude='._*' "$SITE_ROOT/media/com_pzs/" com_pzs/media/
rsync -a --delete --exclude='.DS_Store' --exclude='._*' "$SITE_ROOT/modules/mod_pzs_section/" mod_pzs_section/
rsync -a --delete --exclude='.DS_Store' --exclude='._*' "$SITE_ROOT/plugins/finder/pzs/" plg_finder_pzs/

echo "Synced extensions from $SITE_ROOT"

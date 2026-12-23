#!/usr/bin/env bash
# Sync the theme to WP Engine over SSH, uploading only files whose checksum differs.
# Usage: scripts/deploy.sh [prd|stg|all]   (default: all)
set -euo pipefail

cd "$(dirname "$0")/.."

KEY="${WPE_SSH_KEY:-$HOME/.ssh/wpe_travelseen_theme_deploy}"
TARGET="${1:-all}"
export PATH="/usr/local/bin:/opt/homebrew/bin:$PATH"
# Same collation locally and on the runner, so `join` lines up the two checksum lists.
export LC_ALL=C

# md5sum on Linux (GitHub Actions), md5 -r on macOS.
checksums() {
  if command -v md5sum >/dev/null 2>&1; then
    find . -type f -exec md5sum {} +
  else
    find . -type f -exec md5 -r {} +
  fi | sort -k2
}

case "$TARGET" in
  prd) INSTALLS=(travelseen1) ;;
  stg) INSTALLS=(travelseen1stg) ;;
  all) INSTALLS=(travelseen1stg travelseen1) ;;
  *) echo "Usage: $0 [prd|stg|all]" >&2; exit 1 ;;
esac

npm run build --silent

EXCLUDES=()
while IFS= read -r line; do
  line="${line%%#*}"
  line="$(echo "$line" | xargs)"
  [ -z "$line" ] && continue
  EXCLUDES+=(--exclude="$line")
done < .deployignore
EXCLUDES+=(--exclude=.cursor/ --exclude=scripts/)

STAGE="$(mktemp -d)"
trap 'rm -rf "$STAGE"' EXIT
rsync -a "${EXCLUDES[@]}" ./ "$STAGE/"

(cd "$STAGE" && checksums) > "$STAGE.local.md5"

for INSTALL in "${INSTALLS[@]}"; do
  HOST="$INSTALL@$INSTALL.ssh.wpengine.net"
  REMOTE="sites/$INSTALL/wp-content/themes/travelseen"
  SSH=(ssh -i "$KEY" -o ConnectTimeout=20 -o StrictHostKeyChecking=accept-new "$HOST")

  echo "==> $INSTALL"
  "${SSH[@]}" "mkdir -p $REMOTE && cd $REMOTE && find . -type f -exec md5sum {} + | LC_ALL=C sort -k2" > "$STAGE.remote.md5"

  CHANGED=$(join -1 2 -2 2 -a 1 -e MISSING -o 0,1.1,2.1 "$STAGE.local.md5" "$STAGE.remote.md5" | awk '$2!=$3{print $1}')
  if [ -z "$CHANGED" ]; then
    echo "    up to date"
    continue
  fi

  PHP_FILES=()
  for f in $CHANGED; do
    f="${f#./}"
    echo "    upload $f"
    "${SSH[@]}" "mkdir -p \"$REMOTE/$(dirname "$f")\" && cat > \"$REMOTE/$f\"" < "$STAGE/$f"
    [[ "$f" == *.php ]] && PHP_FILES+=("$f")
  done

  if [ ${#PHP_FILES[@]} -gt 0 ]; then
    "${SSH[@]}" "cd $REMOTE && for f in ${PHP_FILES[*]}; do php -l \"\$f\" || exit 1; done"
  fi
  "${SSH[@]}" "cd sites/$INSTALL && wp cache flush"
done

rm -f "$STAGE.local.md5" "$STAGE.remote.md5"
echo "Deploy complete."

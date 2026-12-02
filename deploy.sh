#!/usr/bin/env bash
#
# deploy.sh - safe git -> live deploy for the CodeIgniter ERP.
#
# Setup (once, on the server), clone OUTSIDE the web root:
#   git clone https://github.com/msoftcode-dev/vplusu.git ~/erp_repo
#   cd ~/erp_repo && chmod +x deploy.sh
#   Edit LIVE_DIR below (or export LIVE_DIR=...) to the erpmanager.vplusu.com folder.
#
# Usage:
#   ./deploy.sh              # dry-run: shows what would change, deploys nothing
#   ./deploy.sh --apply      # really deploy (with backup of overwritten files)
#   ./deploy.sh --rollback   # restore the files from the most recent backup
#   Options: --branch NAME (default main), --delete (also remove files deleted in git)
#
set -euo pipefail

REPO_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
LIVE_DIR="${LIVE_DIR:-$HOME/public_html/website_code/erpmanager.vplusu.com}"
BACKUP_ROOT="${BACKUP_ROOT:-$HOME/erp_deploy_backups}"
BRANCH="main"
MODE="dry"
DELETE_FLAG=""
KEEP_BACKUPS=10

# Never overwritten / deleted on the live server.
EXCLUDES=(
  ".git/" ".gitignore" "deploy.sh" "docs/whatsapp_webhook_log.txt"
  "application/config/database.php"
  "old_erp/application/config/database.php"
  "application/logs/*" "old_erp/application/logs/*"
  "application/cache/*"
  ".htaccess"          # has server-specific cPanel PHP handler; managed by hand
  ".user.ini" "php.ini" "php.info" ".ftpquota"
  "error_log" "*/error_log"
)

red()   { printf '\033[31m%s\033[0m\n' "$*"; }
green() { printf '\033[32m%s\033[0m\n' "$*"; }
info()  { printf '\033[36m==> %s\033[0m\n' "$*"; }
die()   { red "ERROR: $*"; exit 1; }

while [ $# -gt 0 ]; do
  case "$1" in
    --apply)    MODE="apply" ;;
    --rollback) MODE="rollback" ;;
    --delete)   DELETE_FLAG="--delete" ;;
    --branch)   shift; BRANCH="${1:?--branch needs a name}" ;;
    -h|--help)  sed -n '2,17p' "$0"; exit 0 ;;
    *) die "unknown option: $1" ;;
  esac
  shift
done

command -v git   >/dev/null || die "git not found"
command -v rsync >/dev/null || die "rsync not found"
[ -d "$LIVE_DIR" ] || die "LIVE_DIR does not exist: $LIVE_DIR"
[ "$(cd "$LIVE_DIR" && pwd)" != "$REPO_DIR" ] || die "LIVE_DIR must not be the repo clone itself"
mkdir -p "$BACKUP_ROOT"

RSYNC_EXCLUDES=()
for e in "${EXCLUDES[@]}"; do RSYNC_EXCLUDES+=(--exclude="$e"); done

# ---------------------------------------------------------------- rollback
if [ "$MODE" = "rollback" ]; then
  LAST="$(ls -1dt "$BACKUP_ROOT"/*/ 2>/dev/null | head -n1 || true)"
  [ -n "$LAST" ] || die "no backups found in $BACKUP_ROOT"
  info "Restoring backup $LAST -> $LIVE_DIR"
  rsync -a "$LAST" "$LIVE_DIR/"
  green "Rolled back. (Files newly added by that deploy are left in place.)"
  exit 0
fi

cd "$REPO_DIR"

# ------------------------------------------------- 1. clean + conflict checks
info "Checking staging clone"
[ -z "$(git status --porcelain)" ] || { git status --short; die "staging clone has local changes. Never edit it; run: git checkout . && git clean -fd"; }

git fetch --prune origin
git rev-parse --verify -q "origin/$BRANCH" >/dev/null || die "branch origin/$BRANCH not found"

CUR="$(git rev-parse --abbrev-ref HEAD)"
if [ "$CUR" != "$BRANCH" ]; then
  info "Switching $CUR -> $BRANCH"
  git checkout "$BRANCH"
fi

LOCAL="$(git rev-parse HEAD)"; REMOTE="$(git rev-parse "origin/$BRANCH")"
BASE="$(git merge-base HEAD "origin/$BRANCH")"
if [ "$LOCAL" = "$REMOTE" ]; then
  info "Already up to date with origin/$BRANCH ($(git rev-parse --short HEAD))"
elif [ "$LOCAL" = "$BASE" ]; then
  info "Fast-forward available:"
  git log --oneline --no-decorate "$LOCAL..$REMOTE" | sed 's/^/    /'
else
  die "local and origin/$BRANCH have DIVERGED (conflict). Fix by: git reset --hard origin/$BRANCH (staging is disposable)"
fi

# ------------------------------------- 2. update staging (safe: not live)
if [ "$LOCAL" != "$REMOTE" ]; then
  git merge --ff-only "origin/$BRANCH" >/dev/null
fi

# -------------------------------------------------------- 3. PHP lint
if command -v php >/dev/null; then
  info "PHP syntax check on changed files"
  BAD=0
  LINT_LIST="$(mktemp)"
  git diff --name-only --diff-filter=ACMR "$LOCAL" HEAD -- '*.php' > "$LINT_LIST"
  while IFS= read -r f; do
    [ -f "$f" ] || continue
    out="$(php -l "$f" 2>&1)" || { red "  syntax error in $f"; echo "$out"; BAD=1; }
  done < "$LINT_LIST"
  rm -f "$LINT_LIST"
  [ "$BAD" = 0 ] || die "PHP syntax errors found; deploy aborted"
else
  echo "    (php CLI not found, skipping lint)"
fi

# ----------------------------------------------------- 4. what will change
info "Changes that would be pushed to $LIVE_DIR"
CHANGES="$(rsync -rcni $DELETE_FLAG "${RSYNC_EXCLUDES[@]}" --out-format='%i %n'   "$REPO_DIR/" "$LIVE_DIR/" | grep -v '/$' || true)"
if [ -z "$CHANGES" ]; then green "Nothing to deploy."; exit 0; fi
echo "$CHANGES" | sed 's/^/    /'

if [ "$MODE" != "apply" ]; then
  echo
  info "DRY RUN only, nothing deployed. Run: ./deploy.sh --apply"
  exit 0
fi

# --------------------------------------------------------------- 5. backup
STAMP="$(date +%Y%m%d_%H%M%S)"
BK="$BACKUP_ROOT/$STAMP"
mkdir -p "$BK"
info "Backing up files that will be overwritten -> $BK"
rsync -rc $DELETE_FLAG "${RSYNC_EXCLUDES[@]}" --backup --backup-dir="$BK" \
  "$REPO_DIR/" "$LIVE_DIR/"

# ------------------------------------------------------------ 6. housekeeping
mkdir -p "$LIVE_DIR/application/logs" "$LIVE_DIR/application/cache"
chmod -R u+rwX,g+rwX "$LIVE_DIR/application/logs" "$LIVE_DIR/application/cache" 2>/dev/null || true

# keep only the newest N backups
ls -1dt "$BACKUP_ROOT"/*/ 2>/dev/null | tail -n +$((KEEP_BACKUPS+1)) | xargs -r rm -rf

green "Deployed $(git rev-parse --short HEAD) to $LIVE_DIR"
echo "    Backup: $BK   (undo with: ./deploy.sh --rollback)"

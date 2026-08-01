#!/bin/bash
# One-way incremental backup sync of the project to Mega using megatools.
# Runs continuously, uploading new/changed files every INTERVAL seconds.
# Files that are deleted locally are NOT removed from Mega (backup-style).

LOCAL_DIR="/root/project"
MEGA_ROOT="/Root/EMS_Backup/SocietyManager_Live"
LOG_DIR="$LOCAL_DIR/storage/logs"
LOG="$LOG_DIR/mega_sync.log"
MANIFEST="$LOG_DIR/mega_sync_manifest.txt"
INTERVAL="${MEGA_SYNC_INTERVAL:-300}"
LOCK_FILE="/tmp/mega_sync.lock"

# Glob patterns matched against the relative path (skip uploading these)
EXCLUDE=(
  "storage/logs/*"
  "storage/backups/*"
  "*.log"
  "*.pid"
  "*.lock"
  "mega_sync.sh"
  "watchdog.sh"
  "ngrok_watchdog.sh"
)

log() { echo "[$(date '+%Y-%m-%d %H:%M:%S')] $*" >> "$LOG"; }

declare -A HAVE
declare -A DIR_OK

load_manifest() {
  HAVE=()
  [ -f "$MANIFEST" ] || return 0
  while IFS='|' read -r size path; do
    [ -n "$path" ] && HAVE["$path"]="$size"
  done < "$MANIFEST"
}

save_manifest() {
  local tmp="$MANIFEST.tmp"
  : > "$tmp"
  for p in "${!HAVE[@]}"; do
    echo "${HAVE[$p]}|$p" >> "$tmp"
  done
  mv "$tmp" "$MANIFEST"
}

is_excluded() {
  local rel="$1"
  for pat in "${EXCLUDE[@]}"; do
    case "$rel" in
      $pat) return 0 ;;
    esac
  done
  return 1
}

ensure_dir() {
  local rel="$1" cur="" part
  [ -z "$rel" ] && return 0
  local parts
  IFS='/' read -ra parts <<< "$rel"
  for part in "${parts[@]}"; do
    cur="$cur$part"
    if [ -z "${DIR_OK[$cur]:-}" ]; then
      megamkdir "$MEGA_ROOT/$cur" >/dev/null 2>&1
      DIR_OK["$cur"]=1
    fi
    cur="$cur/"
  done
}

sync_once() {
  load_manifest
  local uploaded=0
  local tmp="$MANIFEST.files"
  find "$LOCAL_DIR" -type f -print0 > "$tmp"
  while IFS= read -r -d '' file; do
    local rel="${file#"$LOCAL_DIR"/}"
    is_excluded "$rel" && continue
    local size
    size=$(stat -c%s "$file" 2>/dev/null) || continue
    [ "${HAVE[$rel]:-}" = "$size" ] && continue

    local dir
    dir=$(dirname "$rel")
    [ "$dir" = "." ] && dir=""
    ensure_dir "$dir"

    log "uploading: $rel ($size bytes)"
    local out
    out=$(megaput --no-progress --path "$MEGA_ROOT${dir:+/$dir}" "$file" 2>&1)
    if [ $? -eq 0 ]; then
      HAVE["$rel"]="$size"
      uploaded=$((uploaded + 1))
    elif [[ "$out" == *"File already exists"* ]]; then
      megarm "$MEGA_ROOT/$rel" >/dev/null 2>&1
      if megaput --no-progress --path "$MEGA_ROOT${dir:+/$dir}" "$file" >> "$LOG" 2>&1; then
        HAVE["$rel"]="$size"
        uploaded=$((uploaded + 1))
      else
        log "FAILED: $rel"
      fi
    else
      log "FAILED: $rel ($out)"
    fi
  done < "$tmp"
  rm -f "$tmp"
  save_manifest
  return "$uploaded"
}

mkdir -p "$LOG_DIR"

exec 9>"$LOCK_FILE"
flock -n 9 || { echo "$(date): another mega_sync instance is running"; exit 1; }

log "=== Mega sync started (interval ${INTERVAL}s) ==="

megamkdir "$MEGA_ROOT" >/dev/null 2>&1 || true

n=$(sync_once)
log "initial sync done ($n files uploaded)"

while true; do
  sleep "$INTERVAL"
  n=$(sync_once)
  [ "$n" -gt 0 ] && log "sync cycle done ($n files uploaded)"
done

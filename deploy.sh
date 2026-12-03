#!/usr/bin/env bash
# Pull the latest code on the server.
# Run as the CloudPanel site user:
#   cd ~/htdocs/mycustomerguide.com && bash deploy.sh
set -euo pipefail
cd "$(dirname "$0")"

git fetch --quiet origin
git reset --hard origin/main
mkdir -p public/uploads
chmod 755 public/uploads

echo "✅ Deployed $(git log -1 --format='%h %s')"

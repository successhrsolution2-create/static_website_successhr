#!/bin/bash
set -euo pipefail
cfg=/etc/successhr-main
link=/etc/nginx/conf.d/zz-successhr-main-https.conf
state=/var/lib/successhr-main-acme-state
cert=/etc/letsencrypt/live/successhr-main/fullchain.pem
if [[ -L "$link" && "$(readlink "$link")" = "$cfg/site-https.conf" ]]; then exit 0; fi
if [[ -e "$link" || -L "$link" ]]; then echo "Unexpected HTTPS configuration at $link" >&2; exit 1; fi

# Public DNS must lead ACME to this instance on both names.
python3 - <<'PY'
import socket, sys
for name in ('successhrsolutions.com', 'www.successhrsolutions.com'):
    try:
        addresses = {a[4][0] for a in socket.getaddrinfo(name, 80, type=socket.SOCK_STREAM)}
    except OSError:
        sys.exit(10)
    if addresses != {'13.204.166.176'}:
        sys.exit(10)
PY

if [[ ! -s "$cert" ]]; then
    if [[ -f "$state/last-attempt" ]] && find "$state/last-attempt" -mmin -60 -print | grep -q .; then exit 0; fi
    touch "$state/last-attempt"
    certbot certonly --non-interactive --webroot -w /var/lib/successhr-main-acme \
        --cert-name successhr-main -d successhrsolutions.com -d www.successhrsolutions.com
fi
ln -s "$cfg/site-https.conf" "$link"
if ! nginx -t || ! systemctl reload nginx; then
    unlink "$link"
    exit 1
fi
systemctl enable --now successhr-main-renew.timer
systemctl disable --now successhr-main-cutover.timer

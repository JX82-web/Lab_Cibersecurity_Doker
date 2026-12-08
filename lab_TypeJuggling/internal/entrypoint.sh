#!/bin/bash

set -eu

cd /var/www/internal

python3 -m http.server 8081 --bind 127.0.0.1 \
    >/var/log/internal-http.log 2>&1 &

exec runuser -u operator -- \
    socat TCP-LISTEN:9001,bind=127.0.0.1,reuseaddr,fork \
    EXEC:/opt/maintenance/maintenance-console,stderr

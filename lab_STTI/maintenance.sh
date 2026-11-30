#!/bin/bash
set -eu
CONF=/opt/maintenance/maintenance.conf
. "$CONF"
: "${MAINTENANCE_CMD:=/usr/bin/id}"
echo "[maintenance] executing configured maintenance task"
bash -c "$MAINTENANCE_CMD"

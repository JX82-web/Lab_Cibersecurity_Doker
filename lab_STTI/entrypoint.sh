#!/bin/bash
set -e
/usr/sbin/sshd
exec su -s /bin/bash -c '/opt/venv/bin/python /opt/stti/app.py' sector

#!/bin/sh

set -eu

mkdir -p /run/sshd
mkdir -p /run/samba
mkdir -p /var/run/samba
mkdir -p /var/empty
mkdir -p /opt/sshhole/etc/ssh

if ! id tomas >/dev/null 2>&1; then
    useradd -m -s /bin/bash tomas
fi

if ! id davide >/dev/null 2>&1; then
    useradd -m -s /bin/bash davide
fi

mkdir -p /home/davide/data
mkdir -p /var/backups

chown -R davide:davide /home/davide/data
chmod 700 /home/davide/data

touch /home/davide/data/records.txt
chown davide:davide /home/davide/data/records.txt

chmod 0644 /etc/cron.d/davide-backup

service cron start
service apache2 start

/usr/sbin/smbd \
    --daemon \
    --configfile=/etc/samba/smb.conf

/usr/sbin/sshd \
    -D \
    -e \
    -f /etc/ssh/sshd_config \
    &

export LD_LIBRARY_PATH=/opt/sshhole/runtime/lib:/opt/sshhole/runtime/usr/lib

SSHHole_LOADER=$(find /opt/sshhole/runtime/lib -name 'ld-musl-*.so.1' -type f | head -n 1)

if [ -z "$SSHHole_LOADER" ]; then
    echo "[!] SSHHole musl loader not found"
    exit 1
fi

echo "[+] Starting vulnerable SSHHole service on 127.0.0.1:2223"

"$SSHHole_LOADER" \
    --library-path /opt/sshhole/runtime/lib:/opt/sshhole/runtime/usr/lib \
    /opt/sshhole/sbin/sshd \
    -D \
    -e \
    -f /opt/sshhole/etc/ssh/sshd_config \
    &

wait

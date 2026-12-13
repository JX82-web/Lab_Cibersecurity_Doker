#!/bin/sh

cd /home/davide/data || exit 1

tar -czf /var/backups/davide.tar.gz *

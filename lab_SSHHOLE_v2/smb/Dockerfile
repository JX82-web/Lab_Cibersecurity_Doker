FROM debian:bookworm-slim

RUN apt-get update && \
    DEBIAN_FRONTEND=noninteractive apt-get install -y --no-install-recommends samba && \
    rm -rf /var/lib/apt/lists/*

RUN mkdir -p /srv/public && \
    chown -R backup:backup /srv/public

COPY smb.conf /etc/samba/smb.conf
COPY public/ /srv/public/

RUN chmod -R 755 /srv/public

EXPOSE 445

CMD ["smbd", "--foreground", "--no-process-group", "--debug-stdout", "--configfile=/etc/samba/smb.conf"]

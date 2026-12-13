FROM alpine:3.21 AS sshhole-builder

RUN apk add --no-cache \
    build-base \
    linux-headers \
    openssl-dev \
    zlib-dev \
    wget \
    tar \
    xz \
    pax-utils

WORKDIR /build

RUN wget https://cdn.openbsd.org/pub/OpenBSD/OpenSSH/portable/openssh-9.9p2.tar.gz \
    && tar -xzf openssh-9.9p2.tar.gz \
    && cd openssh-9.9p2 \
    && ./configure \
        --prefix=/opt/sshhole \
        --sysconfdir=/opt/sshhole/etc/ssh \
        --libexecdir=/opt/sshhole/libexec \
        --without-pam \
        --without-selinux \
        --without-systemd \
    && make -j"$(getconf _NPROCESSORS_ONLN)" \
    && make install

RUN mkdir -p /runtime/lib /runtime/usr/lib \
    && cp -L /lib/ld-musl-*.so.1 /runtime/lib/ \
    && cp -L /usr/lib/libssl.so.3 /runtime/usr/lib/ \
    && cp -L /usr/lib/libcrypto.so.3 /runtime/usr/lib/ \
    && cp -L /usr/lib/libz.so.1 /runtime/usr/lib/ \
    && lddtree -l /opt/sshhole/sbin/sshd \
    | while read -r lib; do \
        case "$lib" in \
            /lib/*) \
                cp -L "$lib" "/runtime/lib/" 2>/dev/null || true \
                ;; \
            /usr/lib/*) \
                cp -L "$lib" "/runtime/usr/lib/" 2>/dev/null || true \
                ;; \
        esac; \
    done


FROM debian:bookworm

ENV DEBIAN_FRONTEND=noninteractive

RUN apt-get update && apt-get install -y --no-install-recommends \
    apache2 \
    php \
    php-mysql \
    php-cli \
    samba \
    openssh-server \
    cron \
    sudo \
    curl \
    wget \
    vim \
    nano \
    netcat-openbsd \
    ncat \
    procps \
    iproute2 \
    iputils-ping \
    gcc \
    libc6-dev \
    make \
    python3 \
    python3-venv \
    python3-pip \
    gdb \
    ltrace \
    zip \
    unzip \
    smbclient \
    fcrackzip \
    openssl \
    ca-certificates \
    && rm -rf /var/lib/apt/lists/*

RUN mkdir -p \
    /run/sshd \
    /run/samba \
    /var/run/samba \
    /srv/smb/public \
    /var/backups \
    /opt/internal \
    /opt/sshhole/etc/ssh \
    /opt/sshhole/runtime

COPY --from=sshhole-builder /opt/sshhole/ /opt/sshhole/
COPY --from=sshhole-builder /runtime/ /opt/sshhole/runtime/

RUN cp -L \
    /opt/sshhole/runtime/lib/ld-musl-x86_64.so.1 \
    /lib/ld-musl-x86_64.so.1

RUN useradd -m -s /bin/bash tomas \
    && useradd -m -s /bin/bash davide \
    && echo 'tomas:monkey' | chpasswd \
    && mkdir -p /home/davide/data \
    && chown -R davide:davide /home/davide \
    && chmod 700 /home/davide \
    && chmod 700 /home/davide/data

RUN openssl passwd -6 -salt sshhole 'monkey' > /tmp/tomas.hash \
    && usermod -p "$(cat /tmp/tomas.hash)" tomas \
    && usermod -p '*' davide \
    && rm -f /tmp/tomas.hash

RUN openssl rand -hex 16 > /home/tomas/user.txt \
    && chown tomas:tomas /home/tomas/user.txt \
    && chmod 600 /home/tomas/user.txt \
    && openssl rand -hex 16 > /home/davide/user.txt \
    && chown davide:davide /home/davide/user.txt \
    && chmod 600 /home/davide/user.txt \
    && openssl rand -hex 16 > /root/root.txt \
    && chmod 600 /root/root.txt

COPY web/src/ /var/www/html/

COPY smb/public/ /srv/smb/public/
COPY smb/smb.conf /etc/samba/smb.conf

COPY davide/sshd_config /etc/ssh/sshd_config

COPY sshhole/sshd_config /opt/sshhole/etc/ssh/sshd_config

COPY tomas/entrypoint.sh /opt/entrypoint.sh
COPY davide/backup.sh /usr/local/bin/davide-backup
COPY davide/cronjob /etc/cron.d/davide-backup

RUN chmod +x /opt/entrypoint.sh \
    /usr/local/bin/davide-backup \
    && chmod 0644 /etc/cron.d/davide-backup \
    && touch /home/davide/data/records.txt \
    && chown davide:davide /home/davide/data/records.txt \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /srv/smb/public

EXPOSE 22 80 445

CMD ["/opt/entrypoint.sh"]

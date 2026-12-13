FROM alpine:3.21 AS builder

RUN apk add --no-cache \
    openssh-client \
    shadow \
    su-exec \
    python3 \
    build-base \
    linux-headers \
    openssl-dev \
    zlib-dev \
    wget \
    tar \
    xz

WORKDIR /build

RUN wget https://cdn.openbsd.org/pub/OpenBSD/OpenSSH/portable/openssh-9.9p2.tar.gz \
    && tar -xzf openssh-9.9p2.tar.gz \
    && cd openssh-9.9p2 \
    && ./configure \
        --prefix=/usr \
        --sysconfdir=/etc/ssh \
        --libexecdir=/usr/lib/ssh \
        --without-pam \
        --without-selinux \
        --without-systemd \
    && make -j"$(getconf _NPROCESSORS_ONLN)" \
    && make install DESTDIR=/stage

FROM alpine:3.21

RUN apk add --no-cache \
    openssh-client \
    shadow \
    su-exec \
    python3

COPY --from=builder /stage/usr/sbin/sshd /usr/sbin/sshd
COPY --from=builder /stage/usr/bin/ssh /usr/bin/ssh
COPY --from=builder /stage/usr/bin/ssh-keygen /usr/bin/ssh-keygen
COPY --from=builder /stage/usr/lib/ssh /usr/lib/ssh

RUN mkdir -p /run/sshd /etc/ssh \
    && adduser -D -s /bin/sh tomas \
    && adduser -D -s /bin/sh davide \
    && echo 'tomas:test123' | chpasswd \
    && sed -i 's/^davide:[^:]*:/davide:*:/' /etc/shadow

COPY sshd_config /etc/ssh/sshd_config
COPY entrypoint.sh /entrypoint.sh

RUN chmod +x /entrypoint.sh

ENTRYPOINT ["/entrypoint.sh"]

FROM php:8.2-apache AS common

ENV DEBIAN_FRONTEND=noninteractive

RUN apt-get update && apt-get install -y --no-install-recommends \
    openssh-server \
    sudo \
    passwd \
    login \
    bash \
    ca-certificates \
    curl \
    wget \
    procps \
    psmisc \
    net-tools \
    iproute2 \
    iputils-ping \
    dnsutils \
    traceroute \
    tcpdump \
    socat \
    netcat-openbsd \
    ncat \
    lsof \
    gcc \
    make \
    libc6-dev \
    gdb \
    ltrace \
    strace \
    binutils \
    python3 \
    python3-pip \
    python3-venv \
    python3-pwntools \
    vim \
    nano \
    less \
    file \
    tree \
    jq \
    tar \
    unzip \
    zip \
    rsync \
    git \
    util-linux \
    cron \
    supervisor \
    && docker-php-ext-install mysqli \
    && a2enmod rewrite \
    && printf 'ServerName localhost\n' > /etc/apache2/conf-available/servername.conf \
    && a2enconf servername \
    && rm -rf /var/lib/apt/lists/*

# --------------------------------------------------
# WEB
# --------------------------------------------------

FROM common AS web

COPY --chown=www-data:www-data web/src/ /var/www/html/
COPY --chown=www-data:www-data web/assets/ /var/www/html/assets/

RUN mkdir -p /var/www/html/downloads \
    && printf '%s\n' '{"service":"Northstar","record":"legacy migration","admin_password_hash":"0192023a7bbd73250516f069df18b500"}' > /tmp/northstar-migration.json \
    && cd /tmp \
    && zip -q /var/www/html/downloads/northstar-migration.zip northstar-migration.json \
    && rm -f /tmp/northstar-migration.json \
    && chown -R www-data:www-data /var/www/html/downloads

EXPOSE 80

CMD ["apache2-foreground"]

# --------------------------------------------------
# API
# --------------------------------------------------

FROM common AS api

WORKDIR /app

COPY api/index.php /app/index.php

EXPOSE 8080

CMD ["php", "-S", "127.0.0.1:8080", "-t", "/app"]

# --------------------------------------------------
# PIVOT
# --------------------------------------------------

FROM common AS pivot

RUN if ! id rocky >/dev/null 2>&1; then \
        if getent group rocky >/dev/null 2>&1; then \
            useradd -m -g rocky -s /bin/bash rocky; \
        else \
            useradd -m -U -s /bin/bash rocky; \
        fi; \
    fi \
    && echo 'rocky:minicooper' | chpasswd \
    && mkdir -p /run/sshd

RUN printf '%s\n' \
    'PermitRootLogin no' \
    'PasswordAuthentication yes' \
    'KbdInteractiveAuthentication yes' \
    'UsePAM no' \
    'PermitEmptyPasswords no' \
    'X11Forwarding no' \
    'AllowUsers rocky' \
    > /etc/ssh/sshd_config

COPY pivot/entrypoint.sh /entrypoint.sh

RUN chmod 755 /entrypoint.sh

EXPOSE 22

CMD ["/entrypoint.sh"]

# --------------------------------------------------
# INTERNAL
# --------------------------------------------------

FROM common AS internal

RUN if ! id operator >/dev/null 2>&1; then \
        if getent group operator >/dev/null 2>&1; then \
            useradd -m -g operator -s /bin/bash operator; \
        else \
            useradd -m -U -s /bin/bash operator; \
        fi; \
    fi \
    && mkdir -p /opt/maintenance /var/www/internal \
    && chown -R operator:operator /opt/maintenance /var/www/internal

COPY internal/console/index.html /var/www/internal/index.html
COPY internal/console/pwn_service.c /opt/maintenance/pwn_service.c
COPY internal/entrypoint.sh /entrypoint.sh

RUN gcc -O0 \
    -fno-stack-protector \
    -no-pie \
    -Wno-stringop-overflow \
    /opt/maintenance/pwn_service.c \
    -o /opt/maintenance/maintenance-console \
    && chown root:root /opt/maintenance/maintenance-console \
    && chmod 4755 /opt/maintenance/maintenance-console \
    && install -o root -g root -m 0644 \
        /opt/maintenance/maintenance-console \
        /var/www/internal/maintenance-console \
    && printf '%s\n' 'NORTHSTAR{internal_maintenance_record}' > /root/maintenance.flag \
    && chown root:root /root/maintenance.flag \
    && chmod 600 /root/maintenance.flag \
    && chmod 755 /entrypoint.sh

EXPOSE 8081 9001

CMD ["/entrypoint.sh"]

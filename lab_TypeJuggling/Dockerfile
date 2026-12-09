FROM debian:bookworm-slim

ENV DEBIAN_FRONTEND=noninteractive

# ============================================================
# Base system + web stack + lab tooling
# ============================================================
RUN apt-get update && \
    apt-get install -y --no-install-recommends \
        apache2 \
        apache2-utils \
        libapache2-mod-php8.2 \
        php8.2 \
        php8.2-cli \
        php8.2-mysql \
        php8.2-curl \
        bash \
	openssl \
        python3 \
        python3-venv \
        python3-pip \
        python3-dev \
        gcc \
        make \
        libc6-dev \
        socat \
        util-linux \
        curl \
        wget \
        procps \
        psmisc \
        lsof \
        iproute2 \
        iputils-ping \
        net-tools \
        dnsutils \
        netcat-openbsd \
        ncat \
        nano \
        vim \
        less \
        git \
        jq \
        gdb \
        ltrace \
        strace \
        binutils \
        file \
        ca-certificates \
        openssh-server \
        sudo \
    && rm -rf /var/lib/apt/lists/*

# ============================================================
# Python virtual environment + pwntools
# ============================================================
RUN python3 -m venv /opt/venv && \
    /opt/venv/bin/pip install --no-cache-dir --upgrade \
        pip \
        setuptools \
        wheel && \
    /opt/venv/bin/pip install --no-cache-dir pwntools

ENV PATH="/opt/venv/bin:${PATH}"

# ============================================================
# Lab users
# ============================================================
RUN if ! getent group operator >/dev/null 2>&1; then \
        groupadd -r operator; \
    fi && \
    if ! id operator >/dev/null 2>&1; then \
        useradd -r \
            -g operator \
            -d /nonexistent \
            -s /usr/sbin/nologin \
            operator; \
    fi && \
    if ! id rocky >/dev/null 2>&1; then \
        useradd -m -s /bin/bash rocky; \
    fi && \
    echo 'rocky:minicooper' | chpasswd

RUN openssl rand -hex 16 > /home/rocky/user.txt && \
    chown -R rocky:rocky /home/rocky/user.txt && \ 
    chmod 600 /home/rocky/user.txt && \
    openssl rand -hex 16 > /root/root.txt && \
    chmod 600 /root/root.txt

# ============================================================
# Apache + directories
# ============================================================
RUN a2enmod rewrite php8.2 && \
    rm -f /var/www/html/index.html && \
    mkdir -p \
        /var/www/html \
        /var/www/internal \
        /var/www/internal/console \
        /opt/api \
        /opt/maintenance \
        /run/sshd \
        /var/log

# ============================================================
# Web application
# ============================================================
COPY web/src/ /var/www/html/
COPY web/assets/ /var/www/html/assets/

# ============================================================
# API
# ============================================================
COPY api/index.php /opt/api/index.php

# ============================================================
# Internal service
# ============================================================
COPY internal/console/index.html \
     /var/www/internal/index.html

COPY internal/console/pwn_service.c \
     /opt/maintenance/pwn_service.c

COPY internal/scripts/README.txt \
     /var/www/internal/README.txt

# ============================================================
# SSH configuration
# ============================================================
COPY pivot/sshd_config \
     /etc/ssh/sshd_config

# ============================================================
# Compile maintenance-console
# ============================================================
RUN gcc \
        -O0 \
        -fno-stack-protector \
        -no-pie \
        -Wno-stringop-overflow \
        -o /opt/maintenance/maintenance-console \
        /opt/maintenance/pwn_service.c && \
    chown root:root /opt/maintenance/maintenance-console && \
    chmod 4755 /opt/maintenance/maintenance-console && \
    printf 'Northstar internal maintenance record\n' \
        > /root/maintenance.flag && \
    chown root:root /root/maintenance.flag && \
    chmod 0600 /root/maintenance.flag && \
    cp /opt/maintenance/maintenance-console \
        /var/www/internal/console/maintenance-console && \
    chown operator:operator \
        /var/www/internal/console/maintenance-console && \
    chmod 0555 \
        /var/www/internal/console/maintenance-console

# ============================================================
# Apache configuration
# ============================================================
RUN printf '%s\n' \
        'ServerName localhost' \
        > /etc/apache2/conf-available/servername.conf && \
    a2enconf servername && \
    printf '%s\n' \
        '<VirtualHost *:80>' \
        '    ServerName localhost' \
        '    DocumentRoot /var/www/html' \
        '    DirectoryIndex index.php' \
        '    <Directory /var/www/html>' \
        '        Options FollowSymLinks' \
        '        AllowOverride All' \
        '        Require all granted' \
        '    </Directory>' \
        '    ErrorLog ${APACHE_LOG_DIR}/error.log' \
        '    CustomLog ${APACHE_LOG_DIR}/access.log combined' \
        '</VirtualHost>' \
        > /etc/apache2/sites-available/000-default.conf

# ============================================================
# Permissions
# ============================================================
RUN chown -R www-data:www-data /var/www/html && \
    chmod 0755 /var/www/html && \
    find /var/www/html -type f -exec chmod 0644 {} \;

WORKDIR /var/www/html

# ============================================================
# Internal service ports
#
# These are NOT published by Docker.
# docker-compose binds only 80 and 22 on the host.
# ============================================================
EXPOSE 80 22 8080 8081 9001

# ============================================================
# Default process
# ============================================================
CMD ["apachectl", "-D", "FOREGROUND"]

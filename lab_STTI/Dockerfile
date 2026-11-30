FROM python:3.12-slim
ENV PYTHONDONTWRITEBYTECODE=1 PYTHONUNBUFFERED=1 VIRTUAL_ENV=/opt/venv PATH="/opt/venv/bin:$PATH"
RUN apt-get update && apt-get install -y --no-install-recommends \
    openssh-server sudo vim nano netcat-openbsd curl ca-certificates iproute2 procps iputils-ping \
    && rm -rf /var/lib/apt/lists/* \
    && python -m venv /opt/venv \
    && groupadd -f sector \
    && (id sector >/dev/null 2>&1 || useradd -m -s /bin/bash -g sector sector) \
    && echo 'sector:miguelangel' | chpasswd \
    && mkdir -p /run/sshd /opt/stti/flags /opt/maintenance
COPY web/requirements.txt /opt/stti/requirements.txt
RUN pip install --no-cache-dir --upgrade pip && pip install --no-cache-dir -r /opt/stti/requirements.txt
COPY web/ /opt/stti/
COPY flags/ /opt/stti/flags/
COPY ssh/sshd_config /etc/ssh/sshd_config
COPY maintenance.sh /opt/maintenance/maintenance.sh
COPY maintenance.conf /opt/maintenance/maintenance.conf
COPY motd /etc/motd
COPY entrypoint.sh /entrypoint.sh
COPY root_flag.txt /root/root_flag.txt
RUN chmod 755 /entrypoint.sh /opt/maintenance/maintenance.sh \
    && chown -R sector:sector /opt/stti \
    && chown root:sector /opt/maintenance/maintenance.conf \
    && chmod 664 /opt/maintenance/maintenance.conf \
    && echo 'sector ALL=(root) NOPASSWD: /opt/maintenance/maintenance.sh' > /etc/sudoers.d/stti-maintenance \
    && chmod 440 /etc/sudoers.d/stti-maintenance \
    && chmod 600 /root/root_flag.txt
WORKDIR /opt/stti
EXPOSE 80 22
CMD ["/entrypoint.sh"]

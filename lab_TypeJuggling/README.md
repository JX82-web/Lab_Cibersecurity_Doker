# Northstar Supply — Type Juggling Lab

Educational Docker Compose lab focused on PHP type juggling, MD5 credential analysis, SSH pivoting, internal-service enumeration and a local SUID buffer-overflow exercise.

## Quick start

```bash
docker compose config
docker compose up -d --build
docker compose ps
```

Web:

```text
http://127.0.0.1/
```

SSH:

```bash
ssh rocky@127.0.0.1
```

Password:

```text
minicooper
```

## Internal services

They share the same network namespace but are bound to loopback:

- MySQL: `127.0.0.1:3306`
- API: `127.0.0.1:8080`
- Internal HTTP: `127.0.0.1:8081`
- Maintenance TCP: `127.0.0.1:9001`

The initial external surface is intended to expose HTTP/SSH only.

## Default accounts

- `operator` / `warehouse2026`
- `admin` / `admin123`
- `rocky` / `minicooper`

These credentials are intentionally part of the training scenario and should only be used in the isolated lab.

## Safety

This project is intentionally vulnerable. Run it only in an isolated VM/network dedicated to lab work.

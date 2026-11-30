# STTI — The Trust Chain v4

A realistic local Docker training lab built around a fictional enterprise migration platform.
The intended chain is:

1. Register/login and explore the JSON API.
2. Discover the legacy migration export and the serialized privileged session embedded in its diagnostic data.
3. Replay the signed admin session to enter the restricted administration API/dashboard.
4. Use the privileged migration template preview. It intentionally evaluates user-controlled Jinja templates (SSTI), leading to code execution as `sector`.
5. Escalate from `sector` to container root through the intentionally writable maintenance configuration and sudo rule.
6. Demonstrate the Docker socket trust boundary and reach the host-side lab flag.

## Accounts

The original lab identities are preserved:

- `sector / miguelangel`
- `guest` — original SHA-256 hash preserved from the source lab
- `admin` — original SHA-256 hash preserved from the source lab; intended to be reached through session hijacking rather than normal login

## Web app

- Web UI: `http://localhost`
- JSON API root: `/api/v1/`
- SSH: `localhost:2222`

Useful API endpoints:

- `/api/v1/auth/register`
- `/api/v1/auth/login`
- `/api/v1/auth/logout`
- `/api/v1/auth/me`
- `/api/v1/profile`
- `/api/v1/operations`
- `/api/v1/operations/legacy-export`
- `/api/v1/notifications`
- `/api/v1/admin/dashboard`
- `/api/v1/admin/users`
- `/api/v1/admin/audit`
- `/api/v1/admin/migrations`
- `/api/v1/admin/preview`

All API responses are JSON.

## Start

```bash
docker compose up --build -d
docker compose ps
docker logs stti_web --tail 50
```

Open `http://localhost`. The web interface is published on port 80 (`80:5000` in `docker-compose.yml`). After registering, sign in from the login page; registration does not start a session.

## Stop/reset

```bash
docker compose down
docker compose up --build -d
```

The database is intentionally ephemeral in this compose file; the initialization script recreates the training data when the MySQL container is recreated.

## Token model

STTI uses a signed serialized session token:

```text
base64url(json-payload).HMAC-SHA256
```

The signing key is not intended to be guessed during the first stage. The intended path is to discover a legacy export containing a privileged serialized session, then replay that session. `tools/session_tool.py` is provided to inspect a recovered token locally.

## Flags

- First-stage flag: `flags/flag1.txt`
- Root flag: `/root/root_flag.txt`
- Host flag: `host_root/host_flag.txt`

Each flag contains the requested ASCII art and `WRITD BY JX82-WEB` signature.

## Docker socket stage

The web container intentionally has `/var/run/docker.sock` mounted. The host-side `host_root` directory is also bind-mounted into `/opt/host-boundary` but is unreadable by the `sector` account. This is deliberate: Docker Engine access is the trust-boundary lesson. The Docker API can be reached through the Unix socket using tools already present in the image, including `curl`.

Run this lab only on a disposable training VM/host. Do not mount a real production Docker socket into an untrusted application.

## Cleanup

The compose file configures container log rotation at 10 MB × 3 files. For a general Docker cleanup, inspect first with:

```bash
docker system df -v
docker builder du
```

Then use targeted prune commands rather than deleting `/var/lib/docker` manually.

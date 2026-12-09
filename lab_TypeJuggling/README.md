# lab_TypeJuggling

Northstar Supply is a Docker Compose practice lab built around a multi-stage web-to-host workflow.

## Start

From this directory:

```bash
docker compose up --build -d
docker compose ps
```

Web application:

```text
http://127.0.0.1/
```

SSH foothold:

```bash
ssh -p 2222 roky@127.0.0.1
```

The API, internal HTTP service, and maintenance TCP service are intentionally not published as host ports. They share the `web` network namespace and are bound to localhost inside that namespace.

## Intended path

The application is deliberately built so that the intended progression is:

1. Authenticate to the web application.
2. Investigate the Catalog search behavior.
3. Recover the administrative MD5 record.
4. Crack the administrative password and authenticate as `admin`.
5. Continue using the Catalog while authenticated as `admin` to recover the `roky` MD5 record.
6. Crack the `roky` password and reuse it for the SSH foothold.
7. From the `roky` shell, enumerate localhost services.
8. Discover the internal HTTP service and download `maintenance-console`.
9. Analyze the binary locally and investigate the maintenance TCP service.
10. The maintenance console contains the intended SUID-root memory-corruption stage.

The lab does not publish the internal services directly on the host.

## Reset

To remove the containers and recreate the database state:

```bash
docker compose down -v
docker compose up --build -d
```
<details><summary>💥 Click to exxpand</summary>
  
![WriteUp lab_TypeJuggling on my channel](https://www.youtube.com/watch?v=piZ7BvuC664&list=PLJH1ECh-3zqQ&index=8)
<details>

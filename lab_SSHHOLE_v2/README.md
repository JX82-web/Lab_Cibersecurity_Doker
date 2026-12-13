# SSHHOLE v2

Laboratorio CTF locale progettato per esercitarsi su una catena multi-step che combina **Web Enumeration, SMB, credential recovery, SSH, pivoting locale, una vulnerabilità SSH e Linux privilege escalation**.

L'intero ambiente viene eseguito tramite **Docker Compose**.

> **Livello:** Medium / Hard  
> **Ambiente:** Docker  
> **Target:** Linux  
> **Servizi esposti:** HTTP, SSH, SMB

---

## Scenario

Un vecchio servizio web espone informazioni apparentemente innocue. Durante l'enumeration emergono però diversi componenti legacy che permettono di ricostruire progressivamente l'accesso alla macchina.

L'obiettivo è ottenere accesso iniziale al sistema, muoversi attraverso i servizi interni e infine ottenere privilegi `root`.

La macchina è progettata per essere affrontata come una vera catena CTF: non sono presenti hint espliciti nei sorgenti o nei file di configurazione destinati al giocatore.

---

## Architettura

Il laboratorio utilizza un singolo container target:

```text
                    ┌──────────────────────────┐
                    │      SSHHOLE v2          │
                    │      Docker Target        │
                    │                          │
Internet/Lab ──────►│  :80   HTTP              │
                    │  :22   SSH               │
                    │  :445  SMB               │
                    │                          │
                    │  127.0.0.1:2223          │
                    │  Internal SSHHole        │
                    └──────────────────────────┘
```

La porta `2223` è volutamente **non pubblicata da Docker**.

Il secondo servizio SSH è raggiungibile soltanto dall'interno del target.

---

## Porte

| Porta | Servizio | Esposizione |
|------:|----------|-------------|
| 22 | OpenSSH | Pubblica |
| 80 | Apache / PHP | Pubblica |
| 445 | Samba | Pubblica |
| 2223 | SSHHole | Solo localhost |

---

## Obiettivo

Ottenere il contenuto dei flag presenti nei diversi livelli:

```text
/home/tomas/user.txt
/home/davide/user.txt
/root/root.txt
```

Il completamento del laboratorio richiede di passare attraverso più livelli di accesso.

---

## Intended Attack Path

La catena prevista è:

```text
Web
 │
 ▼
Enumeration
 │
 ▼
SMB :445
 │
 ▼
old_config.zip
 │
 ▼
Credential / Hash Recovery
 │
 ▼
SSH :22
 │
 ▼
tomas
 │
 ▼
Internal SSH :2223
 │
 ▼
SSHHole
 │
 ▼
davide
 │
 ▼
Cron / Backup
 │
 ▼
Privilege Escalation
 │
 ▼
root
```

Il percorso non viene esplicitamente indicato all'interno del laboratorio.

---

## Web Application

Il servizio HTTP è fornito da Apache e PHP.

L'applicazione comprende:

- Homepage
- Login
- Register
- Logout
- Dashboard

L'applicazione costituisce il primo punto di enumeration del laboratorio.

---

## SMB

Il servizio Samba espone una share pubblica in sola lettura.

La share contiene materiale legacy utilizzabile per proseguire l'enumeration.

Tra i file disponibili è presente:

```text
old_config.zip
```

Il contenuto dell'archivio permette di recuperare ulteriori informazioni necessarie per la fase successiva.

---

## SSH

Il servizio SSH pubblico ascolta sulla porta:

```text
22/tcp
```

L'accesso iniziale permette di ottenere una shell con privilegi limitati.

L'utente iniziale non dispone di privilegi amministrativi.

---

## Internal SSHHole

All'interno del container è presente una seconda istanza di OpenSSH.

Questa istanza ascolta esclusivamente su:

```text
127.0.0.1:2223
```

La porta **non viene esposta tramite Docker**.

Il servizio utilizza una build dedicata di OpenSSH contenente la vulnerabilità SSHHole utilizzata dal laboratorio.

Il client PoC presente nel repository:

```text
sshhole.py
```

può essere utilizzato per automatizzare lo sfruttamento della vulnerabilità.

Il PoC è uno strumento lato attaccante e **non è necessario al funzionamento del server**.

---

## Privilege Escalation

Dopo aver ottenuto l'accesso come `davide`, è necessario analizzare attentamente:

- cron jobs
- script eseguiti da root
- directory scrivibili
- modalità con cui vengono gestiti i backup

Il laboratorio contiene un meccanismo di backup intenzionalmente vulnerabile che permette di trasformare l'accesso dell'utente in un'escalation verso `root`.

---

## Project Structure

```text
lab_SSHHOLE_v2/
├── davide/
│   ├── backup.sh
│   ├── cronjob
│   ├── Dockerfile
│   └── sshd_config
│
├── docker-compose.yml
├── Dockerfile
├── README.md
│
├── smb/
│   ├── Dockerfile
│   ├── public/
│   │   ├── old_config.zip
│   │   └── README.txt
│   └── smb.conf
│
├── sshhole/
│   ├── Dockerfile
│   ├── entrypoint.sh
│   └── sshd_config
│
├── sshhole.py
│
├── tomas/
│   ├── authorized_keys
│   ├── Dockerfile
│   └── entrypoint.sh
│
└── web/
    ├── Dockerfile
    └── src/
        ├── dashboard.php
        ├── index.php
        ├── login.php
        ├── logout.php
        └── register.php
```

---

## Requirements

Host Linux con:

- Docker
- Docker Compose / Docker Compose plugin

Verificare:

```bash
docker --version
docker compose version
```

---

## Installation

Clonare o copiare il progetto:

```bash
cd /home/jx82/HTB/lab_Docker/lab_SSHHOLE_v2
```

Costruire l'immagine:

```bash
docker compose build
```

Avviare il laboratorio:

```bash
docker compose up -d
```

Controllare lo stato:

```bash
docker compose ps
```

---

## Accesso

Il servizio web è disponibile sulla porta HTTP standard:

```text
http://localhost
```

SSH:

```text
localhost:22
```

SMB:

```text
localhost:445
```

La porta interna SSHHole:

```text
127.0.0.1:2223
```

è accessibile esclusivamente dal target.

---

## Verifica delle porte

Dal sistema host:

```bash
docker ps
```

L'esposizione prevista è:

```text
22
80
445
```

La porta `2223` **non deve comparire tra le porte pubblicate da Docker**.

---

## Reset del laboratorio

Per fermare e rimuovere il container:

```bash
docker compose down
```

Per ricostruire completamente l'ambiente:

```bash
docker compose down
docker compose build --no-cache
docker compose up -d
```

Controllare quindi:

```bash
docker compose ps
```

---

## Logs

Per visualizzare i log:

```bash
docker compose logs -f
```

Oppure:

```bash
docker logs sshhole_target
```

---

## Cleanup

Per arrestare il laboratorio:

```bash
docker compose down
```

Per rimuovere anche l'immagine generata:

```bash
docker compose down --rmi local
```

---

## Note di sicurezza

Questo progetto è progettato esclusivamente per:

- CTF
- penetration testing autorizzato
- formazione sulla sicurezza
- laboratorio locale
- studio delle vulnerabilità

Non utilizzare i componenti del laboratorio contro sistemi per i quali non si dispone di autorizzazione.

---

## Credits

**SSHHOLE v2**

Laboratorio CTF Docker progettato per simulare una catena realistica di compromissione multi-stage.

La difficoltà è intenzionalmente basata sull'enumeration e sulla capacità di collegare informazioni provenienti da servizi differenti, senza hint espliciti nel codice.

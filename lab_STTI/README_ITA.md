# STTI — The Trust Chain v4

Un laboratorio di cybersecurity locale basato su Docker, costruito attorno a una piattaforma aziendale fittizia per la gestione delle migrazioni applicative.

Il laboratorio è progettato come una catena di compromissione progressiva:

1. Registrazione/login ed esplorazione della JSON API.
2. Individuazione dell'export di una vecchia migrazione e della sessione privilegiata serializzata contenuta nei dati diagnostici.
3. Replay della sessione amministrativa firmata per accedere all'API e alla dashboard di amministrazione.
4. Utilizzo del **Migration Template Preview**, che valuta intenzionalmente template Jinja controllabili dall'utente (**SSTI**), permettendo di arrivare all'esecuzione di codice come `sector`.
5. Escalation da `sector` a `root` all'interno del container tramite una configurazione di manutenzione intenzionalmente scrivibile e una regola `sudo` configurata per il laboratorio.
6. Dimostrazione della trust boundary del socket Docker e raggiungimento della flag presente sul lato host.

---

## Account

Le identità originali del laboratorio sono state mantenute:

- `sector / miguelangel`
- `guest` — hash SHA-256 originale preservato dal laboratorio sorgente
- `admin` — hash SHA-256 originale preservato dal laboratorio sorgente; l'accesso previsto avviene tramite replay della sessione privilegiata recuperata, non tramite login normale

---

## Applicazione Web

### Interfaccia Web

```text
http://localhost
```

### API JSON

```text
/api/v1/
```

### SSH

```text
localhost:2222
```

### Endpoint API principali

```text
/api/v1/auth/register
/api/v1/auth/login
/api/v1/auth/logout
/api/v1/auth/me
/api/v1/profile
/api/v1/operations
/api/v1/operations/legacy-export
/api/v1/notifications
/api/v1/admin/dashboard
/api/v1/admin/users
/api/v1/admin/audit
/api/v1/admin/migrations
/api/v1/admin/preview
```

Tutte le risposte dell'API sono in formato JSON.

---

## Avvio

Dalla directory del laboratorio:

```bash
docker compose up --build -d
```

Controllare lo stato dei container:

```bash
docker compose ps
```

Controllare i log del container Web:

```bash
docker logs stti_web --tail 50
```

Aprire quindi:

```text
http://localhost
```

L'interfaccia Web è pubblicata sulla porta `80` dell'host tramite il mapping:

```text
80:80
```

definito nel `docker-compose.yml`.

Dopo la registrazione, effettuare il login dalla relativa pagina. La registrazione **non crea automaticamente una sessione autenticata**.

---

## Arresto e reset

Per fermare il laboratorio:

```bash
docker compose down
```

Per ricrearlo:

```bash
docker compose up --build -d
```

Il database è intenzionalmente **effimero** nel file Compose utilizzato dal laboratorio. Quando il container MySQL viene ricreato, lo script di inizializzazione ricrea i dati di training.

---

## Modello del token

STTI utilizza un token di sessione serializzato e firmato:

```text
base64url(json-payload).HMAC-SHA256
```

Il contenuto del token comprende le informazioni relative alla sessione, tra cui identità e ruolo dell'utente.

La chiave di firma **non deve essere indovinata** durante la prima fase del laboratorio.

Il percorso previsto consiste invece nel:

1. esplorare l'API;
2. individuare l'export della vecchia migrazione;
3. trovare nei dati diagnostici la sessione privilegiata serializzata;
4. recuperare il token;
5. effettuare il replay della sessione amministrativa.

Nel laboratorio è presente:

```text
tools/session_tool.py
```

che può essere utilizzato per analizzare localmente un token recuperato.

---

## Catena prevista

Il percorso completo del laboratorio è:

```text
Registrazione / Login
        ↓
Esplorazione API
        ↓
Legacy Migration Export
        ↓
Sessione privilegiata serializzata
        ↓
Replay della sessione
        ↓
Accesso Admin
        ↓
Migration Template Preview
        ↓
SSTI
        ↓
Esecuzione di codice
        ↓
sector
        ↓
Privilege Escalation
        ↓
root nel container
        ↓
Docker Socket
        ↓
Trust Boundary
        ↓
Host
```

Il laboratorio è progettato affinché ogni fase fornisca indizi utili per la fase successiva, evitando per quanto possibile la necessità di conoscere in anticipo gli endpoint o la struttura interna del laboratorio.

---

## Flag

Il laboratorio contiene tre livelli di flag:

### Prima fase

```text
flags/flag1.txt
```

### Root del container

```text
/root/root_flag.txt
```

### Host

```text
host_root/host_flag.txt
```

Le flag contengono l'ASCII art previsto dal laboratorio e la firma:

```text
WRITD BY JX82-WEB
```

---

## Fase Docker Socket

Il container Web dispone intenzionalmente del socket Docker:

```text
/var/run/docker.sock
```

Il socket è presente per rappresentare una **trust boundary Docker intenzionalmente compromessa**.

Il progetto contiene inoltre una directory lato host:

```text
host_root/
```

che viene montata nel container in:

```text
/opt/host-boundary
```

La directory è progettata per non essere direttamente leggibile dall'utente `sector`.

Il punto didattico di questa fase è dimostrare che:

> ottenere `root` all'interno di un container non significa automaticamente ottenere `root` sull'host, ma l'accesso privilegiato al Docker Engine può diventare una trust boundary critica.

Il Docker API può essere raggiunto attraverso il socket Unix utilizzando gli strumenti presenti nell'immagine, incluso `curl`.

---

## Avvertenza di sicurezza

Questo laboratorio deve essere eseguito **esclusivamente su una macchina virtuale o un ambiente Docker dedicato al training**.

Il socket:

```text
/var/run/docker.sock
```

fornisce un accesso estremamente privilegiato al Docker Engine.

**Non montare mai il socket Docker reale di un sistema di produzione all'interno di un'applicazione non attendibile.**

Il laboratorio contiene intenzionalmente:

- vulnerabilità SSTI;
- esecuzione di codice;
- configurazioni `sudo` insicure;
- file di configurazione scrivibili;
- accesso al Docker socket;
- una trust boundary Docker deliberatamente vulnerabile.

---

## Cleanup

Il file Compose configura la rotazione dei log dei container a:

```text
10 MB × 3 file
```

Prima di effettuare operazioni di pulizia generali di Docker, controllare lo spazio utilizzato:

```bash
docker system df -v
```

e:

```bash
docker builder du
```

Utilizzare quindi, quando necessario, comandi `prune` mirati.

Evitare di eliminare manualmente:

```text
/var/lib/docker
```

poiché tale operazione può danneggiare l'ambiente Docker.

---

## Obiettivo didattico

STTI — **The Trust Chain** mostra come una compromissione iniziale apparentemente limitata possa attraversare più livelli di fiducia:

```text
Web Application
      ↓
API
      ↓
Session Trust
      ↓
Administrator
      ↓
Template Engine
      ↓
Code Execution
      ↓
Container Privileges
      ↓
Docker Engine
      ↓
Host Trust Boundary
```

L'obiettivo non è soltanto ottenere le flag, ma comprendere **come una catena di piccoli problemi di sicurezza possa trasformarsi in una compromissione completa dell'ambiente**.

### Welcome tolab_STTI - Catena di attacco completa
___

- [x] Step 1, enumerazione della rete e scanzione di tutte le porte.
- [x] Step 2, enumerazione della webapp e ricerca di vulnerabilità o possibili punti di ingresso
- [x] Step 3, foothold iniziale
- [x] Step 4, privilege escalation

<details><summary>🔴 Nmap Results</summary>

```lua

nmap -sCV -p80,22 <Iptarget> -oN target

# Nmap 7.98 scan initiated Thu Dec  3 17:38:52 2026 as: nmap -sCV -p22,80 -oN target 172.18.0.3
Nmap scan report for 172.18.0.3
Host is up (0.000026s latency).

PORT   STATE SERVICE VERSION
22/tcp open  ssh     OpenSSH 10.0p2 Debian 7+deb13u4 (protocol 2.0)
80/tcp open  http    Werkzeug httpd 3.1.9 (Python 3.12.16)
|_http-title: STTI Operations
|_http-server-header: Werkzeug/3.1.9 Python/3.12.16
MAC Address: 02:42:AC:12:00:03 (Unknown)
Service Info: OS: Linux; CPE: cpe:/o:linux:linux_kernel

Service detection performed. Please report any incorrect results at https://nmap.org/submit/ .
# Nmap done at Thu Dec  3 17:38:59 2026 -- 1 IP address (1 host up) scanned in 7.28 seconds<F11>
```

</details>

### Scan con `gobuster`

<details><summary>Click for results</summary>

```lua

login               ␛[32m (Status: 200)␛[0m [Size: 1328]
register            ␛[32m (Status: 200)␛[0m [Size: 1359]
profile             ␛[36m (Status: 302)␛[0m [Size: 199]␛[34m [--> /login]␛[0m
admin               ␛[36m (Status: 302)␛[0m [Size: 199]␛[34m [--> /login]␛[0m
api                 ␛[36m (Status: 301)␛[0m [Size: 197]␛[34m [--> /api/]␛[0m
dashboard           ␛[36m (Status: 302)␛[0m [Size: 199]␛[34m [--> /login]␛[0m
```
</details>

#### Foothold 

- [x] Dopo una intensa  enumerazione abbiamo trovato un api che esponeva il token di sessione, in `/api/v1/operations/legacy/legacy-export`
- [x] Una volta recuperato il token lo abbiamo decodificato con `base64 -d` e ci a confermato che il token di sessione era dell'amministratore del sito.
- [x] entrato con i permessi di amministratore siamo entrati con il token amministrativo ed abbiamo visto che il motore di ricerca interno era vulnerabile e SSTI
- [x] Fatta una ricerca abbiamo trovato un payload corretto che ci permetteva di eseguire un comando.
- [x] la scalata dei privilegi e avvenuta tramite una misconfiogurazione.

[Writeup for this lab](https://www.youtube.com/@jx82)





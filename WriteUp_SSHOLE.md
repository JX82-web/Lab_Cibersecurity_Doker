### Welcome/Benvenuti  al nuovo `lab_SSHOLE`.

- [x] *Fase 1) `Port_Scanning`  con `nmap`*
- [x] *Fase 2) `Webscan` con `gobuster`*
- [x] *Fase 3) Enumerazione porta 445 con `smbmap` E `enumforlinux`*
- [x] *Fase 4) Privilege escalation*

<details><summary>✴️Click tu ezpand  nmap results</summary>

```lua
# Nmap 7.991 scan initiated Mon Dec 14 18:39:28 2026 as: /usr/lib/nmap/nmap -sCV -p22,80,445 -oN target 172.18.0.2
Nmap scan report for 172.18.0.2
Host is up (0.000028s latency).

PORT    STATE SERVICE     VERSION
22/tcp  open  ssh         OpenSSH 9.2p1 Debian 2+deb12u10 (protocol 2.0)
| ssh-hostkey: 
|   256 82:20:40:65:a9:04:16:ce:e0:9f:ad:46:32:32:18:07 (ECDSA)
|_  256 33:36:3d:ec:03:b7:41:df:1e:bd:14:26:17:7b:d6:a4 (ED25519)
80/tcp  open  http        Apache httpd 2.4.72 ((Debian))
|_http-title: Apache2 Debian Default Page: It works
|_http-server-header: Apache/2.4.72 (Debian)
445/tcp open  netbios-ssn Samba smbd 4
MAC Address: 5A:1B:D3:5A:F7:1C (Unknown)
Service Info: OS: Linux; CPE: cpe:/o:linux:linux_kernel

Host script results:
| smb2-time: 
|   date: 2026-12-14T17:39:35
|_  start_date: N/A
| smb2-security-mode: 
|   3.1.1: 
|_    Message signing enabled but not required

Service detection performed. Please report any incorrect results at https://nmap.org/submit/ .
# Nmap done at Mon Dec 14 18:39:40 2026 -- 1 IP address (1 host up) scanned in 12.35 seconds
```
</details>

<details><summary>✴️Click to expand gobubaster results</summary>

```lua

index.html           (Status: 200) [Size: 10701]
index.php            (Status: 200) [Size: 187]
login.php            (Status: 200) [Size: 204]
register.php         (Status: 200) [Size: 201]
logout.php           (Status: 302) [Size: 0] [--> index.php]
dashboard.php        (Status: 302) [Size: 0] [--> login.php]
server-status        (Status: 403) [Size: 315]
```
</details>


<details><summary>✴️WriteUp Click to expand</summary>

![WriteUp Completo lab-SSHOLE](https://www.youtube.com/@jx82)
![Non ti dimenticare di mettere una stella se il lab ti e piaciuto](https://github.com/JX82-web/Lab_Cibersecurity_Doker)

</details>

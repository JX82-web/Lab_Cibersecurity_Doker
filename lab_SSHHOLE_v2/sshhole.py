#!/usr/bin/env python3

import pickle
import socket

HOST = "127.0.0.1"
PORT = 2223


class DiagnosticRequest:
    def __init__(self, action):
        self.action = action


def handle(conn):
    conn.sendall(b"SSH diagnostic service\n")
    conn.sendall(b"request> ")

    data = conn.recv(4096)

    if not data:
        return

    try:
        request = pickle.loads(data)

        if isinstance(request, DiagnosticRequest):
            if request.action == "status":
                conn.sendall(b"service: ok\n")
            else:
                conn.sendall(b"unknown diagnostic action\n")
        else:
            conn.sendall(b"invalid diagnostic request\n")

    except Exception as exc:
        conn.sendall(("diagnostic error: " + str(exc) + "\n").encode())


def main():
    with socket.socket(socket.AF_INET, socket.SOCK_STREAM) as server:
        server.setsockopt(socket.SOL_SOCKET, socket.SO_REUSEADDR, 1)
        server.bind((HOST, PORT))
        server.listen(5)

        while True:
            conn, _ = server.accept()

            try:
                handle(conn)
            except Exception:
                pass
            finally:
                conn.close()


if __name__ == "__main__":
    main()

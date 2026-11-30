#!/usr/bin/env python3
"""STTI lab helper: inspect a session token without knowing the signing secret."""
import base64, json, sys

def dec(s):
    return base64.urlsafe_b64decode(s + '=' * (-len(s)%4)).decode()

if len(sys.argv)!=2:
    print('usage: session_tool.py TOKEN')
    raise SystemExit(2)
try:
    raw,sig=sys.argv[1].split('.',1)
    print(json.dumps({'payload':json.loads(dec(raw)),'signature':sig},indent=2))
except Exception as e:
    print('invalid token:',e)
    raise SystemExit(1)

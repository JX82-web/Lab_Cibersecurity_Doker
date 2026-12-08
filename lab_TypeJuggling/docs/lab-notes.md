# Northstar Lab Notes

The lab uses one Docker bridge network and a shared network namespace for the services. Web and SSH are externally reachable; the application and maintenance services bind to loopback and are intended to be discovered after SSH access.

The maintenance binary is intentionally compiled without stack protector and PIE, and is installed SUID root for the local ret2win exercise.

#include <stdio.h>
#include <stdlib.h>
#include <unistd.h>
#include <fcntl.h>
#include <sys/types.h>

__attribute__((noinline, used))
void display_maintenance_record(void)
{
    int fd;
    char record[128];
    ssize_t length;

    if (geteuid() != 0) {
        puts("Maintenance access unavailable.");
        return;
    }

    fd = open("/root/maintenance.flag", O_RDONLY);
    if (fd < 0) {
        puts("Record unavailable.");
        return;
    }

    length = read(fd, record, sizeof(record) - 1);
    if (length > 0) {
        record[length] = '\0';
        printf("\n%s\n", record);
    }

    close(fd);
}

__attribute__((noinline, used))
void maintenance_shell(void)
{
    if (geteuid() != 0) {
        puts("Maintenance access unavailable.");
        return;
    }

    execl("/bin/bash", "bash", "-p", NULL);
}

static void show_menu(void)
{
    puts("");
    puts("Northstar Maintenance Console");
    puts("-----------------------------");
    puts("1. System status");
    puts("2. Diagnostic report");
    puts("3. Close session");
    printf("> ");
    fflush(stdout);
}

static void show_status(void)
{
    puts("System status: operational");
    puts("Maintenance queue: available");
}

static void diagnostic_report(void)
{
    char note[64];

    puts("Enter diagnostic note:");
    printf("> ");
    fflush(stdout);

    read(STDIN_FILENO, note, 256);
    puts("Diagnostic report received.");
}

int main(void)
{
    char choice[16];

    setvbuf(stdout, NULL, _IONBF, 0);

    while (1) {
        show_menu();

        if (fgets(choice, sizeof(choice), stdin) == NULL) {
            break;
        }

        switch (choice[0]) {
            case '1':
                show_status();
                break;

            case '2':
                diagnostic_report();
                break;

            case '3':
                puts("Session closed.");
                return 0;

            default:
                puts("Invalid selection.");
                break;
        }
    }

    return 0;
}

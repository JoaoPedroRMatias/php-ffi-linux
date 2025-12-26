#include <stdio.h>
#include <unistd.h>

long memoria_kb() {
    FILE *f = fopen("/proc/self/statm", "r");
    if (!f) return -1;

    long size, resident;
    fscanf(f, "%ld %ld", &size, &resident);
    fclose(f);

    long page_size_kb = sysconf(_SC_PAGESIZE) / 1024;
    return resident * page_size_kb;
}

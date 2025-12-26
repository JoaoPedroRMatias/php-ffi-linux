<?php

declare(strict_types = 1);

try {
    $libraryPath = __DIR__ . '/libmemory.so';

    if (!is_file($libraryPath)) {
        throw new RuntimeException('libmemory.so not found.');
    }

    $ffi = FFI::cdef(
        <<<CDEF
        long memoria_kb();
        CDEF,
        $libraryPath
    );

    $memoryKb = $ffi->memoria_kb();

    if (!is_int($memoryKb)) {
        throw new RuntimeException('Invalid return type.');
    }

    echo $memoryKb . PHP_EOL;

} catch (Throwable $e) {
    fwrite(STDERR, '[Erro FFI] ' . $e->getMessage() . PHP_EOL);
    exit(1);

}

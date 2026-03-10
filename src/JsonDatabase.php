<?php

declare(strict_types=1);

namespace App;

use RuntimeException;

/**
 * Persistência baseada em arquivos JSON com bloqueio de arquivo
 * para evitar condições de corrida em acessos concorrentes.
 */
final class JsonDatabase
{
    private string $filePath;

    public function __construct(string $filename)
    {
        $config          = require __DIR__ . '/../config.php';
        $this->filePath  = rtrim($config['storage']['path'], '/\\')
                         . DIRECTORY_SEPARATOR . $filename . '.json';
    }

    public function read(): array
    {
        if (!file_exists($this->filePath)) {
            return ['records' => [], 'next_id' => 1];
        }

        $handle = fopen($this->filePath, 'r');

        if ($handle === false) {
            throw new RuntimeException("Não foi possível abrir: {$this->filePath}");
        }

        flock($handle, LOCK_SH);
        $contents = stream_get_contents($handle);
        flock($handle, LOCK_UN);
        fclose($handle);

        return json_decode($contents, true) ?? ['records' => [], 'next_id' => 1];
    }

    public function write(array $data): void
    {
        $handle = fopen($this->filePath, 'c+');

        if ($handle === false) {
            throw new RuntimeException("Não foi possível escrever em: {$this->filePath}");
        }

        flock($handle, LOCK_EX);
        ftruncate($handle, 0);
        rewind($handle);
        fwrite($handle, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        fflush($handle);
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}

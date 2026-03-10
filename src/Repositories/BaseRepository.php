<?php

declare(strict_types=1);

namespace App\Repositories;

use App\JsonDatabase;

/**
 * Repositório base com CRUD e filtros sobre armazenamento JSON.
 * Subclasses devem implementar getFilename() e getSummary().
 */
abstract class BaseRepository
{
    protected JsonDatabase $db;

    public function __construct()
    {
        $this->db = new JsonDatabase($this->getFilename());
    }

    abstract protected function getFilename(): string;

    abstract public function getSummary(): array;

    // ------------------------------------------------------------------
    // Leitura
    // ------------------------------------------------------------------

    /**
     * Retorna todos os registros com filtros opcionais aplicados em memória.
     * Suporta: status, mes, ano, busca
     */
    public function findAll(array $filters = []): array
    {
        $records = $this->db->read()['records'];

        if (!empty($filters['status'])) {
            $records = array_filter($records, fn($r) => $r['status'] === $filters['status']);
        }

        if (!empty($filters['mes'])) {
            $mes     = str_pad((string)(int) $filters['mes'], 2, '0', STR_PAD_LEFT);
            $records = array_filter($records, fn($r) => substr($r['data_vencimento'], 5, 2) === $mes);
        }

        if (!empty($filters['ano'])) {
            $ano     = (string)(int) $filters['ano'];
            $records = array_filter($records, fn($r) => substr($r['data_vencimento'], 0, 4) === $ano);
        }

        if (!empty($filters['busca'])) {
            $busca   = mb_strtolower($filters['busca']);
            $records = array_filter(
                $records,
                fn($r) => str_contains(mb_strtolower($r['descricao']), $busca)
            );
        }

        usort($records, function (array $a, array $b): int {
            $cmp = strcmp($a['data_vencimento'], $b['data_vencimento']);
            return $cmp !== 0 ? $cmp : $b['id'] - $a['id'];
        });

        return array_values($records);
    }

    public function findById(int $id): ?array
    {
        foreach ($this->db->read()['records'] as $record) {
            if ($record['id'] === $id) {
                return $record;
            }
        }

        return null;
    }

    // ------------------------------------------------------------------
    // Escrita
    // ------------------------------------------------------------------

    public function create(array $data): int
    {
        $storage = $this->db->read();
        $id      = (int) $storage['next_id'];

        $data['id']         = $id;
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        $storage['records'][] = $data;
        $storage['next_id']   = $id + 1;

        $this->db->write($storage);

        return $id;
    }

    public function update(int $id, array $data): bool
    {
        $storage = $this->db->read();

        foreach ($storage['records'] as &$record) {
            if ($record['id'] === $id) {
                $data['updated_at'] = date('Y-m-d H:i:s');
                $record             = array_merge($record, $data);
                $this->db->write($storage);
                return true;
            }
        }
        unset($record);

        return false;
    }

    public function delete(int $id): bool
    {
        $storage = $this->db->read();
        $before  = count($storage['records']);

        $storage['records'] = array_values(
            array_filter($storage['records'], fn($r) => $r['id'] !== $id)
        );

        if (count($storage['records']) < $before) {
            $this->db->write($storage);
            return true;
        }

        return false;
    }
}

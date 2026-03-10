<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\GastosRepository;
use InvalidArgumentException;
use RuntimeException;

class GastosService
{
    private const ALLOWED_FIELDS = ['descricao', 'valor', 'categoria', 'data', 'observacao'];

    public function __construct(
        private readonly GastosRepository $repository
    ) {}

    public function list(array $params = []): array
    {
        $filters = array_intersect_key($params, array_flip(['mes', 'ano', 'categoria', 'busca']));
        return $this->repository->findAll($filters);
    }

    public function get(int $id): array
    {
        $gasto = $this->repository->findById($id);

        if ($gasto === null) {
            throw new RuntimeException('Gasto não encontrado.', 404);
        }

        return $gasto;
    }

    public function create(array $data): int
    {
        $this->validate($data);
        return $this->repository->create($this->sanitize($data));
    }

    public function update(int $id, array $data): void
    {
        $this->get($id);
        $this->repository->update($id, $this->sanitize($data));
    }

    public function delete(int $id): void
    {
        $this->get($id);
        $this->repository->delete($id);
    }

    public function summary(): array
    {
        return $this->repository->getSummary();
    }

    // ------------------------------------------------------------------

    private function validate(array $data): void
    {
        if (empty($data['descricao']) || trim((string) $data['descricao']) === '') {
            throw new InvalidArgumentException("O campo 'descrição' é obrigatório.");
        }

        if (!isset($data['valor']) || !is_numeric($data['valor']) || (int) $data['valor'] <= 0) {
            throw new InvalidArgumentException("O campo 'valor' deve ser um número inteiro maior que zero.");
        }

        if (empty($data['data'])) {
            throw new InvalidArgumentException("O campo 'data' é obrigatório.");
        }

        if (\DateTimeImmutable::createFromFormat('Y-m-d', $data['data']) === false) {
            throw new InvalidArgumentException("Formato de data inválido. Use AAAA-MM-DD.");
        }
    }

    private function sanitize(array $data): array
    {
        $s = array_intersect_key($data, array_flip(self::ALLOWED_FIELDS));

        if (isset($s['descricao'])) $s['descricao'] = trim((string) $s['descricao']);
        if (isset($s['valor']))     $s['valor']     = (int) $s['valor'];

        $s['categoria'] = empty($s['categoria']) ? 'Outros' : $s['categoria'];

        if (array_key_exists('observacao', $s) && $s['observacao'] === '') {
            $s['observacao'] = null;
        }

        return $s;
    }
}

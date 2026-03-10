<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\ContasReceberRepository;
use InvalidArgumentException;
use RuntimeException;

class ContasReceberService
{
    private const ALLOWED_FIELDS = [
        'descricao', 'valor', 'categoria',
        'data_vencimento', 'data_recebimento',
        'status', 'observacao',
    ];

    private const VALID_STATUSES = ['pendente', 'recebido', 'cancelado'];

    public function __construct(
        private readonly ContasReceberRepository $repository
    ) {}

    public function list(array $params = []): array
    {
        $filters = array_intersect_key($params, array_flip(['status', 'mes', 'ano', 'busca']));
        return $this->repository->findAll($filters);
    }

    public function get(int $id): array
    {
        $conta = $this->repository->findById($id);

        if ($conta === null) {
            throw new RuntimeException('Conta a receber não encontrada.', 404);
        }

        return $conta;
    }

    public function create(array $data): int
    {
        $this->validateRequiredFields($data);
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

    public function prorrogar(int $id): void
    {
        $conta = $this->get($id);

        if (($conta['status'] ?? '') !== 'pendente') {
            throw new \InvalidArgumentException('Só é possível prorrogar contas com status pendente.');
        }

        $date = \DateTimeImmutable::createFromFormat('Y-m-d', $conta['data_vencimento']);

        if ($date === false) {
            throw new \InvalidArgumentException('Data de vencimento inválida.');
        }

        $this->repository->update($id, [
            'data_vencimento'  => $date->modify('+1 month')->format('Y-m-d'),
            'data_recebimento' => null,
            'status'           => 'pendente',
        ]);
    }

    // ------------------------------------------------------------------

    private function validateRequiredFields(array $data): void
    {
        if (empty($data['descricao']) || trim((string) $data['descricao']) === '') {
            throw new InvalidArgumentException("O campo 'descrição' é obrigatório.");
        }

        if (!isset($data['valor']) || !is_numeric($data['valor']) || (int) $data['valor'] <= 0) {
            throw new InvalidArgumentException("O campo 'valor' deve ser um número inteiro maior que zero.");
        }

        if (empty($data['data_vencimento'])) {
            throw new InvalidArgumentException("O campo 'data de vencimento' é obrigatório.");
        }

        if (\DateTimeImmutable::createFromFormat('Y-m-d', $data['data_vencimento']) === false) {
            throw new InvalidArgumentException("Formato de data inválido. Use AAAA-MM-DD.");
        }

        if (isset($data['status']) && !in_array($data['status'], self::VALID_STATUSES, true)) {
            throw new InvalidArgumentException("Status inválido. Use: pendente, recebido ou cancelado.");
        }
    }

    private function sanitize(array $data): array
    {
        $sanitized = array_intersect_key($data, array_flip(self::ALLOWED_FIELDS));

        if (isset($sanitized['descricao'])) {
            $sanitized['descricao'] = trim((string) $sanitized['descricao']);
        }

        if (isset($sanitized['valor'])) {
            $sanitized['valor'] = (int) $sanitized['valor'];
        }

        if (array_key_exists('data_recebimento', $sanitized) && $sanitized['data_recebimento'] === '') {
            $sanitized['data_recebimento'] = null;
        }

        if (array_key_exists('observacao', $sanitized) && $sanitized['observacao'] === '') {
            $sanitized['observacao'] = null;
        }

        $sanitized['status']    ??= 'pendente';
        $sanitized['categoria'] = (empty($sanitized['categoria'])) ? 'Outros' : $sanitized['categoria'];

        return $sanitized;
    }
}

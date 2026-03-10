<?php

declare(strict_types=1);

namespace App\Repositories;

class ContasReceberRepository extends BaseRepository
{
    protected function getFilename(): string
    {
        return 'contas_receber';
    }

    public function getSummary(): array
    {
        $records = $this->db->read()['records'];
        $today   = date('Y-m-d');

        $totalPendente = 0.0;
        $totalRecebido = 0.0;
        $qtdPendente   = 0;
        $qtdRecebido   = 0;
        $totalVencido  = 0.0;

        foreach ($records as $r) {
            $valor = (float) $r['valor'];

            if ($r['status'] === 'pendente') {
                $totalPendente += $valor;
                $qtdPendente++;

                if ($r['data_vencimento'] < $today) {
                    $totalVencido += $valor;
                }
            } elseif ($r['status'] === 'recebido') {
                $totalRecebido += $valor;
                $qtdRecebido++;
            }
        }

        return [
            'total_pendente' => round($totalPendente, 2),
            'total_recebido' => round($totalRecebido, 2),
            'qtd_pendente'   => $qtdPendente,
            'qtd_recebido'   => $qtdRecebido,
            'total_vencido'  => round($totalVencido, 2),
        ];
    }
}

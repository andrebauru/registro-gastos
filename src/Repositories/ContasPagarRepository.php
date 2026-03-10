<?php

declare(strict_types=1);

namespace App\Repositories;

class ContasPagarRepository extends BaseRepository
{
    protected function getFilename(): string
    {
        return 'contas_pagar';
    }

    public function getSummary(): array
    {
        $records = $this->db->read()['records'];
        $today   = date('Y-m-d');

        $totalPendente = 0.0;
        $totalPago     = 0.0;
        $qtdPendente   = 0;
        $qtdPago       = 0;
        $totalVencido  = 0.0;

        foreach ($records as $r) {
            $valor = (float) $r['valor'];

            if ($r['status'] === 'pendente') {
                $totalPendente += $valor;
                $qtdPendente++;

                if ($r['data_vencimento'] < $today) {
                    $totalVencido += $valor;
                }
            } elseif ($r['status'] === 'pago') {
                $totalPago += $valor;
                $qtdPago++;
            }
        }

        return [
            'total_pendente' => round($totalPendente, 2),
            'total_pago'     => round($totalPago, 2),
            'qtd_pendente'   => $qtdPendente,
            'qtd_pago'       => $qtdPago,
            'total_vencido'  => round($totalVencido, 2),
        ];
    }
}

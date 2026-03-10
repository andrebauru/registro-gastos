<?php

declare(strict_types=1);

namespace App\Repositories;

class GastosRepository extends BaseRepository
{
    protected function getFilename(): string
    {
        return 'gastos';
    }

    /**
     * Sobrescreve findAll pois gastos usam o campo `data` (não `data_vencimento`)
     * e não têm status — adiciona filtro por `categoria`.
     */
    public function findAll(array $filters = []): array
    {
        $records = $this->db->read()['records'];

        if (!empty($filters['mes'])) {
            $mes     = str_pad((string)(int) $filters['mes'], 2, '0', STR_PAD_LEFT);
            $records = array_filter($records, fn($r) => substr($r['data'] ?? '', 5, 2) === $mes);
        }

        if (!empty($filters['ano'])) {
            $ano     = (string)(int) $filters['ano'];
            $records = array_filter($records, fn($r) => substr($r['data'] ?? '', 0, 4) === $ano);
        }

        if (!empty($filters['categoria'])) {
            $records = array_filter($records, fn($r) => $r['categoria'] === $filters['categoria']);
        }

        if (!empty($filters['busca'])) {
            $busca   = mb_strtolower($filters['busca']);
            $records = array_filter(
                $records,
                fn($r) => str_contains(mb_strtolower($r['descricao'] ?? ''), $busca)
            );
        }

        // Mais recente primeiro
        usort($records, fn($a, $b) => strcmp($b['data'] ?? '', $a['data'] ?? ''));

        return array_values($records);
    }

    public function getSummary(): array
    {
        $records      = $this->db->read()['records'];
        $mesAtual     = (int) date('m');
        $anoAtual     = (int) date('Y');
        $mesAnterior  = $mesAtual === 1 ? 12 : $mesAtual - 1;
        $anoAnterior  = $mesAtual === 1 ? $anoAtual - 1 : $anoAtual;
        $diasNoMes    = (int) date('t');

        $totalMesAtual    = 0.0;
        $totalMesAnterior = 0.0;
        $qtdMesAtual      = 0;
        $categoriaTotais  = [];

        foreach ($records as $r) {
            $data  = $r['data'] ?? '';
            $valor = (float) ($r['valor'] ?? 0);

            if (!$data) continue;

            $rMes = (int) substr($data, 5, 2);
            $rAno = (int) substr($data, 0, 4);

            if ($rMes === $mesAtual && $rAno === $anoAtual) {
                $totalMesAtual += $valor;
                $qtdMesAtual++;
                $cat = $r['categoria'] ?? 'Outros';
                $categoriaTotais[$cat] = ($categoriaTotais[$cat] ?? 0.0) + $valor;
            } elseif ($rMes === $mesAnterior && $rAno === $anoAnterior) {
                $totalMesAnterior += $valor;
            }
        }

        // Variação percentual vs mês anterior
        $variacaoPercentual = 0.0;
        if ($totalMesAnterior > 0) {
            $variacaoPercentual = round(
                (($totalMesAtual - $totalMesAnterior) / $totalMesAnterior) * 100,
                1
            );
        }

        // Média diária baseada nos dias do mês corrente
        $mediaDiaria = $diasNoMes > 0 ? round($totalMesAtual / $diasNoMes, 2) : 0.0;

        // Breakdown ordenado por total (maior primeiro)
        arsort($categoriaTotais);
        $breakdown = [];
        foreach ($categoriaTotais as $cat => $total) {
            $breakdown[] = [
                'categoria'  => $cat,
                'total'      => round($total, 2),
                'percentual' => $totalMesAtual > 0
                    ? round(($total / $totalMesAtual) * 100, 1)
                    : 0.0,
            ];
        }

        return [
            'total_mes_atual'      => round($totalMesAtual, 2),
            'total_mes_anterior'   => round($totalMesAnterior, 2),
            'qtd_mes_atual'        => $qtdMesAtual,
            'variacao_percentual'  => $variacaoPercentual,
            'media_diaria'         => $mediaDiaria,
            'breakdown_categorias' => $breakdown,
        ];
    }
}

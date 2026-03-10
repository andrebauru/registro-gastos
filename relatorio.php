<?php

declare(strict_types=1);

session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/vendor/autoload.php';

use App\Services\SettingsService;

$service  = new SettingsService();
$settings = $service->get();

$lang       = $settings['lang'] ?? 'pt';
$validLangs = ['pt', 'en', 'es', 'ja'];
if (!in_array($lang, $validLangs, true)) $lang = 'pt';
$t = require __DIR__ . '/lang/' . $lang . '.php';

$locale   = htmlspecialchars($settings['locale']   ?? 'ja-JP');
$currency = htmlspecialchars($settings['currency'] ?? 'JPY');
$timezone = htmlspecialchars($settings['timezone'] ?? 'Asia/Tokyo');
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($t['report_title']) ?> — <?= htmlspecialchars($t['app_name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/app.css?v=<?= filemtime(__DIR__ . '/assets/css/app.css') ?>" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-primary shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-wallet2 me-2"></i><?= htmlspecialchars($t['app_name']) ?>
        </a>
        <div class="d-flex align-items-center gap-2">
            <a href="index.php" class="btn btn-sm btn-outline-light">
                <i class="bi bi-house-fill me-1"></i><span class="d-none d-sm-inline">Início</span>
            </a>
            <a href="configuracoes.php" class="btn btn-sm btn-outline-light">
                <i class="bi bi-gear-fill me-1"></i><span class="d-none d-sm-inline"><?= htmlspecialchars($t['settings']) ?></span>
            </a>
            <a href="logout.php" class="btn btn-sm btn-outline-light">
                <i class="bi bi-box-arrow-right me-1"></i><span class="d-none d-sm-inline"><?= htmlspecialchars($t['logout']) ?></span>
            </a>
        </div>
    </div>
</nav>

<div class="container py-4" style="max-width:720px">

    <h4 class="fw-bold mb-4">
        <i class="bi bi-file-earmark-pdf me-2 text-danger"></i><?= htmlspecialchars($t['report_title']) ?>
    </h4>

    <!-- Configurações do PDF -->
    <div class="card section-card shadow-sm mb-4">
        <div class="card-body">

            <!-- Seções -->
            <div class="mb-4">
                <p class="fw-semibold mb-2"><?= htmlspecialchars($t['report_sections']) ?></p>
                <div class="d-flex flex-wrap gap-3">
                    <div class="form-check form-check-inline m-0">
                        <input class="form-check-input" type="checkbox" id="sec-pagar" checked>
                        <label class="form-check-label" for="sec-pagar">
                            <span class="badge bg-danger me-1">A</span><?= htmlspecialchars($t['report_include_pagar']) ?>
                        </label>
                    </div>
                    <div class="form-check form-check-inline m-0">
                        <input class="form-check-input" type="checkbox" id="sec-receber" checked>
                        <label class="form-check-label" for="sec-receber">
                            <span class="badge bg-success me-1">A</span><?= htmlspecialchars($t['report_include_receber']) ?>
                        </label>
                    </div>
                    <div class="form-check form-check-inline m-0">
                        <input class="form-check-input" type="checkbox" id="sec-gastos" checked>
                        <label class="form-check-label" for="sec-gastos">
                            <span class="badge me-1" style="background:#e67e22">A</span><?= htmlspecialchars($t['report_include_gastos']) ?>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Período -->
            <div class="mb-4">
                <p class="fw-semibold mb-2"><?= htmlspecialchars($t['report_period']) ?></p>
                <div class="row g-2 align-items-end">
                    <div class="col-sm-auto">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="all-months">
                            <label class="form-check-label" for="all-months"><?= htmlspecialchars($t['report_all_months']) ?></label>
                        </div>
                    </div>
                    <div class="col-sm-auto" id="period-inputs">
                        <div class="row g-2">
                            <div class="col-auto">
                                <select class="form-select form-select-sm" id="r-mes">
                                    <option value="">— Mês —</option>
                                    <?php
                                    $meses = ['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'];
                                    foreach ($meses as $i => $m):
                                        $selected = ($i + 1) === (int) date('n') ? 'selected' : '';
                                    ?>
                                    <option value="<?= $i + 1 ?>" <?= $selected ?>><?= $m ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-auto">
                                <input type="number" class="form-control form-control-sm" id="r-ano"
                                       value="<?= date('Y') ?>" min="2020" max="2099" style="width:90px">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botão -->
            <button id="btn-gerar-pdf" class="btn btn-danger fw-semibold px-4">
                <i class="bi bi-file-earmark-pdf me-2"></i><?= htmlspecialchars($t['report_btn']) ?>
            </button>
            <span id="pdf-status" class="ms-3 text-muted small" style="display:none">
                <span class="spinner-border spinner-border-sm text-danger me-1"></span><?= htmlspecialchars($t['report_generating']) ?>
            </span>
        </div>
    </div>

    <!-- Preview info -->
    <div id="pdf-info" class="alert alert-info d-flex align-items-center gap-2" style="display:none!important">
        <i class="bi bi-info-circle-fill flex-shrink-0"></i>
        <div id="pdf-info-text"></div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.3/jspdf.plugin.autotable.min.js"></script>

<script>
'use strict';

// Config vinda do PHP
const REPORT_CFG = {
    locale:   '<?= $locale ?>',
    currency: '<?= $currency ?>',
    timezone: '<?= $timezone ?>',
    appName:  <?= json_encode($t['app_name']) ?>,
};

const LABELS = {
    pagar:   <?= json_encode($t['report_include_pagar']) ?>,
    receber: <?= json_encode($t['report_include_receber']) ?>,
    gastos:  <?= json_encode($t['report_include_gastos']) ?>,
    noData:  <?= json_encode($t['report_no_data']) ?>,
    colDesc: <?= json_encode($t['col_desc']) ?>,
    colCat:  <?= json_encode($t['col_category']) ?>,
    colVal:  <?= json_encode($t['col_value']) ?>,
    colDue:  <?= json_encode($t['col_due']) ?>,
    colPay:  <?= json_encode($t['col_payment']) ?>,
    colRec:  <?= json_encode($t['col_receipt']) ?>,
    colDate: <?= json_encode($t['col_date']) ?>,
    colStat: <?= json_encode($t['col_status']) ?>,
};

// ----------------------------------------------------------------
// Utilitários
// ----------------------------------------------------------------
function fmtCurrency(v) {
    return new Intl.NumberFormat(REPORT_CFG.locale, {
        style: 'currency', currency: REPORT_CFG.currency,
    }).format(v ?? 0);
}

function fmtDate(s) {
    if (!s) return '—';
    const [y, m, d] = s.split('-');
    return `${d}/${m}/${y}`;
}

async function fetchApi(resource, params = {}) {
    const url = new URL('/api.php', window.location.origin);
    url.searchParams.set('resource', resource);
    Object.entries(params).forEach(([k, v]) => { if (v) url.searchParams.set(k, v); });
    const res  = await fetch(url.toString());
    const json = await res.json();
    if (!json.success) throw new Error(json.error ?? 'Erro na API');
    return json.data;
}

// ----------------------------------------------------------------
// Toggle período
// ----------------------------------------------------------------
document.getElementById('all-months').addEventListener('change', function () {
    document.getElementById('period-inputs').style.display = this.checked ? 'none' : '';
});

// ----------------------------------------------------------------
// Geração do PDF
// ----------------------------------------------------------------
document.getElementById('btn-gerar-pdf').addEventListener('click', async () => {
    const secPagar   = document.getElementById('sec-pagar').checked;
    const secReceber = document.getElementById('sec-receber').checked;
    const secGastos  = document.getElementById('sec-gastos').checked;

    if (!secPagar && !secReceber && !secGastos) {
        alert(<?= json_encode($t['report_no_section']) ?>);
        return;
    }

    const allMonths = document.getElementById('all-months').checked;
    const mes  = allMonths ? '' : (document.getElementById('r-mes').value  || '');
    const ano  = allMonths ? '' : (document.getElementById('r-ano').value  || '');
    const params = { mes, ano };

    const btn      = document.getElementById('btn-gerar-pdf');
    const statusEl = document.getElementById('pdf-status');
    btn.disabled   = true;
    statusEl.style.display = 'inline';

    try {
        // Busca dados
        const [pagarData, receberData, gastosData] = await Promise.all([
            secPagar   ? fetchApi('contas-pagar',   params) : Promise.resolve([]),
            secReceber ? fetchApi('contas-receber', params) : Promise.resolve([]),
            secGastos  ? fetchApi('gastos',         params) : Promise.resolve([]),
        ]);

        buildPdf({ pagarData, receberData, gastosData, secPagar, secReceber, secGastos, mes, ano });
    } catch (err) {
        alert('Erro ao gerar relatório: ' + err.message);
    } finally {
        btn.disabled = false;
        statusEl.style.display = 'none';
    }
});

function buildPdf({ pagarData, receberData, gastosData, secPagar, secReceber, secGastos, mes, ano }) {
    const { jsPDF } = window.jspdf;
    const doc   = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
    const pageW = doc.internal.pageSize.getWidth();
    let   curY  = 15;

    // ----------------------------------------------------------------
    // Título principal
    // ----------------------------------------------------------------
    doc.setFontSize(18);
    doc.setTextColor(30, 30, 30);
    doc.setFont(undefined, 'bold');
    doc.text(REPORT_CFG.appName, pageW / 2, curY, { align: 'center' });
    curY += 7;

    // Subtítulo: período
    doc.setFontSize(10);
    doc.setFont(undefined, 'normal');
    doc.setTextColor(100, 100, 100);
    const periodoLabel = (mes && ano)
        ? `Período: ${mes.toString().padStart(2,'0')}/${ano}`
        : (ano ? `Ano: ${ano}` : 'Todos os registros');
    doc.text(periodoLabel, pageW / 2, curY, { align: 'center' });
    curY += 10;

    // Linha separadora
    doc.setDrawColor(200, 200, 200);
    doc.line(15, curY, pageW - 15, curY);
    curY += 6;

    // ----------------------------------------------------------------
    // Helper: cabeçalho de seção
    // ----------------------------------------------------------------
    function sectionHeader(label, r, g, b) {
        // Adiciona nova página se não houver espaço suficiente
        if (curY > doc.internal.pageSize.getHeight() - 40) {
            doc.addPage();
            curY = 15;
        }

        doc.setFillColor(r, g, b);
        doc.roundedRect(15, curY, pageW - 30, 9, 2, 2, 'F');
        doc.setFontSize(11);
        doc.setFont(undefined, 'bold');
        doc.setTextColor(255, 255, 255);
        doc.text(label, pageW / 2, curY + 6.2, { align: 'center' });
        curY += 12;
    }

    // Helper: linha de total
    function totalLine(label, value) {
        doc.setFontSize(10);
        doc.setFont(undefined, 'bold');
        doc.setTextColor(50, 50, 50);
        doc.text(`${label}: ${fmtCurrency(value)}`, pageW - 15, curY, { align: 'right' });
        curY += 7;
    }

    // ----------------------------------------------------------------
    // Seção: A Pagar (vermelho)
    // ----------------------------------------------------------------
    if (secPagar) {
        sectionHeader('▶ ' + LABELS.pagar, 192, 57, 43);

        if (!pagarData.length) {
            doc.setFontSize(9);
            doc.setFont(undefined, 'italic');
            doc.setTextColor(150, 150, 150);
            doc.text(LABELS.noData, 15, curY);
            curY += 10;
        } else {
            doc.autoTable({
                startY: curY,
                margin: { left: 15, right: 15 },
                styles: { fontSize: 8, cellPadding: 2.5 },
                headStyles: { fillColor: [220, 100, 90], textColor: 255, fontStyle: 'bold' },
                alternateRowStyles: { fillColor: [255, 248, 248] },
                columns: [
                    { header: LABELS.colDesc,  dataKey: 'descricao' },
                    { header: LABELS.colCat,   dataKey: 'categoria' },
                    { header: LABELS.colVal,   dataKey: 'valor' },
                    { header: LABELS.colDue,   dataKey: 'data_vencimento' },
                    { header: LABELS.colPay,   dataKey: 'data_pagamento' },
                    { header: LABELS.colStat,  dataKey: 'status' },
                ],
                body: pagarData.map(r => ({
                    descricao:       r.descricao,
                    categoria:       r.categoria,
                    valor:           fmtCurrency(r.valor),
                    data_vencimento: fmtDate(r.data_vencimento),
                    data_pagamento:  fmtDate(r.data_pagamento),
                    status:          r.status,
                })),
                columnStyles: {
                    valor: { halign: 'right' },
                },
                didDrawPage: () => {},
            });
            curY = doc.lastAutoTable.finalY + 4;
            const totalPagar = pagarData.reduce((s, r) => s + parseFloat(r.valor ?? 0), 0);
            totalLine('Total ' + LABELS.pagar, totalPagar);
            curY += 4;
        }
    }

    // ----------------------------------------------------------------
    // Seção: A Receber (verde)
    // ----------------------------------------------------------------
    if (secReceber) {
        sectionHeader('▶ ' + LABELS.receber, 39, 174, 96);

        if (!receberData.length) {
            doc.setFontSize(9);
            doc.setFont(undefined, 'italic');
            doc.setTextColor(150, 150, 150);
            doc.text(LABELS.noData, 15, curY);
            curY += 10;
        } else {
            doc.autoTable({
                startY: curY,
                margin: { left: 15, right: 15 },
                styles: { fontSize: 8, cellPadding: 2.5 },
                headStyles: { fillColor: [50, 168, 100], textColor: 255, fontStyle: 'bold' },
                alternateRowStyles: { fillColor: [248, 255, 250] },
                columns: [
                    { header: LABELS.colDesc,  dataKey: 'descricao' },
                    { header: LABELS.colCat,   dataKey: 'categoria' },
                    { header: LABELS.colVal,   dataKey: 'valor' },
                    { header: LABELS.colDue,   dataKey: 'data_vencimento' },
                    { header: LABELS.colRec,   dataKey: 'data_recebimento' },
                    { header: LABELS.colStat,  dataKey: 'status' },
                ],
                body: receberData.map(r => ({
                    descricao:        r.descricao,
                    categoria:        r.categoria,
                    valor:            fmtCurrency(r.valor),
                    data_vencimento:  fmtDate(r.data_vencimento),
                    data_recebimento: fmtDate(r.data_recebimento),
                    status:           r.status,
                })),
                columnStyles: {
                    valor: { halign: 'right' },
                },
            });
            curY = doc.lastAutoTable.finalY + 4;
            const totalReceber = receberData.reduce((s, r) => s + parseFloat(r.valor ?? 0), 0);
            totalLine('Total ' + LABELS.receber, totalReceber);
            curY += 4;
        }
    }

    // ----------------------------------------------------------------
    // Seção: Gastos Variáveis (laranja)
    // ----------------------------------------------------------------
    if (secGastos) {
        sectionHeader('▶ ' + LABELS.gastos, 230, 126, 34);

        if (!gastosData.length) {
            doc.setFontSize(9);
            doc.setFont(undefined, 'italic');
            doc.setTextColor(150, 150, 150);
            doc.text(LABELS.noData, 15, curY);
            curY += 10;
        } else {
            doc.autoTable({
                startY: curY,
                margin: { left: 15, right: 15 },
                styles: { fontSize: 8, cellPadding: 2.5 },
                headStyles: { fillColor: [220, 130, 50], textColor: 255, fontStyle: 'bold' },
                alternateRowStyles: { fillColor: [255, 252, 245] },
                columns: [
                    { header: LABELS.colDesc, dataKey: 'descricao' },
                    { header: LABELS.colCat,  dataKey: 'categoria' },
                    { header: LABELS.colVal,  dataKey: 'valor' },
                    { header: LABELS.colDate, dataKey: 'data' },
                    { header: LABELS.colDesc + ' (obs)', dataKey: 'observacao' },
                ],
                body: gastosData.map(r => ({
                    descricao:  r.descricao,
                    categoria:  r.categoria,
                    valor:      fmtCurrency(r.valor),
                    data:       fmtDate(r.data),
                    observacao: r.observacao ?? '',
                })),
                columnStyles: {
                    valor: { halign: 'right' },
                },
            });
            curY = doc.lastAutoTable.finalY + 4;
            const totalGastos = gastosData.reduce((s, r) => s + parseFloat(r.valor ?? 0), 0);
            totalLine('Total ' + LABELS.gastos, totalGastos);
            curY += 4;
        }
    }

    // ----------------------------------------------------------------
    // Rodapé vermelho em todas as páginas (após todos os autoTable)
    // ----------------------------------------------------------------
    const totalPages = doc.internal.getNumberOfPages();
    const pageH      = doc.internal.pageSize.getHeight();
    const now        = new Date().toLocaleString(REPORT_CFG.locale);

    for (let i = 1; i <= totalPages; i++) {
        doc.setPage(i);

        // Linha
        doc.setDrawColor(220, 53, 69);
        doc.setLineWidth(0.3);
        doc.line(15, pageH - 14, pageW - 15, pageH - 14);

        // Texto
        doc.setFontSize(8);
        doc.setFont(undefined, 'normal');
        doc.setTextColor(192, 57, 43);
        doc.text(now, 15, pageH - 9);
        doc.text(`${i} / ${totalPages}`, pageW - 15, pageH - 9, { align: 'right' });
    }

    // ----------------------------------------------------------------
    // Nome do arquivo e download
    // ----------------------------------------------------------------
    const safePeriod = (mes && ano) ? `${mes}-${ano}` : (ano || 'todos');
    doc.save(`relatorio_${safePeriod}.pdf`);
}
</script>
</body>
</html>

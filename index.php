<?php
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/vendor/autoload.php';

use App\Services\SettingsService;

$_settings  = (new SettingsService())->get();
$_lang      = $_settings['lang'] ?? 'pt';
$_validLangs = ['pt', 'en', 'es', 'ja'];
if (!in_array($_lang, $_validLangs, true)) $_lang = 'pt';
$_t = require __DIR__ . '/lang/' . $_lang . '.php';
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($_lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Gastos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/app.css?v=<?= filemtime(__DIR__ . '/assets/css/app.css') ?>" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        window.APP_CONFIG = {
            locale:   <?= json_encode($_settings['locale']   ?? 'ja-JP') ?>,
            currency: <?= json_encode($_settings['currency'] ?? 'JPY') ?>,
            timezone: <?= json_encode($_settings['timezone'] ?? 'Asia/Tokyo') ?>,
            lang:     <?= json_encode($_lang) ?>,
        };
        window.LANG = <?= json_encode($_t, JSON_UNESCAPED_UNICODE) ?>;
    </script>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-primary shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">
            <i class="bi bi-wallet2 me-2"></i><span data-lang="app_name"><?= htmlspecialchars($_t['app_name']) ?></span>
        </a>
        <div class="d-flex align-items-center gap-2">
            <span class="navbar-text text-white-50 small d-none d-sm-inline" id="current-date"></span>
            <a href="relatorio.php" class="btn btn-sm btn-outline-light" title="<?= htmlspecialchars($_t['report']) ?>">
                <i class="bi bi-file-earmark-pdf me-1"></i><span class="d-none d-md-inline" data-lang="report"><?= htmlspecialchars($_t['report']) ?></span>
            </a>
            <a href="configuracoes.php" class="btn btn-sm btn-outline-light" title="<?= htmlspecialchars($_t['settings']) ?>">
                <i class="bi bi-gear-fill me-1"></i><span class="d-none d-md-inline" data-lang="settings"><?= htmlspecialchars($_t['settings']) ?></span>
            </a>
            <a href="logout.php" class="btn btn-sm btn-outline-light" title="<?= htmlspecialchars($_t['logout']) ?>">
                <i class="bi bi-box-arrow-right me-1"></i><span class="d-none d-sm-inline" data-lang="logout"><?= htmlspecialchars($_t['logout']) ?></span>
            </a>
        </div>
    </div>
</nav>

<div class="container-fluid py-4 px-4">

    <!-- ============================================================
         Abas de Navegação
         ============================================================ -->
    <ul class="nav nav-tabs mb-4" id="mainTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link active" id="tab-dashboard-link" data-bs-toggle="tab" href="#tab-dashboard" role="tab">
                <i class="bi bi-speedometer2 me-1"></i><span data-lang="tab_dashboard">Dashboard</span>
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="tab-gastos-link" data-bs-toggle="tab" href="#tab-gastos" role="tab">
                <i class="bi bi-cart3 me-1"></i><span data-lang="tab_gastos">Gastos</span>
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="tab-pagar-link" data-bs-toggle="tab" href="#tab-pagar" role="tab">
                <i class="bi bi-arrow-up-circle me-1"></i><span data-lang="tab_pagar">A Pagar</span>
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="tab-receber-link" data-bs-toggle="tab" href="#tab-receber" role="tab">
                <i class="bi bi-arrow-down-circle me-1"></i><span data-lang="tab_receber">A Receber</span>
            </a>
        </li>
    </ul>

    <div class="tab-content">

        <!-- ============================================================
             Aba: Dashboard
             ============================================================ -->
        <div class="tab-pane fade show active" id="tab-dashboard" role="tabpanel">

            <!-- Cards: 5 colunas responsivas -->
            <div class="row g-3 mb-4 row-cols-1 row-cols-sm-2 row-cols-xl-5">

                <!-- A Pagar -->
                <div class="col">
                    <div class="card summary-card card-clickable border-0 shadow-sm h-100 border-start border-danger border-5" onclick="goToTab('tab-pagar-link')" title="Ver contas a pagar">
                        <div class="card-body">
                            <p class="card-label"><i class="bi bi-arrow-up-circle-fill text-danger me-1"></i>A Pagar <i class="bi bi-box-arrow-in-right float-end text-muted opacity-50"></i></p>
                            <div class="card-value text-danger" id="dash-a-pagar">¥0</div>
                            <p class="card-sub mb-0" id="dash-pagar-qtd">0 conta(s) pendente(s)</p>
                        </div>
                    </div>
                </div>

                <!-- A Receber -->
                <div class="col">
                    <div class="card summary-card card-clickable border-0 shadow-sm h-100 border-start border-success border-5" onclick="goToTab('tab-receber-link')" title="Ver contas a receber">
                        <div class="card-body">
                            <p class="card-label"><i class="bi bi-arrow-down-circle-fill text-success me-1"></i>A Receber <i class="bi bi-box-arrow-in-right float-end text-muted opacity-50"></i></p>
                            <div class="card-value text-success" id="dash-a-receber">¥0</div>
                            <p class="card-sub mb-0" id="dash-receber-qtd">0 conta(s) pendente(s)</p>
                        </div>
                    </div>
                </div>

                <!-- Compras do Mês -->
                <div class="col">
                    <div class="card summary-card card-clickable border-0 shadow-sm h-100 border-start border-5" style="border-color:#e67e22!important" onclick="goToTab('tab-gastos-link')" title="Ver gastos variáveis">
                        <div class="card-body">
                            <p class="card-label"><i class="bi bi-cart-fill me-1" style="color:#e67e22"></i>Compras do Mês <i class="bi bi-box-arrow-in-right float-end text-muted opacity-50"></i></p>
                            <div class="card-value" style="color:#e67e22" id="dash-compras">¥0</div>
                            <p class="card-sub mb-0" id="dash-compras-qtd">0 compra(s)</p>
                            <p class="card-sub mb-0" id="dash-compras-avg"></p>
                            <p class="card-sub mb-0 mt-1" id="dash-compras-var"></p>
                        </div>
                    </div>
                </div>

                <!-- Saldo Projetado -->
                <div class="col">
                    <div class="card summary-card border-0 shadow-sm h-100 border-start border-primary border-5">
                        <div class="card-body">
                            <p class="card-label"><i class="bi bi-calculator-fill text-primary me-1"></i>Saldo Projetado</p>
                            <div class="card-value" id="dash-saldo">¥0</div>
                            <p class="card-sub mb-0">Receber − Pagar − Compras</p>
                        </div>
                    </div>
                </div>

                <!-- Vencido -->
                <div class="col">
                    <div class="card summary-card card-clickable border-0 shadow-sm h-100 border-start border-warning border-5" onclick="goToTab('tab-pagar-link')" title="Ver contas vencidas">
                        <div class="card-body">
                            <p class="card-label"><i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>Vencido <i class="bi bi-box-arrow-in-right float-end text-muted opacity-50"></i></p>
                            <div class="card-value text-warning" id="dash-vencido">¥0</div>
                            <p class="card-sub mb-0">A pagar com prazo expirado</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center d-flex justify-content-center gap-2">
                <button class="btn btn-warning btn-sm fw-semibold" onclick="Gastos.openModal()">
                    <i class="bi bi-plus-circle-fill me-1"></i>Nova Compra
                </button>
                <button class="btn btn-outline-secondary btn-sm" onclick="Dashboard.load()">
                    <i class="bi bi-arrow-clockwise me-1"></i>Atualizar
                </button>
            </div>

            <!-- Gráfico de gastos por categoria -->
            <div class="card section-card shadow-sm p-3 mt-4">
                <h6 class="fw-semibold mb-3">
                    <i class="bi bi-bar-chart-horizontal me-2 text-warning"></i>Maiores Gastos por Categoria — Este Mês
                </h6>
                <div id="chart-empty" class="text-center text-muted small py-3" style="display:none">
                    Nenhum gasto registrado neste mês.
                </div>
                <div id="chart-container" style="position:relative">
                    <canvas id="gastos-chart"></canvas>
                </div>
            </div>
        </div>

        <!-- ============================================================
             Aba: Gastos Variáveis
             ============================================================ -->
        <div class="tab-pane fade" id="tab-gastos" role="tabpanel">

            <!-- Cabeçalho -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-cart3 me-2" style="color:#e67e22"></i>Gastos Variáveis
                </h5>
                <button class="btn btn-warning text-dark fw-semibold" id="btn-nova-compra">
                    <i class="bi bi-plus-circle me-1"></i>Nova Compra
                </button>
            </div>

            <!-- Mini stats do mês -->
            <div class="row g-3 mb-3">
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm text-center p-3">
                        <div class="text-muted small fw-semibold mb-1">TOTAL DO MÊS</div>
                        <div class="fw-bold fs-5" id="g-stat-total">¥0</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm text-center p-3">
                        <div class="text-muted small fw-semibold mb-1">MÉDIA DIÁRIA</div>
                        <div class="fw-bold fs-5" id="g-stat-avg">¥0/dia</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm text-center p-3">
                        <div class="text-muted small fw-semibold mb-1">QTD. COMPRAS</div>
                        <div class="fw-bold fs-5" id="g-stat-count">0</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm text-center p-3">
                        <div class="text-muted small fw-semibold mb-1">VARIAÇÃO</div>
                        <div class="fw-bold fs-6" id="g-stat-var">—</div>
                    </div>
                </div>
            </div>

            <!-- Breakdown por categoria (preenchido via JS) -->
            <div id="gastos-breakdown"></div>

            <!-- Filtros -->
            <div class="card filter-card shadow-sm mb-3">
                <div class="card-body py-2 px-3">
                    <form id="g-filter-form" class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">Busca</label>
                            <input type="text" class="form-control form-control-sm" id="g-filter-busca" placeholder="Descrição...">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold mb-1">Categoria</label>
                            <select class="form-select form-select-sm" id="g-filter-cat">
                                <option value="">Todas</option>
                                <option>Alimentação</option><option>Transporte</option>
                                <option>Lazer</option><option>Saúde</option>
                                <option>Educação</option><option>Vestuário</option>
                                <option>Eletrônicos</option><option>Casa</option>
                                <option>Pets</option><option>Outros</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold mb-1">Mês</label>
                            <select class="form-select form-select-sm" id="g-filter-mes">
                                <option value="">Todos</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold mb-1">Ano</label>
                            <input type="number" class="form-control form-control-sm" id="g-filter-ano" placeholder="2026" min="2020" max="2099">
                        </div>
                        <div class="col-md-auto">
                            <button type="submit" class="btn btn-warning btn-sm text-dark">
                                <i class="bi bi-search me-1"></i>Filtrar
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm ms-1" id="g-filter-reset">
                                <i class="bi bi-x-circle me-1"></i>Limpar
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabela -->
            <div class="card section-card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Descrição</th>
                                <th>Categoria</th>
                                <th class="text-end">Valor</th>
                                <th>Data</th>
                                <th>Observação</th>
                                <th class="text-center" style="width:90px">Ações</th>
                            </tr>
                        </thead>
                        <tbody id="g-tbody">
                            <tr class="loading-row">
                                <td colspan="6" class="text-center py-4">
                                    Selecione a aba para carregar os gastos.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ============================================================
             Aba: Contas a Pagar
             ============================================================ -->
        <div class="tab-pane fade" id="tab-pagar" role="tabpanel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-arrow-up-circle text-danger me-2"></i>Contas a Pagar</h5>
                <button class="btn btn-danger" id="btn-nova-conta-pagar">
                    <i class="bi bi-plus-circle me-1"></i>Nova Conta
                </button>
            </div>

            <div class="card filter-card shadow-sm mb-3">
                <div class="card-body py-2 px-3">
                    <form id="cp-filter-form" class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">Busca</label>
                            <input type="text" class="form-control form-control-sm" id="cp-filter-busca" placeholder="Descrição...">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold mb-1">Status</label>
                            <select class="form-select form-select-sm" id="cp-filter-status">
                                <option value="">Todos</option>
                                <option value="pendente">Pendente</option>
                                <option value="pago">Pago</option>
                                <option value="cancelado">Cancelado</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold mb-1">Mês</label>
                            <select class="form-select form-select-sm" id="cp-filter-mes"><option value="">Todos</option></select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold mb-1">Ano</label>
                            <input type="number" class="form-control form-control-sm" id="cp-filter-ano" placeholder="2026" min="2020" max="2099">
                        </div>
                        <div class="col-md-auto">
                            <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-search me-1"></i>Filtrar</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm ms-1" id="cp-filter-reset"><i class="bi bi-x-circle me-1"></i>Limpar</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card section-card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Descrição</th><th>Categoria</th><th class="text-end">Valor</th>
                                <th>Vencimento</th><th>Pagamento</th><th>Status</th>
                                <th class="text-center" style="width:90px">Ações</th>
                            </tr>
                        </thead>
                        <tbody id="cp-tbody">
                            <tr class="loading-row"><td colspan="7" class="text-center py-4"><span class="spinner-border spinner-border-sm text-secondary me-2"></span>Carregando...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ============================================================
             Aba: Contas a Receber
             ============================================================ -->
        <div class="tab-pane fade" id="tab-receber" role="tabpanel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-arrow-down-circle text-success me-2"></i>Contas a Receber</h5>
                <button class="btn btn-success" id="btn-nova-conta-receber">
                    <i class="bi bi-plus-circle me-1"></i>Nova Conta
                </button>
            </div>

            <div class="card filter-card shadow-sm mb-3">
                <div class="card-body py-2 px-3">
                    <form id="cr-filter-form" class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">Busca</label>
                            <input type="text" class="form-control form-control-sm" id="cr-filter-busca" placeholder="Descrição...">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold mb-1">Status</label>
                            <select class="form-select form-select-sm" id="cr-filter-status">
                                <option value="">Todos</option>
                                <option value="pendente">Pendente</option>
                                <option value="recebido">Recebido</option>
                                <option value="cancelado">Cancelado</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold mb-1">Mês</label>
                            <select class="form-select form-select-sm" id="cr-filter-mes"><option value="">Todos</option></select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold mb-1">Ano</label>
                            <input type="number" class="form-control form-control-sm" id="cr-filter-ano" placeholder="2026" min="2020" max="2099">
                        </div>
                        <div class="col-md-auto">
                            <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-search me-1"></i>Filtrar</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm ms-1" id="cr-filter-reset"><i class="bi bi-x-circle me-1"></i>Limpar</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card section-card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Descrição</th><th>Categoria</th><th class="text-end">Valor</th>
                                <th>Vencimento</th><th>Recebimento</th><th>Status</th>
                                <th class="text-center" style="width:90px">Ações</th>
                            </tr>
                        </thead>
                        <tbody id="cr-tbody">
                            <tr class="loading-row"><td colspan="7" class="text-center py-4"><span class="spinner-border spinner-border-sm text-secondary me-2"></span>Carregando...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div><!-- /tab-content -->
</div><!-- /container -->

<!-- ============================================================
     Modal — Contas a Pagar / Receber
     ============================================================ -->
<div class="modal fade" id="contaModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modal-title">Nova Conta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="conta-form" novalidate autocomplete="off">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Descrição <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="f-descricao" required maxlength="255" placeholder="Ex: Conta de luz...">
                            <div class="invalid-feedback">Descrição é obrigatória.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Valor (¥) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="f-valor" required min="1" step="1" placeholder="0">
                            <div class="invalid-feedback">Informe um valor válido.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Categoria</label>
                            <select class="form-select" id="f-categoria"></select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Vencimento <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="f-vencimento" required>
                            <div class="invalid-feedback">Data obrigatória.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" id="data-liquidacao-label">Data de Pagamento</label>
                            <input type="date" class="form-control" id="f-liquidacao">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Status</label>
                            <select class="form-select" id="f-status"></select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Observação</label>
                            <textarea class="form-control" id="f-observacao" rows="2" maxlength="1000" placeholder="Anotações adicionais..."></textarea>
                        </div>
                    </div>
                </form>

                <!-- Fotos -->
                <div class="mt-3 pt-3 border-top">
                    <p class="fw-semibold mb-2 small"><i class="bi bi-camera me-1 text-secondary"></i>Fotos anexadas</p>
                    <div id="modal-photo-preview" class="row g-2 mb-2"></div>
                    <label class="btn btn-outline-secondary btn-sm" style="cursor:pointer">
                        <i class="bi bi-paperclip me-1"></i>Adicionar foto
                        <input type="file" id="modal-photo-input" accept="image/*" multiple style="display:none">
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle me-1"></i>Cancelar</button>
                <button type="button" class="btn btn-primary" id="btn-save-conta"><i class="bi bi-check-circle me-1"></i>Salvar</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     Modal — Gastos Variáveis
     ============================================================ -->
<div class="modal fade" id="gastosModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:#fff8f0;border-bottom:1px solid #fde8cc">
                <h5 class="modal-title fw-bold" id="g-modal-title">
                    <i class="bi bi-cart3 me-2" style="color:#e67e22"></i>Nova Compra
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="gastos-form" novalidate autocomplete="off">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Descrição <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="g-descricao" required maxlength="255" placeholder="Ex: Supermercado, Gasolina...">
                            <div class="invalid-feedback">Descrição é obrigatória.</div>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Valor (¥) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="g-valor" required min="1" step="1" placeholder="0">
                            <div class="invalid-feedback">Informe um valor válido.</div>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Data <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="g-data" required>
                            <div class="invalid-feedback">Data obrigatória.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Categoria</label>
                            <select class="form-select" id="g-categoria"></select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Observação</label>
                            <textarea class="form-control" id="g-obs" rows="2" maxlength="500" placeholder="Opcional..."></textarea>
                        </div>
                    </div>
                </form>

                <!-- Fotos -->
                <div class="mt-3 pt-3 border-top">
                    <p class="fw-semibold mb-2 small"><i class="bi bi-camera me-1 text-secondary"></i>Fotos anexadas</p>
                    <div id="gasto-photo-preview" class="row g-2 mb-2"></div>
                    <label class="btn btn-outline-secondary btn-sm" style="cursor:pointer">
                        <i class="bi bi-paperclip me-1"></i>Adicionar foto
                        <input type="file" id="gasto-photo-input" accept="image/*" multiple style="display:none">
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle me-1"></i>Cancelar</button>
                <button type="button" class="btn btn-warning text-dark fw-semibold" id="btn-save-gasto"><i class="bi bi-check-circle me-1"></i>Salvar</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     Modal — Anexos de Imagem
     ============================================================ -->
<div class="modal fade" id="attachModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="attach-title">
                    <i class="bi bi-paperclip me-2"></i>Anexos
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Área de upload (sempre visível no topo) -->
                <label id="attach-dropzone" class="attach-dropzone w-100 mb-3" style="cursor:pointer">
                    <i class="bi bi-cloud-arrow-up fs-2 d-block mb-1 text-primary"></i>
                    <span class="fw-semibold text-primary">Clique para selecionar imagens</span>
                    <span class="d-block text-muted small mt-1">JPG, PNG, WebP — compactado automaticamente para até 500 KB</span>
                    <input type="file" id="attach-file-input" accept="image/*" multiple style="display:none">
                </label>
                <span id="attach-upload-status" class="d-block text-center text-muted small mb-3" style="min-height:1.2rem"></span>

                <!-- Galeria -->
                <div id="attach-gallery" class="row g-2"></div>
            </div>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" id="toast-container" aria-live="polite"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js?v=<?= filemtime(__DIR__ . '/assets/js/app.js') ?>"></script>
</body>
</html>

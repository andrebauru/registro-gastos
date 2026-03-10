'use strict';

// =============================================================
// Configuração
// =============================================================
const CONFIG = {
    API_URL: '/api.php',

    CATEGORIAS_PAGAR: [
        'Alimentação', 'Habitação', 'Transporte', 'Saúde',
        'Educação', 'Lazer', 'Serviços', 'Assinaturas', 'Outros',
    ],

    CATEGORIAS_RECEBER: [
        'Salário', 'Freelance', 'Aluguel', 'Investimentos',
        'Vendas', 'Reembolso', 'Bônus', 'Outros',
    ],

    CATEGORIAS_GASTOS: [
        'Alimentação', 'Transporte', 'Lazer', 'Saúde',
        'Educação', 'Vestuário', 'Eletrônicos', 'Casa', 'Pets', 'Outros',
    ],

    CATEGORY_COLORS: {
        'Alimentação': '#e67e22',
        'Transporte':  '#3498db',
        'Lazer':       '#9b59b6',
        'Saúde':       '#e74c3c',
        'Educação':    '#1abc9c',
        'Vestuário':   '#e91e63',
        'Eletrônicos': '#607d8b',
        'Casa':        '#795548',
        'Pets':        '#ff9800',
        'Outros':      '#95a5a6',
        // contas
        'Habitação':   '#2ecc71',
        'Serviços':    '#16a085',
        'Assinaturas': '#8e44ad',
        'Salário':     '#27ae60',
        'Freelance':   '#2980b9',
        'Aluguel':     '#f39c12',
        'Investimentos':'#1abc9c',
        'Vendas':      '#e74c3c',
        'Reembolso':   '#3498db',
        'Bônus':       '#2ecc71',
    },

    MESES: [
        'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
        'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro',
    ],
};

// =============================================================
// Cliente HTTP
// =============================================================
const Api = {
    async request(method, resource, { id = null, action = null, params = {}, body = null } = {}) {
        const url = new URL(CONFIG.API_URL, window.location.origin);
        url.searchParams.set('resource', resource);
        if (id !== null) url.searchParams.set('id', id);
        if (action)      url.searchParams.set('action', action);
        Object.entries(params).forEach(([k, v]) => { if (v) url.searchParams.set(k, v); });

        const opts = { method, headers: { 'Content-Type': 'application/json; charset=utf-8' } };
        if (body !== null) opts.body = JSON.stringify(body);

        const res  = await fetch(url.toString(), opts);
        const json = await res.json();
        if (!json.success) throw new Error(json.error ?? 'Erro desconhecido na API.');
        return json.data;
    },

    get:       (resource, params = {}) => Api.request('GET',    resource, { params }),
    getById:   (resource, id)          => Api.request('GET',    resource, { id }),
    action:    (resource, action)      => Api.request('GET',    resource, { action }),
    post:      (resource, body)        => Api.request('POST',   resource, { body }),
    put:       (resource, id, body)    => Api.request('PUT',    resource, { id, body }),
    prorrogar: (resource, id)          => Api.request('PUT',    resource, { id, action: 'prorrogar' }),
    delete:    (resource, id)          => Api.request('DELETE', resource, { id }),
    dashboard: ()                      => Api.request('GET',    'dashboard'),
};

// =============================================================
// Utilitários
// =============================================================
const fmt = {
    currency: (v) => {
        const cfg = window.APP_CONFIG ?? {};
        return new Intl.NumberFormat(cfg.locale ?? 'ja-JP', {
            style: 'currency', currency: cfg.currency ?? 'JPY',
        }).format(v ?? 0);
    },

    date: (s) => {
        if (!s) return '—';
        const [y, m, d] = s.split('-');
        return `${d}/${m}/${y}`;
    },

    isOverdue: (dateStr, status) => {
        if (status !== 'pendente' || !dateStr) return false;
        const today = new Date(); today.setHours(0, 0, 0, 0);
        return new Date(dateStr + 'T00:00:00') < today;
    },

    escapeHtml: (s) =>
        String(s ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'),

    escapeAttr: (s) => String(s ?? '').replace(/'/g, "\\'"),
};

// =============================================================
// Internacionalização (i18n)
// =============================================================
const I18n = {
    apply() {
        const lang = window.LANG ?? {};
        document.querySelectorAll('[data-lang]').forEach(el => {
            const key = el.getAttribute('data-lang');
            if (lang[key] !== undefined) el.textContent = lang[key];
        });
    },
};

function categoryColor(cat) {
    return CONFIG.CATEGORY_COLORS[cat] ?? '#95a5a6';
}

function goToTab(linkId) {
    const el = document.getElementById(linkId);
    if (el) bootstrap.Tab.getOrCreateInstance(el).show();
}

function attachBtn(resource, item) {
    const n    = item.image_count ?? 0;
    const cls  = n > 0 ? 'btn-info text-white' : 'btn-outline-secondary';
    const tip  = n > 0 ? `${n} foto(s) anexada(s)` : 'Anexar foto';
    const badge = n > 0
        ? `<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
               style="font-size:0.55rem;padding:2px 5px;min-width:16px;line-height:1.3">${n}</span>`
        : '';
    return `<button class="btn btn-action ${cls} me-1 position-relative" title="${tip}"
        onclick="Attachments.open('${resource}',${item.id},'${fmt.escapeAttr(item.descricao)}')">
        <i class="bi bi-paperclip"></i>${badge}</button>`;
}

// =============================================================
// Helpers de UI
// =============================================================
const ui = {
    loadingRow: (cols) => `
        <tr class="loading-row">
            <td colspan="${cols}" class="text-center py-4">
                <span class="spinner-border spinner-border-sm text-secondary me-2"></span>Carregando...
            </td>
        </tr>`,

    errorRow: (cols) => `
        <tr>
            <td colspan="${cols}" class="text-center text-danger py-4">
                <i class="bi bi-exclamation-triangle me-2"></i>Erro ao carregar dados.
            </td>
        </tr>`,

    setText: (id, text) => {
        const el = document.getElementById(id);
        if (el) el.textContent = text;
    },
};

// =============================================================
// Toast
// =============================================================
const Toast = {
    show(msg, type = 'success') {
        const container = document.getElementById('toast-container');
        const id        = 'toast-' + Date.now();
        const bg        = type === 'success' ? 'bg-success' : 'bg-danger';
        const icon      = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';

        container.insertAdjacentHTML('beforeend', `
            <div id="${id}" class="toast align-items-center text-white ${bg} border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body"><i class="bi ${icon} me-2"></i>${fmt.escapeHtml(msg)}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>`);

        const el = document.getElementById(id);
        new bootstrap.Toast(el, { delay: 3500 }).show();
        el.addEventListener('hidden.bs.toast', () => el.remove());
    },
    success: (msg) => Toast.show(msg, 'success'),
    error:   (msg) => Toast.show(msg, 'error'),
};

// =============================================================
// Anexos de Imagem
// =============================================================
const Attachments = {
    resource: null,
    id:       null,

    async open(resource, id, desc) {
        this.resource = resource;
        this.id       = id;
        document.getElementById('attach-title').innerHTML =
            `<i class="bi bi-paperclip me-2"></i>Anexos — ${fmt.escapeHtml(desc)}`;
        document.getElementById('attach-upload-status').textContent = '';
        document.getElementById('attach-file-input').value = '';
        await this.loadGallery();
        bootstrap.Modal.getOrCreateInstance(document.getElementById('attachModal')).show();
    },

    async loadGallery() {
        const el = document.getElementById('attach-gallery');
        el.innerHTML = '<p class="text-muted small py-2">Carregando...</p>';
        try {
            const data = await Api.request('GET', this.resource, { id: this.id, action: 'upload' });
            this.renderGallery(data.files ?? []);
        } catch (err) {
            el.innerHTML = `<p class="text-danger small">Erro: ${fmt.escapeHtml(err.message)}</p>`;
        }
    },

    renderGallery(files) {
        const el = document.getElementById('attach-gallery');
        if (!files.length) {
            el.innerHTML = '<p class="text-muted small py-2"><i class="bi bi-images me-1"></i>Nenhuma imagem anexada ainda.</p>';
            return;
        }
        el.innerHTML = files.map(f => `
            <div class="col-6 col-sm-4 col-md-3">
                <div class="position-relative rounded overflow-hidden border bg-light attach-thumb">
                    <a href="${f.url}" target="_blank" rel="noopener">
                        <img src="${f.url}" alt="" loading="lazy"
                             style="width:100%;height:120px;object-fit:cover;display:block">
                    </a>
                    <button class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 p-0 lh-1"
                            style="width:22px;height:22px;font-size:0.72rem"
                            onclick="Attachments.deleteImage('${fmt.escapeAttr(f.filename)}')"
                            title="Excluir imagem">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
                <div class="text-muted text-truncate mt-1" style="font-size:0.7rem">${fmt.escapeHtml(f.filename)}</div>
            </div>`).join('');
    },

    async uploadFiles(input) {
        const files    = Array.from(input.files);
        const statusEl = document.getElementById('attach-upload-status');
        if (!files.length) return;

        statusEl.textContent = `Enviando ${files.length} imagem(ns)...`;
        let ok = 0;

        for (const file of files) {
            const fd  = new FormData();
            fd.append('image', file);
            try {
                const url = new URL(CONFIG.API_URL, window.location.origin);
                url.searchParams.set('resource', this.resource);
                url.searchParams.set('id',       this.id);
                url.searchParams.set('action',   'upload');
                const res  = await fetch(url.toString(), { method: 'POST', body: fd });
                const json = await res.json();
                if (!json.success) throw new Error(json.error ?? 'Erro');
                ok++;
            } catch (err) {
                Toast.error(`"${file.name}": ${err.message}`);
            }
        }

        input.value = '';
        statusEl.textContent = '';
        if (ok > 0) Toast.success(`${ok} imagem(ns) anexada(s) e compactada(s)!`);
        await this.loadGallery();
        this._reloadParent();
    },

    async deleteImage(filename) {
        if (!confirm('Excluir esta imagem?')) return;
        try {
            const url = new URL(CONFIG.API_URL, window.location.origin);
            url.searchParams.set('resource', this.resource);
            url.searchParams.set('id',       this.id);
            url.searchParams.set('action',   'upload');
            url.searchParams.set('file',     filename);
            const res  = await fetch(url.toString(), { method: 'DELETE' });
            const json = await res.json();
            if (!json.success) throw new Error(json.error ?? 'Erro');
            await this.loadGallery();
            this._reloadParent();
        } catch (err) {
            Toast.error('Erro: ' + err.message);
        }
    },

    _reloadParent() {
        ({ 'contas-pagar': ContasPagar, 'contas-receber': ContasReceber, gastos: Gastos }
        )[this.resource]?.load();
    },
};

// =============================================================
// Dashboard
// =============================================================
let gastosChart = null;

const Dashboard = {
    async load() {
        try {
            const data = await Api.dashboard();
            this.render(data);
        } catch (err) {
            Toast.error('Erro ao carregar dashboard: ' + err.message);
        }
    },

    render({ contas_pagar: p, contas_receber: r, gastos: g, saldo_projetado: saldo }) {
        this.renderChart(g?.breakdown_categorias);
        ui.setText('dash-a-pagar',     fmt.currency(p?.total_pendente));
        ui.setText('dash-pagar-qtd',   `${p?.qtd_pendente ?? 0} conta(s) pendente(s)`);
        ui.setText('dash-vencido',     fmt.currency(p?.total_vencido));
        ui.setText('dash-a-receber',   fmt.currency(r?.total_pendente));
        ui.setText('dash-receber-qtd', `${r?.qtd_pendente ?? 0} conta(s) pendente(s)`);

        // Saldo (dinâmico: verde/vermelho)
        const saldoEl = document.getElementById('dash-saldo');
        if (saldoEl) {
            saldoEl.textContent = fmt.currency(saldo);
            saldoEl.className   = 'card-value ' + (saldo >= 0 ? 'text-success' : 'text-danger');
        }

        // Compras do mês
        ui.setText('dash-compras',     fmt.currency(g?.total_mes_atual));
        ui.setText('dash-compras-qtd', `${g?.qtd_mes_atual ?? 0} compra(s) este mês`);
        ui.setText('dash-compras-avg', `Média: ${fmt.currency(g?.media_diaria)}/dia`);

        const varEl = document.getElementById('dash-compras-var');
        if (varEl) {
            const v = g?.variacao_percentual ?? 0;
            if (g?.total_mes_anterior > 0) {
                const sign = v > 0 ? '+' : '';
                const cls  = v > 0 ? 'text-danger' : 'text-success';
                varEl.innerHTML = `<i class="bi ${v > 0 ? 'bi-arrow-up' : 'bi-arrow-down'} me-1"></i>`
                                + `<span class="${cls}">${sign}${v}% vs mês anterior</span>`;
            } else {
                varEl.innerHTML = '<span class="text-muted">Primeiro mês de dados</span>';
            }
        }
    },

    renderChart(breakdown) {
        const emptyEl     = document.getElementById('chart-empty');
        const containerEl = document.getElementById('chart-container');
        const canvas      = document.getElementById('gastos-chart');

        if (!breakdown || breakdown.length === 0) {
            if (emptyEl)     emptyEl.style.display     = 'block';
            if (containerEl) containerEl.style.display = 'none';
            if (gastosChart) { gastosChart.destroy(); gastosChart = null; }
            return;
        }

        if (emptyEl)     emptyEl.style.display     = 'none';
        if (containerEl) containerEl.style.display = 'block';

        // Sorted largest → smallest (already from API, but ensure)
        const sorted = [...breakdown].sort((a, b) => b.total - a.total);

        const labels = sorted.map(c => c.categoria);
        const values = sorted.map(c => c.total);
        const colors = sorted.map(c => categoryColor(c.categoria));

        // Dynamic height: 48px per bar + some padding
        containerEl.style.height = `${Math.max(180, sorted.length * 52 + 40)}px`;

        if (gastosChart) {
            gastosChart.data.labels         = labels;
            gastosChart.data.datasets[0].data            = values;
            gastosChart.data.datasets[0].backgroundColor = colors.map(c => c + 'cc');
            gastosChart.data.datasets[0].borderColor     = colors;
            gastosChart.update();
            return;
        }

        gastosChart = new Chart(canvas, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: 'Total (' + (window.APP_CONFIG?.currency ?? '¥') + ')',
                    data:  values,
                    backgroundColor: colors.map(c => c + 'cc'),
                    borderColor:     colors,
                    borderWidth: 1,
                    borderRadius: 4,
                }],
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => ' ' + fmt.currency(ctx.parsed.x),
                        },
                    },
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            callback: val => fmt.currency(val),
                            font: { size: 11 },
                        },
                        grid: { color: 'rgba(0,0,0,0.05)' },
                    },
                    y: {
                        ticks: { font: { size: 12 } },
                        grid: { display: false },
                    },
                },
            },
        });
    },
};

// =============================================================
// Fotos nos Modais de criação/edição
// =============================================================
const ModalPhotos = {

    // Carrega fotos existentes do servidor (modo edição)
    async loadExisting(resource, id, previewId) {
        const el = document.getElementById(previewId);
        if (!el || !id) return;
        try {
            const data  = await Api.request('GET', resource, { id, action: 'upload' });
            const files = data.files ?? [];
            // Remove miniaturas antigas do servidor
            el.querySelectorAll('.server-photo').forEach(e => e.remove());
            files.forEach(f => {
                const col = document.createElement('div');
                col.className = 'col-auto server-photo';
                col.innerHTML = `
                    <div class="position-relative">
                        <a href="${f.url}" target="_blank" rel="noopener">
                            <img src="${f.url}" style="width:64px;height:64px;object-fit:cover;border-radius:8px;border:1px solid #dee2e6">
                        </a>
                        <button type="button" class="btn btn-danger position-absolute p-0 lh-1"
                                style="width:18px;height:18px;font-size:0.6rem;top:-6px;right:-6px;border-radius:50%"
                                onclick="ModalPhotos.deleteExisting('${resource}',${id},'${fmt.escapeAttr(f.filename)}',this)">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>`;
                el.appendChild(col);
            });
        } catch (_) { /* silencioso */ }
    },

    // Preview local de arquivos selecionados (antes de salvar)
    previewLocal(previewId, files) {
        const el = document.getElementById(previewId);
        if (!el) return;
        el.querySelectorAll('.local-photo').forEach(e => e.remove());
        Array.from(files).forEach(file => {
            const col = document.createElement('div');
            col.className = 'col-auto local-photo';
            const url = URL.createObjectURL(file);
            col.innerHTML = `
                <div class="position-relative">
                    <img src="${url}" style="width:64px;height:64px;object-fit:cover;border-radius:8px;border:2px dashed #0d6efd">
                    <span class="position-absolute bottom-0 start-0 badge bg-primary" style="font-size:0.5rem;border-radius:0 4px 0 6px">Novo</span>
                </div>`;
            el.appendChild(col);
        });
    },

    // Exclui foto já salva no servidor
    async deleteExisting(resource, id, filename, btn) {
        if (!confirm('Excluir esta foto?')) return;
        try {
            const url = new URL(CONFIG.API_URL, window.location.origin);
            url.searchParams.set('resource', resource);
            url.searchParams.set('id',       id);
            url.searchParams.set('action',   'upload');
            url.searchParams.set('file',     filename);
            const res  = await fetch(url.toString(), { method: 'DELETE' });
            const json = await res.json();
            if (!json.success) throw new Error(json.error ?? 'Erro');
            btn.closest('.server-photo').remove();
        } catch (err) { Toast.error('Erro: ' + err.message); }
    },

    // Faz upload das fotos pendentes no input após salvar o registro
    async uploadPending(resource, id, inputId) {
        const input = document.getElementById(inputId);
        if (!input?.files?.length) return;
        for (const file of Array.from(input.files)) {
            const fd = new FormData();
            fd.append('image', file);
            const url = new URL(CONFIG.API_URL, window.location.origin);
            url.searchParams.set('resource', resource);
            url.searchParams.set('id',       id);
            url.searchParams.set('action',   'upload');
            try {
                const res  = await fetch(url.toString(), { method: 'POST', body: fd });
                const json = await res.json();
                if (!json.success) throw new Error(json.error ?? 'Erro');
            } catch (err) {
                Toast.error(`Foto "${file.name}": ${err.message}`);
            }
        }
        input.value = '';
    },

    reset(previewId, inputId) {
        const el = document.getElementById(previewId);
        if (el) el.innerHTML = '';
        const inp = document.getElementById(inputId);
        if (inp) inp.value = '';
    },
};

// =============================================================
// Modal Compartilhado — Contas a Pagar / Receber
// =============================================================
const CrudModal = {
    activeModule: null,
    currentId:    null,

    async open(module, id = null) {
        this.activeModule = module;
        this.currentId    = id;

        const form = document.getElementById('conta-form');
        form.reset();
        form.classList.remove('was-validated');

        ModalPhotos.reset('modal-photo-preview', 'modal-photo-input');

        document.getElementById('modal-title').textContent =
            id ? `Editar ${module.label}` : `Nova ${module.label}`;

        document.getElementById('data-liquidacao-label').textContent =
            module.resource === 'contas-pagar' ? 'Data de Pagamento' : 'Data de Recebimento';

        document.getElementById('f-categoria').innerHTML =
            module.categorias.map(c => `<option value="${c}">${c}</option>`).join('');

        document.getElementById('f-status').innerHTML =
            module.statusOptions.map(([v, l]) => `<option value="${v}">${l}</option>`).join('');

        if (id !== null) {
            try {
                const conta = await Api.getById(module.resource, id);
                ['f-descricao','f-valor','f-categoria','f-vencimento','f-status','f-observacao']
                    .forEach(fid => {
                        const key = fid.replace('f-', '').replace('vencimento','data_vencimento')
                                       .replace('observacao','observacao');
                        const el = document.getElementById(fid);
                        if (el) el.value = conta[key] ?? '';
                    });
                const liquidEl = document.getElementById('f-liquidacao');
                if (liquidEl) liquidEl.value = conta[module.liquidacaoField] ?? '';

                ModalPhotos.loadExisting(module.resource, id, 'modal-photo-preview');
            } catch (err) {
                Toast.error('Erro ao carregar conta: ' + err.message);
                return;
            }
        }

        bootstrap.Modal.getOrCreateInstance(document.getElementById('contaModal')).show();
    },

    async save() {
        const form = document.getElementById('conta-form');
        if (!form.checkValidity()) { form.classList.add('was-validated'); return; }

        const body = {
            descricao:       document.getElementById('f-descricao').value.trim(),
            valor:           document.getElementById('f-valor').value,
            categoria:       document.getElementById('f-categoria').value,
            data_vencimento: document.getElementById('f-vencimento').value,
            [this.activeModule.liquidacaoField]: document.getElementById('f-liquidacao').value || null,
            status:          document.getElementById('f-status').value,
            observacao:      document.getElementById('f-observacao').value.trim() || null,
        };

        const btn = document.getElementById('btn-save-conta');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Salvando...';

        try {
            let savedId;
            if (this.currentId !== null) {
                await Api.put(this.activeModule.resource, this.currentId, body);
                savedId = this.currentId;
                Toast.success(`${this.activeModule.label} atualizada!`);
            } else {
                const result = await Api.post(this.activeModule.resource, body);
                savedId = result.id;
                Toast.success(`${this.activeModule.label} criada!`);
            }
            await ModalPhotos.uploadPending(this.activeModule.resource, savedId, 'modal-photo-input');
            bootstrap.Modal.getInstance(document.getElementById('contaModal'))?.hide();
            await this.activeModule.load();
            await Dashboard.load();
        } catch (err) {
            Toast.error('Erro ao salvar: ' + err.message);
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Salvar';
        }
    },
};

// =============================================================
// Contas a Pagar
// =============================================================
const ContasPagar = {
    resource:       'contas-pagar',
    label:          'Conta a Pagar',
    liquidacaoField:'data_pagamento',
    categorias:     CONFIG.CATEGORIAS_PAGAR,
    statusOptions:  [['pendente','Pendente'],['pago','Pago'],['cancelado','Cancelado']],

    async load() {
        document.getElementById('cp-tbody').innerHTML = ui.loadingRow(7);
        try {
            const items = await Api.get(this.resource, this.getFilters());
            this.renderTable(items);
        } catch (err) {
            document.getElementById('cp-tbody').innerHTML = ui.errorRow(7);
            Toast.error('Erro: ' + err.message);
        }
    },

    getFilters: () => ({
        status: document.getElementById('cp-filter-status')?.value,
        mes:    document.getElementById('cp-filter-mes')?.value,
        ano:    document.getElementById('cp-filter-ano')?.value,
        busca:  document.getElementById('cp-filter-busca')?.value,
    }),

    renderTable(items) {
        const tbody = document.getElementById('cp-tbody');
        if (!items?.length) {
            tbody.innerHTML = `<tr><td colspan="7" class="text-center text-muted py-5">
                <i class="bi bi-inbox fs-4 d-block mb-2"></i>Nenhuma conta encontrada.</td></tr>`;
            return;
        }
        tbody.innerHTML = items.map(item => {
            const ov      = fmt.isOverdue(item.data_vencimento, item.status);
            const pending = item.status === 'pendente';
            const quickBtns = pending ? `
                <button class="btn btn-action btn-success me-1" onclick="ContasPagar.markPago(${item.id})" title="Marcar como Pago"><i class="bi bi-check-lg"></i></button>
                <button class="btn btn-action btn-outline-secondary me-1" onclick="ContasPagar.prorrogar(${item.id},'${fmt.escapeAttr(item.descricao)}')" title="Prorrogar para próximo mês"><i class="bi bi-calendar-plus"></i></button>` : '';
            return `<tr${ov ? ' class="row-overdue-pagar"' : ''}>
                <td>${fmt.escapeHtml(item.descricao)}</td>
                <td><span class="badge bg-light text-dark border">${fmt.escapeHtml(item.categoria)}</span></td>
                <td class="text-end fw-semibold">${fmt.currency(item.valor)}</td>
                <td class="${ov ? 'text-danger fw-bold' : ''}">${fmt.date(item.data_vencimento)}</td>
                <td>${fmt.date(item.data_pagamento)}</td>
                <td>${this.statusBadge(item.status, ov)}</td>
                <td class="text-center text-nowrap">${quickBtns}
                    ${attachBtn('contas-pagar', item)}
                    <button class="btn btn-action btn-outline-primary me-1" onclick="ContasPagar.openModal(${item.id})" title="Editar"><i class="bi bi-pencil-fill"></i></button>
                    <button class="btn btn-action btn-outline-danger" onclick="ContasPagar.confirmDelete(${item.id},'${fmt.escapeAttr(item.descricao)}')" title="Excluir"><i class="bi bi-trash-fill"></i></button>
                </td></tr>`;
        }).join('');
    },

    statusBadge(s, ov = false) {
        if (ov) return '<span class="badge bg-danger">Vencido</span>';
        return { pendente:'<span class="badge bg-warning text-dark">Pendente</span>',
                 pago:    '<span class="badge bg-success">Pago</span>',
                 cancelado:'<span class="badge bg-secondary">Cancelado</span>' }[s]
               ?? `<span class="badge bg-light text-dark">${s}</span>`;
    },

    openModal:     (id = null) => CrudModal.open(ContasPagar, id),
    confirmDelete: (id, desc) => { if (confirm(`Excluir "${desc}"?`)) ContasPagar.remove(id); },

    async markPago(id) {
        try {
            const today = new Date().toISOString().slice(0, 10);
            await Api.put(this.resource, id, { status: 'pago', data_pagamento: today });
            Toast.success('Marcado como pago!');
            await this.load(); await Dashboard.load();
        } catch (err) { Toast.error('Erro: ' + err.message); }
    },

    async prorrogar(id, desc) {
        if (!confirm(`Prorrogar "${desc}" para o próximo mês?`)) return;
        try {
            await Api.prorrogar(this.resource, id);
            Toast.success('Conta prorrogada para o próximo mês.');
            await this.load(); await Dashboard.load();
        } catch (err) { Toast.error('Erro: ' + err.message); }
    },

    async remove(id) {
        try {
            await Api.delete(this.resource, id);
            Toast.success('Conta excluída!');
            await this.load(); await Dashboard.load();
        } catch (err) { Toast.error('Erro: ' + err.message); }
    },
};

// =============================================================
// Contas a Receber
// =============================================================
const ContasReceber = {
    resource:       'contas-receber',
    label:          'Conta a Receber',
    liquidacaoField:'data_recebimento',
    categorias:     CONFIG.CATEGORIAS_RECEBER,
    statusOptions:  [['pendente','Pendente'],['recebido','Recebido'],['cancelado','Cancelado']],

    async load() {
        document.getElementById('cr-tbody').innerHTML = ui.loadingRow(7);
        try {
            const items = await Api.get(this.resource, this.getFilters());
            this.renderTable(items);
        } catch (err) {
            document.getElementById('cr-tbody').innerHTML = ui.errorRow(7);
            Toast.error('Erro: ' + err.message);
        }
    },

    getFilters: () => ({
        status: document.getElementById('cr-filter-status')?.value,
        mes:    document.getElementById('cr-filter-mes')?.value,
        ano:    document.getElementById('cr-filter-ano')?.value,
        busca:  document.getElementById('cr-filter-busca')?.value,
    }),

    renderTable(items) {
        const tbody = document.getElementById('cr-tbody');
        if (!items?.length) {
            tbody.innerHTML = `<tr><td colspan="7" class="text-center text-muted py-5">
                <i class="bi bi-inbox fs-4 d-block mb-2"></i>Nenhuma conta encontrada.</td></tr>`;
            return;
        }
        tbody.innerHTML = items.map(item => {
            const ov      = fmt.isOverdue(item.data_vencimento, item.status);
            const pending = item.status === 'pendente';
            const quickBtns = pending ? `
                <button class="btn btn-action btn-success me-1" onclick="ContasReceber.markRecebido(${item.id})" title="Marcar como Recebido"><i class="bi bi-check-lg"></i></button>
                <button class="btn btn-action btn-outline-secondary me-1" onclick="ContasReceber.prorrogar(${item.id},'${fmt.escapeAttr(item.descricao)}')" title="Prorrogar para próximo mês"><i class="bi bi-calendar-plus"></i></button>` : '';
            return `<tr${ov ? ' class="row-overdue-receber"' : ''}>
                <td>${fmt.escapeHtml(item.descricao)}</td>
                <td><span class="badge bg-light text-dark border">${fmt.escapeHtml(item.categoria)}</span></td>
                <td class="text-end fw-semibold">${fmt.currency(item.valor)}</td>
                <td class="${ov ? 'text-warning fw-bold' : ''}">${fmt.date(item.data_vencimento)}</td>
                <td>${fmt.date(item.data_recebimento)}</td>
                <td>${this.statusBadge(item.status, ov)}</td>
                <td class="text-center text-nowrap">${quickBtns}
                    ${attachBtn('contas-receber', item)}
                    <button class="btn btn-action btn-outline-primary me-1" onclick="ContasReceber.openModal(${item.id})" title="Editar"><i class="bi bi-pencil-fill"></i></button>
                    <button class="btn btn-action btn-outline-danger" onclick="ContasReceber.confirmDelete(${item.id},'${fmt.escapeAttr(item.descricao)}')" title="Excluir"><i class="bi bi-trash-fill"></i></button>
                </td></tr>`;
        }).join('');
    },

    statusBadge(s, ov = false) {
        if (ov) return '<span class="badge bg-warning text-dark">Atrasado</span>';
        return { pendente: '<span class="badge bg-warning text-dark">Pendente</span>',
                 recebido: '<span class="badge bg-success">Recebido</span>',
                 cancelado:'<span class="badge bg-secondary">Cancelado</span>' }[s]
               ?? `<span class="badge bg-light text-dark">${s}</span>`;
    },

    openModal:     (id = null) => CrudModal.open(ContasReceber, id),
    confirmDelete: (id, desc) => { if (confirm(`Excluir "${desc}"?`)) ContasReceber.remove(id); },

    async markRecebido(id) {
        try {
            const today = new Date().toISOString().slice(0, 10);
            await Api.put(this.resource, id, { status: 'recebido', data_recebimento: today });
            Toast.success('Marcado como recebido!');
            await this.load(); await Dashboard.load();
        } catch (err) { Toast.error('Erro: ' + err.message); }
    },

    async prorrogar(id, desc) {
        if (!confirm(`Prorrogar "${desc}" para o próximo mês?`)) return;
        try {
            await Api.prorrogar(this.resource, id);
            Toast.success('Conta prorrogada para o próximo mês.');
            await this.load(); await Dashboard.load();
        } catch (err) { Toast.error('Erro: ' + err.message); }
    },

    async remove(id) {
        try {
            await Api.delete(this.resource, id);
            Toast.success('Conta excluída!');
            await this.load(); await Dashboard.load();
        } catch (err) { Toast.error('Erro: ' + err.message); }
    },
};

// =============================================================
// Gastos Variáveis
// =============================================================
const Gastos = {
    resource:  'gastos',
    currentId: null,

    async load() {
        document.getElementById('g-tbody').innerHTML = ui.loadingRow(6);
        try {
            const [items, summary] = await Promise.all([
                Api.get(this.resource, this.getFilters()),
                Api.action(this.resource, 'summary'),
            ]);
            this.renderStats(summary);
            this.renderBreakdown(summary.breakdown_categorias, summary.total_mes_atual);
            this.renderTable(items);
        } catch (err) {
            document.getElementById('g-tbody').innerHTML = ui.errorRow(6);
            Toast.error('Erro: ' + err.message);
        }
    },

    getFilters: () => ({
        mes:       document.getElementById('g-filter-mes')?.value,
        ano:       document.getElementById('g-filter-ano')?.value,
        categoria: document.getElementById('g-filter-cat')?.value,
        busca:     document.getElementById('g-filter-busca')?.value,
    }),

    renderStats(s) {
        ui.setText('g-stat-total',  fmt.currency(s.total_mes_atual));
        ui.setText('g-stat-avg',    fmt.currency(s.media_diaria) + '/dia');
        ui.setText('g-stat-count',  `${s.qtd_mes_atual} compra(s)`);

        const varEl = document.getElementById('g-stat-var');
        if (varEl) {
            if (s.total_mes_anterior > 0) {
                const v    = s.variacao_percentual;
                const sign = v > 0 ? '+' : '';
                const cls  = v > 0 ? 'text-danger' : 'text-success';
                const ico  = v > 0 ? 'bi-arrow-up-circle' : 'bi-arrow-down-circle';
                varEl.innerHTML = `<i class="bi ${ico} me-1 ${cls}"></i><span class="${cls} fw-semibold">${sign}${v}%</span> <span class="text-muted">vs mês anterior</span>`;
            } else {
                varEl.innerHTML = '<span class="text-muted small">—</span>';
            }
        }
    },

    renderBreakdown(breakdown, total) {
        const el = document.getElementById('gastos-breakdown');
        if (!breakdown?.length) { el.innerHTML = ''; return; }

        el.innerHTML = `
            <div class="card section-card shadow-sm p-3 mb-3">
                <h6 class="fw-bold text-muted mb-3 small text-uppercase">
                    <i class="bi bi-pie-chart-fill me-1"></i>Distribuição por Categoria — Este Mês
                </h6>
                <div class="row g-3">
                    ${breakdown.map(c => `
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center small mb-1">
                                <span class="fw-semibold">
                                    <span class="category-dot me-1" style="background:${categoryColor(c.categoria)}"></span>
                                    ${fmt.escapeHtml(c.categoria)}
                                </span>
                                <span>
                                    ${fmt.currency(c.total)}
                                    <span class="text-muted ms-1">${c.percentual}%</span>
                                </span>
                            </div>
                            <div class="progress" style="height:7px;border-radius:4px">
                                <div class="progress-bar" style="width:${c.percentual}%;background-color:${categoryColor(c.categoria)};border-radius:4px"></div>
                            </div>
                        </div>`).join('')}
                </div>
            </div>`;
    },

    renderTable(items) {
        const tbody = document.getElementById('g-tbody');
        if (!items?.length) {
            tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-5">
                <i class="bi bi-cart-x fs-4 d-block mb-2"></i>Nenhum gasto encontrado.</td></tr>`;
            return;
        }
        tbody.innerHTML = items.map(item => `
            <tr>
                <td>${fmt.escapeHtml(item.descricao)}</td>
                <td>
                    <span class="category-dot me-1" style="background:${categoryColor(item.categoria)}"></span>
                    <span class="badge bg-light text-dark border">${fmt.escapeHtml(item.categoria)}</span>
                </td>
                <td class="text-end fw-semibold">${fmt.currency(item.valor)}</td>
                <td>${fmt.date(item.data)}</td>
                <td class="text-muted small">${fmt.escapeHtml(item.observacao ?? '')}</td>
                <td class="text-center text-nowrap">
                    ${attachBtn('gastos', item)}
                    <button class="btn btn-action btn-outline-primary me-1" onclick="Gastos.openModal(${item.id})" title="Editar"><i class="bi bi-pencil-fill"></i></button>
                    <button class="btn btn-action btn-outline-danger" onclick="Gastos.confirmDelete(${item.id},'${fmt.escapeAttr(item.descricao)}')" title="Excluir"><i class="bi bi-trash-fill"></i></button>
                </td>
            </tr>`).join('');
    },

    async openModal(id = null) {
        this.currentId = id;
        const form = document.getElementById('gastos-form');
        form.reset();
        form.classList.remove('was-validated');

        ModalPhotos.reset('gasto-photo-preview', 'gasto-photo-input');

        document.getElementById('g-modal-title').textContent = id ? 'Editar Compra' : 'Nova Compra';

        // Popula categorias
        document.getElementById('g-categoria').innerHTML =
            CONFIG.CATEGORIAS_GASTOS.map(c => `<option value="${c}">${c}</option>`).join('');

        // Data padrão = hoje
        if (!id) {
            document.getElementById('g-data').value = new Date().toISOString().split('T')[0];
        }

        if (id !== null) {
            try {
                const gasto = await Api.getById(this.resource, id);
                document.getElementById('g-descricao').value = gasto.descricao  ?? '';
                document.getElementById('g-valor').value     = gasto.valor      ?? '';
                document.getElementById('g-categoria').value = gasto.categoria  ?? '';
                document.getElementById('g-data').value      = gasto.data       ?? '';
                document.getElementById('g-obs').value       = gasto.observacao ?? '';

                ModalPhotos.loadExisting(this.resource, id, 'gasto-photo-preview');
            } catch (err) {
                Toast.error('Erro ao carregar: ' + err.message);
                return;
            }
        }

        bootstrap.Modal.getOrCreateInstance(document.getElementById('gastosModal')).show();
    },

    async saveModal() {
        const form = document.getElementById('gastos-form');
        if (!form.checkValidity()) { form.classList.add('was-validated'); return; }

        const body = {
            descricao:  document.getElementById('g-descricao').value.trim(),
            valor:      document.getElementById('g-valor').value,
            categoria:  document.getElementById('g-categoria').value,
            data:       document.getElementById('g-data').value,
            observacao: document.getElementById('g-obs').value.trim() || null,
        };

        const btn = document.getElementById('btn-save-gasto');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Salvando...';

        try {
            let savedId;
            if (this.currentId !== null) {
                await Api.put(this.resource, this.currentId, body);
                savedId = this.currentId;
                Toast.success('Compra atualizada!');
            } else {
                const result = await Api.post(this.resource, body);
                savedId = result.id;
                Toast.success('Compra registrada!');
            }
            await ModalPhotos.uploadPending(this.resource, savedId, 'gasto-photo-input');
            bootstrap.Modal.getInstance(document.getElementById('gastosModal'))?.hide();
            await this.load();
            await Dashboard.load();
        } catch (err) {
            Toast.error('Erro: ' + err.message);
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Salvar';
        }
    },

    confirmDelete: (id, desc) => { if (confirm(`Excluir "${desc}"?`)) Gastos.remove(id); },

    async remove(id) {
        try {
            await Api.delete(this.resource, id);
            Toast.success('Compra excluída!');
            await this.load(); await Dashboard.load();
        } catch (err) { Toast.error('Erro: ' + err.message); }
    },
};

// =============================================================
// Inicialização
// =============================================================
document.addEventListener('DOMContentLoaded', () => {

    // Aplicar traduções
    I18n.apply();

    // Data no navbar
    const dateEl = document.getElementById('current-date');
    if (dateEl) {
        const locale = window.APP_CONFIG?.locale ?? 'pt-BR';
        dateEl.textContent = new Date().toLocaleDateString(locale, {
            weekday: 'short', day: '2-digit', month: 'short', year: 'numeric',
        });
    }

    // Popula selects de mês
    const monthOpts = CONFIG.MESES.map((m, i) => `<option value="${i+1}">${m}</option>`).join('');
    ['cp-filter-mes','cr-filter-mes','g-filter-mes'].forEach(id => {
        document.getElementById(id)?.insertAdjacentHTML('beforeend', monthOpts);
    });

    // Carga inicial
    Dashboard.load();

    // Tabs
    document.getElementById('tab-pagar-link')
        ?.addEventListener('shown.bs.tab', () => ContasPagar.load());
    document.getElementById('tab-receber-link')
        ?.addEventListener('shown.bs.tab', () => ContasReceber.load());
    document.getElementById('tab-gastos-link')
        ?.addEventListener('shown.bs.tab', () => Gastos.load());

    // Filtros — Contas a Pagar
    document.getElementById('cp-filter-form')
        ?.addEventListener('submit', (e) => { e.preventDefault(); ContasPagar.load(); });
    document.getElementById('cp-filter-reset')
        ?.addEventListener('click', () => { document.getElementById('cp-filter-form').reset(); ContasPagar.load(); });

    // Filtros — Contas a Receber
    document.getElementById('cr-filter-form')
        ?.addEventListener('submit', (e) => { e.preventDefault(); ContasReceber.load(); });
    document.getElementById('cr-filter-reset')
        ?.addEventListener('click', () => { document.getElementById('cr-filter-form').reset(); ContasReceber.load(); });

    // Filtros — Gastos
    document.getElementById('g-filter-form')
        ?.addEventListener('submit', (e) => { e.preventDefault(); Gastos.load(); });
    document.getElementById('g-filter-reset')
        ?.addEventListener('click', () => { document.getElementById('g-filter-form').reset(); Gastos.load(); });

    // Botões "Nova Conta / Nova Compra"
    document.getElementById('btn-nova-conta-pagar')
        ?.addEventListener('click', () => ContasPagar.openModal());
    document.getElementById('btn-nova-conta-receber')
        ?.addEventListener('click', () => ContasReceber.openModal());
    document.getElementById('btn-nova-compra')
        ?.addEventListener('click', () => Gastos.openModal());

    // Botões Salvar dos modais
    document.getElementById('btn-save-conta')
        ?.addEventListener('click', () => CrudModal.save());
    document.getElementById('btn-save-gasto')
        ?.addEventListener('click', () => Gastos.saveModal());

    // Enter no modal de gastos
    document.getElementById('gastos-form')
        ?.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA') {
                e.preventDefault(); Gastos.saveModal();
            }
        });

    // Preview local de fotos no modal de contas
    document.getElementById('modal-photo-input')
        ?.addEventListener('change', (e) => ModalPhotos.previewLocal('modal-photo-preview', e.target.files));

    // Preview local de fotos no modal de gastos
    document.getElementById('gasto-photo-input')
        ?.addEventListener('change', (e) => ModalPhotos.previewLocal('gasto-photo-preview', e.target.files));

    // Upload de imagens — modal de anexos
    document.getElementById('attach-file-input')
        ?.addEventListener('change', (e) => Attachments.uploadFiles(e.target));

    // Drag-and-drop na zona de upload
    const dz = document.getElementById('attach-dropzone');
    if (dz) {
        dz.addEventListener('dragover',  (e) => { e.preventDefault(); dz.classList.add('dragover'); });
        dz.addEventListener('dragleave', ()  => dz.classList.remove('dragover'));
        dz.addEventListener('drop', (e) => {
            e.preventDefault();
            dz.classList.remove('dragover');
            const input = document.getElementById('attach-file-input');
            // Cria um DataTransfer fake para reusar uploadFiles
            const fakeInput = { files: e.dataTransfer.files };
            Attachments.uploadFiles(fakeInput);
        });
    }
});

<?php

declare(strict_types=1);

/**
 * Script de instalação — define a senha de acesso e cria os arquivos JSON.
 *
 * Uso via CLI:     php setup.php
 * Uso via browser: http://localhost:8000/setup.php  (somente localhost)
 *
 * Seguro para rodar múltiplas vezes — não apaga dados existentes.
 */

$isCli   = PHP_SAPI === 'cli';
$isLocal = in_array($_SERVER['REMOTE_ADDR'] ?? '::1', ['127.0.0.1', '::1'], true);

if (!$isCli && !$isLocal) {
    http_response_code(403);
    exit('Acesso negado.');
}

function out(string $msg, string $type = 'info'): void
{
    global $isCli;

    $colors  = ['ok' => "\033[32m", 'error' => "\033[31m", 'info' => "\033[33m", 'reset' => "\033[0m"];
    $icons   = ['ok' => '✔', 'error' => '✘', 'info' => '→'];
    $htmlClr = ['ok' => '#198754', 'error' => '#dc3545', 'info' => '#0d6efd'];

    if ($isCli) {
        echo ($colors[$type] ?? '') . ($icons[$type] ?? ' ') . ' ' . $msg . $colors['reset'] . PHP_EOL;
    } else {
        echo '<p style="margin:4px 0;font-family:monospace;color:' . ($htmlClr[$type] ?? '#333') . '">'
           . ($icons[$type] ?? '') . ' ' . htmlspecialchars($msg) . "</p>\n";
    }
}

function writeConfigWithHash(string $hash): void
{
    $content = "<?php\n\ndeclare(strict_types=1);\n\n"
             . "/**\n * Configurações da aplicação.\n"
             . " * O banco de dados é baseado em arquivos JSON na pasta /database.\n */\n"
             . "return [\n"
             . "    'storage' => [\n"
             . "        'path' => __DIR__ . '/database',\n"
             . "    ],\n"
             . "    'auth' => [\n"
             . "        'password' => '" . $hash . "',\n"
             . "    ],\n"
             . "];\n";

    file_put_contents(__DIR__ . '/config.php', $content);
}

// ---------------------------------------------------------------
// Browser: mostrar formulário de senha antes de processar
// ---------------------------------------------------------------
if (!$isCli && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><title>Setup</title>'
       . '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">'
       . '</head><body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh">'
       . '<div class="card shadow p-4" style="width:100%;max-width:440px">'
       . '<h4 class="fw-bold mb-1 text-primary">⚙ Setup — Registro de Gastos</h4>'
       . '<p class="text-muted small mb-4">Defina a senha de acesso à aplicação.</p>'
       . '<form method="POST" action="setup.php">'
       . '<div class="mb-3"><label class="form-label fw-semibold">Senha</label>'
       . '<input type="password" name="senha" class="form-control" required minlength="4" autofocus></div>'
       . '<div class="mb-4"><label class="form-label fw-semibold">Confirmar senha</label>'
       . '<input type="password" name="confirma" class="form-control" required minlength="4"></div>'
       . '<button type="submit" class="btn btn-primary w-100">Instalar</button>'
       . '</form></div></body></html>';
    exit;
}

// ---------------------------------------------------------------
// Obter e validar senha
// ---------------------------------------------------------------
if ($isCli) {
    echo PHP_EOL . "\033[1m⚙  Setup — Registro de Gastos\033[0m" . PHP_EOL . str_repeat('─', 40) . PHP_EOL;
    echo 'Digite a senha de acesso: ';
    $senha    = trim((string) fgets(STDIN));
    echo 'Confirme a senha: ';
    $confirma = trim((string) fgets(STDIN));
} else {
    echo '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><title>Setup</title>'
       . '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">'
       . '</head><body class="bg-light p-4"><div class="card shadow p-4 mx-auto" style="max-width:540px">'
       . '<h4 class="fw-bold mb-3 text-primary">⚙ Setup — Registro de Gastos</h4>' . PHP_EOL;

    $senha    = $_POST['senha']    ?? '';
    $confirma = $_POST['confirma'] ?? '';
}

if (strlen($senha) < 4) {
    if ($isCli) {
        out('A senha deve ter pelo menos 4 caracteres.', 'error');
        exit(1);
    }
    out('A senha deve ter pelo menos 4 caracteres.', 'error');
    echo '<a href="setup.php" class="btn btn-secondary mt-3">← Voltar</a></div></body></html>';
    exit;
}

if ($senha !== $confirma) {
    if ($isCli) {
        out('As senhas não coincidem.', 'error');
        exit(1);
    }
    out('As senhas não coincidem.', 'error');
    echo '<a href="setup.php" class="btn btn-secondary mt-3">← Voltar</a></div></body></html>';
    exit;
}

// Hash seguro e gravação no config.php
$hash = password_hash($senha, PASSWORD_BCRYPT);
writeConfigWithHash($hash);
out('Senha definida com segurança (bcrypt).', 'ok');

// ---------------------------------------------------------------
// Criar arquivos JSON do banco de dados
// ---------------------------------------------------------------
$config      = require __DIR__ . '/config.php';
$storagePath = $config['storage']['path'];

out("Diretório de dados: {$storagePath}", 'info');

if (!is_dir($storagePath)) {
    mkdir($storagePath, 0755, true);
    out('Diretório criado.', 'ok');
} else {
    out('Diretório já existe.', 'ok');
}

$files = [
    'contas_pagar'   => ['records' => [], 'next_id' => 1],
    'contas_receber' => ['records' => [], 'next_id' => 1],
    'gastos'         => ['records' => [], 'next_id' => 1],
    'settings'       => ['lang' => 'pt', 'currency' => 'BRL', 'timezone' => 'America/Sao_Paulo'],
];

foreach ($files as $name => $initial) {
    $path = $storagePath . DIRECTORY_SEPARATOR . $name . '.json';

    if (file_exists($path)) {
        $existing = json_decode((string) file_get_contents($path), true);
        $count    = isset($existing['records']) ? count($existing['records']) : '—';
        out("{$name}.json já existe — {$count} registro(s) preservado(s).", 'ok');
    } else {
        file_put_contents($path, json_encode($initial, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        out("{$name}.json criado.", 'ok');
    }
}

out('', 'info');
out('Setup concluído! Acesse http://localhost:8000 para usar a aplicação.', 'ok');

if (!$isCli) {
    echo '<p class="mt-3 text-muted small">⚠ Você pode remover setup.php após a instalação.</p>'
       . '<a href="/" class="btn btn-primary mt-1">Ir para a aplicação →</a>'
       . '</div></body></html>';
}

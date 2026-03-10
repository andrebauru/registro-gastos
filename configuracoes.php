<?php

declare(strict_types=1);

session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/vendor/autoload.php';

use App\Services\SettingsService;

$config   = require __DIR__ . '/config.php';
$service  = new SettingsService();
$settings = $service->get();

$lang     = $settings['lang'] ?? 'pt';
$validLangs = ['pt', 'en', 'es', 'ja'];
if (!in_array($lang, $validLangs, true)) $lang = 'pt';
$t = require __DIR__ . '/lang/' . $lang . '.php';

$errors  = [];
$success = [];

// ----------------------------------------------------------------
// Handlers de POST
// ----------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // 1. Alterar senha
    if ($action === 'change_password') {
        $current = $_POST['current_password'] ?? '';
        $new     = $_POST['new_password']     ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (!password_verify($current, $config['auth']['password'])) {
            $errors[] = 'Senha atual incorreta.';
        } elseif (strlen($new) < 4) {
            $errors[] = 'A nova senha deve ter pelo menos 4 caracteres.';
        } elseif ($new !== $confirm) {
            $errors[] = 'As senhas não coincidem.';
        } else {
            $hash       = password_hash($new, PASSWORD_BCRYPT);
            $newContent = "<?php\n\ndeclare(strict_types=1);\n\n"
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
            file_put_contents(__DIR__ . '/config.php', $newContent);
            $success[] = 'Senha alterada com sucesso!';
            // Recarrega config para validações futuras
            $config = require __DIR__ . '/config.php';
        }
    }

    // 2. Salvar preferências
    if ($action === 'save_settings') {
        $service->save([
            'lang'     => $_POST['lang']     ?? 'pt',
            'currency' => $_POST['currency'] ?? 'JPY',
            'timezone' => $_POST['timezone'] ?? 'Asia/Tokyo',
        ]);
        $settings = $service->get();
        $lang     = $settings['lang'];
        if (!in_array($lang, $validLangs, true)) $lang = 'pt';
        $t = require __DIR__ . '/lang/' . $lang . '.php';
        $success[] = 'Configurações salvas com sucesso!';
    }
}

$timezones = [
    'America/Sao_Paulo'   => 'América/São Paulo (UTC-3)',
    'America/Manaus'      => 'América/Manaus (UTC-4)',
    'America/New_York'    => 'América/Nova York (UTC-5)',
    'America/Chicago'     => 'América/Chicago (UTC-6)',
    'America/Denver'      => 'América/Denver (UTC-7)',
    'America/Los_Angeles' => 'América/Los Angeles (UTC-8)',
    'America/Mexico_City' => 'América/Cidade do México (UTC-6)',
    'America/Buenos_Aires'=> 'América/Buenos Aires (UTC-3)',
    'America/Lima'        => 'América/Lima (UTC-5)',
    'America/Bogota'      => 'América/Bogotá (UTC-5)',
    'Europe/London'       => 'Europa/Londres (UTC+0)',
    'Europe/Paris'        => 'Europa/Paris (UTC+1)',
    'Europe/Berlin'       => 'Europa/Berlim (UTC+1)',
    'Europe/Moscow'       => 'Europa/Moscou (UTC+3)',
    'Africa/Johannesburg' => 'África/Johannesburgo (UTC+2)',
    'Asia/Dubai'          => 'Ásia/Dubai (UTC+4)',
    'Asia/Kolkata'        => 'Ásia/Calcutá (UTC+5:30)',
    'Asia/Bangkok'        => 'Ásia/Bangkok (UTC+7)',
    'Asia/Shanghai'       => 'Ásia/Xangai (UTC+8)',
    'Asia/Tokyo'          => 'Ásia/Tóquio (UTC+9)',
    'Australia/Sydney'    => 'Austrália/Sydney (UTC+10)',
    'Pacific/Auckland'    => 'Pacífico/Auckland (UTC+12)',
];

$currencies = [
    'JPY' => '¥ Iene Japonês (JPY)',
    'BRL' => 'R$ Real Brasileiro (BRL)',
    'USD' => '$ Dólar Americano (USD)',
    'EUR' => '€ Euro (EUR)',
    'GBP' => '£ Libra Esterlina (GBP)',
    'ARS' => '$ Peso Argentino (ARS)',
    'MXN' => '$ Peso Mexicano (MXN)',
    'CAD' => '$ Dólar Canadense (CAD)',
    'AUD' => '$ Dólar Australiano (AUD)',
    'CNY' => '¥ Yuan Chinês (CNY)',
];

$languages = [
    'pt' => 'Português',
    'en' => 'English',
    'es' => 'Español',
    'ja' => '日本語',
];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($t['config_title']) ?> — <?= htmlspecialchars($t['app_name']) ?></title>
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
            <a href="index.php" class="btn btn-sm btn-outline-light" title="Início">
                <i class="bi bi-house-fill me-1"></i><span class="d-none d-sm-inline">Início</span>
            </a>
            <a href="relatorio.php" class="btn btn-sm btn-outline-light" title="<?= htmlspecialchars($t['report']) ?>">
                <i class="bi bi-file-earmark-pdf me-1"></i><span class="d-none d-sm-inline"><?= htmlspecialchars($t['report']) ?></span>
            </a>
            <a href="logout.php" class="btn btn-sm btn-outline-light" title="<?= htmlspecialchars($t['logout']) ?>">
                <i class="bi bi-box-arrow-right me-1"></i><span class="d-none d-sm-inline"><?= htmlspecialchars($t['logout']) ?></span>
            </a>
        </div>
    </div>
</nav>

<div class="container py-4" style="max-width:680px">

    <h4 class="fw-bold mb-4">
        <i class="bi bi-gear-fill me-2 text-primary"></i><?= htmlspecialchars($t['config_title']) ?>
    </h4>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $e): ?>
                <div><i class="bi bi-exclamation-triangle-fill me-1"></i><?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?php foreach ($success as $s): ?>
                <div><i class="bi bi-check-circle-fill me-1"></i><?= htmlspecialchars($s) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- ============================================================
         Card: Preferências
         ============================================================ -->
    <div class="card section-card shadow-sm mb-4">
        <div class="card-header bg-transparent fw-semibold py-3">
            <i class="bi bi-sliders me-2 text-primary"></i>Preferências do Sistema
        </div>
        <div class="card-body">
            <form method="POST" action="configuracoes.php">
                <input type="hidden" name="action" value="save_settings">

                <div class="mb-3">
                    <label class="form-label fw-semibold"><?= htmlspecialchars($t['config_language']) ?></label>
                    <select class="form-select" name="lang">
                        <?php foreach ($languages as $code => $label): ?>
                            <option value="<?= $code ?>" <?= $settings['lang'] === $code ? 'selected' : '' ?>>
                                <?= htmlspecialchars($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold"><?= htmlspecialchars($t['config_currency']) ?></label>
                    <select class="form-select" name="currency">
                        <?php foreach ($currencies as $code => $label): ?>
                            <option value="<?= $code ?>" <?= $settings['currency'] === $code ? 'selected' : '' ?>>
                                <?= htmlspecialchars($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text">A formatação numérica é ajustada automaticamente com a moeda.</div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold"><?= htmlspecialchars($t['config_timezone']) ?></label>
                    <select class="form-select" name="timezone">
                        <?php foreach ($timezones as $tz => $label): ?>
                            <option value="<?= $tz ?>" <?= $settings['timezone'] === $tz ? 'selected' : '' ?>>
                                <?= htmlspecialchars($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i><?= htmlspecialchars($t['config_save']) ?>
                </button>
            </form>
        </div>
    </div>

    <!-- ============================================================
         Card: Alterar Senha
         ============================================================ -->
    <div class="card section-card shadow-sm">
        <div class="card-header bg-transparent fw-semibold py-3">
            <i class="bi bi-lock-fill me-2 text-danger"></i><?= htmlspecialchars($t['config_password']) ?>
        </div>
        <div class="card-body">
            <form method="POST" action="configuracoes.php">
                <input type="hidden" name="action" value="change_password">

                <div class="mb-3">
                    <label class="form-label fw-semibold"><?= htmlspecialchars($t['config_current_pass']) ?></label>
                    <input type="password" class="form-control" name="current_password" required autocomplete="current-password">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold"><?= htmlspecialchars($t['config_new_pass']) ?></label>
                    <input type="password" class="form-control" name="new_password" required minlength="4" autocomplete="new-password">
                    <div class="form-text">Mínimo de 4 caracteres.</div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold"><?= htmlspecialchars($t['config_confirm_pass']) ?></label>
                    <input type="password" class="form-control" name="confirm_password" required autocomplete="new-password">
                </div>

                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-shield-lock me-1"></i><?= htmlspecialchars($t['config_change_pass']) ?>
                </button>
            </form>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

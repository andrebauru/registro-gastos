<?php

declare(strict_types=1);

session_start();

if (isset($_SESSION['authenticated'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $config = require __DIR__ . '/config.php';
    $input  = $_POST['senha'] ?? '';

    if (password_verify($input, $config['auth']['password'])) {
        $_SESSION['authenticated'] = true;
        header('Location: index.php');
        exit;
    }

    $error = 'Senha incorreta. Tente novamente.';
}

?><!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acesso — Registro de Gastos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 380px;
            border-radius: 18px;
            border: none;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
        }

        .login-icon {
            width: 64px;
            height: 64px;
            background: #0d6efd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.8rem;
            color: #fff;
            box-shadow: 0 4px 16px rgba(13, 110, 253, 0.4);
        }

        .btn-entrar {
            border-radius: 10px;
            font-weight: 600;
            letter-spacing: 0.03em;
            padding: 0.6rem;
        }

        .form-control {
            border-radius: 10px;
            font-size: 1.25rem;
            letter-spacing: 0.15em;
            text-align: center;
            padding: 0.65rem 1rem;
        }

        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.2);
        }
    </style>
</head>
<body>

<div class="login-card card p-4 p-sm-5 mx-3">
    <div class="text-center mb-4">
        <div class="login-icon">
            <i class="bi bi-wallet2"></i>
        </div>
        <h5 class="fw-bold mb-1">Registro de Gastos</h5>
        <p class="text-muted small mb-0">Digite a senha para continuar</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger d-flex align-items-center py-2 mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
    <?php endif; ?>

    <form method="POST" action="login.php" autocomplete="off">
        <div class="mb-3">
            <input
                type="password"
                name="senha"
                id="senha"
                class="form-control"
                placeholder="••••••"
                autofocus
                required
            >
        </div>
        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-entrar">
                <i class="bi bi-unlock-fill me-2"></i>Entrar
            </button>
        </div>
    </form>
</div>

</body>
</html>

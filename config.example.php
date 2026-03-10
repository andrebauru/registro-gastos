<?php

declare(strict_types=1);

/**
 * Configurações da aplicação.
 * Copie este arquivo para config.php e ajuste os valores.
 * NUNCA commite config.php — ele contém a senha da aplicação.
 */
return [
    'storage' => [
        'path' => __DIR__ . '/database',
    ],
    'auth' => [
        // Hash bcrypt gerado pelo setup.php — não edite manualmente.
        // Para redefinir a senha, execute: php setup.php
        'password' => '',
    ],
];

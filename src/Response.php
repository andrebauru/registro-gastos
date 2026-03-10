<?php

declare(strict_types=1);

namespace App;

/**
 * Padroniza todos os retornos JSON da API.
 * Sempre usa `exit` após o envio para garantir que nenhum código
 * adicional seja executado acidentalmente.
 */
final class Response
{
    private const JSON_FLAGS = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;

    public static function success(mixed $data, int $statusCode = 200): never
    {
        http_response_code($statusCode);
        echo json_encode(['success' => true, 'data' => $data], self::JSON_FLAGS);
        exit;
    }

    public static function error(string $message, int $statusCode = 400): never
    {
        http_response_code($statusCode);
        echo json_encode(['success' => false, 'error' => $message], self::JSON_FLAGS);
        exit;
    }
}

<?php

declare(strict_types=1);

namespace App\Services;

class SettingsService
{
    private readonly string $path;

    /** Moeda → locale para formatação numérica */
    public const CURRENCY_LOCALE = [
        'JPY' => 'ja-JP',
        'BRL' => 'pt-BR',
        'USD' => 'en-US',
        'EUR' => 'de-DE',
        'GBP' => 'en-GB',
        'ARS' => 'es-AR',
        'MXN' => 'es-MX',
        'CAD' => 'en-CA',
        'AUD' => 'en-AU',
        'CNY' => 'zh-CN',
    ];

    private static array $defaults = [
        'lang'     => 'pt',
        'currency' => 'JPY',
        'locale'   => 'ja-JP',
        'timezone' => 'Asia/Tokyo',
    ];

    public function __construct()
    {
        $config     = require __DIR__ . '/../../config.php';
        $this->path = rtrim($config['storage']['path'], '/\\') . '/settings.json';
    }

    public function get(): array
    {
        if (!file_exists($this->path)) {
            return self::$defaults;
        }
        $data = json_decode((string) file_get_contents($this->path), true);
        return array_merge(self::$defaults, is_array($data) ? $data : []);
    }

    public function save(array $data): void
    {
        $current = $this->get();

        if (isset($data['lang']) && in_array($data['lang'], ['pt', 'en', 'es', 'ja'], true)) {
            $current['lang'] = $data['lang'];
        }
        if (isset($data['currency']) && array_key_exists($data['currency'], self::CURRENCY_LOCALE)) {
            $current['currency'] = $data['currency'];
            $current['locale']   = self::CURRENCY_LOCALE[$data['currency']];
        }
        if (isset($data['timezone'])) {
            $current['timezone'] = (string) $data['timezone'];
        }

        file_put_contents(
            $this->path,
            json_encode($current, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );
    }
}

<?php

declare(strict_types=1);

namespace App\Services;

use InvalidArgumentException;
use RuntimeException;

class UploadService
{
    private const MAX_BYTES   = 500_000;
    private const MAX_IMAGES  = 10;
    private const ALLOWED_MIME = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

    private readonly string $uploadDir;
    private readonly string $resource;

    public function __construct(string $resource)
    {
        $config          = require __DIR__ . '/../../config.php';
        $base            = rtrim($config['storage']['path'], '/\\') . '/uploads';
        $this->resource  = $resource;
        $this->uploadDir = $base . '/' . $resource;

        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    public function upload(int $id, array $file): string
    {
        $this->validateFile($file);

        if ($this->countImages($id) >= self::MAX_IMAGES) {
            throw new InvalidArgumentException('Limite de ' . self::MAX_IMAGES . ' imagens por registro atingido.');
        }

        $filename = $this->nextFilename($id);
        $this->compressImage($file['tmp_name'], $this->uploadDir . '/' . $filename);

        return $filename;
    }

    public function listImages(int $id): array
    {
        $base  = $this->uploadDir . '/' . $id;
        $files = array_merge(
            glob($base . '.jpg')    ?: [],
            glob($base . '_*.jpg')  ?: []
        );
        natsort($files);

        return array_values(array_map(fn(string $path): array => [
            'filename' => basename($path),
            'url'      => '/database/uploads/' . $this->resource . '/' . rawurlencode(basename($path)),
        ], $files));
    }

    public function deleteImage(int $id, string $filename): void
    {
        $this->validateFilename($id, $filename);

        $path = $this->uploadDir . '/' . $filename;
        if (!file_exists($path)) {
            throw new RuntimeException('Imagem não encontrada.', 404);
        }

        unlink($path);
    }

    public function countImages(int $id): int
    {
        $base  = $this->uploadDir . '/' . $id;
        $files = array_merge(
            glob($base . '.jpg')   ?: [],
            glob($base . '_*.jpg') ?: []
        );
        return count($files);
    }

    // ------------------------------------------------------------------

    private function validateFile(array $file): void
    {
        $err = $file['error'] ?? UPLOAD_ERR_NO_FILE;

        if (empty($file) || $err !== UPLOAD_ERR_OK) {
            $msg = match ($err) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Arquivo muito grande para o servidor.',
                UPLOAD_ERR_NO_FILE                        => 'Nenhuma imagem enviada.',
                default                                   => 'Erro no envio do arquivo.',
            };
            throw new InvalidArgumentException($msg);
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, self::ALLOWED_MIME, true)) {
            throw new InvalidArgumentException('Formato não suportado. Use JPG, PNG ou WebP.');
        }
    }

    private function validateFilename(int $id, string $filename): void
    {
        $pattern = '/^' . preg_quote((string) $id, '/') . '(_\d+)?\.jpg$/';
        if (!preg_match($pattern, $filename)) {
            throw new InvalidArgumentException('Nome de arquivo inválido.');
        }
    }

    private function nextFilename(int $id): string
    {
        if (!file_exists($this->uploadDir . '/' . $id . '.jpg')) {
            return $id . '.jpg';
        }

        $n = 1;
        while (file_exists($this->uploadDir . '/' . $id . '_' . $n . '.jpg')) {
            $n++;
        }

        return $id . '_' . $n . '.jpg';
    }

    private function compressImage(string $srcPath, string $destPath): void
    {
        $info = @getimagesize($srcPath);
        if ($info === false) {
            throw new InvalidArgumentException('Imagem inválida ou corrompida.');
        }

        $src = match ($info['mime']) {
            'image/jpeg' => imagecreatefromjpeg($srcPath),
            'image/png'  => $this->pngWithWhiteBg(imagecreatefrompng($srcPath)),
            'image/webp' => imagecreatefromwebp($srcPath),
            'image/gif'  => imagecreatefromgif($srcPath),
            default      => throw new InvalidArgumentException('Formato de imagem não suportado.'),
        };

        if ($src === false) {
            throw new RuntimeException('Erro ao decodificar imagem.');
        }

        $w       = imagesx($src);
        $h       = imagesy($src);
        $quality = 85;
        $data    = $this->encodeJpeg($src, $quality);

        // 1. Reduz qualidade até caber em 500 KB
        while (strlen($data) > self::MAX_BYTES && $quality > 30) {
            $quality -= 10;
            $data     = $this->encodeJpeg($src, $quality);
        }

        // 2. Se ainda grande, redimensiona proporcionalmente
        if (strlen($data) > self::MAX_BYTES) {
            $ratio   = sqrt(self::MAX_BYTES / strlen($data));
            $newW    = max(1, (int) round($w * $ratio));
            $newH    = max(1, (int) round($h * $ratio));
            $resized = imagecreatetruecolor($newW, $newH);
            imagecopyresampled($resized, $src, 0, 0, 0, 0, $newW, $newH, $w, $h);
            $data = $this->encodeJpeg($resized, $quality);
            imagedestroy($resized);
        }

        imagedestroy($src);
        file_put_contents($destPath, $data);
    }

    private function encodeJpeg($img, int $quality): string
    {
        ob_start();
        imagejpeg($img, null, $quality);
        return (string) ob_get_clean();
    }

    private function pngWithWhiteBg($img)
    {
        $w  = imagesx($img);
        $h  = imagesy($img);
        $bg = imagecreatetruecolor($w, $h);
        imagefill($bg, 0, 0, imagecolorallocate($bg, 255, 255, 255));
        imagecopy($bg, $img, 0, 0, 0, 0, $w, $h);
        imagedestroy($img);
        return $bg;
    }
}

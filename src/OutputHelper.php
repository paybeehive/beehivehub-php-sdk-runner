<?php

declare(strict_types=1);

namespace BeehiveHub\Runner;

class OutputHelper
{
    public static function getOutputDir(): string
    {
        return rtrim($_ENV['OUTPUT_DIR'] ?? './output', '/');
    }

    public static function loadPayload(string $filename): array
    {
        $path = __DIR__ . '/../payloads/' . $filename;

        if (!file_exists($path)) {
            echo "  ❌ Payload não encontrado: {$filename}\n";
            echo "  💡 Crie o arquivo em payloads/{$filename}\n";
            exit(1);
        }

        $content = file_get_contents($path);
        $data    = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            echo "  ❌ JSON inválido em: {$filename}\n";
            exit(1);
        }

        return $data;
    }

    public static function saveOutput(string $filename, mixed $data, array $sdkInfo = []): string
    {
        $dir = self::getOutputDir();

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $timestamp = (new \DateTime())->format('Ymd\THis\Z');
        $name      = pathinfo($filename, PATHINFO_FILENAME);
        $fullPath  = "{$dir}/{$name}-{$timestamp}.json";

        $payload = [
            'sdkInfo' => $sdkInfo,
            'data'    => $data,
        ];

        file_put_contents($fullPath, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return $fullPath;
    }

    public static function printSuccess(string $message): void
    {
        echo "  ✔ {$message}\n";
    }

    public static function printError(string $message): void
    {
        echo "  ✖ {$message}\n";
    }

    public static function printResult(mixed $data): void
    {
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
    }

    public static function printResultWithFile(string $filename, mixed $data, array $sdkInfo): void
    {
        self::printResult($data);
        $path = self::saveOutput($filename, $data, $sdkInfo);
        self::printSuccess("Resposta salva em: {$path}");
    }

    public static function formatCurrency(int $cents): string
    {
        return 'R$ ' . number_format($cents / 100, 2, '.', ',');
    }
}

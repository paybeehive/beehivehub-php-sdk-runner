<?php

declare(strict_types=1);

namespace BeehiveHub\Runner;

class InputHelper
{
    /** @var resource|null */
    private static mixed $stream = null;

    /** @param resource $stream */
    public static function setStream(mixed $stream): void
    {
        self::$stream = $stream;
    }

    public static function resetStream(): void
    {
        self::$stream = null;
    }

    private static function readLine(): string
    {
        $raw = fgets(self::$stream ?? STDIN);
        return trim($raw === false ? '' : $raw);
    }

    public static function select(string $message, array $choices): string
    {
        echo "\n{$message}\n";

        foreach ($choices as $key => $label) {
            echo "  [{$key}] {$label}\n";
        }

        while (true) {
            echo "\nEscolha: ";
            $input = self::readLine();

            if (array_key_exists($input, $choices)) {
                return $input;
            }

            echo "Opção inválida. Tente novamente.\n";
        }
    }

    public static function text(string $message, bool $required = false): string
    {
        while (true) {
            echo "{$message}: ";
            $input = self::readLine();

            if (!$required || $input !== '') {
                return $input;
            }

            echo "Este campo é obrigatório.\n";
        }
    }

    public static function int(string $message, bool $required = true): ?int
    {
        while (true) {
            echo "{$message}: ";
            $input = self::readLine();

            if ($input === '' && !$required) {
                return null;
            }

            if (ctype_digit($input)) {
                return (int) $input;
            }

            echo "Por favor, informe um número inteiro válido.\n";
        }
    }

    public static function confirm(string $message): bool
    {
        echo "{$message} [s/n]: ";
        $input = strtolower(self::readLine());

        return $input === 's' || $input === 'sim' || $input === 'y' || $input === 'yes';
    }

    public static function pause(): void
    {
        echo "\nPressione ENTER para continuar...";
        self::readLine();
    }
}

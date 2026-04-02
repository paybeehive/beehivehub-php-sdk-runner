<?php

declare(strict_types=1);

namespace BeehiveHub\Runner;

class InputHelper
{
    public static function select(string $message, array $choices): string
    {
        echo "\n{$message}\n";

        foreach ($choices as $key => $label) {
            echo "  [{$key}] {$label}\n";
        }

        while (true) {
            echo "\nEscolha: ";
            $raw   = fgets(STDIN);
            $input = trim($raw === false ? '' : $raw);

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
            $raw   = fgets(STDIN);
            $input = trim($raw === false ? '' : $raw);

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
            $raw   = fgets(STDIN);
            $input = trim($raw === false ? '' : $raw);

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
        $raw   = fgets(STDIN);
        $input = strtolower(trim($raw === false ? '' : $raw));

        return $input === 's' || $input === 'sim' || $input === 'y' || $input === 'yes';
    }

    public static function pause(): void
    {
        echo "\nPressione ENTER para continuar...";
        fgets(STDIN);
    }
}

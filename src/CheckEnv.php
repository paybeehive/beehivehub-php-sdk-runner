<?php

declare(strict_types=1);

namespace BeehiveHub\Runner;

class CheckEnv
{
    private const PLACEHOLDER = 'your_secret_key_here';

    public static function validate(): void
    {
        if (!file_exists(__DIR__ . '/../.env')) {
            echo "\n❌ Arquivo .env não encontrado.\n";
            echo "💡 Copie o .env.example e preencha sua chave:\n";
            echo "   cp .env.example .env\n\n";
            exit(1);
        }

        $key = $_ENV['BEEHIVE_SECRET_KEY'] ?? '';

        if (trim($key) === '' || $key === self::PLACEHOLDER) {
            echo "\n❌ BEEHIVE_SECRET_KEY não configurada no arquivo .env\n";
            echo "💡 Edite o .env e adicione sua chave secreta da dashboard BeehiveHub.\n\n";
            exit(1);
        }
    }
}

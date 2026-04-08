<?php

declare(strict_types=1);

namespace BeehiveHub\Runner;

class CheckEnv
{
    private const PLACEHOLDER = 'your_secret_key_here';

    /**
     * @throws \RuntimeException
     */
    public static function validate(): void
    {
        if (!file_exists(__DIR__ . '/../.env')) {
            throw new \RuntimeException(
                "\n❌ Arquivo .env não encontrado.\n" .
                "💡 Copie o .env.example e preencha sua chave:\n" .
                "   cp .env.example .env\n"
            );
        }

        $key = $_ENV['BEEHIVE_SECRET_KEY'] ?? '';

        if (trim($key) === '' || $key === self::PLACEHOLDER) {
            throw new \RuntimeException(
                "\n❌ BEEHIVE_SECRET_KEY não configurada no arquivo .env\n" .
                "💡 Edite o .env e adicione sua chave secreta da dashboard BeehiveHub.\n"
            );
        }
    }
}

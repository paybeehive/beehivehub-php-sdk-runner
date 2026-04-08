<?php

declare(strict_types=1);

namespace BeehiveHub\Runner\Tests;

use BeehiveHub\Runner\CheckEnv;
use PHPUnit\Framework\TestCase;

class CheckEnvTest extends TestCase
{
    private string $envPath;

    protected function setUp(): void
    {
        $this->envPath = __DIR__ . '/../.env';
    }

    public function test_throws_when_env_file_missing(): void
    {
        $renamed = $this->envPath . '.bak';
        $existed = file_exists($this->envPath);

        if ($existed) {
            rename($this->envPath, $renamed);
        }

        try {
            $this->expectException(\RuntimeException::class);
            $this->expectExceptionMessageMatches('/\.env não encontrado/');
            CheckEnv::validate();
        } finally {
            if ($existed) {
                rename($renamed, $this->envPath);
            }
        }
    }

    public function test_throws_when_key_is_empty(): void
    {
        $original = $_ENV['BEEHIVE_SECRET_KEY'] ?? null;
        $_ENV['BEEHIVE_SECRET_KEY'] = '';

        try {
            $this->expectException(\RuntimeException::class);
            $this->expectExceptionMessageMatches('/BEEHIVE_SECRET_KEY não configurada/');
            CheckEnv::validate();
        } finally {
            if ($original === null) {
                unset($_ENV['BEEHIVE_SECRET_KEY']);
            } else {
                $_ENV['BEEHIVE_SECRET_KEY'] = $original;
            }
        }
    }

    public function test_throws_when_key_is_placeholder(): void
    {
        $original = $_ENV['BEEHIVE_SECRET_KEY'] ?? null;
        $_ENV['BEEHIVE_SECRET_KEY'] = 'your_secret_key_here';

        try {
            $this->expectException(\RuntimeException::class);
            $this->expectExceptionMessageMatches('/BEEHIVE_SECRET_KEY não configurada/');
            CheckEnv::validate();
        } finally {
            if ($original === null) {
                unset($_ENV['BEEHIVE_SECRET_KEY']);
            } else {
                $_ENV['BEEHIVE_SECRET_KEY'] = $original;
            }
        }
    }

    public function test_passes_with_valid_key(): void
    {
        $original = $_ENV['BEEHIVE_SECRET_KEY'] ?? null;
        $_ENV['BEEHIVE_SECRET_KEY'] = 'sk_valid_key_12345';

        try {
            CheckEnv::validate();
            $this->assertTrue(true);
        } finally {
            if ($original === null) {
                unset($_ENV['BEEHIVE_SECRET_KEY']);
            } else {
                $_ENV['BEEHIVE_SECRET_KEY'] = $original;
            }
        }
    }
}

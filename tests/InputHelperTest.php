<?php

declare(strict_types=1);

namespace BeehiveHub\Runner\Tests;

use BeehiveHub\Runner\InputHelper;
use PHPUnit\Framework\TestCase;

class InputHelperTest extends TestCase
{
    /** @var resource */
    private mixed $stream;

    protected function setUp(): void
    {
        $this->stream = fopen('php://memory', 'r+');
        InputHelper::setStream($this->stream);
    }

    protected function tearDown(): void
    {
        InputHelper::resetStream();
        fclose($this->stream);
    }

    private function feedInput(string $input): void
    {
        fwrite($this->stream, $input);
        rewind($this->stream);
    }

    // --- select() ---

    public function test_select_returns_valid_choice(): void
    {
        $this->feedInput("1\n");

        $result = InputHelper::select('Escolha:', ['1' => 'Opção A', '2' => 'Opção B']);

        $this->assertSame('1', $result);
    }

    public function test_select_retries_on_invalid_then_accepts(): void
    {
        $this->feedInput("9\n2\n");

        ob_start();
        $result = InputHelper::select('Escolha:', ['1' => 'Opção A', '2' => 'Opção B']);
        $output = ob_get_clean();

        $this->assertSame('2', $result);
        $this->assertStringContainsString('Opção inválida', $output);
    }

    // --- text() ---

    public function test_text_returns_input(): void
    {
        $this->feedInput("gabriel\n");

        $result = InputHelper::text('Nome');

        $this->assertSame('gabriel', $result);
    }

    public function test_text_returns_empty_when_not_required(): void
    {
        $this->feedInput("\n");

        $result = InputHelper::text('Nome', false);

        $this->assertSame('', $result);
    }

    public function test_text_retries_when_required_and_empty(): void
    {
        $this->feedInput("\ngabriel\n");

        ob_start();
        $result = InputHelper::text('Nome', true);
        $output = ob_get_clean();

        $this->assertSame('gabriel', $result);
        $this->assertStringContainsString('obrigatório', $output);
    }

    // --- int() ---

    public function test_int_returns_integer(): void
    {
        $this->feedInput("42\n");

        $result = InputHelper::int('ID');

        $this->assertSame(42, $result);
    }

    public function test_int_returns_null_when_not_required_and_empty(): void
    {
        $this->feedInput("\n");

        $result = InputHelper::int('ID', false);

        $this->assertNull($result);
    }

    public function test_int_retries_on_invalid_input(): void
    {
        $this->feedInput("abc\n10\n");

        ob_start();
        $result = InputHelper::int('ID');
        $output = ob_get_clean();

        $this->assertSame(10, $result);
        $this->assertStringContainsString('número inteiro válido', $output);
    }

    // --- confirm() ---

    public function test_confirm_returns_true_for_s(): void
    {
        $this->feedInput("s\n");
        $this->assertTrue(InputHelper::confirm('Confirma?'));
    }

    public function test_confirm_returns_true_for_sim(): void
    {
        $this->feedInput("sim\n");
        $this->assertTrue(InputHelper::confirm('Confirma?'));
    }

    public function test_confirm_returns_true_for_y(): void
    {
        $this->feedInput("y\n");
        $this->assertTrue(InputHelper::confirm('Confirma?'));
    }

    public function test_confirm_returns_false_for_n(): void
    {
        $this->feedInput("n\n");
        $this->assertFalse(InputHelper::confirm('Confirma?'));
    }

    // --- pause() ---

    public function test_pause_waits_for_enter(): void
    {
        $this->feedInput("\n");

        ob_start();
        InputHelper::pause();
        $output = ob_get_clean();

        $this->assertStringContainsString('ENTER', $output);
    }
}

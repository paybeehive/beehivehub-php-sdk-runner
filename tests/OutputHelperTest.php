<?php

declare(strict_types=1);

namespace BeehiveHub\Runner\Tests;

use BeehiveHub\Runner\OutputHelper;
use PHPUnit\Framework\TestCase;

class OutputHelperTest extends TestCase
{
    private string $tempDir;

    protected function setUp(): void
    {
        $this->tempDir = sys_get_temp_dir() . '/beehive_test_' . uniqid();
        mkdir($this->tempDir, 0755, true);
        $_ENV['OUTPUT_DIR'] = $this->tempDir;
    }

    protected function tearDown(): void
    {
        foreach (glob($this->tempDir . '/*') as $file) {
            unlink($file);
        }
        rmdir($this->tempDir);
        unset($_ENV['OUTPUT_DIR']);
    }

    // --- formatCurrency() ---

    public function test_format_currency_converts_cents_to_reais(): void
    {
        $this->assertSame('R$ 10.50', OutputHelper::formatCurrency(1050));
    }

    public function test_format_currency_zero(): void
    {
        $this->assertSame('R$ 0.00', OutputHelper::formatCurrency(0));
    }

    public function test_format_currency_large_value(): void
    {
        $this->assertSame('R$ 1,000.00', OutputHelper::formatCurrency(100000));
    }

    // --- getOutputDir() ---

    public function test_get_output_dir_returns_env_value(): void
    {
        $_ENV['OUTPUT_DIR'] = '/custom/path/';
        $this->assertSame('/custom/path', OutputHelper::getOutputDir());
    }

    public function test_get_output_dir_defaults_to_output(): void
    {
        unset($_ENV['OUTPUT_DIR']);
        $this->assertSame('./output', OutputHelper::getOutputDir());
    }

    // --- saveOutput() ---

    public function test_save_output_creates_file(): void
    {
        $path = OutputHelper::saveOutput('test-file', ['key' => 'value'], ['resource' => 'test']);

        $this->assertFileExists($path);
    }

    public function test_save_output_file_contains_data(): void
    {
        $data = ['id' => 1, 'name' => 'test'];
        $path = OutputHelper::saveOutput('test-file', $data, []);

        $content = json_decode(file_get_contents($path), true);
        $this->assertSame($data, $content['data']);
    }

    public function test_save_output_filename_contains_base_name(): void
    {
        $path = OutputHelper::saveOutput('my-resource', [], []);

        $this->assertStringContainsString('my-resource', basename($path));
    }

    // --- loadPayload() ---

    public function test_load_payload_returns_array(): void
    {
        $payloadDir = __DIR__ . '/../payloads';
        $files      = glob($payloadDir . '/*.json');

        if (empty($files)) {
            $this->markTestSkipped('Nenhum payload disponível para testar.');
        }

        $result = OutputHelper::loadPayload(basename($files[0]));
        $this->assertIsArray($result);
    }

    // --- printSuccess / printError / printResult ---

    public function test_print_success_outputs_message(): void
    {
        ob_start();
        OutputHelper::printSuccess('Operação concluída');
        $output = ob_get_clean();

        $this->assertStringContainsString('Operação concluída', $output);
    }

    public function test_print_error_outputs_message(): void
    {
        ob_start();
        OutputHelper::printError('Algo deu errado');
        $output = ob_get_clean();

        $this->assertStringContainsString('Algo deu errado', $output);
    }

    public function test_print_result_outputs_json(): void
    {
        ob_start();
        OutputHelper::printResult(['id' => 1]);
        $output = ob_get_clean();

        $this->assertJson($output);
        $this->assertStringContainsString('"id"', $output);
    }
}

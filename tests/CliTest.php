<?php

declare(strict_types=1);

namespace BeehiveHub\Runner\Tests;

use BeehiveHub\Runner\Cli;
use BeehiveHub\Runner\InputHelper;
use BeehiveHub\SDK\BeehiveHubClient;
use PHPUnit\Framework\TestCase;

/**
 * Extends Cli to override terminate() so exit() doesn't kill the test process.
 */
class TestableCli extends Cli
{
    public int $terminatedWith = -1;

    protected function terminate(int $code): void
    {
        $this->terminatedWith = $code;
        throw new \RuntimeException('terminate:' . $code);
    }
}

class CliTest extends TestCase
{
    /** @var resource */
    private mixed $stream;

    protected function setUp(): void
    {
        $this->stream = fopen('php://memory', 'r+');
        InputHelper::setStream($this->stream);
        $_ENV['BEEHIVE_SECRET_KEY']  = 'sk_test_key';
        $_ENV['BEEHIVE_ENVIRONMENT'] = 'sandbox';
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

    private function makeClientMock(): BeehiveHubClient
    {
        $mock = $this->getMockBuilder(BeehiveHubClient::class)
            ->disableOriginalConstructor()
            ->getMock();

        return $mock;
    }

    public function test_print_header_shows_environment(): void
    {
        $cli = new TestableCli($this->makeClientMock());

        ob_start();
        $cli->printHeader();
        $output = ob_get_clean();

        $this->assertStringContainsString('SANDBOX', $output);
        $this->assertStringContainsString('Beehive Hub SDK Runner', $output);
    }

    public function test_run_exits_on_choice_zero(): void
    {
        $this->feedInput("0\n");
        $cli = new TestableCli($this->makeClientMock());

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('terminate:0');

        ob_start();
        try {
            $cli->run();
        } finally {
            ob_end_clean();
        }
    }

    public function test_run_terminate_code_is_zero_on_exit(): void
    {
        $this->feedInput("0\n");
        $cli = new TestableCli($this->makeClientMock());

        ob_start();
        try {
            $cli->run();
        } catch (\RuntimeException) {
            // expected
        } finally {
            ob_end_clean();
        }

        $this->assertSame(0, $cli->terminatedWith);
    }
}

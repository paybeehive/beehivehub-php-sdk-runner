<?php

declare(strict_types=1);

namespace BeehiveHub\Runner\Tests\Menus;

use BeehiveHub\Runner\InputHelper;
use BeehiveHub\Runner\Menus\TransfersMenu;
use BeehiveHub\SDK\BeehiveHubClient;
use BeehiveHub\SDK\Resources\Transfers;
use PHPUnit\Framework\TestCase;

class TransfersMenuTest extends TestCase
{
    /** @var resource */
    private mixed $stream;

    protected function setUp(): void
    {
        $this->stream = fopen('php://memory', 'r+');
        InputHelper::setStream($this->stream);
        $_ENV['BEEHIVE_ENVIRONMENT'] = 'sandbox';
        $_ENV['OUTPUT_DIR']          = sys_get_temp_dir() . '/beehive_test_' . uniqid();
        mkdir($_ENV['OUTPUT_DIR'], 0755, true);
    }

    protected function tearDown(): void
    {
        InputHelper::resetStream();
        fclose($this->stream);

        foreach (glob($_ENV['OUTPUT_DIR'] . '/*') as $file) {
            unlink($file);
        }
        rmdir($_ENV['OUTPUT_DIR']);
    }

    private function feedInput(string $input): void
    {
        fwrite($this->stream, $input);
        rewind($this->stream);
    }

    private function makeClientWithTransfers(Transfers $mock): BeehiveHubClient
    {
        $clientMock = $this->getMockBuilder(BeehiveHubClient::class)
            ->disableOriginalConstructor()
            ->getMock();

        $reflection = new \ReflectionProperty(BeehiveHubClient::class, 'transfers');
        $reflection->setValue($clientMock, $mock);

        return $clientMock;
    }

    public function test_show_returns_false_on_voltar(): void
    {
        $this->feedInput("0\n");
        $mock   = $this->createMock(Transfers::class);
        $client = $this->makeClientWithTransfers($mock);

        ob_start();
        $result = TransfersMenu::show($client);
        ob_end_clean();

        $this->assertFalse($result);
    }

    public function test_show_creates_transfer(): void
    {
        // choice 1 (uses payload file) + pause
        $this->feedInput("1\n\n");

        $mock = $this->createMock(Transfers::class);
        $mock->expects($this->once())->method('create')->willReturn(['id' => 1]);

        $client = $this->makeClientWithTransfers($mock);

        ob_start();
        $result = TransfersMenu::show($client);
        ob_end_clean();

        $this->assertTrue($result);
    }

    public function test_show_gets_transfer_by_id(): void
    {
        // choice 2 + ID + pause
        $this->feedInput("2\n10\n\n");

        $mock = $this->createMock(Transfers::class);
        $mock->expects($this->once())->method('get')->with(10)->willReturn(['id' => 10]);

        $client = $this->makeClientWithTransfers($mock);

        ob_start();
        TransfersMenu::show($client);
        ob_end_clean();
    }

    public function test_show_handles_api_exception(): void
    {
        $this->feedInput("2\n1\n\n");

        $mock = $this->createMock(Transfers::class);
        $mock->method('get')->willThrowException(new \RuntimeException('Transfer not found'));

        $client = $this->makeClientWithTransfers($mock);

        ob_start();
        $result = TransfersMenu::show($client);
        $output = ob_get_clean();

        $this->assertTrue($result);
        $this->assertStringContainsString('Transfer not found', $output);
    }
}

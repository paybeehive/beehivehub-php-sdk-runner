<?php

declare(strict_types=1);

namespace BeehiveHub\Runner\Tests\Menus;

use BeehiveHub\Runner\InputHelper;
use BeehiveHub\Runner\Menus\TransactionsMenu;
use BeehiveHub\SDK\BeehiveHubClient;
use BeehiveHub\SDK\Resources\Transactions;
use PHPUnit\Framework\TestCase;

class TransactionsMenuTest extends TestCase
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

    private function makeClientWithTransactions(Transactions $mock): BeehiveHubClient
    {
        $clientMock = $this->getMockBuilder(BeehiveHubClient::class)
            ->disableOriginalConstructor()
            ->getMock();

        $reflection = new \ReflectionProperty(BeehiveHubClient::class, 'transactions');
        $reflection->setValue($clientMock, $mock);

        return $clientMock;
    }

    public function test_show_returns_false_on_voltar(): void
    {
        $this->feedInput("0\n");
        $mock   = $this->createMock(Transactions::class);
        $client = $this->makeClientWithTransactions($mock);

        ob_start();
        $result = TransactionsMenu::show($client);
        ob_end_clean();

        $this->assertFalse($result);
    }

    public function test_show_lists_transactions(): void
    {
        // choice 1 + limit + offset + createdFrom + createdTo (all blank) + pause
        $this->feedInput("1\n\n\n\n\n\n");

        $mock = $this->createMock(Transactions::class);
        $mock->expects($this->once())->method('list')->willReturn([['id' => 1]]);

        $client = $this->makeClientWithTransactions($mock);

        ob_start();
        $result = TransactionsMenu::show($client);
        ob_end_clean();

        $this->assertTrue($result);
    }

    public function test_show_gets_transaction_by_id(): void
    {
        // choice 2 + ID + pause
        $this->feedInput("2\n42\n\n");

        $mock = $this->createMock(Transactions::class);
        $mock->expects($this->once())->method('get')->with(42)->willReturn(['id' => 42]);

        $client = $this->makeClientWithTransactions($mock);

        ob_start();
        TransactionsMenu::show($client);
        ob_end_clean();
    }

    public function test_show_refunds_transaction(): void
    {
        // choice 4 + ID + blank amount (full refund) + pause
        $this->feedInput("4\n10\n\n\n");

        $mock = $this->createMock(Transactions::class);
        $mock->expects($this->once())->method('refund')->with(10, null)->willReturn(['refunded' => true]);

        $client = $this->makeClientWithTransactions($mock);

        ob_start();
        $result = TransactionsMenu::show($client);
        ob_end_clean();

        $this->assertTrue($result);
    }

    public function test_show_handles_api_exception(): void
    {
        $this->feedInput("2\n1\n\n");

        $mock = $this->createMock(Transactions::class);
        $mock->method('get')->willThrowException(new \RuntimeException('API error'));

        $client = $this->makeClientWithTransactions($mock);

        ob_start();
        $result = TransactionsMenu::show($client);
        $output = ob_get_clean();

        $this->assertTrue($result);
        $this->assertStringContainsString('API error', $output);
    }
}

<?php

declare(strict_types=1);

namespace BeehiveHub\Runner\Tests\Menus;

use BeehiveHub\Runner\InputHelper;
use BeehiveHub\Runner\Menus\BankAccountsMenu;
use BeehiveHub\SDK\BeehiveHubClient;
use BeehiveHub\SDK\Resources\BankAccounts;
use PHPUnit\Framework\TestCase;

class BankAccountsMenuTest extends TestCase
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

    private function makeClientWithBankAccounts(BankAccounts $mock): BeehiveHubClient
    {
        $clientMock = $this->getMockBuilder(BeehiveHubClient::class)
            ->disableOriginalConstructor()
            ->getMock();

        $reflection = new \ReflectionProperty(BeehiveHubClient::class, 'bankAccounts');
        $reflection->setValue($clientMock, $mock);

        return $clientMock;
    }

    public function test_show_returns_false_on_voltar(): void
    {
        $this->feedInput("0\n");
        $mock   = $this->createMock(BankAccounts::class);
        $client = $this->makeClientWithBankAccounts($mock);

        ob_start();
        $result = BankAccountsMenu::show($client);
        ob_end_clean();

        $this->assertFalse($result);
    }

    public function test_show_lists_bank_accounts(): void
    {
        // choice 1 + recipientId + pause
        $this->feedInput("1\n5\n\n");

        $mock = $this->createMock(BankAccounts::class);
        $mock->expects($this->once())->method('list')->with(5)->willReturn([['id' => 1]]);

        $client = $this->makeClientWithBankAccounts($mock);

        ob_start();
        $result = BankAccountsMenu::show($client);
        ob_end_clean();

        $this->assertTrue($result);
    }

    public function test_show_creates_bank_account(): void
    {
        // choice 2 + recipientId (uses payload file) + pause
        $this->feedInput("2\n5\n\n");

        $mock = $this->createMock(BankAccounts::class);
        $mock->expects($this->once())->method('create')->with(5)->willReturn(['id' => 10]);

        $client = $this->makeClientWithBankAccounts($mock);

        ob_start();
        $result = BankAccountsMenu::show($client);
        ob_end_clean();

        $this->assertTrue($result);
    }

    public function test_show_handles_api_exception(): void
    {
        $this->feedInput("1\n1\n\n");

        $mock = $this->createMock(BankAccounts::class);
        $mock->method('list')->willThrowException(new \RuntimeException('Forbidden'));

        $client = $this->makeClientWithBankAccounts($mock);

        ob_start();
        $result = BankAccountsMenu::show($client);
        $output = ob_get_clean();

        $this->assertTrue($result);
        $this->assertStringContainsString('Forbidden', $output);
    }
}

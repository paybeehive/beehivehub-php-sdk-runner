<?php

declare(strict_types=1);

namespace BeehiveHub\Runner\Tests\Menus;

use BeehiveHub\Runner\InputHelper;
use BeehiveHub\Runner\Menus\BalanceMenu;
use BeehiveHub\SDK\BeehiveHubClient;
use BeehiveHub\SDK\Resources\Balance;
use PHPUnit\Framework\TestCase;

class BalanceMenuTest extends TestCase
{
    /** @var resource */
    private mixed $stream;

    protected function setUp(): void
    {
        $this->stream = fopen('php://memory', 'r+');
        InputHelper::setStream($this->stream);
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

    private function makeClientWithBalance(array $balanceResponse): BeehiveHubClient
    {
        $balanceMock = $this->createMock(Balance::class);
        $balanceMock->method('get')->willReturn($balanceResponse);

        $clientMock = $this->getMockBuilder(BeehiveHubClient::class)
            ->disableOriginalConstructor()
            ->getMock();

        $reflection = new \ReflectionProperty(BeehiveHubClient::class, 'balance');
        $reflection->setValue($clientMock, $balanceMock);

        return $clientMock;
    }

    public function test_show_returns_false(): void
    {
        $this->feedInput("\n");
        $client = $this->makeClientWithBalance(['amount' => 5000, 'currency' => 'BRL']);

        ob_start();
        $result = BalanceMenu::show($client);
        ob_end_clean();

        $this->assertFalse($result);
    }

    public function test_show_calls_balance_get(): void
    {
        $this->feedInput("\n");

        $balanceMock = $this->createMock(Balance::class);
        $balanceMock->expects($this->once())->method('get')->willReturn(['amount' => 1000]);

        $clientMock = $this->getMockBuilder(BeehiveHubClient::class)
            ->disableOriginalConstructor()
            ->getMock();

        $reflection = new \ReflectionProperty(BeehiveHubClient::class, 'balance');
        $reflection->setValue($clientMock, $balanceMock);

        ob_start();
        BalanceMenu::show($clientMock);
        ob_end_clean();
    }

    public function test_show_handles_api_exception(): void
    {
        $this->feedInput("\n");

        $balanceMock = $this->createMock(Balance::class);
        $balanceMock->method('get')->willThrowException(new \RuntimeException('API error'));

        $clientMock = $this->getMockBuilder(BeehiveHubClient::class)
            ->disableOriginalConstructor()
            ->getMock();

        $reflection = new \ReflectionProperty(BeehiveHubClient::class, 'balance');
        $reflection->setValue($clientMock, $balanceMock);

        ob_start();
        $result = BalanceMenu::show($clientMock);
        $output = ob_get_clean();

        $this->assertFalse($result);
        $this->assertStringContainsString('API error', $output);
    }
}

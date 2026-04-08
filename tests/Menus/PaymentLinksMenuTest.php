<?php

declare(strict_types=1);

namespace BeehiveHub\Runner\Tests\Menus;

use BeehiveHub\Runner\InputHelper;
use BeehiveHub\Runner\Menus\PaymentLinksMenu;
use BeehiveHub\SDK\BeehiveHubClient;
use BeehiveHub\SDK\Resources\PaymentLinks;
use PHPUnit\Framework\TestCase;

class PaymentLinksMenuTest extends TestCase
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

    private function makeClientWithPaymentLinks(PaymentLinks $mock): BeehiveHubClient
    {
        $clientMock = $this->getMockBuilder(BeehiveHubClient::class)
            ->disableOriginalConstructor()
            ->getMock();

        $reflection = new \ReflectionProperty(BeehiveHubClient::class, 'paymentLinks');
        $reflection->setValue($clientMock, $mock);

        return $clientMock;
    }

    public function test_show_returns_false_on_voltar(): void
    {
        $this->feedInput("0\n");
        $mock   = $this->createMock(PaymentLinks::class);
        $client = $this->makeClientWithPaymentLinks($mock);

        ob_start();
        $result = PaymentLinksMenu::show($client);
        ob_end_clean();

        $this->assertFalse($result);
    }

    public function test_show_lists_payment_links(): void
    {
        // choice 1 + pause
        $this->feedInput("1\n\n");

        $mock = $this->createMock(PaymentLinks::class);
        $mock->expects($this->once())->method('list')->willReturn([['id' => 1]]);

        $client = $this->makeClientWithPaymentLinks($mock);

        ob_start();
        $result = PaymentLinksMenu::show($client);
        ob_end_clean();

        $this->assertTrue($result);
    }

    public function test_show_gets_payment_link_by_id(): void
    {
        // choice 2 + ID + pause
        $this->feedInput("2\n5\n\n");

        $mock = $this->createMock(PaymentLinks::class);
        $mock->expects($this->once())->method('get')->with(5)->willReturn(['id' => 5]);

        $client = $this->makeClientWithPaymentLinks($mock);

        ob_start();
        PaymentLinksMenu::show($client);
        ob_end_clean();
    }

    public function test_show_deletes_payment_link(): void
    {
        // choice 5 + ID + pause
        $this->feedInput("5\n7\n\n");

        $mock = $this->createMock(PaymentLinks::class);
        $mock->expects($this->once())->method('delete')->with(7);

        $client = $this->makeClientWithPaymentLinks($mock);

        ob_start();
        $result = PaymentLinksMenu::show($client);
        ob_end_clean();

        $this->assertTrue($result);
    }

    public function test_show_handles_api_exception(): void
    {
        $this->feedInput("2\n1\n\n");

        $mock = $this->createMock(PaymentLinks::class);
        $mock->method('get')->willThrowException(new \RuntimeException('Not found'));

        $client = $this->makeClientWithPaymentLinks($mock);

        ob_start();
        $result = PaymentLinksMenu::show($client);
        $output = ob_get_clean();

        $this->assertTrue($result);
        $this->assertStringContainsString('Not found', $output);
    }
}

<?php

declare(strict_types=1);

namespace BeehiveHub\Runner\Tests\Menus;

use BeehiveHub\Runner\InputHelper;
use BeehiveHub\Runner\Menus\CustomersMenu;
use BeehiveHub\SDK\BeehiveHubClient;
use BeehiveHub\SDK\Resources\Customers;
use PHPUnit\Framework\TestCase;

class CustomersMenuTest extends TestCase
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

    private function makeClientWithCustomers(Customers $customersMock): BeehiveHubClient
    {
        $clientMock = $this->getMockBuilder(BeehiveHubClient::class)
            ->disableOriginalConstructor()
            ->getMock();

        $reflection = new \ReflectionProperty(BeehiveHubClient::class, 'customers');
        $reflection->setValue($clientMock, $customersMock);

        return $clientMock;
    }

    public function test_show_returns_false_on_voltar(): void
    {
        $this->feedInput("0\n");
        $customersMock = $this->createMock(Customers::class);
        $client        = $this->makeClientWithCustomers($customersMock);

        ob_start();
        $result = CustomersMenu::show($client);
        ob_end_clean();

        $this->assertFalse($result);
    }

    public function test_show_returns_true_after_list(): void
    {
        // choice 1 (listar) + email + ENTER (pause)
        $this->feedInput("1\ntest@example.com\n\n");

        $customersMock = $this->createMock(Customers::class);
        $customersMock->method('list')->willReturn([['id' => 1, 'email' => 'test@example.com']]);

        $client = $this->makeClientWithCustomers($customersMock);

        ob_start();
        $result = CustomersMenu::show($client);
        ob_end_clean();

        $this->assertTrue($result);
    }

    public function test_show_calls_customers_get_with_id(): void
    {
        // choice 2 (buscar por ID) + ID + ENTER (pause)
        $this->feedInput("2\n99\n\n");

        $customersMock = $this->createMock(Customers::class);
        $customersMock->expects($this->once())
            ->method('get')
            ->with(99)
            ->willReturn(['id' => 99]);

        $client = $this->makeClientWithCustomers($customersMock);

        ob_start();
        CustomersMenu::show($client);
        ob_end_clean();
    }

    public function test_show_handles_api_exception(): void
    {
        $this->feedInput("2\n1\n\n");

        $customersMock = $this->createMock(Customers::class);
        $customersMock->method('get')->willThrowException(new \RuntimeException('Not found'));

        $client = $this->makeClientWithCustomers($customersMock);

        ob_start();
        $result = CustomersMenu::show($client);
        $output = ob_get_clean();

        $this->assertTrue($result);
        $this->assertStringContainsString('Not found', $output);
    }
}

<?php

declare(strict_types=1);

namespace BeehiveHub\Runner\Tests\Menus;

use BeehiveHub\Runner\InputHelper;
use BeehiveHub\Runner\Menus\CompanyMenu;
use BeehiveHub\SDK\BeehiveHubClient;
use BeehiveHub\SDK\Resources\Company;
use PHPUnit\Framework\TestCase;

class CompanyMenuTest extends TestCase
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

    private function makeClientWithCompany(Company $mock): BeehiveHubClient
    {
        $clientMock = $this->getMockBuilder(BeehiveHubClient::class)
            ->disableOriginalConstructor()
            ->getMock();

        $reflection = new \ReflectionProperty(BeehiveHubClient::class, 'company');
        $reflection->setValue($clientMock, $mock);

        return $clientMock;
    }

    public function test_show_returns_false_on_voltar(): void
    {
        $this->feedInput("0\n");
        $mock   = $this->createMock(Company::class);
        $client = $this->makeClientWithCompany($mock);

        ob_start();
        $result = CompanyMenu::show($client);
        ob_end_clean();

        $this->assertFalse($result);
    }

    public function test_show_gets_company_data(): void
    {
        // choice 1 + pause
        $this->feedInput("1\n\n");

        $mock = $this->createMock(Company::class);
        $mock->expects($this->once())->method('get')->willReturn(['name' => 'Beehive']);

        $client = $this->makeClientWithCompany($mock);

        ob_start();
        $result = CompanyMenu::show($client);
        ob_end_clean();

        $this->assertTrue($result);
    }

    public function test_show_updates_company(): void
    {
        // choice 2 (uses payload file) + pause
        $this->feedInput("2\n\n");

        $mock = $this->createMock(Company::class);
        $mock->expects($this->once())->method('update')->willReturn(['updated' => true]);

        $client = $this->makeClientWithCompany($mock);

        ob_start();
        $result = CompanyMenu::show($client);
        ob_end_clean();

        $this->assertTrue($result);
    }

    public function test_show_handles_api_exception(): void
    {
        $this->feedInput("1\n\n");

        $mock = $this->createMock(Company::class);
        $mock->method('get')->willThrowException(new \RuntimeException('Unauthorized'));

        $client = $this->makeClientWithCompany($mock);

        ob_start();
        $result = CompanyMenu::show($client);
        $output = ob_get_clean();

        $this->assertTrue($result);
        $this->assertStringContainsString('Unauthorized', $output);
    }
}

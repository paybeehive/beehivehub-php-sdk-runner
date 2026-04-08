<?php

declare(strict_types=1);

namespace BeehiveHub\Runner;

use BeehiveHub\Runner\Menus\BalanceMenu;
use BeehiveHub\Runner\Menus\BankAccountsMenu;
use BeehiveHub\Runner\Menus\CompanyMenu;
use BeehiveHub\Runner\Menus\CustomersMenu;
use BeehiveHub\Runner\Menus\PaymentLinksMenu;
use BeehiveHub\Runner\Menus\RecipientsMenu;
use BeehiveHub\Runner\Menus\TransactionsMenu;
use BeehiveHub\Runner\Menus\TransfersMenu;
use BeehiveHub\SDK\BeehiveHubClient;

class Cli
{
    private BeehiveHubClient $beehive;
    private string $environment;

    public function __construct(?BeehiveHubClient $client = null)
    {
        $key               = $_ENV['BEEHIVE_SECRET_KEY'] ?? '';
        $this->environment = $_ENV['BEEHIVE_ENVIRONMENT'] ?? 'production';

        $this->beehive = $client ?? new BeehiveHubClient($key, [
            'environment' => $this->environment,
        ]);
    }

    public function run(): void
    {
        while (true) {
            $this->printHeader();

            $choice = InputHelper::select('Escolha um recurso:', [
                '1' => '💳 Transactions',
                '2' => '👥 Customers',
                '3' => '🔗 Payment Links',
                '4' => '🎯 Recipients',
                '5' => '🏦 Bank Accounts',
                '6' => '💸 Transfers',
                '7' => '🏢 Company',
                '8' => '📊 Balance',
                '0' => '❌ Sair',
            ]);

            if ($choice === '0') {
                echo "\n👋 Até logo!\n\n";
                $this->terminate(0);
                return;
            }

            $loop = true;

            while ($loop) {
                $loop = match ($choice) {
                    '1' => TransactionsMenu::show($this->beehive),
                    '2' => CustomersMenu::show($this->beehive),
                    '3' => PaymentLinksMenu::show($this->beehive),
                    '4' => RecipientsMenu::show($this->beehive),
                    '5' => BankAccountsMenu::show($this->beehive),
                    '6' => TransfersMenu::show($this->beehive),
                    '7' => CompanyMenu::show($this->beehive),
                    '8' => BalanceMenu::show($this->beehive),
                    default => false,
                };
            }
        }
    }

    public function printHeader(): void
    {
        echo "\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        echo "🐝 Beehive Hub SDK Runner (PHP)\n";
        echo "🌐 Environment: " . strtoupper($this->environment) . "\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    }

    protected function terminate(int $code): void
    {
        exit($code);
    }
}

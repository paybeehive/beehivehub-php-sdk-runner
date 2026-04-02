<?php

declare(strict_types=1);

namespace BeehiveHub\Runner\Menus;

use BeehiveHub\Runner\InputHelper;
use BeehiveHub\Runner\OutputHelper;
use BeehiveHub\SDK\BeehiveHubClient;

class BankAccountsMenu
{
    public static function show(BeehiveHubClient $beehive): bool
    {
        $choice = InputHelper::select('Bank Accounts', [
            '1' => 'Listar contas bancárias de um recipient',
            '2' => 'Criar conta bancária para um recipient',
            '0' => 'Voltar',
        ]);

        if ($choice === '0') {
            return false;
        }

        try {
            switch ($choice) {
                case '1':
                    $recipientId = InputHelper::int('ID do recipient');
                    $result      = $beehive->bankAccounts->list($recipientId);
                    OutputHelper::printResultWithFile('bank-accounts-list', $result, [
                        'resource'    => 'bankAccounts',
                        'method'      => 'list',
                        'environment' => $_ENV['BEEHIVE_ENVIRONMENT'] ?? 'production',
                    ]);
                    break;

                case '2':
                    $recipientId = InputHelper::int('ID do recipient');
                    $payload     = OutputHelper::loadPayload('bank-account-create.json');
                    echo "\n  📋 Payload carregado de payloads/bank-account-create.json\n";
                    $result      = $beehive->bankAccounts->create($recipientId, $payload);
                    OutputHelper::printResultWithFile('bank-accounts-create', $result, [
                        'resource'    => 'bankAccounts',
                        'method'      => 'create',
                        'environment' => $_ENV['BEEHIVE_ENVIRONMENT'] ?? 'production',
                    ]);
                    break;
            }
        } catch (\Throwable $e) {
            OutputHelper::printError($e->getMessage());
        }

        InputHelper::pause();

        return true;
    }
}

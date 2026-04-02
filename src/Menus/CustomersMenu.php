<?php

declare(strict_types=1);

namespace BeehiveHub\Runner\Menus;

use BeehiveHub\Runner\InputHelper;
use BeehiveHub\Runner\OutputHelper;
use BeehiveHub\SDK\BeehiveHubClient;

class CustomersMenu
{
    public static function show(BeehiveHubClient $beehive): bool
    {
        $choice = InputHelper::select('Customers', [
            '1' => 'Listar customers',
            '2' => 'Buscar customer por ID',
            '3' => 'Criar customer',
            '0' => 'Voltar',
        ]);

        if ($choice === '0') {
            return false;
        }

        try {
            switch ($choice) {
                case '1':
                    $email = InputHelper::text('E-mail (obrigatório pela API)', true);
                    $result = $beehive->customers->list(['email' => $email]);
                    OutputHelper::printResultWithFile('customers-list', $result, [
                        'resource'    => 'customers',
                        'method'      => 'list',
                        'environment' => $_ENV['BEEHIVE_ENVIRONMENT'] ?? 'production',
                    ]);
                    break;

                case '2':
                    $id     = InputHelper::int('ID do customer');
                    $result = $beehive->customers->get($id);
                    OutputHelper::printResultWithFile('customers-get', $result, [
                        'resource'    => 'customers',
                        'method'      => 'get',
                        'environment' => $_ENV['BEEHIVE_ENVIRONMENT'] ?? 'production',
                    ]);
                    break;

                case '3':
                    $payload = OutputHelper::loadPayload('customer-create.json');
                    echo "\n  📋 Payload carregado de payloads/customer-create.json\n";
                    $result  = $beehive->customers->create($payload);
                    OutputHelper::printResultWithFile('customers-create', $result, [
                        'resource'    => 'customers',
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

<?php

declare(strict_types=1);

namespace BeehiveHub\Runner\Menus;

use BeehiveHub\Runner\InputHelper;
use BeehiveHub\Runner\OutputHelper;
use BeehiveHub\SDK\BeehiveHubClient;

class TransactionsMenu
{
    public static function show(BeehiveHubClient $beehive): bool
    {
        $choice = InputHelper::select('Transactions', [
            '1' => 'Listar transações',
            '2' => 'Buscar transação por ID',
            '3' => 'Criar transação',
            '4' => 'Estornar transação',
            '5' => 'Atualizar status de entrega',
            '0' => 'Voltar',
        ]);

        if ($choice === '0') {
            return false;
        }

        try {
            switch ($choice) {
                case '1':
                    $limit       = InputHelper::text('Limit (opcional, ENTER para pular)');
                    $offset      = InputHelper::text('Offset (opcional, ENTER para pular)');
                    $createdFrom = InputHelper::text('CreatedFrom (opcional, ENTER para pular)');
                    $createdTo   = InputHelper::text('CreatedTo (opcional, ENTER para pular)');

                    $params = array_filter([
                        'limit'       => $limit ?: null,
                        'offset'      => $offset ?: null,
                        'createdFrom' => $createdFrom ?: null,
                        'createdTo'   => $createdTo ?: null,
                    ]);

                    $result = $beehive->transactions->list($params);
                    OutputHelper::printResultWithFile('transactions-list', $result, [
                        'resource'    => 'transactions',
                        'method'      => 'list',
                        'environment' => $_ENV['BEEHIVE_ENVIRONMENT'] ?? 'production',
                    ]);
                    break;

                case '2':
                    $id     = InputHelper::int('ID da transação');
                    $result = $beehive->transactions->get($id);
                    OutputHelper::printResultWithFile('transactions-get', $result, [
                        'resource'    => 'transactions',
                        'method'      => 'get',
                        'environment' => $_ENV['BEEHIVE_ENVIRONMENT'] ?? 'production',
                    ]);
                    break;

                case '3':
                    $payload = OutputHelper::loadPayload('transaction-create.json');
                    echo "\n  📋 Payload carregado de payloads/transaction-create.json\n";
                    $result  = $beehive->transactions->create($payload);
                    OutputHelper::printResultWithFile('transactions-create', $result, [
                        'resource'    => 'transactions',
                        'method'      => 'create',
                        'environment' => $_ENV['BEEHIVE_ENVIRONMENT'] ?? 'production',
                    ]);
                    break;

                case '4':
                    $id     = InputHelper::int('ID da transação');
                    $amount = InputHelper::text('Valor em centavos (opcional, ENTER para estorno total)');
                    $result = $beehive->transactions->refund($id, $amount !== '' ? (int) $amount : null);
                    OutputHelper::printResultWithFile('transactions-refund', $result, [
                        'resource'    => 'transactions',
                        'method'      => 'refund',
                        'environment' => $_ENV['BEEHIVE_ENVIRONMENT'] ?? 'production',
                    ]);
                    break;

                case '5':
                    $id      = InputHelper::int('ID da transação');
                    $payload = OutputHelper::loadPayload('delivery-update.json');
                    echo "\n  📋 Payload carregado de payloads/delivery-update.json\n";
                    $result  = $beehive->transactions->updateDelivery($id, $payload);
                    OutputHelper::printResultWithFile('transactions-delivery-update', $result, [
                        'resource'    => 'transactions',
                        'method'      => 'updateDelivery',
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

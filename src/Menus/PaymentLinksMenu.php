<?php

declare(strict_types=1);

namespace BeehiveHub\Runner\Menus;

use BeehiveHub\Runner\InputHelper;
use BeehiveHub\Runner\OutputHelper;
use BeehiveHub\SDK\BeehiveHubClient;

class PaymentLinksMenu
{
    public static function show(BeehiveHubClient $beehive): bool
    {
        $choice = InputHelper::select('Payment Links', [
            '1' => 'Listar payment links',
            '2' => 'Buscar payment link por ID',
            '3' => 'Criar payment link',
            '4' => 'Atualizar payment link',
            '5' => 'Excluir payment link',
            '0' => 'Voltar',
        ]);

        if ($choice === '0') {
            return false;
        }

        try {
            switch ($choice) {
                case '1':
                    $result = $beehive->paymentLinks->list();
                    OutputHelper::printResultWithFile('payment-links-list', $result, [
                        'resource'    => 'paymentLinks',
                        'method'      => 'list',
                        'environment' => $_ENV['BEEHIVE_ENVIRONMENT'] ?? 'production',
                    ]);
                    break;

                case '2':
                    $id     = InputHelper::int('ID do payment link');
                    $result = $beehive->paymentLinks->get($id);
                    OutputHelper::printResultWithFile('payment-links-get', $result, [
                        'resource'    => 'paymentLinks',
                        'method'      => 'get',
                        'environment' => $_ENV['BEEHIVE_ENVIRONMENT'] ?? 'production',
                    ]);
                    break;

                case '3':
                    $payload = OutputHelper::loadPayload('payment-link-create.json');
                    echo "\n  📋 Payload carregado de payloads/payment-link-create.json\n";
                    $result  = $beehive->paymentLinks->create($payload);

                    if (isset($result['url'])) {
                        echo "\n  🔗 URL gerada: {$result['url']}\n";
                    }

                    OutputHelper::printResultWithFile('payment-links-create', $result, [
                        'resource'    => 'paymentLinks',
                        'method'      => 'create',
                        'environment' => $_ENV['BEEHIVE_ENVIRONMENT'] ?? 'production',
                    ]);
                    break;

                case '4':
                    $id      = InputHelper::int('ID do payment link');
                    $payload = OutputHelper::loadPayload('payment-link-update.json');
                    echo "\n  📋 Payload carregado de payloads/payment-link-update.json\n";
                    $result  = $beehive->paymentLinks->update($id, $payload);
                    OutputHelper::printResultWithFile('payment-links-update', $result, [
                        'resource'    => 'paymentLinks',
                        'method'      => 'update',
                        'environment' => $_ENV['BEEHIVE_ENVIRONMENT'] ?? 'production',
                    ]);
                    break;

                case '5':
                    $id = InputHelper::int('ID do payment link');
                    $beehive->paymentLinks->delete($id);
                    OutputHelper::printSuccess("Payment link #{$id} excluído com sucesso.");
                    break;
            }
        } catch (\Throwable $e) {
            OutputHelper::printError($e->getMessage());
        }

        InputHelper::pause();

        return true;
    }
}

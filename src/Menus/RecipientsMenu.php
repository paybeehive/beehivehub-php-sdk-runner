<?php

declare(strict_types=1);

namespace BeehiveHub\Runner\Menus;

use BeehiveHub\Runner\InputHelper;
use BeehiveHub\Runner\OutputHelper;
use BeehiveHub\SDK\BeehiveHubClient;

class RecipientsMenu
{
    public static function show(BeehiveHubClient $beehive): bool
    {
        $choice = InputHelper::select('Recipients', [
            '1' => 'Listar recipients',
            '2' => 'Buscar recipient por ID',
            '3' => 'Criar recipient',
            '4' => 'Atualizar recipient',
            '0' => 'Voltar',
        ]);

        if ($choice === '0') {
            return false;
        }

        try {
            switch ($choice) {
                case '1':
                    $result = $beehive->recipients->list();
                    $count  = isset($result['data']) ? count($result['data']) : 0;
                    echo "\n  Total de recipients: {$count}\n";
                    OutputHelper::printResultWithFile('recipients-list', $result, [
                        'resource'    => 'recipients',
                        'method'      => 'list',
                        'environment' => $_ENV['BEEHIVE_ENVIRONMENT'] ?? 'production',
                    ]);
                    break;

                case '2':
                    $id     = InputHelper::int('ID do recipient');
                    $result = $beehive->recipients->get($id);
                    OutputHelper::printResultWithFile('recipients-get', $result, [
                        'resource'    => 'recipients',
                        'method'      => 'get',
                        'environment' => $_ENV['BEEHIVE_ENVIRONMENT'] ?? 'production',
                    ]);
                    break;

                case '3':
                    $payload = OutputHelper::loadPayload('recipient-create.json');
                    echo "\n  📋 Payload carregado de payloads/recipient-create.json\n";
                    $result  = $beehive->recipients->create($payload);
                    OutputHelper::printResultWithFile('recipients-create', $result, [
                        'resource'    => 'recipients',
                        'method'      => 'create',
                        'environment' => $_ENV['BEEHIVE_ENVIRONMENT'] ?? 'production',
                    ]);
                    break;

                case '4':
                    $id      = InputHelper::int('ID do recipient');
                    $payload = OutputHelper::loadPayload('recipient-update.json');
                    echo "\n  📋 Payload carregado de payloads/recipient-update.json\n";
                    $result  = $beehive->recipients->update($id, $payload);
                    OutputHelper::printResultWithFile('recipients-update', $result, [
                        'resource'    => 'recipients',
                        'method'      => 'update',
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

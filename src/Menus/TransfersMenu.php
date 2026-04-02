<?php

declare(strict_types=1);

namespace BeehiveHub\Runner\Menus;

use BeehiveHub\Runner\InputHelper;
use BeehiveHub\Runner\OutputHelper;
use BeehiveHub\SDK\BeehiveHubClient;

class TransfersMenu
{
    public static function show(BeehiveHubClient $beehive): bool
    {
        $choice = InputHelper::select('Transfers', [
            '1' => 'Criar transferência',
            '2' => 'Buscar transferência por ID',
            '0' => 'Voltar',
        ]);

        if ($choice === '0') {
            return false;
        }

        try {
            switch ($choice) {
                case '1':
                    $payload = OutputHelper::loadPayload('transfer-create.json');
                    echo "\n  📋 Payload carregado de payloads/transfer-create.json\n";
                    $result  = $beehive->transfers->create($payload);
                    OutputHelper::printResultWithFile('transfers-create', $result, [
                        'resource'    => 'transfers',
                        'method'      => 'create',
                        'environment' => $_ENV['BEEHIVE_ENVIRONMENT'] ?? 'production',
                    ]);
                    break;

                case '2':
                    $id     = InputHelper::int('ID da transferência');
                    $result = $beehive->transfers->get($id);
                    OutputHelper::printResultWithFile('transfers-get', $result, [
                        'resource'    => 'transfers',
                        'method'      => 'get',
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

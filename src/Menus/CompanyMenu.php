<?php

declare(strict_types=1);

namespace BeehiveHub\Runner\Menus;

use BeehiveHub\Runner\InputHelper;
use BeehiveHub\Runner\OutputHelper;
use BeehiveHub\SDK\BeehiveHubClient;

class CompanyMenu
{
    public static function show(BeehiveHubClient $beehive): bool
    {
        $choice = InputHelper::select('Company', [
            '1' => 'Buscar dados da empresa',
            '2' => 'Atualizar dados da empresa',
            '0' => 'Voltar',
        ]);

        if ($choice === '0') {
            return false;
        }

        try {
            switch ($choice) {
                case '1':
                    $result = $beehive->company->get();
                    OutputHelper::printResultWithFile('company-get', $result, [
                        'resource'    => 'company',
                        'method'      => 'get',
                        'environment' => $_ENV['BEEHIVE_ENVIRONMENT'] ?? 'production',
                    ]);
                    break;

                case '2':
                    $payload = OutputHelper::loadPayload('company-update.json');
                    echo "\n  📋 Payload carregado de payloads/company-update.json\n";
                    echo "  💡 Edite o arquivo antes de continuar se necessário.\n";
                    $result  = $beehive->company->update($payload);
                    OutputHelper::printResultWithFile('company-update', $result, [
                        'resource'    => 'company',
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

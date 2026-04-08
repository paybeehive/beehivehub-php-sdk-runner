<?php

declare(strict_types=1);

namespace BeehiveHub\Runner\Menus;

use BeehiveHub\Runner\InputHelper;
use BeehiveHub\Runner\OutputHelper;
use BeehiveHub\SDK\BeehiveHubClient;

class BalanceMenu
{
    public static function show(BeehiveHubClient $beehive): bool
    {
        echo "\n  Buscando saldo disponível...\n";

        try {
            $result = $beehive->balance->get();
            OutputHelper::printResultWithFile('balance-get', $result, [
                'resource'    => 'balance',
                'method'      => 'get',
                'environment' => $_ENV['BEEHIVE_ENVIRONMENT'] ?? 'production',
            ]);
        } catch (\Throwable $e) {
            OutputHelper::printError($e->getMessage());
        }

        InputHelper::pause();

        return false;
    }
}

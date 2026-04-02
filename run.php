#!/usr/bin/env php
<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use BeehiveHub\Runner\CheckEnv;
use BeehiveHub\Runner\Cli;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

CheckEnv::validate();

$cli = new Cli();
$cli->run();

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

class MqttListen extends Command
{
    protected $signature = 'mqtt:listen';
    protected $description = 'Listen to HiveMQ topics';

    public function handle()
    {
        $server   = '28179295773a4f9badc4933f58ae515e.s1.eu.hivemq.cloud';
        $port     = 8883;
        $clientId = 'laravel-listener-' . uniqid();

        $connectionSettings = (new ConnectionSettings)
            ->setUsername('root360ej')
            ->setPassword('Root360ej')
            ->setUseTls(true);

     try {
        $client = new MqttClient($server, $port, $clientId);

        $this->info('Connecting...');
        $client->connect($connectionSettings, true);

        $this->info('Connected successfully!');

    } catch (\Throwable $e) {
        $this->error('Connection failed: ' . $e->getMessage());
        return;
    }

    $client->subscribe('#', function ($topic, $message) {
        echo "Received on {$topic}: {$message}\n";
    }, 0);

    $this->info('Subscribed. Waiting for messages...');

    $client->loop(true);
    }
}
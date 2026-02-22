<?php

namespace App\Services;

use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

class MqttService
{
    protected $client;

    public function connect()
    {
        $server   = '28179295773a4f9badc4933f58ae515e.s1.eu.hivemq.cloud'; // e.g. xxxxx.s1.eu.hivemq.cloud
        $port     = 8883;               // TLS port
        $clientId = 'laravel-client-' . uniqid();

        $connectionSettings = (new ConnectionSettings)
            ->setUsername('root360ej')
            ->setPassword('Root360ej')
            ->setUseTls(true);

        $this->client = new MqttClient($server, $port, $clientId);

        $this->client->connect($connectionSettings, true);

        return $this->client;
    }
}
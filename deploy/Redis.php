<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Predis\Client;

class Redis {

    protected $client;

    public function __construct() {
        $this->client = new Client([
            'scheme' => 'tcp',
            'host'   => '10.5.49.20',
            'port'   => 6379,
            'password' => 'kenjinagaro908', // oke mantap
        ]);
    }

    public function set($key, $value, $ttl = null) {
        if ($ttl) {
            return $this->client->setex($key, $ttl, $value);
        }
        return $this->client->set($key, $value);
    }

    public function get($key) {
        return $this->client->get($key);
    }

    public function delete($key) {
        return $this->client->del([$key]);
    }

    public function exists($key) {
        return $this->client->exists($key);
    }

    // Tambahkan method sesuai kebutuhan kamu
}

<?php
namespace LogHero\Client;


class CurlClient {
    const CONNECT_TIMEOUT_SECONDS = 3;
    const TIMEOUT_SECONDS = 10;

    private $curl;

    public function __construct($url) {
        $this->curl = curl_init($url);
        $this->setOpt(CURLOPT_RETURNTRANSFER, true);
        $this->setOpt(CURLOPT_CONNECTTIMEOUT, static::CONNECT_TIMEOUT_SECONDS);
        $this->setOpt(CURLOPT_TIMEOUT, static::TIMEOUT_SECONDS);
    }

    public function setOpt($name, $value) {
        curl_setopt($this->curl, $name, $value);
    }

    public function exec() {
        return curl_exec($this->curl);
    }

    public function getInfo($infoType) {
        return curl_getinfo($this->curl, $infoType);
    }

    public function close() {
        curl_close($this->curl);
    }

    public function error() {
        return curl_error($this->curl);
    }
}

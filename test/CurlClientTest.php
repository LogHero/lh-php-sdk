<?php
namespace LogHero\Client\Test;

use LogHero\Client\CurlClient;
use PHPUnit\Framework\TestCase;


class CurlClientTest extends TestCase {
    private $responseFile;

    public function setUp() {
        $this->responseFile = tempnam(sys_get_temp_dir(), 'loghero');
        file_put_contents($this->responseFile, '{"status":"ok"}');
    }

    public function tearDown() {
        unlink($this->responseFile);
    }

    public function testReturnResponseInsteadOfPrintingIt() {
        $this->expectOutputString('');
        $curlClient = new CurlClient('file://' . $this->responseFile);
        $response = $curlClient->exec();
        $curlClient->close();
        static::assertEquals('{"status":"ok"}', $response);
    }
}

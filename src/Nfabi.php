<?php

namespace CloudDfe\SdkPHP;

class Nfabi extends Base
{
    /**
     * @return \stdClass
     * @throws \Exception
     */
    public function status()
    {
        return $this->client->send("GET", "/nfabi/status", []);
    }

    /**
     * @param array $payload
     * @return \stdClass
     * @throws \Exception
     */
    public function cria($payload)
    {
        return $this->client->send("POST", "/nfabi", $payload);
    }

    /**
     * @param array $payload
     * @return \stdClass
     * @throws \Exception
     */
    public function consulta($payload)
    {
        $key = self::checkKey($payload);
        return $this->client->send("GET", "/nfabi/{$key}", $payload);
    }

    /**
     * @param array $payload
     * @return \stdClass
     * @throws \Exception
     */
    public function cancela($payload)
    {
        return $this->client->send("POST", "/nfabi/cancela", $payload);
    }

    /**
     * @param array $payload
     * @return \stdClass
     * @throws \Exception
     */
    public function substitui($payload)
    {
        return $this->client->send("POST", "/nfabi/substitui", $payload);
    }

    /**
     * @param array $payload
     * @return \stdClass
     * @throws \Exception
     */
    public function parcela($payload)
    {
        return $this->client->send("POST", "/nfabi/parcela", $payload);
    }

    /**
     * @param array $payload
     * @return \stdClass
     * @throws \Exception
     */
    public function desfazimento($payload)
    {
        return $this->client->send("POST", "/nfabi/desfazimento", $payload);
    }

    /**
     * @param array $payload
     * @return \stdClass
     * @throws \Exception
     */
    public function busca($payload)
    {
        return $this->client->send("POST", "/nfabi/busca", $payload);
    }

    /**
     * @param array $payload
     * @return \stdClass
     * @throws \Exception
     */
    public function pdf($payload)
    {
        $key = self::checkKey($payload);
        return $this->client->send("GET", "/nfabi/pdf/{$key}", []);
    }

    /**
     * @param array $payload
     * @return \stdClass
     * @throws \Exception
     */
    public function preview($payload)
    {
        return $this->client->send("POST", "/nfabi/preview", $payload);
    }

    /**
     * @param array $payload
     * @return \stdClass
     * @throws \Exception
     */
    public function backup($payload)
    {
        return $this->client->send("POST", "/nfabi/backup", $payload);
    }

    /**
     * @param array $payload
     * @return \stdClass
     * @throws \Exception
     */
    public function importa($payload)
    {
        return $this->client->send("POST", "/nfabi/importa", $payload);
    }
}

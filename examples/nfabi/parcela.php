<?php

require_once(__DIR__ . "/../../bootstrap.php");

use CloudDfe\SdkPHP\Nfabi;

try {

    // Variaveis para definição de configurações iniciais para o uso da SDK
    // Token: Token do emitente (distribuído pela CloudDFe se baseando no ambiente: homologação/produção)
    // Ambiente: Ambiente do qual o serviço vai ser executado (1- Produção / 2- Homologação)
    // Options: Opções para configuração da chamada da SDK
    // Debug: Habilita ou desabilita mensagens de debug (Por enquando sem efeito)
    // Timeout: Tempo de espera para a execução da chamada
    // Port: Porta de comunicação
    // Http_version: Versão do HTTP (Especifico para a comunicação utilizando PHP)

    $params = [
        "token" => "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJlbXAiOiJ0b2tlbl9leGVtcGxvIiwidXNyIjoidGsiLCJ0cCI6InRrIn0.Tva_viCMCeG3nkRYmi_RcJ6BtSzui60kdzIsuq5X-sQ",
        "ambiente" => 2, // IMPORTANTE: 1 - Produção / 2 - Homologação
        "options" => [
            "debug" => false,
            "timeout" => 60,
            "port" => 443,
            "http_version" => CURL_HTTP_VERSION_NONE
        ]
    ];

    $nfabi = new Nfabi($params);

    // Payload: Informações que serão enviadas para a API da CloudDFe

    // OBS: Não utilize o payload de exemplo abaixo, ele é apenas um exemplo. Consulte a documentação para construir o payload para sua aplicação.

    $payload = [
        "chave" => "41261210944071000104770010000001231012345679",
        "codigo" => "01",
        "valor_parcela" => "10000.00",
        "valor_total_parcela" => "10000.00",
        "data_pagamento" => "2027-01-10",
        "imposto" => [
            "situacao_tributaria" => "200",
            "classificacao_tributaria" => "200046",
            "valor_operacao_individual" => "10000.00",
            "valor_base_calculo" => "10000.00",
            "ibs_estadual" => [
                "aliquota" => "0.1000",
                "percentual_reducao" => "50.0000",
                "aliquota_reducao_base_calculo_efetiva" => "0.0500",
                "valor" => "5.00"
            ],
            "ibs_municipal" => [
                "aliquota" => "0.0000",
                "percentual_reducao" => "50.0000",
                "aliquota_reducao_base_calculo_efetiva" => "0.0000",
                "valor" => "0.00"
            ],
            "cbs" => [
                "aliquota" => "0.9000",
                "percentual_reducao" => "50.0000",
                "aliquota_reducao_base_calculo_efetiva" => "0.4500",
                "valor" => "45.00"
            ]
        ]
    ];
    $resp = $nfabi->parcela($payload);

    echo "<pre>";
    print_r($resp);
    echo "</pre>";
} catch (\Exception $e) {

    // Em caso de erros será lançado uma exceção com a mensagem de erro

    echo $e->getMessage();
}

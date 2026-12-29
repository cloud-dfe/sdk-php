<?php

require_once(__DIR__ . "/../../bootstrap.php");

use CloudDfe\SdkPHP\Nfag;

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

    $nfag = new Nfag($params);

    // Payload: Informações que serão enviadas para a API da CloudDFe

    // OBS: Não utilize o payload de exemplo abaixo, ele é apenas um exemplo. Consulte a documentação para construir o payload para sua aplicação.

    $payload = [
        "identificacao" => "teste-nfag-1",
        "numero" => "123",
        "serie" => "1",
        "data_emissao" => "2026-12-29T10:00:00-03:00",
        "finalidade_emissao" => "0",
        "tipo_faturamento" => "1",
        "destinatario" => [
            "cpf" => "98765432100",
            "nome" => "Consumidor Teste",
            "endereco" => [
                "logradouro" => "Rua A",
                "numero" => "10",
                "bairro" => "Centro",
                "codigo_municipio" => "2927408",
                "nome_municipio" => "Salvador",
                "uf" => "BA",
                "cep" => "40000000"
            ]
        ],
        "ligacao" => [
            "codigo" => "000123",
            "codigo_cliente" => "000123",
            "tipo" => "3",
            "latitude" => "-12.971111",
            "longitude" => "-38.510833"
        ],
        "medidores" => [
            [
                "numero" => "1",
                "identificacao" => "HD000123",
                "data_leitura_anterior" => "2026-11-27",
                "data_leitura_atual" => "2026-12-28"
            ]
        ],
        "itens" => [
            [
                "numero_item" => "1",
                "origem_quantidade" => "2",
                "tarifas" => [
                    [
                        "data_inicio" => "2026-01-01",
                        "numero_ato" => "0012",
                        "ano_ato" => "2025",
                        "faixa_consumo" => "2"
                    ]
                ],
                "medicao" => [
                    "numero_medidor" => "1",
                    "medida" => [
                        "tipo_grandeza" => "01",
                        "unidade_medida" => "1",
                        "valor_anterior" => "100",
                        "valor_atual" => "112",
                        "constante" => "1",
                        "valor" => "12"
                    ]
                ],
                "codigo_produto" => "AGUA",
                "descricao" => "Fornecimento de agua",
                "codigo_classificacao" => "0601001",
                "categoria" => [
                    "tipo" => "06",
                    "descricao" => "Residencial",
                    "quantidade_economias" => "1"
                ],
                "unidade_medida" => "1",
                "quantidade" => "12",
                "valor_unitario" => "5.00",
                "valor_total" => "60.00",
                "valor_unitario_liquido" => "5.00",
                "valor_total_liquido" => "60.00",
                "imposto" => [
                    "ibs_cbs" => [
                        "situacao_tributaria" => "000",
                        "classificacao_tributaria" => "000001",
                        "grupo_ibs_cbs" => [
                            "valor_base_calculo" => "60.00",
                            "ibs_estadual" => [
                                "aliquota" => "0.10",
                                "valor" => "0.06"
                            ],
                            "ibs_municipal" => [
                                "aliquota" => "0.00",
                                "valor" => "0.00"
                            ],
                            "cbs" => [
                                "aliquota" => "0.90",
                                "valor" => "0.54"
                            ]
                        ]
                    ]
                ]
            ],
            [
                "numero_item" => "2",
                "origem_quantidade" => "4",
                "codigo_produto" => "ESGOTO",
                "descricao" => "Coleta e tratamento de esgoto",
                "codigo_classificacao" => "0601002",
                "categoria" => [
                    "tipo" => "06",
                    "descricao" => "Residencial",
                    "quantidade_economias" => "1"
                ],
                "unidade_medida" => "1",
                "quantidade" => "12",
                "valor_unitario" => "3.00",
                "valor_total" => "36.00",
                "valor_unitario_liquido" => "3.00",
                "valor_total_liquido" => "36.00",
                "imposto" => [
                    "ibs_cbs" => [
                        "situacao_tributaria" => "000",
                        "classificacao_tributaria" => "000001",
                        "grupo_ibs_cbs" => [
                            "valor_base_calculo" => "36.00",
                            "ibs_estadual" => [
                                "aliquota" => "0.10",
                                "valor" => "0.04"
                            ],
                            "ibs_municipal" => [
                                "aliquota" => "0.00",
                                "valor" => "0.00"
                            ],
                            "cbs" => [
                                "aliquota" => "0.90",
                                "valor" => "0.32"
                            ]
                        ]
                    ]
                ]
            ]
        ],
        "cobranca" => [
            "data_competencia" => "2026-12-01",
            "data_vencimento" => "2027-01-15",
            "data_proxima_leitura" => "2027-01-28",
            "numero_fatura" => "41",
            "codigo_barras" => "826700000009562300481004123456789012345678901234",
            "codigo_autorizacao_debito_automatico" => "123",
            "pix" => "00020126580014br.gov.bcb.pix0136123e4567-e12b-12d1-a456-4266554400005204000053039865802BR5913EMPRESA TESTE6008SALVADOR62070503***63041D3D"
        ],
        "agencia_reguladora" => [
            "agencia_atendimento" => "08000000000",
            "endereco_atendimento" => "Rua da Agencia Reguladora, 100, Centro, Salvador - BA",
            "historicos" => [
                [
                    "descricao" => "HD000123",
                    "media_mensal" => "11.50",
                    "consumos" => [
                        [
                            "data_competencia" => "2026-12-01",
                            "unidade_medida" => "1",
                            "quantidade_dias" => "31",
                            "media_diaria" => "0.39",
                            "consumo" => "12",
                            "volume_faturado" => "12"
                        ],
                        [
                            "data_competencia" => "2026-11-01",
                            "unidade_medida" => "1",
                            "quantidade_dias" => "30",
                            "media_diaria" => "0.37",
                            "consumo" => "11",
                            "volume_faturado" => "11"
                        ]
                    ]
                ]
            ]
        ],
        "qualidade_agua" => [
            "data_competencia" => "2026-11-01",
            "analises" => [
                [
                    "descricao" => "Cloro residual",
                    "amostras_minimas" => "10",
                    "amostras_analisadas" => "12",
                    "amostras_fora_padrao" => "0",
                    "amostras_dentro_padrao" => "12",
                    "media_mensal" => "1.20 mg/L",
                    "valor_referencia" => "0.2 a 5.0 mg/L"
                ]
            ],
            "conclusao" => "Agua dentro dos padroes",
            "legislacao" => "Portaria GM/MS 888/2021"
        ],
        "aviso" => "Pague em dia e evite a suspensao do fornecimento.",
        "informacoes_adicionais_contribuinte" => "Teste local"
    ];
    $resp = $nfag->preview($payload);

    echo "<pre>";
    print_r($resp);
    echo "</pre>";
} catch (\Exception $e) {

    // Em caso de erros será lançado uma exceção com a mensagem de erro

    echo $e->getMessage();
}

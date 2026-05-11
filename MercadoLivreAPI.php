<?php
/**
 * Classe para integração com API do Mercado Livre
 * Endpoints oficiais: https://developers.mercadolivre.com.br
 */

class MercadoLivreAPI {
    private $access_token;
    private $seller_id;
    private $timeout;
    private $max_retries;
    private $base_url = 'https://api.mercadolibre.com';

    public function __construct($access_token, $seller_id, $timeout = 30, $max_retries = 3) {
        $this->access_token = $access_token;
        $this->seller_id = $seller_id;
        $this->timeout = $timeout;
        $this->max_retries = $max_retries;
    }

    /**
     * Faz requisição à API do Mercado Livre
     */
    private function fazer_requisicao($metodo, $endpoint, $dados = null, $retry = 0) {
        $url = $this->base_url . $endpoint;

        $headers = [
            'Authorization: Bearer ' . $this->access_token,
            'Content-Type: application/json',
            'Accept: application/json'
        ];

        $options = [
            'http' => [
                'method' => $metodo,
                'header' => implode("\r\n", $headers),
                'timeout' => $this->timeout,
                'ignore_errors' => true
            ]
        ];

        if ($dados) {
            $options['http']['content'] = json_encode($dados);
        }

        try {
            $context = stream_context_create($options);
            $response = @file_get_contents($url, false, $context);

            if ($response === false) {
                if ($retry < $this->max_retries) {
                    sleep(2 * ($retry + 1)); // Backoff exponencial
                    return $this->fazer_requisicao($metodo, $endpoint, $dados, $retry + 1);
                }
                log_message("Erro na requisição: $url", 'ERROR');
                return null;
            }

            return json_decode($response, true);
        } catch (Exception $e) {
            log_message("Erro na requisição: " . $e->getMessage(), 'ERROR');
            return null;
        }
    }

    /**
     * Obtém anúncios do vendedor
     * Endpoint oficial: /marketplace/users/{USER_ID}/items/search
     */
    public function obter_anuncios_do_vendedor($status = 'active', $offset = 0, $limit = 50) {
        $endpoint = "/marketplace/users/{$this->seller_id}/items/search";
        $params = http_build_query([
            'status' => $status,
            'offset' => $offset,
            'limit' => $limit
        ]);

        $resultado = $this->fazer_requisicao('GET', $endpoint . '?' . $params);

        if ($resultado && isset($resultado['results'])) {
            return $resultado['results'];
        }
        return [];
    }

    /**
     * Obtém detalhes completos de um anúncio
     * Endpoint oficial: /items/{ITEM_ID}
     */
    public function obter_detalhes_anuncio($item_id) {
        $endpoint = "/items/{$item_id}";
        return $this->fazer_requisicao('GET', $endpoint);
    }

    /**
     * Obtém estoque de um anúncio
     * Endpoint oficial: /items/{ITEM_ID}
     */
    public function obter_estoque_anuncio($item_id) {
        $detalhes = $this->obter_detalhes_anuncio($item_id);

        if ($detalhes && isset($detalhes['available_quantity'])) {
            return $detalhes['available_quantity'];
        }
        return null;
    }

    /**
     * Obtém promoções ativas do vendedor
     * Endpoint oficial: /seller-promotions/users/{USER_ID}
     */
    public function obter_promocoes_ativas() {
        $endpoint = "/seller-promotions/users/{$this->seller_id}";
        $params = http_build_query(['channel' => 'marketplace']);

        $resultado = $this->fazer_requisicao('GET', $endpoint . '?' . $params);

        if ($resultado) {
            // A resposta pode ser diretamente um array de promoções
            if (is_array($resultado) && !empty($resultado)) {
                return $resultado;
            }
            // Ou pode estar dentro de um campo 'results'
            if (isset($resultado['results'])) {
                return $resultado['results'];
            }
        }

        return [];
    }

    /**
     * Obtém detalhes de uma promoção
     * Endpoint oficial: /promotions/{PROMOTION_ID}
     */
    public function obter_detalhe_promocao($promotion_id) {
        $endpoint = "/promotions/{$promotion_id}";
        return $this->fazer_requisicao('GET', $endpoint);
    }

    /**
     * Obtém informações de preço e promoção de um item
     * Endpoint oficial: /items/{ITEM_ID}/prices
     */
    public function obter_preco_promocional($item_id) {
        $endpoint = "/items/{$item_id}/prices";
        return $this->fazer_requisicao('GET', $endpoint);
    }

    /**
     * Obtém anúncios FULL (tipo de listing completo) com estoque baixo
     * Usa os endpoints: /marketplace/users/{USER_ID}/items/search e /items/{ITEM_ID}
     */
    public function obter_anuncios_full_estoque_baixo($estoque_minimo = 10) {
        $resultado = [];
        $offset = 0;
        $limit = 50;
        $total_processado = 0;

        while ($total_processado < 500) { // Limitar a 500 itens
            $anuncios = $this->obter_anuncios_do_vendedor('active', $offset, $limit);

            if (empty($anuncios)) {
                break;
            }

            foreach ($anuncios as $item_id) {
                try {
                    $detalhes = $this->obter_detalhes_anuncio($item_id);

                    if (!$detalhes) {
                        continue;
                    }

                    $estoque = $detalhes['available_quantity'] ?? 0;
                    $tipo_anuncio = $detalhes['listing_type_id'] ?? '';

                    // Verificar se é anúncio FULL (gold_premium, gold_special, gold_pro)
                    $eh_full = in_array($tipo_anuncio, ['gold_premium', 'gold_special', 'gold_pro', 'gold']);

                    if ($eh_full && $estoque > 0 && $estoque <= $estoque_minimo) {
                        $preco_info = $this->obter_preco_promocional($item_id);

                        $resultado[] = [
                            'item_id' => $item_id,
                            'titulo' => $detalhes['title'] ?? 'Sem título',
                            'estoque' => $estoque,
                            'tipo_anuncio' => $tipo_anuncio,
                            'preco' => $detalhes['price'] ?? 0,
                            'preco_promocional' => $preco_info['promotional_price']['price'] ?? null,
                            'condicao' => $detalhes['condition'] ?? 'novo',
                            'url' => $detalhes['permalink'] ?? '',
                            'status' => $detalhes['status'] ?? 'active',
                            'categoria' => $detalhes['category_id'] ?? '',
                            'atualizado_em' => date('Y-m-d H:i:s')
                        ];
                    }
                } catch (Exception $e) {
                    log_message("Erro ao processar item {$item_id}: " . $e->getMessage(), 'WARNING');
                    continue;
                }

                $total_processado++;
            }

            $offset += $limit;
        }

        return $resultado;
    }

    /**
     * Busca anúncios com filtros específicos
     * Endpoint oficial: /sites/{SITE_ID}/search
     */
    public function buscar_anuncios($filtros = []) {
        $site_id = 'MLA'; // Mercado Livre Argentina (ajuste conforme necessário)
        $endpoint = "/sites/{$site_id}/search";

        $parametros = array_merge([
            'seller_id' => $this->seller_id,
            'status' => 'active'
        ], $filtros);

        $params = http_build_query($parametros);
        return $this->fazer_requisicao('GET', $endpoint . '?' . $params);
    }

    /**
     * Atualiza preço de um anúncio
     * Endpoint oficial: /items/{ITEM_ID}
     * NOTA: A partir de 18/03/2026, não é possível atualizar apenas o price
     */
    public function atualizar_anuncio($item_id, $dados) {
        $endpoint = "/items/{$item_id}";

        // Validar que não está atualizando apenas price
        if (count($dados) === 1 && isset($dados['price'])) {
            log_message("Erro: Não é possível atualizar apenas o preço a partir de 18/03/2026", 'WARNING');
            return null;
        }

        return $this->fazer_requisicao('PUT', $endpoint, $dados);
    }

    /**
     * Obtém informações do vendedor
     * Endpoint oficial: /users/{USER_ID}
     */
    public function obter_informacoes_vendedor() {
        $endpoint = "/users/{$this->seller_id}";
        return $this->fazer_requisicao('GET', $endpoint);
    }
}
?>

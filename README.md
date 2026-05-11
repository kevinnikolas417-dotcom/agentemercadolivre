# 📊 Monitor Mercado Livre (PHP + HTML)

Sistema completo em **PHP + HTML + JavaScript** para monitorar promoções ativas e anúncios FULL com estoque baixo no Mercado Livre.

Utiliza **endpoints oficiais da API do Mercado Livre** atualizados em 2026.

## ✨ Características

- ✅ **Integração com API Oficial do Mercado Livre**
- ✅ **Endpoints Corretos**: `/marketplace/users/{id}/items/search`, `/seller-promotions/users/{id}`
- ✅ **Dashboard Interativo** - Interface web moderna e responsiva
- ✅ **Monitoramento em Tempo Real** - Atualiza dados a cada 5-15 minutos
- ✅ **Suporte a Múltiplos Vendedores** - Gerencie várias lojas simultaneamente
- ✅ **Exportação CSV/Excel** - Relatórios automáticos
- ✅ **Sistema de Alertas** - Notificações de itens com estoque baixo
- ✅ **API REST** - Endpoints para integração com outros sistemas
- ✅ **Persistência de Dados** - Armazenamento em JSON
- ✅ **Zero Dependências** - Usa apenas PHP puro

## 🚀 Requisitos

- PHP 7.4+
- Apache/Nginx com suporte a `.htaccess` ou rewrite rules
- Acesso à API do Mercado Livre

## 📦 Instalação

### 1. Download/Clone dos Arquivos

```bash
# Clonar ou baixar os arquivos do projeto
cd /caminho/seu/servidor
```

### 2. Estrutura de Diretórios

```
monitor-ml/
├── index.html                 # Dashboard principal
├── api.php                     # API REST
├── config.php                  # Configuração geral
├── config.local.php           # Configuração local (criar)
├── MercadoLivreAPI.php       # Classe da API
├── Database.php               # Gerenciamento de dados
├── .htaccess                  # Rewrite rules
├── config.local.example.php   # Exemplo de config
├── README.md                  # Este arquivo
├── data/                      # Dados persistentes (criar)
├── logs/                      # Logs da aplicação (criar)
└── relatorios/               # Relatórios exportados (criar)
```

### 3. Obter Credenciais do Mercado Livre

#### Obter Access Token:
1. Acesse: https://auth.mercadolibre.com.ar
2. Faça login com sua conta de vendedor
3. Autorize o acesso
4. Copie seu `access_token`

#### Obter Seller ID:
1. Acesse: https://www.mercadolivre.com.br/configuracoes
2. Vá para "Informações da conta"
3. Seu ID está em "Meus dados"

### 4. Configurar Credenciais

Copie o arquivo de exemplo:
```bash
cp config.local.example.php config.local.php
```

Edite `config.local.php` com suas credenciais:

```php
$config = [
    'sellers' => [
        [
            'name' => 'Minha Loja',
            'seller_id' => '123456789',
            'access_token' => 'SEU_TOKEN_AQUI',
            'estoque_minimo' => 10,
            'alertar_email' => 'seu_email@example.com'
        ]
    ]
];
```

### 5. Permissões de Pasta

```bash
# Dar permissão para escrever nos diretórios
chmod 755 data logs relatorios
chmod 644 data/*.json
```

### 6. Iniciar o Servidor

**Opção A: Servidor Built-in PHP (Desenvolvimento)**
```bash
php -S localhost:8000
```

Acesse: http://localhost:8000

**Opção B: Apache/Nginx (Produção)**

Configure o virtual host apontando para o diretório do projeto.

## 📖 Como Usar

### Interface do Dashboard

1. **Abra http://localhost:8000** (ou seu domínio)
2. **Cards de Resumo**:
   - Total de vendedores monitorados
   - Número de promoções ativas
   - Quantidade de itens com estoque baixo
   - Alertas não lidos

3. **Tabelas Principais**:
   - **Estoque Baixo** - Anúncios FULL com pouco estoque
   - **Promoções** - Todas as promoções ativas

4. **Ações**:
   - 🔄 **Coletar Dados** - Força a coleta imediata
   - 📥 **Exportar** - Baixa relatório em CSV
   - ⏰ **Auto-atualização** - A cada 5 minutos

### Endpoints da API

```bash
# Obter todos os dados
GET /api.php/dados

# Apenas estoque baixo
GET /api.php/estoque-baixo

# Apenas promoções
GET /api.php/promocoes

# Resumo geral
GET /api.php/resumo

# Alertas não lidos
GET /api.php/alertas

# Histórico de coletas
GET /api.php/historico

# Forçar coleta de dados
POST /api.php/coletar

# Marcar alerta como lido
POST /api.php/alertas/lido
{ "alerta_id": "id_do_alerta" }

# Exportar relatório
POST /api.php/exportar
```

### Exemplo JavaScript

```javascript
// Buscar dados
fetch('/api.php/dados')
    .then(r => r.json())
    .then(dados => {
        console.log('Promoções:', dados.promocoes.length);
        console.log('Estoque baixo:', dados.estoque_baixo.length);
    });

// Coletar dados
fetch('/api.php/coletar', { method: 'POST' })
    .then(r => r.json())
    .then(resultado => console.log(resultado));
```

## 🔧 Configurações Avançadas

### Intervalo de Atualização

Edite `config.local.php`:

```php
'monitor' => [
    'intervalo_minutos' => 5,  // Coleta a cada 5 minutos
    'timeout_api' => 30,        // Timeout de 30 segundos
    'max_retries' => 3          // Máximo de 3 tentativas
]
```

### Email de Alertas

```php
'alertas' => [
    'enviar_email' => true,
    'smtp_server' => 'smtp.gmail.com',
    'smtp_port' => 587,
    'email_usuario' => 'seu_email@gmail.com',
    'email_senha' => 'sua_senha_app'
]
```

**Para Gmail:**
1. Ative "Acesso a apps menos seguros"
2. Ou crie "Senha de app": https://myaccount.google.com/apppasswords

### Múltiplos Vendedores

```php
'sellers' => [
    [
        'name' => 'Loja A',
        'seller_id' => '123456789',
        'access_token' => 'TOKEN_A'
    ],
    [
        'name' => 'Loja B',
        'seller_id' => '987654321',
        'access_token' => 'TOKEN_B'
    ]
]
```

## 📊 Dados Coletados

### Estoque Baixo

```json
{
    "item_id": "ID_DO_ITEM",
    "titulo": "Nome do Produto",
    "estoque": 5,
    "tipo_anuncio": "gold_premium",
    "preco": 199.99,
    "preco_promocional": 179.99,
    "condicao": "novo",
    "url": "https://...",
    "vendedor": "Minha Loja",
    "atualizado_em": "2026-05-11 14:30:00"
}
```

### Promoções

```json
{
    "id": "ID_PROMOCAO",
    "nome": "Nome da Promoção",
    "descricao": "Descrição",
    "status": "started",
    "vendedor": "Minha Loja",
    "coleta_em": "2026-05-11 14:30:00"
}
```

## 🐛 Troubleshooting

### Erro: "403 Forbidden"

Verifique as permissões:
```bash
chmod 755 data logs relatorios
chmod 644 data/*.json
```

### Erro: "Access token inválido"

1. Verifique se o token está correto em `config.local.php`
2. Regenere o token em https://auth.mercadolibre.com.ar
3. Verifique se o token não expirou

### Nenhum dado é coletado

1. Verifique `logs/monitor_*.log` para erros
2. Teste manualmente acessando a API:
   ```bash
   curl -H "Authorization: Bearer SEU_TOKEN" \
        https://api.mercadolibre.com/marketplace/users/SEU_SELLER_ID/items/search
   ```

### Dashboard em branco

1. Verifique o console do navegador (F12)
2. Verifique se `api.php` está acessível
3. Verifique logs da aplicação

## 📝 Estrutura de Arquivos

### config.php
- Configurações globais
- Paths e constantes
- Handlers de erro

### MercadoLivreAPI.php
- Classe para integração com API
- Endpoints oficiais do ML
- Tratamento de requisições

### Database.php
- Gerenciamento de dados persistentes
- Métodos para ler/escrever JSON
- Gerenciamento de alertas

### api.php
- REST API da aplicação
- Rotas e endpoints
- Lógica de coleta de dados

### index.html
- Dashboard interativo
- JavaScript vanilla (zero dependências)
- Design responsivo

## 🔐 Segurança

- ✅ Arquivo `config.local.php` protegido via `.htaccess`
- ✅ CORS configurado
- ✅ Validação de entrada
- ✅ Error handling robusto
- ✅ Logs detalhados

## 🚀 Produção

### Checklist antes de deployed

- [ ] Copiar arquivo de configuração
- [ ] Configurar credenciais
- [ ] Testar coleta de dados
- [ ] Verificar permissões de pasta
- [ ] Configurar SSL/HTTPS
- [ ] Configurar backup de dados
- [ ] Monitorar logs
- [ ] Configurar alertas por email

### Deploy em Hosting Compartilhado

1. Upload de arquivos via FTP
2. Criar diretórios necessários
3. Ajustar permissões
4. Testar acesso à API do ML
5. Monitorar logs

## 📧 Suporte

Para problemas:

1. **Verifique os logs**: `logs/monitor_*.log`
2. **Teste a API**: Use ferramentas como Postman
3. **Consulte documentação oficial**: https://developers.mercadolivre.com.br
4. **Verifique credenciais**: `config.local.php`

## 📄 Licença

Código aberto - Use livremente!

## 🤝 Contribuições

Sugestões e melhorias são bem-vindas!

---

**Desenvolvido para monitorar e otimizar suas vendas no Mercado Livre** 🚀

**Versão**: 1.0.0  
**Última atualização**: Maio 2026  
**API**: Endpoints oficiais 2026

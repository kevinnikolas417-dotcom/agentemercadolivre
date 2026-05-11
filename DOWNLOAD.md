# 📦 Monitor Mercado Livre - Download dos Arquivos

## Opção 1: Download Completo (Recomendado)
Baixe o arquivo compactado com todos os arquivos da solução:

```
monitor-mercado-livre.tar.gz (15 KB)
```

**Como descompactar:**
- **Linux/Mac**: `tar -xzf monitor-mercado-livre.tar.gz`
- **Windows**: Use 7-Zip, WinRAR ou Windows 11+ (clique direito > Extrair)

---

## Opção 2: Download Individual
Se preferir, baixe os arquivos individualmente:

### Arquivos Principais (PHP)
- `config.php` - Configuração central
- `MercadoLivreAPI.php` - Integração com API do Mercado Livre
- `Database.php` - Gerenciamento de dados persistentes
- `api.php` - REST API endpoints

### Arquivos Web (HTML/CSS/JS)
- `index.html` - Dashboard interativo completo
- `.htaccess` - Rewrite rules e segurança Apache

### Arquivos de Configuração
- `config.local.example.php` - Template para suas credenciais
- `README.md` - Documentação completa

---

## 🚀 Próximos Passos

1. **Clone ou crie o repositório GitHub**
   ```bash
   git init monitor-mercado-livre
   cd monitor-mercado-livre
   ```

2. **Descompacte ou copie os arquivos**
   ```bash
   # Se usou o tar.gz
   tar -xzf monitor-mercado-livre.tar.gz
   
   # Ou copie os arquivos individualmente
   ```

3. **Configure suas credenciais**
   ```bash
   cp config.local.example.php config.local.php
   # Edite com seus dados do Mercado Livre
   ```

4. **Crie o diretório .gitignore** (importante!)
   ```bash
   echo "config.local.php" >> .gitignore
   echo "data/" >> .gitignore
   echo "logs/" >> .gitignore
   echo "relatorios/" >> .gitignore
   ```

5. **Faça o commit inicial**
   ```bash
   git add .
   git commit -m "Initial commit: Monitor Mercado Livre system"
   git branch -M main
   git remote add origin https://github.com/seu-usuario/monitor-mercado-livre.git
   git push -u origin main
   ```

---

## 📋 Estrutura dos Arquivos

```
monitor-mercado-livre/
├── README.md                    # Documentação
├── config.php                   # Config central
├── config.local.example.php     # Template (renomear para config.local.php)
├── MercadoLivreAPI.php         # API integration
├── Database.php                 # Data management
├── api.php                      # REST API
├── index.html                   # Dashboard
├── .htaccess                    # Apache rules
├── .gitignore                   # Git ignore (criar)
├── data/                        # Dados persistentes (criar)
├── logs/                        # Logs (criar)
└── relatorios/                  # Relatórios (criar)
```

---

## ✅ Verificação

Depois de fazer upload para GitHub, verifique:
- [ ] README.md aparece na página do repositório
- [ ] config.local.php **NÃO** está no repositório (proteção!)
- [ ] data/, logs/, relatorios/ pastas estão no .gitignore
- [ ] Todos os 8 arquivos principais estão lá

---

**Versão**: 1.0.0  
**Atualizado**: Maio 2026  
**Pronto para produção!** 🚀

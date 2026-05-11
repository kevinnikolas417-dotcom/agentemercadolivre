# 🚀 Guia: Upload para GitHub

Seu repositório está pronto em:
```
https://github.com/kevinnikolas417-dotcom/agentemercadolivre.git
```

---

## Opção 1: Usando o Script (Linux/Mac/Git Bash)

```bash
# Vá até a pasta onde estão os arquivos
cd caminho/dos/arquivos

# Execute o script
bash GITHUB-SETUP.sh

# Depois faça o push
cd monitor-mercado-livre
git push -u origin main
```

---

## Opção 2: Manual (Passo a Passo)

### 1️⃣ Crie uma pasta para o projeto
```bash
mkdir monitor-mercado-livre
cd monitor-mercado-livre
```

### 2️⃣ Descompacte os arquivos (ou copie-os)
```bash
# Se tiver o tar.gz:
tar -xzf ../monitor-mercado-livre.tar.gz

# Ou copie manualmente os 8 arquivos principais para esta pasta
```

### 3️⃣ Inicialize o repositório Git
```bash
git init
```

### 4️⃣ Configure seu Git (se não tiver feito)
```bash
git config --global user.name "Seu Nome"
git config --global user.email "seu_email@example.com"
```

### 5️⃣ Adicione todos os arquivos
```bash
git add .
```

### 6️⃣ Faça o primeiro commit
```bash
git commit -m "Initial commit: Monitor Mercado Livre system - PHP + HTML"
```

### 7️⃣ Renomeie a branch para 'main'
```bash
git branch -M main
```

### 8️⃣ Adicione o repositório remoto
```bash
git remote add origin https://github.com/kevinnikolas417-dotcom/agentemercadolivre.git
```

### 9️⃣ Faça o push para GitHub
```bash
git push -u origin main
```

---

## 🔑 Autenticação no GitHub

Se o GitHub pedir autenticação:

### ✅ Método Correto (Personal Access Token)

1. Vá para: https://github.com/settings/tokens
2. Clique em "Generate new token"
3. Selecione escopo: `repo` (acesso completo aos repositórios)
4. Copie o token gerado
5. Quando o git pedir senha, cole o token

### ❌ Método Antigo (Não funciona mais)
- GitHub descontinuou autenticação por senha
- Use sempre um Personal Access Token

---

## ✅ Verificação Final

Depois de fazer o push, verifique no GitHub:

- [ ] Todos os 8 arquivos aparecem no repositório
- [ ] README.md aparece como descrição do projeto
- [ ] `config.local.php` **NÃO** aparece (proteção!)
- [ ] `.gitignore` protege seus dados sensíveis

---

## 📝 Estrutura do Repositório

```
agentemercadolivre/
├── README.md
├── .gitignore
├── config.php
├── config.local.example.php
├── MercadoLivreAPI.php
├── Database.php
├── api.php
├── index.html
└── .htaccess
```

---

## 🆘 Erros Comuns

### "fatal: repository not found"
- Verifique a URL do repositório
- Confirme que tem permissão de escrita
- Teste: `git remote -v`

### "error: src refspec main does not match any"
- Você não fez commit. Execute: `git commit -m "..."`

### "Permission denied (publickey)"
- Configure SSH ou use HTTPS com token
- Veja seção "Autenticação no GitHub"

---

**Pronto! Seu projeto está no GitHub! 🎉**

Próximas atualizações:
```bash
git add .
git commit -m "Descrição das mudanças"
git push
```


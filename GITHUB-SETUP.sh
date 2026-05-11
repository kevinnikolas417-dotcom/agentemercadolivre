#!/bin/bash

echo "🚀 Configurando repositório GitHub..."
echo ""

# Configuração do repositório
GITHUB_REPO="https://github.com/kevinnikolas417-dotcom/agentemercadolivre.git"
PROJECT_DIR="monitor-mercado-livre"

echo "📦 Criando diretório do projeto..."
mkdir -p $PROJECT_DIR
cd $PROJECT_DIR

echo "📋 Descompactando arquivos..."
# Descompacte o arquivo tar.gz se existir
# tar -xzf ../monitor-mercado-livre.tar.gz

# Ou copie os arquivos individualmente:
cp ../config.php .
cp ../MercadoLivreAPI.php .
cp ../Database.php .
cp ../api.php .
cp ../index.html .
cp ../.htaccess .
cp ../config.local.example.php .
cp ../README.md .
cp ../.gitignore .

echo "🔧 Inicializando git..."
git init
git add .

echo "📝 Criando commit inicial..."
git commit -m "Initial commit: Monitor Mercado Livre system - PHP + HTML"

echo "🌳 Renomeando branch para main..."
git branch -M main

echo "🔗 Adicionando repositório remoto..."
git remote add origin $GITHUB_REPO

echo ""
echo "✅ Tudo configurado! Agora execute:"
echo ""
echo "  cd $PROJECT_DIR"
echo "  git push -u origin main"
echo ""
echo "⚠️  Se pedir autenticação, use:"
echo "   - Username: seu usuário do GitHub"
echo "   - Password: seu Personal Access Token (não sua senha)"
echo ""
echo "   Gere um token em: https://github.com/settings/tokens"

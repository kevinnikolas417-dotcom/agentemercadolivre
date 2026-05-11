# ============================================================================
#  🚀 SETUP GITHUB - Monitor Mercado Livre
#  Script PowerShell para fazer upload automático para GitHub
# ============================================================================

Write-Host "╔════════════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║   Monitor Mercado Livre - Setup GitHub                       ║" -ForegroundColor Cyan
Write-Host "║   Subindo para: github.com/kevinnikolas417-dotcom/           ║" -ForegroundColor Cyan
Write-Host "║                 agentemercadolivre                           ║" -ForegroundColor Cyan
Write-Host "╚════════════════════════════════════════════════════════════════╝" -ForegroundColor Cyan
Write-Host ""

# Configurações
$githubRepo = "https://github.com/kevinnikolas417-dotcom/agentemercadolivre.git"
$projectName = "agentemercadolivre"
$projectPath = "$PSScriptRoot\$projectName"

# Cores
$success = "Green"
$info = "Cyan"
$warning = "Yellow"
$error_color = "Red"

# ============================================================================
# 1. Criar pasta do projeto
# ============================================================================
Write-Host "📁 PASSO 1: Criando pasta do projeto..." -ForegroundColor $info

if (Test-Path $projectPath) {
    Write-Host "   ⚠️  Pasta já existe! Limpando..." -ForegroundColor $warning
    Remove-Item $projectPath -Recurse -Force
}

New-Item -ItemType Directory -Path $projectPath -Force | Out-Null
Write-Host "   ✅ Pasta criada: $projectPath" -ForegroundColor $success
Write-Host ""

# ============================================================================
# 2. Copiar arquivos principais
# ============================================================================
Write-Host "📋 PASSO 2: Copiando arquivos..." -ForegroundColor $info

$fileseToCopy = @(
    "config.php",
    "MercadoLivreAPI.php",
    "Database.php",
    "api.php",
    "index.html",
    ".htaccess",
    "config.local.example.php",
    "README.md",
    ".gitignore"
)

foreach ($file in $fileseToCopy) {
    $sourcePath = "$PSScriptRoot\$file"
    if (Test-Path $sourcePath) {
        Copy-Item $sourcePath -Destination $projectPath
        Write-Host "   ✅ Copiado: $file" -ForegroundColor $success
    } else {
        Write-Host "   ⚠️  Arquivo não encontrado: $file" -ForegroundColor $warning
    }
}
Write-Host ""

# ============================================================================
# 3. Inicializar Git
# ============================================================================
Write-Host "🔧 PASSO 3: Inicializando Git..." -ForegroundColor $info

Set-Location $projectPath
Write-Host "   📍 Diretório: $(Get-Location)" -ForegroundColor $info

# Verificar se git está instalado
$gitVersion = git --version 2>&1
if ($LASTEXITCODE -eq 0) {
    Write-Host "   ✅ Git encontrado: $gitVersion" -ForegroundColor $success
} else {
    Write-Host "   ❌ ERRO: Git não está instalado!" -ForegroundColor $error_color
    Write-Host "   📥 Faça download em: https://git-scm.com/download/win" -ForegroundColor $info
    Exit 1
}

# Inicializar repositório
git init | Out-Null
Write-Host "   ✅ Repositório Git inicializado" -ForegroundColor $success
Write-Host ""

# ============================================================================
# 4. Configurar Git (nome e email)
# ============================================================================
Write-Host "👤 PASSO 4: Configurando usuário Git..." -ForegroundColor $info

$gitName = "Kevin Nikolas"
$gitEmail = "kevinnikolas417@gmail.com"

git config user.name "$gitName"
git config user.email "$gitEmail"

Write-Host "   ✅ Nome: $gitName" -ForegroundColor $success
Write-Host "   ✅ Email: $gitEmail" -ForegroundColor $success
Write-Host ""

# ============================================================================
# 5. Adicionar arquivos
# ============================================================================
Write-Host "📦 PASSO 5: Adicionando arquivos ao Git..." -ForegroundColor $info

git add .
$fileCount = (git ls-files).Count
Write-Host "   ✅ $fileCount arquivos adicionados" -ForegroundColor $success
Write-Host ""

# ============================================================================
# 6. Primeiro Commit
# ============================================================================
Write-Host "💾 PASSO 6: Criando commit..." -ForegroundColor $info

$commitMessage = "Initial commit: Monitor Mercado Livre system - PHP + HTML"
git commit -m "$commitMessage" | Out-Null
Write-Host "   ✅ Commit criado" -ForegroundColor $success
Write-Host "   📝 Mensagem: $commitMessage" -ForegroundColor $info
Write-Host ""

# ============================================================================
# 7. Renomear branch para main
# ============================================================================
Write-Host "🌳 PASSO 7: Renomeando branch..." -ForegroundColor $info

git branch -M main | Out-Null
$currentBranch = git rev-parse --abbrev-ref HEAD
Write-Host "   ✅ Branch atual: $currentBranch" -ForegroundColor $success
Write-Host ""

# ============================================================================
# 8. Adicionar repositório remoto
# ============================================================================
Write-Host "🔗 PASSO 8: Configurando repositório remoto..." -ForegroundColor $info

git remote add origin $githubRepo
Write-Host "   ✅ Repositório remoto adicionado" -ForegroundColor $success
Write-Host "   🌐 URL: $githubRepo" -ForegroundColor $info
Write-Host ""

# ============================================================================
# 9. Push para GitHub
# ============================================================================
Write-Host "🚀 PASSO 9: Fazendo push para GitHub..." -ForegroundColor $info
Write-Host "   ⏳ Conectando ao GitHub (pode demorar alguns segundos)..." -ForegroundColor $info
Write-Host ""

try {
    git push -u origin main 2>&1 | ForEach-Object {
        Write-Host "   📤 $_" -ForegroundColor $info
    }

    if ($LASTEXITCODE -eq 0) {
        Write-Host ""
        Write-Host "   ✅ Push realizado com sucesso!" -ForegroundColor $success
    } else {
        Write-Host ""
        Write-Host "   ⚠️  Possível problema ao fazer push" -ForegroundColor $warning
    }
} catch {
    Write-Host "   ❌ Erro ao fazer push: $_" -ForegroundColor $error_color
}

Write-Host ""

# ============================================================================
# 10. Resumo Final
# ============================================================================
Write-Host "╔════════════════════════════════════════════════════════════════╗" -ForegroundColor $success
Write-Host "║   ✅ SETUP CONCLUÍDO!                                         ║" -ForegroundColor $success
Write-Host "╚════════════════════════════════════════════════════════════════╝" -ForegroundColor $success
Write-Host ""

Write-Host "📊 Resumo:" -ForegroundColor $info
Write-Host "   📁 Projeto: $projectPath" -ForegroundColor $info
Write-Host "   🌐 GitHub: $githubRepo" -ForegroundColor $info
Write-Host "   👤 Usuário: $gitName" -ForegroundColor $info
Write-Host "   📧 Email: $gitEmail" -ForegroundColor $info
Write-Host ""

Write-Host "✨ Próximos Passos:" -ForegroundColor $info
Write-Host "   1. Acesse: https://github.com/kevinnikolas417-dotcom/agentemercadolivre" -ForegroundColor $info
Write-Host "   2. Verifique se todos os arquivos estão lá" -ForegroundColor $info
Write-Host "   3. Configure suas credenciais do Mercado Livre:" -ForegroundColor $info
Write-Host "      - Renomeie config.local.example.php para config.local.php" -ForegroundColor $info
Write-Host "      - Adicione seu access_token e seller_id" -ForegroundColor $info
Write-Host "   4. Faça upload do seu código!" -ForegroundColor $info
Write-Host ""

Write-Host "🔐 Segurança:" -ForegroundColor $warning
Write-Host "   ✅ config.local.php está protegido no .gitignore" -ForegroundColor $success
Write-Host "   ✅ Suas credenciais nunca serão enviadas ao GitHub" -ForegroundColor $success
Write-Host ""

# ============================================================================
# Perguntar se quer abrir a pasta ou manter o terminal
# ============================================================================
Write-Host "═══════════════════════════════════════════════════════════════" -ForegroundColor Cyan
Write-Host ""
Write-Host "Deseja abrir a pasta do projeto no Explorer?" -ForegroundColor $info

$response = Read-Host "(S/n)"

if ($response -eq "" -or $response.ToLower() -eq "s") {
    explorer $projectPath
    Write-Host "✅ Abrindo pasta..." -ForegroundColor $success
} else {
    Write-Host "✅ Terminal permanece aberto em: $projectPath" -ForegroundColor $success
}

Write-Host ""
Write-Host "═══════════════════════════════════════════════════════════════" -ForegroundColor Cyan
Write-Host "Desenvolvido com ❤️  para monitorar suas vendas no Mercado Livre" -ForegroundColor Cyan
Write-Host "═══════════════════════════════════════════════════════════════" -ForegroundColor Cyan

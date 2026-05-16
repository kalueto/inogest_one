#!/bin/bash

# =============================================================================
# Script de Inicialização do Inogest-One
# =============================================================================
# Este script automatiza a configuração inicial do ambiente de desenvolvimento
# =============================================================================

set -e

# Cores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Função para imprimir mensagens coloridas
print_header() {
    echo -e "\n${BLUE}========================================${NC}"
    echo -e "${BLUE}$1${NC}"
    echo -e "${BLUE}========================================${NC}\n"
}

print_success() {
    echo -e "${GREEN}✓ $1${NC}"
}

print_warning() {
    echo -e "${YELLOW}⚠ $1${NC}"
}

print_error() {
    echo -e "${RED}✗ $1${NC}"
}

# Verificar se Docker está instalado
check_docker() {
    if ! command -v docker &> /dev/null; then
        print_error "Docker não está instalado. Por favor instale o Docker primeiro."
        exit 1
    fi
    print_success "Docker encontrado: $(docker --version)"
}

# Verificar se Docker Compose está instalado
check_docker_compose() {
    if ! command -v docker compose &> /dev/null; then
        print_error "Docker Compose não está instalado."
        exit 1
    fi
    print_success "Docker Compose encontrado: $(docker compose version)"
}

# Copiar .env se não existir
copy_env() {
    if [ ! -f .env ]; then
        print_warning "Copiando .env.example para .env..."
        cp .env.example .env
        print_success ".env criado com sucesso"
    else
        print_success ".env já existe"
    fi
}

# Gerar APP_KEY se não existir
generate_app_key() {
    if [ -z "$(grep -m1 '^APP_KEY=' .env | cut -d '=' -f2)" ]; then
        print_warning "Gerando APP_KEY..."
        docker compose exec -T laravel.test php artisan key:generate --ansi
        print_success "APP_KEY gerado com sucesso"
    else
        print_success "APP_KEY já está configurado"
    fi
}

# Iniciar containers Docker
start_containers() {
    print_header "Iniciando containers Docker..."
    docker compose up -d
    
    # Aguardar containers estarem prontos
    print_warning "Aguardando containers inicializarem (30 segundos)..."
    sleep 30
    print_success "Containers iniciados"
}

# Instalar dependências PHP
install_php_deps() {
    print_header "Instalando dependências PHP..."
    docker compose exec -T laravel.test composer install --no-interaction --prefer-dist --optimize-autoloader
    print_success "Dependências PHP instaladas"
}

# Instalar dependências JavaScript
install_js_deps() {
    print_header "Instalando dependências JavaScript..."
    docker compose exec -T laravel.test npm install
    print_success "Dependências JavaScript instaladas"
}

# Rodar migrations
run_migrations() {
    print_header "Rodando migrations..."
    docker compose exec -T laravel.test php artisan migrate --force
    print_success "Migrations executadas com sucesso"
}

# Rodar seeders opcionais
run_seeders() {
    print_header "Executando seeders..."
    docker compose exec -T laravel.test php artisan db:seed --class=FinancialInitialBalancesSeeder --force
    print_success "Seeders executados com sucesso"
}

# Compilar frontend
build_frontend() {
    print_header "Compilando frontend..."
    docker compose exec -T laravel.test npm run build
    print_success "Frontend compilado"
}

# Mostrar status final
show_status() {
    print_header "🎉 Configuração Concluída!"

    echo -e "${GREEN}O Inogest-One está pronto para uso!${NC}\n"
    echo "Acesse: http://localhost"
    echo ""
    echo "Serviços disponíveis:"
    echo "  - Aplicação: http://localhost"
    echo "  - Vite Dev:  http://localhost:5173"
    echo "  - MySQL:     localhost:3306"
    echo "  - Redis:     localhost:6379"
    echo ""
    echo "Módulos ativados:"
    echo "  - Inventário e Stock"
    echo "  - Entrada por Fatura"
    echo "  - Controle de Saldos (Banco e Caixa)"
    echo "  - Gestão de Fornecedores"
    echo "  - Movimentações"
    echo ""
    echo "Comandos úteis:"
    echo "  docker compose up -d              # Iniciar containers"
    echo "  docker compose down               # Parar containers"
    echo "  docker compose exec laravel.test bash  # Acessar terminal"
    echo "  docker compose exec laravel.test php artisan tinker  # Console Laravel"
    echo "  npm run dev                       # Frontend em modo dev"
    echo ""
}

# =============================================================================
# Execução Principal
# =============================================================================

print_header "🚀 Inicialização do Inogest-One"

check_docker
check_docker_compose
copy_env
start_containers
generate_app_key
install_php_deps
install_js_deps
run_migrations
run_seeders
build_frontend

show_status

print_success "Setup concluído com sucesso! 🎉"

#!/bin/bash

echo "🧪 Rodando Testes do Super Admin - Inogest-One"
echo "================================================"
echo ""

# Cores
GREEN='\033[0;32m'
BLUE='\033[0;34m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Função para rodar teste
run_test() {
    echo -e "${BLUE}▶ $1${NC}"
    ./vendor/bin/sail artisan test --filter=$2
    if [ $? -eq 0 ]; then
        echo -e "${GREEN}✓ $1 - PASSOU${NC}"
    else
        echo -e "${RED}✗ $1 - FALHOU${NC}"
        exit 1
    fi
    echo ""
}

# Testes de Gestão de Empresas
echo "📦 FASE 1 - Gestão de Empresas"
echo "--------------------------------"
run_test "Listar Empresas" "super_admin_can_list_companies"
run_test "Criar Empresa" "super_admin_can_create_company"
run_test "Atualizar Empresa" "super_admin_can_update_company"
run_test "Deletar Empresa" "super_admin_can_soft_delete_company"
run_test "Auditoria de Empresas" "audit_is_recorded_for_company_actions"

# Testes de Gestão de Planos
echo "📋 FASE 2 - Gestão de Planos"
echo "--------------------------------"
run_test "Listar Planos" "super_admin_can_list_all_plans"
run_test "Aprovar Plano" "super_admin_can_force_approve_plan"
run_test "Rejeitar Plano" "super_admin_can_force_reject_plan"
run_test "Auditoria de Planos" "audit_is_recorded_for_plan_actions"

# Testes de Backup & Recuperação
echo "💾 FASE 3 - Backup & Recuperação"
echo "--------------------------------"
run_test "Criar Backup" "super_admin_can_create_backup"
run_test "Restaurar Backup" "super_admin_can_restore_backup"
run_test "Deletar Backup" "super_admin_can_delete_backup"
run_test "Auditoria de Backups" "audit_is_recorded_for_all_backup_actions"

# Testes de Integração
echo "🔗 FASE 5 - Integração Completa"
echo "--------------------------------"
run_test "Workflow Completo" "super_admin_complete_workflow"
run_test "Múltiplas Empresas" "super_admin_can_manage_multiple_companies"
run_test "Isolamento Multi-Tenant" "super_admin_actions_are_isolated_by_company"

echo ""
echo -e "${GREEN}✅ TODOS OS TESTES PASSARAM!${NC}"
echo ""
echo "📊 Resumo:"
echo "  - Gestão de Empresas: 5 testes"
echo "  - Gestão de Planos: 4 testes"
echo "  - Backup & Recuperação: 4 testes"
echo "  - Integração: 3 testes"
echo "  - TOTAL: 16 testes"
echo ""

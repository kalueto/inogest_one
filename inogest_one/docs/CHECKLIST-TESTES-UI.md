# ✅ Checklist de Testes Manuais - UI Implementation

**Branch:** `feature/balances-stock-movements-ui`  
**Antes de fazer merge para master**

---

## 🧪 Testes de Balances

### Dashboard (`/balances`)
- [ ] KPI cards exibem valores corretos
- [ ] Card "Saldo Actual" está em azul
- [ ] Card "Total Transferido" está em verde
- [ ] Card "Total Compras" está em vermelho
- [ ] Card "Diferença" muda cor (verde se positivo, vermelho se negativo)
- [ ] Filtro de data funciona corretamente
- [ ] Tabela exibe dados paginados
- [ ] Botão "PDF" funciona
- [ ] Botão "Excel" funciona
- [ ] Botão "Novo Registo" redireciona para create

### Create Form (`/balances/create`)
- [ ] Campo "Data" carrega data atual por padrão
- [ ] Ao mudar data, busca compras automaticamente (AJAX)
- [ ] Campo "Saldo Inicial" aceita decimais
- [ ] Campo "Valor Transferido" aceita decimais
- [ ] Campo "Total de Compras" é read-only e calculado
- [ ] "Saldo Final Calculado" atualiza em tempo real
- [ ] Fórmula está correta: Inicial + Transferido - Compras
- [ ] Upload de arquivo funciona
- [ ] Validações server-side funcionam
- [ ] Botão "Cancelar" volta para index
- [ ] Botão "Registar Saldo" cria registro

---

## 🧪 Testes de Stock

### Inventory (`/stock`)
- [ ] KPI "Total de Produtos" exibe contagem correta
- [ ] KPI "Itens em Stock" exibe soma de quantidades
- [ ] KPI "Valor Total" calcula corretamente (qty * price)
- [ ] Filtro de pesquisa funciona
- [ ] Filtro "Todos" exibe todos os produtos
- [ ] Filtro "Em Stock" exibe apenas qty > 0
- [ ] Filtro "Stock Baixo" exibe qty <= min_stock
- [ ] Filtro "Sem Stock" exibe qty = 0
- [ ] Badge "Em Stock" é verde
- [ ] Badge "Stock Baixo" é amarelo
- [ ] Badge "Sem Stock" é vermelho
- [ ] Link "Ver detalhes" redireciona para produto
- [ ] Link "Ver movimentos" redireciona para movements com filtro
- [ ] Paginação funciona
- [ ] Empty state aparece quando não há dados
- [ ] Botão "Limpar" remove filtros
- [ ] Botão "PDF" funciona (ou mostra mensagem de desenvolvimento)
- [ ] Botão "Excel" funciona (ou mostra mensagem de desenvolvimento)

---

## 🧪 Testes de Invoices

### Show (`/invoices/{id}`)
- [ ] Cabeçalho exibe número da fatura
- [ ] Badge de status exibe corretamente (Draft/Finalized/Cancelled)
- [ ] Fornecedor é exibido
- [ ] Valor total está correto
- [ ] Botão "Mostrar Itens (X)" exibe contagem correta
- [ ] Ao clicar, itens aparecem com transição suave
- [ ] Tabela de itens exibe todos os campos
- [ ] Ao clicar "Ocultar Itens", tabela desaparece
- [ ] Mensagem "Itens usados: X" aparece quando oculto
- [ ] Dropdown de caixas carrega opções corretas
- [ ] Seleção de "Banco / Saldo Principal" oculta dropdown de caixas
- [ ] Seleção de "Caixa Físico" mostra dropdown de caixas
- [ ] Botão "Finalizar e Pagar" funciona
- [ ] Botão "Cancelar Documento" pede confirmação
- [ ] Informações gerais (Emissão, Operador) estão corretas

---

## 🧪 Testes de Movements

### Index (`/movements`)
- [ ] Cards de resumo exibem valores corretos
- [ ] Filtro "Todos" exibe todas as movimentações
- [ ] Filtro "Entradas" exibe apenas entradas
- [ ] Filtro "Saídas" exibe apenas saídas
- [ ] Botão "Filtros Avançados" abre/fecha collapse
- [ ] Filtro por produto funciona
- [ ] Filtro por data início funciona
- [ ] Filtro por data fim funciona
- [ ] Botão "Aplicar" aplica filtros
- [ ] Botão "Refresh" limpa filtros
- [ ] Tabela exibe movimentos paginados
- [ ] Badge "Entrada" é verde
- [ ] Badge "Saída" é vermelho
- [ ] Quantidade de entrada tem sinal "+"
- [ ] Quantidade de saída tem sinal "-"
- [ ] Links para faturas funcionam
- [ ] Links para requisições internas funcionam
- [ ] Paginação funciona
- [ ] Empty state aparece quando não há dados
- [ ] Botão "PDF" funciona
- [ ] Botão "Excel" funciona

---

## 🧪 Testes de Navegação

### Menu Lateral
- [ ] Link "Dashboard" funciona
- [ ] Seção "Compras" expande/colapsa
- [ ] Link "Entrada por Fatura" funciona
- [ ] Link "Cadastro Informal" funciona
- [ ] Link "Gestão de Caixa" funciona
- [ ] Link "Controlo de Saldos" funciona
- [ ] Seção "Gestão do Estoque" expande/colapsa
- [ ] Link "Estoque" funciona
- [ ] Link "Inventário" funciona (NOVO)
- [ ] Link "Movimentos" funciona
- [ ] Menu destaca rota ativa corretamente

---

## 🧪 Testes de Responsividade

### Desktop (>1024px)
- [ ] KPI cards em grid de 3-4 colunas
- [ ] Tabelas exibem todas as colunas
- [ ] Filtros em linha horizontal
- [ ] Menu lateral sempre visível

### Tablet (768px - 1024px)
- [ ] KPI cards em grid de 2 colunas
- [ ] Tabelas com scroll horizontal
- [ ] Filtros empilhados verticalmente

### Mobile (<768px)
- [ ] KPI cards em coluna única
- [ ] Tabelas com scroll horizontal
- [ ] Filtros empilhados verticalmente
- [ ] Botões em coluna única

---

## 🧪 Testes de Performance

- [ ] Páginas carregam em < 2 segundos
- [ ] Transições Alpine.js são suaves
- [ ] Não há erros no console do navegador
- [ ] Não há warnings no console do navegador
- [ ] Queries N+1 foram evitadas (eager loading)

---

## 🧪 Testes de Acessibilidade

- [ ] Todos os botões têm labels descritivos
- [ ] Ícones têm aria-labels ou títulos
- [ ] Formulários têm labels associados
- [ ] Cores têm contraste adequado (WCAG AA)
- [ ] Navegação por teclado funciona
- [ ] Empty states são informativos

---

## 📝 Notas de Teste

**Ambiente:**
- [ ] Testado em Chrome
- [ ] Testado em Firefox
- [ ] Testado em Safari
- [ ] Testado em Edge

**Dados de Teste:**
- [ ] Testado com dados reais
- [ ] Testado com dados vazios
- [ ] Testado com dados extremos (valores grandes)

**Erros Encontrados:**
```
[Listar aqui qualquer erro encontrado durante os testes]
```

---

## ✅ Aprovação Final

- [ ] Todos os testes passaram
- [ ] Documentação está completa
- [ ] Código está commitado
- [ ] Branch está pronta para merge

**Testador:** _______________  
**Data:** _______________  
**Assinatura:** _______________

---

**Próximo Passo:** Merge para `master`

```bash
git checkout master
git merge feature/balances-stock-movements-ui
git push origin master
```

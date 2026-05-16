# 🚀 START HERE - Inogest-One

> **Comece por aqui!** Guia rápido de navegação no projeto.

---

## ✅ Status do Ambiente

**Seu ambiente já está operacional!**

Containers ativos:
- ✅ Laravel 13 (PHP 8.3+ via Sail)
- ✅ MySQL 8.4 (banco: `inogest_one`)
- ✅ Redis 7 (cache e filas)
- ✅ Node 20 (Vite + React)
- ✅ Worker (filas assíncronas)
- ✅ Scheduler (tarefas cron)
- ✅ Mailpit (testes de email)

**Acesse:**
- Aplicação: http://localhost
- Vite Dev: http://localhost:5173
- Mailpit: http://localhost:8025

**Ambiente:** WSL2 (Windows Subsystem for Linux)

### 👨‍💻 Sou Desenvolvedor

**Primeiros Passos:**

1. [PROJETO.md](./PROJETO.md) - Visão geral com status (2 min)
2. [INICIALIZACAO.md](./INICIALIZACAO.md) - Setup do ambiente (5 min)
3. [ESTRUTURA.md](./ESTRUTURA.md) - Entender o código (10 min)
4. [ARQUITETURA.md](./ARQUITETURA.md) - Profundidade técnica (30 min)

**Comandos Imediatos:**
```bash
# Iniciar ambiente
bash scripts/setup.sh

# Ou manualmente
./vendor/bin/sail up -d
./vendor/bin/sail artisan migrate
./vendor/bin/sail npm run build
```

**Acessar:**
- Aplicação: http://localhost
- Vite Dev: http://localhost:5173

---

### 💼 Sou Gestor/Investidor

**Primeiros Passos:**

1. [PROJETO.md](./PROJETO.md) - Visão geral rápida (2 min)
2. [RESUMO-EXECUTIVO.md](./RESUMO-EXECUTIVO.md) - Negócio e ROI (10 min)
3. [CHECKLIST.md](./CHECKLIST.md) - Progresso do projeto (5 min)
4. [README.md](./README.md) - Produto técnico (5 min)

**Principais Números:**
- **Investimento:** $10.350 (desenvolvimento)
- **ROI Projetado:** 3x a 6x em 12 meses
- **Tempo para Mercado:** 20 semanas
- **Progresso Atual:** 28%

---

### 🆕 Sou Novo na Equipe

**Onboarding:**

1. [PROJETO.md](./PROJETO.md) - O que é o projeto (2 min)
2. [README.md](./README.md) - Produto e features (5 min)
3. [INICIALIZACAO.md](./INICIALIZACAO.md) - Setup (5 min)
4. [ESTRUTURA.md](./ESTRUTURA.md) - Organização (10 min)
5. [ARQUITETURA.md](./ARQUITETURA.md) - Técnica (30 min)
6. [CHECKLIST.md](./CHECKLIST.md) - Suas primeiras tarefas (5 min)

---

### 🧑‍💼 Sou Cliente/Usuário em Potencial

**Para Entender o Produto:**

1. [PROJETO.md](./PROJETO.md) - Visão geral (2 min)
2. [README.md](./README.md) - Funcionalidades (5 min)
3. [RESUMO-EXECUTIVO.md](./RESUMO-EXECUTIVO.md) - Benefícios (10 min)

**Principais Benefícios:**
- ✅ Controle total de estoque por lotes
- ✅ Previsão de consumo via IA
- ✅ Redução de rupturas e perdas
- ✅ SaaS acessível por navegador

---

## ⏱️ Quanto Tempo Você Tem?

### 2 Minutos
→ [PROJETO.md](./PROJETO.md) - Visão geral rápida

### 5 Minutos
→ [README.md](./README.md) - Produto e features

### 15 Minutos
→ [INICIALIZACAO.md](./INICIALIZACAO.md) + [ESTRUTURA.md](./ESTRUTURA.md)

### 1 Hora
→ [ARQUITETURA.md](./ARQUITETURA.md) (completo)

---

## 🎯 O Que Você Precisa Fazer?

### Configurar Ambiente
→ [INICIALIZACAO.md](./INICIALIZACAO.md)

### Entender Código
→ [ESTRUTURA.md](./ESTRUTURA.md)

### Implementar Features
→ [ARQUITETURA.md](./ARQUITETURA.md)

### Acompanhar Progresso
→ [CHECKLIST.md](./CHECKLIST.md)

### Apresentar para Investidores
→ [RESUMO-EXECUTIVO.md](./RESUMO-EXECUTIVO.md)

### Navegar entre Docs
→ [INDICE.md](./INDICE.md)

---

## 📊 Status Rápido do Projeto

```
✅ Infraestrutura Docker....: 100%
✅ Documentação.............: 100%
🔄 Models (5/23)............:  21%
🔄 Migrations...............:  15%
⏳ Controllers...............:   0%
⏳ Services..................:   0%
⏳ Frontend React............:   0%
⏳ Testes....................:   0%
─────────────────────────────────
📊 GERAL....................:  28%
```

---

## 🔗 Links Diretos

### Documentos Principais
- [🎯 PROJETO.md](./PROJETO.md) - Visão geral
- [📖 README.md](./README.md) - Introdução
- [🏗️ ARQUITETURA.md](./ARQUITETURA.md) - Técnica
- [🚀 INICIALIZACAO.md](./INICIALIZACAO.md) - Setup
- [📋 CHECKLIST.md](./CHECKLIST.md) - Tarefas
- [💼 RESUMO-EXECUTIVO.md](./RESUMO-EXECUTIVO.md) - Negócio
- [📁 ESTRUTURA.md](./ESTRUTURA.md) - Diretórios
- [📚 INDICE.md](./INDICE.md) - Navegação

### Arquivos de Configuração
- [docker-compose.yml](./docker-compose.yml) - Containers
- [.env.example](./.env.example) - Variáveis de ambiente
- [composer.json](./composer.json) - Dependências PHP
- [package.json](./package.json) - Dependências JS

### Scripts
- [scripts/setup.sh](./scripts/setup.sh) - Automação de setup

---

## 🆘 Precisa de Ajuda?

1. **Setup:** [INICIALIZACAO.md](./INICIALIZACAO.md) (seção de solução de problemas)
2. **Código:** [ARQUITETURA.md](./ARQUITETURA.md) (módulos funcionais)
3. **Estrutura:** [ESTRUTURA.md](./ESTRUTURA.md) (diretórios e arquivos)
4. **Geral:** [INDICE.md](./INDICE.md) (navegação central)

---

## ✅ Checklist de Primeiros Passos

- [ ] Ler [PROJETO.md](./PROJETO.md)
- [ ] Executar `bash scripts/setup.sh`
- [ ] Acessar http://localhost
- [ ] Ler [INICIALIZACAO.md](./INICIALIZACAO.md)
- [ ] Explorar [ARQUITETURA.md](./ARQUITETURA.md)
- [ ] Verificar [CHECKLIST.md](./CHECKLIST.md)

---

## 📞 Contato

**Email:** noreply@inogest-one.com  
**Local:** /home/olimpiokalueto/inogest-one  
**Versão:** 1.0.0-alpha

---

**Última atualização:** 30 de Março de 2026

---

## 🎯 Próximo Passo Recomendado

👉 **Agora que você está aqui, vá para:** [PROJETO.md](./PROJETO.md)

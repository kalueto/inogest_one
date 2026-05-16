# 🏭 Inogest-One

> **Sistema SaaS de Gestão Industrial para Economatos e Centros de Produção**

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![React](https://img.shields.io/badge/React-18-61DAFB?style=for-the-badge&logo=react&logoColor=black)
![MySQL](https://img.shields.io/badge/MySQL-8.4-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Redis](https://img.shields.io/badge/Redis-7-DC382D?style=for-the-badge&logo=redis&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-24-2496ED?style=for-the-badge&logo=docker&logoColor=white)

---

## 📖 Sobre o Projeto

O **Inogest-One** é um sistema SaaS multi-tenant para gestão de estoque, produção e inteligência preditiva em economatos industriais. Desenvolvido com arquitetura própria e independente de plataformas third-party, garantindo:

- ✅ **Propriedade Total** - Código 100% proprietário
- ✅ **Custo Zero de IA** - Ferramentas open-source (Tesseract, Ollama, Groq free-tier)
- ✅ **Isolamento SaaS** - Multi-empresas com segurança de dados
- ✅ **Performance Industrial** - Filas, cache e transações atômicas

---

## 🚀 Funcionalidades Principais

### 📦 Gestão de Estoque
- Controle de produtos por **lotes** com rastreabilidade completa
- Registro de **entradas** via faturas (OCR automático)
- Saída de estoque com **FIFO** (First-In-First-Out)
- Registro de **perdas** (estragos, roubos, desperdício)
- **Requisições internas** entre áreas

### 🏭 Produção e Fichas Técnicas
- **BOM (Bill of Materials)** - Fichas técnicas de produtos
- **Auditoria de produção** - Controle de rendimento e desvios
- **Inventário de turno** - Abertura e fecho
- **Mapa de vendas diárias** - Conciliação

### 💰 Financeiro e Compras
- Controle de **saldos** bancários e caixa
- **Planos de compra** com aprovação
- **Histórico de fornecedores** e avaliação
- **Faturas** e contas pagas

### 🤖 Inteligência Preditiva
- **Consumo médio projetado** - Média móvel semanal
- **Alertas de ruptura** - Risco de falta de estoque
- **Sugestão de compras** via IA (Ollama/Groq)
- **OCR de faturas** - Tesseract local

---

## 🛠️ Stack Tecnológico

| Camada | Tecnologia | Versão |
|--------|------------|--------|
| **Backend** | Laravel | 13.x |
| **Frontend** | React + Vite | 18.x + 5.x |
| **Banco de Dados** | MySQL | 8.4 |
| **Cache/Filas** | Redis | 7.x |
| **Containerização** | Docker + Docker Compose | 24.x+ |
| **IA/OCR** | Tesseract, Ollama, Groq | - |

---

## 📋 Documentação Completa

### 🎯 Comece Aqui
| Documento | Descrição | Leitura |
|-----------|-----------|---------|
| [**PROJETO.md**](./PROJETO.md) | Visão geral rápida com status atual | 2 min |
| [**README.md**](./README.md) | Este arquivo - introdução completa | 5 min |

### 🏗️ Para Desenvolvedores
| Documento | Descrição | Leitura |
|-----------|-----------|---------|
| [**INICIALIZACAO.md**](./INICIALIZACAO.md) | Guia de setup do ambiente | 5 min |
| [**ARQUITETURA.md**](./ARQUITETURA.md) | Documentação técnica completa (1.122 linhas) | 30 min |
| [**ESTRUTURA.md**](./ESTRUTURA.md) | Estrutura de diretórios e organização | 10 min |
| [**INDICE.md**](./INDICE.md) | Navegação central de todos documentos | 3 min |

### 💼 Para Gestores
| Documento | Descrição | Leitura |
|-----------|-----------|---------|
| [**RESUMO-EXECUTIVO.md**](./RESUMO-EXECUTIVO.md) | Visão estratégica para stakeholders | 10 min |
| [**CHECKLIST.md**](./CHECKLIST.md) | Acompanhamento de 200 tarefas em 8 fases | 5 min |

### 📊 Status da Documentação
- ✅ **7 documentos principais** completos
- ✅ **~3.500 linhas** de documentação técnica
- ✅ **100% coberto** - arquitetura, setup, negócio e gestão

---

## ⚡ Início Rápido

### Pré-requisitos

- Docker Desktop ou Docker + Docker Compose
- Git

### Instalação

```bash
# 1. Clonar repositório
cd /home/olimpiokalueto/inogest-one

# 2. Executar script de setup
bash scripts/setup.sh

# OU manualmente:

# Copiar .env
cp .env.example .env

# Iniciar containers
./vendor/bin/sail up -d

# Instalar dependências
./vendor/bin/sail composer install
./vendor/bin/sail npm install

# Gerar chave
./vendor/bin/sail artisan key:generate

# Rodar migrations
./vendor/bin/sail artisan migrate

# Compilar frontend
./vendor/bin/sail npm run build
```

### Acessar

Após iniciar, acesse:

- **Aplicação:** http://localhost
- **Vite Dev:** http://localhost:5173

---

## 🏗️ Arquitetura de Containers

```
┌─────────────────────────────────────────────────────────┐
│                  Docker Network (sail)                  │
│                                                         │
│  ┌────────────┐  ┌────────────┐  ┌────────────┐        │
│  │  Laravel   │─▶│   MySQL    │  │   Redis    │        │
│  │    App     │  │   8.4      │  │    7       │        │
│  │  (Port 80) │  │ (Port 3306)│  │ (Port 6379)│        │
│  └─────┬──────┘  └────────────┘  └────────────┘        │
│        │                                                │
│        ▼                                                │
│  ┌────────────┐  ┌────────────┐  ┌────────────┐        │
│  │   Worker   │  │ Scheduler  │  │   Vite     │        │
│  │  (Filas)   │  │   (Cron)   │  │ (Port 5173)│        │
│  └────────────┘  └────────────┘  └────────────┘        │
└─────────────────────────────────────────────────────────┘
```

---

## 📊 Status do Desenvolvimento

| Módulo | Progresso | Status |
|--------|-----------|--------|
| **Infraestrutura Docker** | 100% | ✅ Concluído |
| **Configuração .env** | 100% | ✅ Concluído |
| **Documentação** | 100% | ✅ Concluído |
| **Models (23)** | 21% (5/23) | 🔄 Em progresso |
| **Migrations** | 15% | 🔄 Em progresso |
| **SaaS Multi-Tenant** | 0% | ⏳ Pendente |
| **Frontend React** | 0% | ⏳ Pendente |
| **Serviços de Negócio** | 0% | ⏳ Pendente |
| **IA/OCR** | 0% | ⏳ Pendente |

---

## 📁 Estrutura do Projeto

```
inogest-one/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/              # 23 entidades
│   ├── Services/            # Regras de negócio
│   └── Jobs/                # Processamento assíncrono
├── database/
│   ├── migrations/          # Migrations das tabelas
│   ├── seeders/             # Dados de teste
│   └── factories/           # Factories para testes
├── config/                  # Configurações Laravel
├── routes/                  # Rotas da API
├── resources/
│   ├── js/                  # Frontend React
│   └── views/               # Blade templates
├── docker-compose.yml       # Orquestração Docker
├── scripts/
│   └── setup.sh             # Script de inicialização
├── ARQUITETURA.md           # Doc técnica completa
├── INICIALIZACAO.md         # Guia de setup
└── README.md                # Este arquivo
```

---

## 🔧 Comandos Úteis

```bash
# Gerenciar containers
./vendor/bin/sail up -d           # Iniciar
./vendor/bin/sail down            # Parar
./vendor/bin/sail logs -f         # Logs em tempo real

# Laravel
./vendor/bin/sail artisan migrate # Migrations
./vendor/bin/sail artisan test    # Testes
./vendor/bin/sail artisan tinker  # REPL

# Frontend
./vendor/bin/sail npm run dev     # Dev server
./vendor/bin/sail npm run build   # Build produção

# Banco de Dados
./vendor/bin/sail mysql -u sail -ppassword  # Acessar MySQL
```

---

## 🎯 Roadmap

### Fase 1: Fundação (Semanas 1-2) ✅
- [x] Docker Compose configurado
- [x] MySQL + Redis + Worker + Scheduler
- [x] Documentação de arquitetura
- [ ] stancl/tenancy instalado
- [ ] Migrations completas

### Fase 2: Core de Estoque (Semanas 3-5)
- [ ] CRUD de Products e Suppliers
- [ ] Entrada de faturas (InvoiceService)
- [ ] Saída de estoque (FIFO)
- [ ] Registro de perdas

### Fase 3: Produção e BOM (Semanas 6-8)
- [ ] Fichas técnicas (BOM)
- [ ] Auditoria de produção
- [ ] Inventário de turno

### Fase 4: Financeiro (Semanas 9-10)
- [ ] Controle de saldos
- [ ] Planos de compra
- [ ] Histórico de fornecedores

### Fase 5: Inteligência (Semanas 11-13)
- [ ] Motor de consumo médio
- [ ] OCR de faturas
- [ ] IA para sugestão de compras

### Fase 6: SaaS (Semanas 14-15)
- [ ] Multi-tenant com stancl/tenancy
- [ ] Middleware de licenciamento
- [ ] Paywall dinâmico

### Fase 7: Relatórios (Semanas 16-17)
- [ ] PDF com Browsershot
- [ ] Excel com Laravel Excel
- [ ] Dashboard analítico

### Fase 8: Produção (Semanas 18-20)
- [ ] Testes automatizados
- [ ] CI/CD pipeline
- [ ] Deploy em produção

---

## 👥 Equipe

**Desenvolvedor:** Olimpiokalueto  
**Projeto:** Inogest-One  
**Localização:** Angola 🇦🇴

---

## 📄 Licença

**Proprietário** - Todos os direitos reservados.  
Este é um sistema SaaS proprietário. O código não pode ser copiado, distribuído ou utilizado sem autorização expressa.

---

## 📞 Contato

- **Email:** noreply@inogest-one.com
- **Documentação:** [ARQUITETURA.md](./ARQUITETURA.md)

---

**Última atualização:** 30 de Março de 2026  
**Versão:** 1.0.0-alpha

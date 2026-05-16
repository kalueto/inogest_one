# 🚀 Guia de Inicialização Rápida - Inogest-One

## Pré-requisitos

- Docker Desktop ou Docker + Docker Compose instalados
- Git configurado

---

## 1️⃣ Primeiros Passos

### Clonar e Instalar Dependências

```bash
# Navegar até o projeto
cd /home/olimpiokalueto/inogest-one

# Copiar arquivo de ambiente
cp .env.example .env

# Iniciar containers Docker
./vendor/bin/sail up -d
```

### Instalar Dependências do Projeto

```bash
# Instalar pacotes PHP
./vendor/bin/sail composer install

# Gerar chave da aplicação
./vendor/bin/sail artisan key:generate

# Instalar pacotes JavaScript
./vendor/bin/sail npm install
```

### Rodar Migrations

```bash
# Criar tabelas no banco de dados
./vendor/bin/sail artisan migrate
```

### Compilar Frontend

```bash
# Build de produção
./vendor/bin/sail npm run build

# Ou em desenvolvimento (watch mode)
./vendor/bin/sail npm run dev
```

---

## 2️⃣ Acessar o Sistema

Após iniciar os containers, acesse:

| Serviço | URL | Descrição |
|---------|-----|-----------|
| **Aplicação** | http://localhost | API Laravel + Frontend |
| **Vite Dev Server** | http://localhost:5173 | Hot reload para desenvolvimento |
| **MySQL** | localhost:3306 | Banco de dados |
| **Redis** | localhost:6379 | Cache e filas |

---

## 3️⃣ Comandos Úteis

### Gerenciar Containers

```bash
# Iniciar todos os containers
./vendor/bin/sail up -d

# Parar todos os containers
./vendor/bin/sail down

# Reiniciar um serviço específico
./vendor/bin/sail restart redis

# Ver logs em tempo real
./vendor/bin/sail logs -f

# Ver logs de um serviço específico
./vendor/bin/sail logs --filter=worker
```

### Comandos do Laravel

```bash
# Rodar testes
./vendor/bin/sail artisan test

# Limpar cache
./vendor/bin/sail artisan optimize:clear

# Ver filas processando
./vendor/bin/sail artisan queue:monitor redis

# Tarefas agendadas (scheduler)
./vendor/bin/sail artisan schedule:work
```

### Comandos do NPM

```bash
# Desenvolvimento com hot-reload
./vendor/bin/sail npm run dev

# Build de produção
./vendor/bin/sail npm run build
```

---

## 4️⃣ Arquitetura de Containers

```
┌─────────────────────────────────────────────────────────────┐
│                    Docker Network (sail)                    │
│                                                             │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │   Laravel    │  │    MySQL     │  │    Redis     │      │
│  │     App      │  │   8.4        │  │    7         │      │
│  │   (Port 80)  │  │  (Port 3306) │  │  (Port 6379) │      │
│  └──────┬───────┘  └──────────────┘  └──────────────┘      │
│         │                                                   │
│         ▼                                                   │
│  ┌──────────────┐  ┌──────────────┐                        │
│  │    Worker    │  │  Scheduler   │                        │
│  │  (Filas)     │  │   (Cron)     │                        │
│  └──────────────┘  └──────────────┘                        │
│                                                             │
│  ┌──────────────┐                                          │
│  │    Vite      │ (React + Vite Dev Server)                │
│  │  (Port 5173) │                                          │
│  └──────────────┘                                          │
└─────────────────────────────────────────────────────────────┘
```

---

## 5️⃣ Serviços e Suas Funções

### 🐘 **laravel.test** (App Principal)
- **Imagem:** `sail-8.5/app`
- **Porta:** 80
- **Função:** Executa a API Laravel
- **Comando:** PHP FPM + Nginx

### 🐬 **mysql** (Banco de Dados)
- **Imagem:** `mysql:8.4`
- **Porta:** 3306
- **Função:** Armazenamento de dados
- **Volume:** `sail-mysql` (persistente)

### 🔴 **redis** (Cache e Filas)
- **Imagem:** `redis:7-alpine`
- **Porta:** 6379
- **Função:** 
  - Cache de consultas
  - Sessões de usuários
  - Message broker para filas
- **Volume:** `sail-redis` (persistente)

### 👷 **worker** (Processamento de Filas)
- **Imagem:** `sail-8.5/app`
- **Função:** Processa jobs em segundo plano:
  - Cálculo de consumo médio
  - Geração de relatórios PDF/Excel
  - Envio de emails
  - Processamento de OCR
  - Integrações com IA

### ⏰ **scheduler** (Tarefas Agendadas)
- **Imagem:** `sail-8.5/app`
- **Função:** Executa tarefas cron:
  - Calcular consumo médio diariamente
  - Verificar assinaturas vencidas
  - Limpar cache expirado
  - Enviar alertas de estoque crítico

### ⚡ **vite** (Frontend Dev Server)
- **Imagem:** `node:20-alpine`
- **Porta:** 5173
- **Função:** Hot reload para desenvolvimento React

---

## 6️⃣ Configuração do Banco de Dados

### Conexão MySQL

```env
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=inogest_one
DB_USERNAME=sail
DB_PASSWORD=password
```

### Conexão Redis

```env
REDIS_HOST=redis
REDIS_PORT=6379
REDIS_PASSWORD=null
```

---

## 7️⃣ Solução de Problemas

### Erro: "Connection refused" no Redis

```bash
# Verificar se Redis está rodando
./vendor/bin/sail ps redis

# Reiniciar Redis
./vendor/bin/sail restart redis

# Ver logs do Redis
./vendor/bin/sail logs redis
```

### Erro: "Database connection failed"

```bash
# Verificar se MySQL está rodando
./vendor/bin/sail ps mysql

# Testar conexão
./vendor/bin/sail mysql -u sail -ppassword -e "SELECT 1"

# Recriar container do MySQL (CUIDADO: perde dados!)
./vendor/bin/sail down
docker volume rm inogest-one_sail-mysql
./vendor/bin/sail up -d
```

### Erro: "npm not found"

```bash
# Instalar dependências npm
./vendor/bin/sail npm install

# Ou reconstruir container Vite
docker compose up -d --force-recreate vite
```

### Container não inicia

```bash
# Ver logs de todos os serviços
./vendor/bin/sail logs

# Parar e subir novamente
./vendor/bin/sail down
./vendor/bin/sail up -d

# Rebuild de todos os containers
./vendor/bin/sail build
```

---

## 8️⃣ Próximos Passos

Após configurar o ambiente:

1. ✅ **Instalar stancl/tenancy** para multi-tenant
2. ✅ **Criar migrations** das 23 entidades
3. ✅ **Implementar Models** com relacionamentos
4. ✅ **Configurar Laravel Sanctum** para autenticação
5. ✅ **Criar seeders** para dados de teste

---

## 📞 Comandos de Referência Rápida

```bash
# Desenvolvimento diário
./vendor/bin/sail up -d                    # Inicia tudo
./vendor/bin/sail artisan migrate          # Roda migrations
./vendor/bin/sail npm run dev              # Frontend dev

# Limpeza
./vendor/bin/sail artisan optimize:clear   # Limpa cache
./vendor/bin/sail down --volumes           # Para tudo e remove volumes

# Debug
./vendor/bin/sail logs -f                  # Logs em tempo real
./vendor/bin/sail artisan tinker           # REPL do Laravel
```

---

**Última atualização:** 30 de Março de 2026  
**Versão:** 1.0

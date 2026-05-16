# 🔧 Solução de Problemas - Inogest-One

> Guia para resolver erros comuns durante instalação e uso

---

## ❌ Erro: `cd: command not found`

### Causa
Você tentou executar `cd` e outro comando na mesma linha.

### Solução
Execute os comandos separadamente:

```bash
# Errado:
cd /home/olimpiokalueto/inogest-one bash scripts/setup.sh

# Certo:
cd /home/olimpiokalueto/inogest-one
bash scripts/setup.sh
```

---

## ❌ Erro: `bash: scripts/setup.sh: No such file or directory`

### Causa
Você não está no diretório correto do projeto.

### Solução

```bash
# Verifique onde você está
pwd

# Navegue até o projeto
cd /home/olimpiokalueto/inogest-one

# Verifique se o script existe
ls -la scripts/setup.sh

# Execute o script
bash scripts/setup.sh
```

---

## ❌ Erro: Containers não iniciam

### Sintoma
```
Error starting userland proxy: listen tcp4 0.0.0.0:80: bind: address already in use
```

### Causa
Outro serviço está usando a porta 80, 3306 ou 6379.

### Solução 1: Parar outros serviços
```bash
# Verificar o que está usando a porta 80
sudo lsof -i :80

# Parar Apache se estiver rodando
sudo systemctl stop apache2

# Parar Nginx se estiver rodando
sudo systemctl stop nginx
```

### Solução 2: Mudar portas no .env
```env
# No arquivo .env
APP_PORT=8080        # Em vez de 80
FORWARD_DB_PORT=3307 # Em vez de 3306
FORWARD_REDIS_PORT=6380 # Em vez de 6379
```

Depois reinicie:
```bash
./vendor/bin/sail down
./vendor/bin/sail up -d
```

---

## ❌ Erro: `Connection refused` no MySQL

### Sintoma
```
SQLSTATE[HY000] [2002] Connection refused
```

### Causa
MySQL ainda não terminou de inicializar ou host incorreto.

### Solução

```bash
# Aguarde MySQL estar pronto (30-60 segundos)
./vendor/bin/sail logs mysql

# Teste a conexão
./vendor/bin/sail mysql -u sail -ppassword -e "SELECT 1"

# Se falhar, reinicie MySQL
./vendor/bin/sail restart mysql
```

### Verificar se MySQL está pronto
```bash
# Execute até retornar sucesso
./vendor/bin/sail mysql -u sail -ppassword -e "SELECT NOW()"
```

---

## ❌ Erro: `Redis connection refused`

### Sintoma
```
Connection refused to redis:6379
```

### Causa
Redis não está rodando ou configuração incorreta.

### Solução

```bash
# Verificar status do Redis
./vendor/bin/sail ps redis

# Ver logs do Redis
./vendor/bin/sail logs redis

# Reiniciar Redis
./vendor/bin/sail restart redis

# Testar conexão
./vendor/bin/sail redis ping
```

### Verificar configuração .env
```env
# Deve estar assim:
REDIS_HOST=redis
REDIS_PORT=6379
REDIS_PASSWORD=null
```

---

## ❌ Erro: `npm install` falha

### Sintoma
```
npm ERR! code ENOENT
npm ERR! syscall open
```

### Causa
Problemas com permissões ou node_modules corrompido.

### Solução

```bash
# Parar containers
./vendor/bin/sail down

# Remover node_modules antigo
rm -rf node_modules package-lock.json

# Iniciar containers
./vendor/bin/sail up -d

# Instalar dependências do zero
./vendor/bin/sail npm install

# Rebuild do frontend
./vendor/bin/sail npm run build
```

---

## ❌ Erro: `Composer install` falha

### Sintoma
```
The "https://repo.packagist.org/packages.json" file could not be downloaded
```

### Causa
Problemas de conexão ou DNS.

### Solução

```bash
# Dentro do container Laravel
./vendor/bin/sail bash

# Testar conexão
curl https://repo.packagist.org

# Se falhar, configurar DNS
echo "nameserver 8.8.8.8" | sudo tee /etc/resolv.conf

# Tentar novamente
composer install --no-interaction
```

### Alternativa: Usar mirror do Composer
```bash
composer config -g repos.packagist composer https://mirrors.aliyun.com/composer/
composer install
```

---

## ❌ Erro: `Migration failed`

### Sintoma
```
SQLSTATE[42000]: Syntax error or access violation: 1071
```

### Causa
Tabela já existe ou problema de permissão.

### Solução

```bash
# Resetar banco (CUIDADO: perde dados!)
./vendor/bin/sail artisan migrate:fresh

# Ou rodar migrations individualmente
./vendor/bin/sail artisan migrate:status

# Se houver erro em migration específica
./vendor/bin/sail artisan migrate:rollback --step=1
```

### Verificar migrations
```bash
# Listar migrations
ls -la database/migrations/

# Ver status
./vendor/bin/sail artisan migrate:status
```

---

## ❌ Erro: `Vite manifest not found`

### Sintoma
```
Vite manifest not found at: public/build/manifest.json
```

### Causa
Frontend não foi compilado.

### Solução

```bash
# Build de produção
./vendor/bin/sail npm run build

# Ou em desenvolvimento
./vendor/bin/sail npm run dev
```

---

## ❌ Erro: `Permission denied` em storage/

### Sintoma
```
Permission denied: storage/framework/cache
```

### Causa
Permissões incorretas nas pastas.

### Solução

```bash
# Corrigir permissões (Linux/Mac)
sudo chown -R $USER:storage storage
sudo chmod -R 775 storage bootstrap/cache

# Ou dentro do container
./vendor/bin/sail bash
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
exit
```

### Windows (PowerShell)
```powershell
# Executar como administrador
icacls storage /grant Everyone:F /T
```

---

## ❌ Erro: `Container keeps restarting`

### Sintoma
```
Container inogest-app exited (1)
```

### Causa
Erro de configuração ou dependências faltando.

### Solução

```bash
# Ver logs do container
./vendor/bin/sail logs app
./vendor/bin/sail logs laravel.test

# Parar tudo e limpar
./vendor/bin/sail down
docker system prune -f

# Rebuild dos containers
./vendor/bin/sail build --no-cache
./vendor/bin/sail up -d
```

---

## ❌ Erro: `APP_KEY missing`

### Sintoma
```
RuntimeException: No application encryption key has been specified
```

### Causa
Chave da aplicação não gerada.

### Solução

```bash
# Gerar nova chave
./vendor/bin/sail artisan key:generate

# Ou manualmente
./vendor/bin/sail artisan key:generate --show
```

Depois copie a chave para o `.env`:
```env
APP_KEY=base64:xxxxxxxxxxxxxxxxxxxxxxxxx
```

---

## ❌ Erro: `Class not found`

### Sintoma
```
Error: Class 'Stancl\Tenancy\Database\Models\Tenant' not found
```

### Causa
Dependência não instalada ou autoload corrompido.

### Solução

```bash
# Rebuild do autoload
./vendor/bin/sail composer dump-autoload

# Ou reinstalar dependências
./vendor/bin/sail composer install --optimize-autoloader
```

---

## 🔍 Comandos de Debug Úteis

### Ver status de todos os containers
```bash
./vendor/bin/sail ps
```

### Ver logs em tempo real
```bash
./vendor/bin/sail logs -f
```

### Ver logs de um serviço específico
```bash
./vendor/bin/sail logs mysql
./vendor/bin/sail logs redis
./vendor/bin/sail logs app
```

### Acessar terminal do container
```bash
# Laravel
./vendor/bin/sail bash

# MySQL
./vendor/bin/sail mysql

# Redis
./vendor/bin/sail redis
```

### Reiniciar serviços
```bash
# Todos
./vendor/bin/sail restart

# Específico
./vendor/bin/sail restart mysql
./vendor/bin/sail restart redis
```

### Parar e limpar
```bash
# Parar tudo
./vendor/bin/sail down

# Parar e remover volumes (CUIDADO: perde dados!)
./vendor/bin/sail down -v

# Limpar sistema Docker
docker system prune -f
```

---

## 📞 Ainda com Problemas?

### Checklist de Verificação

- [ ] Está no diretório `/home/olimpiokalueto/inogest-one`?
- [ ] Arquivo `.env` existe e está configurado?
- [ ] Docker está rodando (`docker ps`)?
- [ ] Portas 80, 3306, 6379 estão livres?
- [ ] Logs dos containers mostram erros?

### Coletar Informações

```bash
# Versão do Docker
docker --version

# Versão do Docker Compose
docker compose version

# Containers rodando
docker ps -a

# Logs de erro
./vendor/bin/sail logs --tail=100
```

### Pedir Ajuda

Ao pedir ajuda, inclua:

1. Sistema operacional
2. Versão do Docker
3. Erro completo (copiar e colar)
4. Logs dos últimos 100 linhas
5. O que já tentou

---

## 🎯 Erros Mais Comuns no WSL2 (Windows)

### Erro: `mounting /var/lib/docker failed`

**Solução:**
```bash
# Reiniciar WSL
wsl --shutdown

# Iniciar novamente
wsl
```

### Erro: `Cannot connect to the Docker daemon`

**Solução:**
```bash
# Verificar se Docker Desktop está rodando
# No Windows, inicie o Docker Desktop

# Ou no WSL2
sudo service docker start
```

---

## 🎯 Erros Mais Comuns no Ubuntu/Debian

### Erro: `permission denied while trying to connect to the Docker daemon socket`

**Solução:**
```bash
# Adicionar usuário ao grupo docker
sudo usermod -aG docker $USER

# Fazer logout e login novamente
# Ou executar:
newgrp docker
```

---

**Última atualização:** 30 de Março de 2026  
**Versão:** 1.0

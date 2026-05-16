# 🔧 GUIA DE CONFIGURAÇÃO — PHP 8.2 no Windows/XAMPP

**Problema:** Extensões PHP faltando (GD, ZIP)  
**Solução:** Habilitar extensões no php.ini

---

## 📋 PASSO A PASSO

### 1. Localizar o arquivo php.ini

```bash
# Descobrir qual php.ini está sendo usado
php --ini

# Resultado esperado:
# Configuration File (php.ini) Path: C:\xampp\php
# Loaded Configuration File:         C:\xampp\php\php.ini
```

### 2. Editar o php.ini

Abra o arquivo `C:\xampp\php\php.ini` em um editor de texto (Notepad++, VSCode, etc.)

### 3. Habilitar extensões necessárias

Procure pelas seguintes linhas e **remova o ponto e vírgula (;)** no início:

```ini
# ANTES (desabilitado):
;extension=gd
;extension=zip

# DEPOIS (habilitado):
extension=gd
extension=zip
```

### 4. Extensões adicionais recomendadas

Habilite também estas extensões para o Laravel funcionar completamente:

```ini
extension=curl
extension=fileinfo
extension=gd
extension=intl
extension=mbstring
extension=exif
extension=mysqli
extension=openssl
extension=pdo_mysql
extension=pdo_pgsql
extension=pgsql
extension=zip
```

### 5. Salvar e reiniciar

1. **Salve** o arquivo `php.ini`
2. **Reinicie** o Apache no XAMPP Control Panel
3. **Verifique** se as extensões foram carregadas:

```bash
php -m | findstr gd
php -m | findstr zip
```

Se aparecer `gd` e `zip`, está funcionando!

---

## 🚀 APÓS CONFIGURAR

Execute os comandos na ordem:

```bash
# 1. Limpar cache do Composer
composer clear-cache

# 2. Instalar dependências (ignorando requisitos de plataforma temporariamente)
composer install --ignore-platform-reqs

# 3. Gerar chave da aplicação
php artisan key:generate

# 4. Executar migrations
php artisan migrate

# 5. Limpar cache do Laravel
php artisan cache:clear
php artisan config:clear
php artisan optimize
```

---

## ⚠️ ALTERNATIVA RÁPIDA (Temporária)

Se não puder editar o php.ini agora, use:

```bash
# Instalar ignorando requisitos de extensões
composer install --ignore-platform-reqs

# ATENÇÃO: Algumas funcionalidades podem não funcionar:
# - Exportação de Excel (precisa de ZIP)
# - Geração de imagens/PDFs (precisa de GD)
```

---

## 🔍 VERIFICAR CONFIGURAÇÃO

```bash
# Ver todas extensões carregadas
php -m

# Ver configuração do PHP
php -i

# Ver versão do PHP
php -v
```

---

## 📊 EXTENSÕES NECESSÁRIAS PARA O INOGEST-ONE

| Extensão | Uso | Status |
|----------|-----|--------|
| **gd** | Geração de imagens, PDFs | ⚠️ Faltando |
| **zip** | Exportação de Excel | ⚠️ Faltando |
| **pdo_pgsql** | Conexão PostgreSQL | ✅ Necessário |
| **pgsql** | PostgreSQL | ✅ Necessário |
| **mbstring** | Strings multibyte | ✅ Necessário |
| **curl** | Requisições HTTP | ✅ Necessário |
| **fileinfo** | Detecção de tipo de arquivo | ✅ Necessário |
| **openssl** | Criptografia | ✅ Necessário |

---

## 🎯 PRÓXIMOS PASSOS

Após habilitar as extensões:

1. ✅ Reiniciar Apache
2. ✅ Executar `composer install`
3. ✅ Executar `php artisan migrate`
4. ✅ Testar o sistema

---

## 📞 SUPORTE

Se continuar com problemas:

1. Verifique se o `php.ini` correto foi editado (`php --ini`)
2. Verifique se o Apache foi reiniciado
3. Verifique se as DLLs das extensões existem em `C:\xampp\php\ext\`

---

**Após configurar, execute:**

```bash
composer install --ignore-platform-reqs
php artisan key:generate
php artisan migrate
```

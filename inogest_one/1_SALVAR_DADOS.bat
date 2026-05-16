@echo off
chcp 65001 > nul
color 0B
echo =======================================================
echo     NEXAONE BI - EXPORTAR ESTADO DO PROJECTO
echo =======================================================
echo.
echo A preparar salvaguarda completa dos dados actuais...
echo Este processo irá guardar a base de dados local para portabilidade.
echo.

:: Tentar encontrar o pg_dump automaticamente
set PG_PATH="C:\Program Files\PostgreSQL\18\bin\pg_dump.exe"
if not exist %PG_PATH% set PG_PATH="C:\Program Files\PostgreSQL\17\bin\pg_dump.exe"
if not exist %PG_PATH% set PG_PATH="C:\Program Files\PostgreSQL\16\bin\pg_dump.exe"
if not exist %PG_PATH% set PG_PATH="C:\Program Files\PostgreSQL\15\bin\pg_dump.exe"
if not exist %PG_PATH% set PG_PATH=pg_dump

set PGPASSWORD=O#dep2025
echo A exportar base de dados "inogest_one"...
%PG_PATH% -U postgres -h 127.0.0.1 -p 5432 -c --if-exists -F p -f "%~dp0dados_do_projecto.sql" inogest_one

echo.
if %errorlevel% neq 0 (
    color 0C
    echo [ERRO] Falha ao exportar a base de dados.
    echo Verifique se o PostgreSQL está em execução ou se a senha em .env mudou.
) else (
    echo [OK] Base de dados exportada com sucesso para "dados_do_projecto.sql".
    
    echo A limpar caches do Laravel para portabilidade...
    php artisan optimize:clear > nul
    
    color 0A
    echo.
    echo =======================================================
    echo    ESTADO GUARDADO COM SUCESSO NO NEXAONE BI
    echo =======================================================
    echo Agora pode copiar esta pasta para qualquer outro computador.
)
echo.
pause

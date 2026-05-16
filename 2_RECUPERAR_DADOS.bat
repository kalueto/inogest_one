@echo off
chcp 65001 > nul
color 0E
echo =======================================================
echo    NEXAONE BI - RECUPERAR ESTADO NESTE COMPUTADOR
echo =======================================================
echo.
echo ATENÇÃO: Esta acção irá substituir a base de dados LOCAL 
echo pelos dados guardados em "dados_do_projecto.sql".
echo.
set /p confirm="Deseja continuar? (S/N): "
if /i "%confirm%" neq "S" exit

echo.
echo A restaurar base de dados...

:: Tentar encontrar o psql automaticamente
set PSQL_PATH="C:\Program Files\PostgreSQL\18\bin\psql.exe"
if not exist %PSQL_PATH% set PSQL_PATH="C:\Program Files\PostgreSQL\17\bin\psql.exe"
if not exist %PSQL_PATH% set PSQL_PATH="C:\Program Files\PostgreSQL\16\bin\psql.exe"
if not exist %PSQL_PATH% set PSQL_PATH="C:\Program Files\PostgreSQL\15\bin\psql.exe"
if not exist %PSQL_PATH% set PSQL_PATH=psql

set PGPASSWORD=O#dep2025

:: Garantir que a base de dados existe ou recriá-la
%PSQL_PATH% -U postgres -h 127.0.0.1 -p 5432 -c "DROP DATABASE IF EXISTS inogest_one;"
%PSQL_PATH% -U postgres -h 127.0.0.1 -p 5432 -c "CREATE DATABASE inogest_one;"

:: Importar os dados
%PSQL_PATH% -U postgres -h 127.0.0.1 -p 5432 -d inogest_one -f "%~dp0dados_do_projecto.sql"

echo.
if %errorlevel% neq 0 (
    color 0C
    echo [ERRO] Falha ao recuperar os dados.
    echo Verifique se o PostgreSQL está instalado e se as credenciais coincidem.
) else (
    echo A limpar caches e a preparar ambiente...
    php artisan key:generate > nul
    php artisan optimize:clear > nul
    
    color 0A
    echo.
    echo =======================================================
    echo    RESTAURAÇÃO COMPLETA - NEXAONE BI PRONTO!
    echo =======================================================
    echo O projecto está agora no mesmo estado do computador original.
)
echo.
pause

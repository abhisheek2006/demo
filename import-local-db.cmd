@echo off
setlocal
cd /d "%~dp0"
set "XAMPP_MYSQL=D:\xampp\mysql"
if not exist "%XAMPP_MYSQL%\bin\mysql.exe" (
    echo XAMPP MariaDB client was not found at %XAMPP_MYSQL%.
    pause
    exit /b 1
)
"%XAMPP_MYSQL%\bin\mysql.exe" --connect-timeout=10 --protocol=tcp -h 127.0.0.1 -P 3307 -u root < "database\local-bootstrap.sql"
if errorlevel 1 (
    echo Database import failed. Make sure start-local-db.cmd is still running.
    pause
    exit /b 1
)
"%XAMPP_MYSQL%\bin\mysql.exe" --protocol=tcp -h 127.0.0.1 -P 3307 -u root -N -D swastihomoeo_local -e "SHOW TABLES" | findstr /x articles >nul
if errorlevel 1 (
    echo Import finished but the articles table was not found in swastihomoeo_local.
    pause
    exit /b 1
)
echo Database swastihomoeo_local and all tables including articles are ready.
pause

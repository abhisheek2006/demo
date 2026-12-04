@echo off
setlocal
cd /d "%~dp0"
set "XAMPP_MYSQL=D:\xampp\mysql"
if not exist "%XAMPP_MYSQL%\bin\mysqld.exe" (
    echo XAMPP MariaDB was not found at %XAMPP_MYSQL%.
    pause
    exit /b 1
)
if not exist "%~dp0storage\local-mariadb\my.ini" (
    "%XAMPP_MYSQL%\bin\mysql_install_db.exe" --datadir="%~dp0storage\local-mariadb" --port=3307 --default-user
    if errorlevel 1 (
        echo Could not initialize the local MariaDB data directory.
        pause
        exit /b 1
    )
)
"%XAMPP_MYSQL%\bin\mysqld.exe" --defaults-file="%~dp0storage\local-mariadb\my.ini" --basedir="%XAMPP_MYSQL%" --bind-address=127.0.0.1 --console
if errorlevel 1 (
    echo Local MariaDB stopped with an error. Review the messages above.
    pause
    exit /b 1
)

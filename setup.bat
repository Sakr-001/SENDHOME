@echo off
setlocal
cd /d "%~dp0"
if not exist artisan (echo Put setup.bat and the folders inside your Laravel project folder, next to the file named artisan. & goto :fail)

echo === 1. Checking tools ===
where php >nul 2>nul || (echo PHP not found. Add C:\xampp\php to PATH. & goto :fail)
where composer >nul 2>nul || (echo Composer not found. & goto :fail)
where npm >nul 2>nul || (echo Node.js not found. & goto :fail)
php -r "exit(version_compare(PHP_VERSION,'8.3.0','<')?1:0);" || (echo PHP 8.3 or newer is required. & goto :fail)
php -r "$m=array_filter(['pdo_mysql','pdo_sqlite','mbstring','openssl','fileinfo','curl','zip'],fn($x)=>!extension_loaded($x)); if($m){echo 'Enable in php.ini: '.implode(', ',$m).PHP_EOL; exit(1);}" || goto :fail

set "MYSQL=C:\xampp\mysql\bin\mysql.exe"
if not exist "%MYSQL%" (echo MySQL not found at %MYSQL% & goto :fail)
"%MYSQL%" -u root -e "CREATE DATABASE IF NOT EXISTS remittance_demo" || (echo Start MySQL in the XAMPP Control Panel. This script expects user root with no password. & goto :fail)

echo.
echo This RESETS all data in the database remittance_demo.
pause

echo === 2. Bootstrap and login ===
call composer require laravel/ui || goto :fail
call php artisan ui bootstrap --auth --no-interaction || goto :fail

echo === 3. Copying project files ===
xcopy overlay\* . /E /Y /I >nul || goto :fail

echo === 4. Settings and packages ===
if not exist .env (copy .env.example .env >nul & php artisan key:generate)
php tools\env.php || goto :fail
call npm install || goto :fail

echo === 5. Database and build ===
call php artisan optimize:clear || goto :fail
call php artisan migrate:fresh --seed --force || goto :fail
call npm run build || goto :fail

echo === 6. Tests ===
call php artisan test || goto :fail

echo.
echo ALL DONE. Opening http://127.0.0.1:8000/login  (password: password)
echo Keep this window open. Press Ctrl+C to stop the site.
start "" cmd /c "timeout /t 3 >nul & start http://127.0.0.1:8000/login"
php artisan serve
goto :eof

:fail
echo.
echo SETUP STOPPED. Send a screenshot of the messages above.
pause
exit /b 1

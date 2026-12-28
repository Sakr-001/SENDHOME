@echo off
setlocal
cd /d "%~dp0"
if not exist artisan (echo Put these files in your Laravel project folder, next to the file named artisan. & goto :fail)

echo This updates an already working project. Your database is NOT reset.
echo A copy of your current code is saved in backup-before-update
pause

for %%D in (app routes resources public tests) do (
  if not exist "backup-before-update\%%D" xcopy %%D "backup-before-update\%%D" /E /Y /I >nul
)
xcopy overlay\* . /E /Y /I >nul || goto :fail
if exist resources\views\layouts\demo.blade.php del resources\views\layouts\demo.blade.php

call php artisan optimize:clear || goto :fail
call npm run build || goto :fail
call php artisan test || goto :fail

echo.
echo ALL TESTS PASSED. Site: http://127.0.0.1:8000  (keep this window open)
call php artisan serve
goto :eof

:fail
echo.
echo UPDATE STOPPED. Send a screenshot of the messages above.
pause
exit /b 1

@echo off
title CertiNDT - Server
color 0A
echo.
echo  ============================================
echo    CertiNDT - PT Sarana Quality Teknik
echo    Starting Laravel Development Server...
echo  ============================================
echo.
echo  URL: http://127.0.0.1:8000
echo.
cd /d d:\CertiNDT
php artisan serve
pause

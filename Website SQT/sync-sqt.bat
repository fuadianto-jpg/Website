@echo off
title Sync & Deploy Website SQT
powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0..\sync-deploy.ps1" -TargetPath "Website SQT" -Label "Website SQT"
echo.
pause

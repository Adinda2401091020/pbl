@echo off
REM Import database with plain text passwords
cd /d C:\xampp\mysql\bin\
mysql.exe -u root < "C:\xampp\htdocs\pbl_sigmapnp\database.sql"
pause

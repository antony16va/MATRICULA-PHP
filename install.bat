@echo off
echo Importando base de datos...
"C:\xampp\mysql\bin\mysql.exe" -u root < "database\schema.sql"
echo.
echo Base de datos importada correctamente!
echo.
echo Usuarios de prueba:
echo - Admin: admin@unfv.edu.pe / password
echo - Docente: docente@unfv.edu.pe / password
echo - Alumno: estudiante@unfv.edu.pe / password
echo.
pause

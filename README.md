# Sistema de Gestión Psicológica (SGPS) – IESTP "Túpac Amaru"

Plataforma web monolítica en Laravel para la gestión de citas, padrón institucional, seguimiento clínico confidencial (AES-256) y reporte de casos en el Área de Psicología y Tutoría del I.E.S.T.P. "Túpac Amaru" – Cusco.

## Tecnologías
- PHP 8.3+ y Laravel
- PostgreSQL
- Blade + Tailwind CSS (CDN) + Alpine.js (CDN)

## Roles del Sistema
1. **Psicólogo (Administrador):** Gestión total (agenda, padrón CSV, usuarios, casos reportados, historias clínicas cifradas y reportes).
2. **Docente:** Reserva de citas propias y reporte/derivación de casos estudiantiles.
3. **Estudiante (Carrera y CBT):** Reserva de citas propias y reporte de casos de compañeros.

## Instalación Local (Laragon)
1. `git clone https://github.com/jquispe251ds23-boop/sgps-tupac.git`
2. `cd sgps-tupac`
3. `composer install`
4. `copy .env.example .env` *(completar `DB_PASSWORD` de PostgreSQL)*
5. `php artisan key:generate`
6. Crear la base de datos `sgps_tupac` en PostgreSQL (pgAdmin o consola SQL)
7. `php artisan migrate`
8. `php artisan serve`

Autor: Juan Carlos Quispe Cusihuaman
       Luis Ruben Apaza Condori


# Sistema de Gestión Psicológica (SGPS) – IESTP "Túpac Amaru"

Plataforma web monolítica en Laravel 13 para la gestión de citas, padrón institucional (CSV), seguimiento clínico confidencial (AES-256), actividades grupales, derivación de casos y reportes PDF/CSV para el Área de Psicología y Tutoría del I.E.S.T.P. "Túpac Amaru" – Cusco.

## Requisitos
- PHP 8.3 o superior con extensiones `pdo_pgsql` y `pgsql`
- Composer 2 y PostgreSQL

## Instalación Local (Laragon)
1. Descomprimir el proyecto en `C:\laragon\www\sgps_tupac` y entrar a la carpeta.
2. Si no incluye `vendor/`, ejecutar: `composer install`
3. Copiar configuración: `copy .env.example .env` (completar `DB_PASSWORD` de PostgreSQL)
4. Generar clave de cifrado: `php artisan key:generate`
5. Crear la base de datos `sgps_tupac` en PostgreSQL
6. Ejecutar migraciones y datos iniciales: `php artisan migrate --seed`
7. Levantar servidor: `php artisan serve`

## Credenciales de Prueba (Seeder Inicial)
- **Psicólogo (Admin):** `psicologia@istta.edu.pe` / `password123` (Lic. David Tisoc)
- **Estudiante:** `72459102@istta.edu.pe` / `password123`
- **Docente:** `23948120@istta.edu.pe` / `password123`
- **Estudiante:** `lapazacondori251ds10@istta.edu.pe` / `luis1234`

## Enlace de Repositorio GitHub
- https://github.com/jquispe251ds23-boop/sgps-tupac
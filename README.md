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
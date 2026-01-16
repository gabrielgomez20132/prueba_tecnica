# Prueba Backend

## Requisitos
- Docker y Docker Compose

## Instalación
1. Clonar el repositorio.
2. Copiar el entorno: `cp .env.example .env`
3. Levantar servicios: `docker-compose up -d --build`
4. Instalar dependencias: `docker-compose exec app composer install`
5. Ejecutar migraciones y seeders: `docker-compose exec app php artisan migrate --seed`
6. Generar Swagger: `docker-compose exec app php artisan l5-swagger:generate`

## Documentación
Acceder a: http://localhost:8000/api/documentation
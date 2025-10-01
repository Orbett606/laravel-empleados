# Sistema de Empleados – Laravel + Vue + Inertia.js

## 🧩 Descripción
Aplicación CRUD desarrollada en Laravel 10 con Vue 3 e Inertia.js, 
que permite listar, filtrar y visualizar detalles de empleados.

## ⚙️ Características
- Autenticación con Laravel Breeze
- Registro restringido a dominio @tessi.com
- CRUD de empleados desde archivo JSON
- API REST por rango salarial (`/api/empleados?min=1000&max=5000`)
- UI moderna con Vue e Inertia
- Pruebas automáticas con Pest y PHPUnit

## 🚀 Instalación
```bash
git clone https://github.com/Orbett606/laravel-empleados/tree/main
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve

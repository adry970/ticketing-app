# TicketApp
Sistema de soporte técnico interno hecho con Laravel + Vue.js para la materia de Programación IV. La idea es simple: cuando alguien en una empresa tiene un problema técnico, abre un ticket, un agente lo revisa y lo resuelve. Todo queda registrado.
## ¿Qué puede hacer el sistema?

Depende del rol con el que entres:
- **Administrador**: ve todo, gestiona usuarios y reportes
- **Agente**: asigna tickets al equipo de soporte
- **Soporte técnico**: atiende los tickets que le asignan
- **Cliente**: crea tickets y hace seguimiento de sus problemas
- 
# Lo que se necesita para correrlo
- [Laragon](https://laragon.net) (incluye PHP, MySQL y Apache)
- [Node.js LTS](https://nodejs.org)
- Composer (viene con Laragon)

# Cómo instalarlo
**1. Clonar el repositorio**
```bash
git clone https://github.com/adry970/ticketing-app.git
cd ticketing-app
```
**2. Instalar dependencias**
```bash
composer install
npm install --legacy-peer-deps
```
**3. Configurar el entorno**
```bash
copy .env.example .env
php artisan key:generate
```
Abre el `.env` y cambia esto:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ticketing_db
DB_USERNAME=root
DB_PASSWORD=
```
> Crea la base de datos `ticketing_db` en phpMyAdmin antes de continuar.
**4. Instalar Sanctum**
```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```
**5. Migrar y cargar datos de prueba**
```bash
php artisan migrate:fresh --seed
```
**6. Correr el proyecto**
```bash
php artisan serve    
npm run dev
```
Abre el navegador en `http://127.0.0.1:8000`
# Usuarios de prueba
Todos usan la contraseña `password`
| Usuario |           Nombre           | Rol |
| `admin` | Admin General | Administrador |
| `carlos.mendoza` | Carlos Mendoza | Agente |
| `ana.torres` | Ana Torres | Soporte |
| `juan.perez` | Juan Pérez | Cliente |

# Tecnologías usadas
- **Laravel 11** — backend y API REST
- **Vue.js 3** — interfaz de usuario
- **Laravel Sanctum** — autenticación con tokens
- **MySQL** — base de datos
- **Vite** — compilación del frontend
- 
# Equipo
Proyecto final de Programación IV
- Adriana Gallardo
- Alejandro Fernandez
- Adrian Calizaya

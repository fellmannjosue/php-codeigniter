# Hola Mundo · CodeIgniter 4 (framework real)

Portal del framework **CodeIgniter 4** (creado con `composer create-project codeigniter4/appstarter`),
parte de una serie de 9 portales "Hola Mundo" con un **cuadro comparativo** común.

> Tipo: **framework real**. Controlador (`app/Controllers/Home.php`), vista (`app/Views/page.php`),
> ruta `/api` y validación reales de CI4. 5 funciones (mezcla) + tabla comparativa de los 9.

## Local
```bash
composer install
php spark serve
# http://localhost:8080  y  /api
```
## Docker
```bash
docker build -t php-codeigniter . && docker run -p 8080:80 php-codeigniter
```
Coolify: Build Pack **Dockerfile**, puerto **80**.

# README

## News App - Laravel Starter Kit

Este proyecto es una aplicación web desarrollada con [Laravel](https://laravel.com/), utilizando el Starter Kit oficial de Livewire. Está diseñada para la gestión y publicación de noticias, permitiendo la creación de anuncios y categorías, así como la autenticación de usuarios.

### Características principales

- **Framework:** Laravel 12.x
- **Frontend:** Livewire Flux, TailwindCSS, Vite
- **Gestión de noticias:** Crear, listar y visualizar anuncios/noticias.
- **Gestión de categorías:** Crear y administrar categorías para clasificar las noticias.
- **Autenticación:** Registro, inicio de sesión, recuperación y restablecimiento de contraseña.
- **Internacionalización:** Soporte para español e inglés.
- **Integración con servicios externos:** Google, Slack, AWS SES, entre otros.
- **Pruebas:** PHPUnit para pruebas unitarias y de integración.
- **Despliegue sencillo:** Compatible con Laravel Cloud y otros proveedores.

### Estructura del proyecto

- `app/`: Lógica de la aplicación (Livewire, modelos, controladores, proveedores).
- `resources/views/`: Vistas Blade y componentes Livewire.
- `routes/`: Definición de rutas web y de consola.
- `config/`: Archivos de configuración.
- `database/`: Migraciones y fábricas.
- `public/`: Archivos públicos y punto de entrada (`index.php`).
- `tests/`: Pruebas unitarias y funcionales.

### Instalación

1. Clona el repositorio.
2. Copia `.env.example` a `.env` y configura tus variables de entorno.
3. Instala dependencias:
    ```sh
    composer install
    npm install
    ```
4. Genera la clave de la aplicación:
    ```sh
    php artisan key:generate
    ```
5. Ejecuta migraciones:
    ```sh
    php artisan migrate
    ```
6. Compila los assets:
    ```sh
    npm run build
    ```
7. Inicia el servidor de desarrollo:
    ```sh
    php artisan serve
    ```

### Pruebas

Ejecuta las pruebas con PHPUnit:
```sh
./vendor/bin/phpunit
```

### Licencia

Este proyecto está bajo la licencia MIT.

---

Para más información, consulta la [documentación oficial de Laravel](https://laravel.com/docs) y [Livewire](https://livewire.laravel.com/).
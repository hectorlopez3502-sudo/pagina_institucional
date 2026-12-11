# Página Web Institucional - Gotitas del Saber

Página informativa del Instituto Gotitas del Saber desarrollada con **React.js** en el frontend y **Laravel (PHP)** en el backend.

El contenido no se guarda en base de datos: Laravel lo entrega mediante rutas que devuelven JSON y React lo muestra en la página.

## Secciones

- Inicio (imagen principal y descripción)
- Menú de navegación
- Institucional (misión, visión e historia)
- Oferta académica (en una pestaña aparte, con imagen y descripción de cada carrera)
- Galería
- Contacto (dirección, teléfono y correo)

## Requisitos

- PHP 8.4 o superior
- Composer
- Node.js y NPM

## Instalación

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

## Ejecución

En dos terminales:

```bash
php artisan serve
```

```bash
npm run dev
```

Luego abrir http://localhost:8000

## Rutas del backend

| Método | Ruta | Descripción |
|--------|------|-------------|
| GET | `/` | Vista principal que carga React |
| GET | `/oferta` | Página de la oferta académica |
| GET | `/api/inicio` | Datos generales de la institución |
| GET | `/api/institucional` | Misión, visión e historia |
| GET | `/api/carreras` | Lista de carreras |
| GET | `/api/galeria` | Imágenes de la galería |
| GET | `/api/contacto` | Información de contacto |

## Estructura principal

```
app/
  Http/Controllers/InstitucionController.php
  Services/InformacionInstitucional.php
routes/web.php
resources/
  views/institucion/index.blade.php
  js/
    main.jsx
    App.jsx
    components/
      Navegacion.jsx
      Inicio.jsx
      Institucional.jsx
      OfertaAcademica.jsx
      Galeria.jsx
      Contacto.jsx
  css/app.css
```

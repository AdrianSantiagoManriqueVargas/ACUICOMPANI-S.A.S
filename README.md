# ACUICOMPANI S.A.S. — Plataforma Web & Catálogo B2B

<p align="center">
  <img src="public/favicon.svg" width="90" alt="Acuicompani Logo">
</p>

<p align="center">
  <strong>Genética y Tecnología Acuícola</strong><br>
  Plataforma web corporativa y catálogo técnico de infraestructura hídrica, tanques tipo australiano (armotanques) y estanques en geomembrana para los sectores acuícola y agrícola en Colombia.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.5+-777BB4?style=flat&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/Laravel-11.x-FF2D20?style=flat&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/TailwindCSS-v4-06B6D4?style=flat&logo=tailwindcss&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/MySQL-8.0+-4479A1?style=flat&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Status-Production%20Ready-success" alt="Status">
</p>

---

## 📌 Descripción del Proyecto

Plataforma digital desarrollada a medida para **ACUICOMPANI S.A.S.** (NIT 901152877-2, Sabana de Torres, Santander). Proporciona una vitrina comercial B2B de alta conversión para productores agropecuarios e ingenieros acuícolas, respaldada por un panel de administración (CMS) autónomo para la gestión del catálogo.

### Características Principales:

* **Catálogo Técnico Oficial:** Especificaciones de ingeniería basadas en normas NSR-10 y AWWA D103-97. Clasificado en:
  * *Tanques Tipo Australiano (Armotanques):* 1, 2, 3 y 4 anillos en lámina corrugada galvanizada (desde 4.500 L hasta 338.900 L).
  * *Estanques en Platina y Geomembrana HDPE:* Estructuras circulares modulares para piscicultura intensiva (desde 3 m hasta 16 m de diámetro).
* **Fichas Técnicas & Conversión WhatsApp:** Tabla interactiva de capacidades en litros y diámetros en metros, con botón directo de cotización con mensaje predeterminado.
* **Panel de Control CMS:**
  * Métricas y KPIs de inventario en tiempo real.
  * CRUD completo de Categorías y Productos con previsualización en dos columnas (estilo CMS Shopify).
  * Gestión en línea de medidas y capacidades técnicas.
  * Módulo autónomo de **Mi Perfil y Seguridad** para actualización de credenciales por parte del cliente.
* **Experiencia de Usuario (UX) B2B:**
  * Navegación con *View Transitions* nativas (transición fluida entre páginas sin recargas secas).
  * Menú responsive con cajón móvil deslizante nativo sin dependencias pesadas.
  * Botón flotante dinámico de desplazamiento suave al inicio (*Scroll-to-top*).
  * Página de error 404 personalizada con redirección guiada.
  * Metadatos *Open Graph* para previsualización enriquecida al compartir enlaces por WhatsApp y redes sociales.
* **Arquitectura de Software & Seguridad:**
  * Principios SOLID y uso de *Form Requests* con tipado estricto (`mimes`, rangos numéricos y atributos en español).
  * `ImagenService` blindado contra *Path Traversal* y con creación automática de directorios (`0755`).
  * Hooks Eloquent `deleting` en modelos para eliminación autónoma de archivos físicos (cero acumulación de imágenes huérfanas).
  * Separación estricta de responsabilidades: cero PHP en vistas Blade, estilos en `public/css/custom.css` y lógica en `public/js/main.js`.

---

## 🛠️ Stack Tecnológico

* **Backend:** PHP 8.5, Laravel Framework (Eloquent ORM, Blade Engine, Artisan CLI).
* **Base de Datos:** MySQL / MariaDB (Relaciones relacionales con integridad referencial y cascading seguro).
* **Frontend:** Tailwind CSS v4, HTML5 Semántico, Vanilla JavaScript (ES6+ modular).
* **Servidor Local / Producción:** Laravel Herd (Windows) / Nginx o Apache en Hostinger.

---

## 🚀 Instalación y Puesta en Marcha Local

### 1. Clonar el repositorio
```bash
git clone https://github.com/AdrianSantiagoManriqueVargas/ACUICOMPANI-S.A.S.git
cd ACUICOMPANI-S.A.S
```

### 2. Instalar dependencias de PHP
```bash
composer install
```

### 3. Configurar entorno
Copiar el archivo de entorno y generar la clave de aplicación:
```bash
cp .env.example .env
php artisan key:generate
```

Configurar las credenciales de base de datos en `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=acuicompani
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Ejecutar migraciones y poblar el catálogo oficial
```bash
php artisan migrate
php artisan db:seed --class=AdminUserSeeder
php artisan db:seed --class=CatalogoOficialSeeder
```

### 5. Iniciar el servidor local
Si utilizas **Laravel Herd**, el sitio estará disponible automáticamente en `http://acuicompani.test`.
Si utilizas el servidor embebido:
```bash
php artisan serve
```

---

## 📂 Estructura Principal del Proyecto

```text
acuicompani/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/             # Dashboard, Categorías, Productos, Medidas, Perfil
│   │   │   ├── Auth/              # Login y gestión de sesiones con rate-limiting
│   │   │   └── CatalogoController # Consultas optimizadas del catálogo público
│   │   └── Requests/Admin/        # FormRequests con validación estricta y mimes
│   ├── Models/                    # Categoria, Producto, Medida (con hooks deleting)
│   └── Services/
│       └── ImagenService.php      # Manejo seguro de subida y borrado de archivos
├── database/
│   ├── migrations/                # Esquema de tablas con foreign keys
│   └── seeders/
│       ├── AdminUserSeeder.php    # Credenciales iniciales del administrador
│       └── CatalogoOficialSeeder  # Poblado del catálogo técnico del cliente
├── public/
│   ├── css/custom.css             # View Transitions y estilos corporativos
│   ├── js/main.js                 # Lógica del botón flotante y menú móvil
│   └── favicon.svg                # Favicon vectorial con marca oficial
└── resources/
    └── views/
        ├── admin/                 # Vistas del panel CMS y perfil de usuario
        ├── catalogo/              # Listados y fichas técnicas de productos
        ├── errors/404.blade.php   # Vista corporativa de error
        ├── layouts/               # Plantillas base (app y admin)
        └── partials/              # Header responsive y footer declarativo
```

---

## 🔒 Consideraciones para Producción (Hostinger)

Al desplegar en el servidor de producción:
1. Establecer `APP_ENV=production` y `APP_DEBUG=false` en el archivo `.env`.
2. Verificar permisos `0755` en el directorio `public/images/`.
3. Ejecutar los comandos de optimización en caché:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

---

## 👤 Autor & Desarrollador

* **Adrián Santiago Manrique Vargas** — *Desarrollo Full Stack & Arquitectura*
* **Empresa:** ACUICOMPANI S.A.S. (Sabana de Torres, Santander, Colombia)
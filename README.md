# SIMM — Sistema de Gestión de Consultores Immunotec

**SIMM** es un CRM web profesional diseñado para consultores de Immunotec. Permite registrar, clasificar y hacer seguimiento de prospectos, clientes y afiliados, gestionar protocolos de productos, registrar ventas, y organizar material multimedia, sin depender de la API de WhatsApp.

---

## Requisitos

| Herramienta | Versión mínima |
|---|---|
| PHP | 8.0+ |
| Laravel | 8.x |
| MySQL / MariaDB | 10.4+ |
| Composer | 2.x |
| Node.js (opcional) | 16+ |

> Este proyecto está configurado para **XAMPP en Windows**. También funciona en Linux/Mac con ajustes de path.

> **Extensiones PHP requeridas:** `mbstring`, `pdo_mysql`, `fileinfo`, `gd` o `imagick` (para subida de imágenes).
> En XAMPP: activa estas extensiones en `php.ini` descomentando las líneas correspondientes (quita el `;` inicial).

---

## Instalación rápida (XAMPP)

### 1. Clonar o copiar el proyecto

```
Ruta recomendada: C:\xampp\htdocs\SistemaWsp\simm\
```

### 2. Instalar dependencias

```bash
cd C:\xampp\htdocs\SistemaWsp\simm
composer install
```

### 3. Configurar entorno

```bash
copy .env.example .env
php artisan key:generate
```

Edita `.env` con tus datos:

```env
APP_NAME=SIMM
APP_URL=http://localhost/SistemaWsp/simm/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=simm_crm
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Crear base de datos

En phpMyAdmin o MySQL CLI:

```sql
CREATE DATABASE simm_crm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Ejecutar migraciones y seeders

```bash
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
```

> `storage:link` crea un enlace simbólico `public/storage` → `storage/app/public`. Es **obligatorio** para que las imágenes subidas sean accesibles desde el navegador. Solo se ejecuta una vez.

### 6. Acceder al sistema

Abre en tu navegador:
```
http://localhost/SistemaWsp/simm/public
```

---

## Credenciales de acceso demo

| Rol | Email | Contraseña | Permisos |
|---|---|---|---|
| **Administrador** | `admin@simm.local` | `simm2024` | Acceso total al sistema |
| **Consultor** | `consultor@simm.local` | `simm2024` | Solo sus propios contactos y ventas |

> **Importante:** Cambia estas contraseñas inmediatamente en entornos de producción.
> Puedes hacerlo en: `Usuarios > Editar usuario`.

---

## Módulos del sistema

| Módulo | Descripción |
|---|---|
| **Dashboard** | Métricas, alertas de seguimiento y resumen del día |
| **Contactos** | CRUD completo con ficha detallada, estados e historial |
| **Registro Inteligente** | Pega un texto libre y el sistema extrae datos automáticamente |
| **Seguimientos** | Agenda de seguimientos con vista hoy / vencidos / próximos |
| **Ventas** | Registro de ventas con cálculo de VP/VC y tipos de precio |
| **Productos** | Catálogo con precios normal, cliente y consultor + imagen |
| **Protocolos** | Fases mañana/tarde/noche con cantidades exactas por producto + imagen |
| **Promociones** | Paquetes y promociones con VP, VC y sugerencias automáticas + imagen |
| **Multimedia** | Galería de imágenes, PDFs, videos y testimonios |
| **Reportes** | Contactos, ventas, condiciones de salud, alertas de agotamiento |
| **Usuarios** | Gestión de consultores y administradores (solo admin) |

## Funcionalidades adicionales

### Modo Oscuro
El sistema incluye modo oscuro completo. Para activarlo:
- Clic en el ícono **luna** (🌙) en la barra superior derecha.
- La preferencia se guarda automáticamente en el navegador (`localStorage`).
- No requiere recargar la página.

### Imágenes en Productos, Protocolos y Promociones
- Sube una imagen JPG/PNG/WebP (máx. 2 MB) desde el formulario de creación o edición.
- La imagen aparece como thumbnail en el listado y como banner en la vista de detalle.
- Al reemplazar una imagen, la anterior se elimina automáticamente del storage.
- Requiere `php artisan storage:link` ejecutado al menos una vez.

### Compartir por WhatsApp
- Cada vista de detalle (Productos, Protocolos, Promociones, Multimedia) incluye botones de **Compartir**.
- **WhatsApp**: genera un enlace `wa.me` con texto preformateado (nombre, beneficios, precios, etc.).
- **Copiar**: copia el texto al portapapeles con un clic.
- **Compartir nativo**: en dispositivos móviles que soporten la Web Share API, aparece un botón adicional.

---

## Roles y permisos

### Administrador
- Ve todos los contactos, ventas, reportes y usuarios del sistema
- Puede gestionar productos, protocolos, promociones y multimedia
- Accede a reportes globales por fecha y consultor

### Consultor
- Ve **solo sus propios** contactos, ventas y seguimientos
- Puede registrar nuevos contactos, ventas y seguimientos
- Puede usar multimedia y consultar promociones
- Sus reportes muestran únicamente sus propios datos

---

## Reglas de negocio importantes

- Cada consultor **solo ve sus propios clientes** (el administrador ve todo)
- Los protocolos siempre registran **mañana, tarde y noche** con cantidades exactas
- Las promociones se filtran por tipo de contacto y VP acumulado
- El sistema calcula automáticamente el **agotamiento de productos** según el protocolo
- Los precios de venta aplican el tipo: **normal**, **cliente (-25%)**, **consultor (-30%)**

---

## Estructura del proyecto

```
simm/
├── app/
│   ├── Http/Controllers/     # Controladores de cada módulo
│   ├── Models/               # Modelos Eloquent
│   └── Services/             # SmartTextParser (registro inteligente)
├── database/
│   ├── migrations/           # Estructura de la base de datos
│   └── seeders/              # Datos iniciales (roles, productos, protocolos)
├── resources/
│   └── views/                # Vistas Blade (por módulo)
│       ├── layouts/          # Layout principal con sidebar
│       ├── contacts/         # Ficha de contacto, índice, importación
│       ├── products/         # Catálogo de productos
│       ├── protocols/        # Protocolos con fases y horarios
│       ├── promotions/       # Promociones y paquetes
│       ├── sales/            # Registro de ventas
│       ├── followups/        # Seguimientos
│       ├── multimedia/       # Galería multimedia
│       ├── reports/          # Reportes y alertas
│       └── users/            # Gestión de usuarios
└── routes/
    └── web.php               # Todas las rutas del sistema
```

---

## Datos de ejemplo incluidos (seeders)

- **2 usuarios**: Admin + Consultor demo
- **7 productos**: Immunocal Azul, Platinum, Sport, Optimizer, Probio, Omega Gen V, Performance
- **3 protocolos**: Iniciación, Oncología Platinum, Diabetes Metabólico
- **3 promociones**: Pack Bienvenida, Defensas Plenas, Kit Consultor Platinum
- **Catálogos**: Estados de contacto, tipos, niveles de interés, condiciones de salud, categorías multimedia

---

## Configuración adicional

### Enlace de storage (imágenes subidas)

```bash
php artisan storage:link
```

### Limpiar caché en producción

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Variables .env importantes

```env
APP_DEBUG=false          # Desactivar en producción
APP_URL=https://tudominio.com

MAIL_MAILER=smtp         # Para notificaciones por correo (opcional)
MAIL_HOST=smtp.tuproveedor.com
MAIL_USERNAME=tu@correo.com
MAIL_PASSWORD=contraseña
```

---

## Soporte y notas técnicas

- El **registro inteligente por texto** usa reglas y expresiones regulares (sin IA pagada). La arquitectura está preparada para integrar un modelo de lenguaje en el futuro.
- Las **alertas de agotamiento** se calculan al asignar un protocolo. Se recomiendan 7 días de anticipación (configurable en `Settings`).
- No hay integración con WhatsApp API. El sistema es 100% manual y no requiere servicios de terceros.

---

*SIMM v1.0 — CRM para consultores Immunotec*

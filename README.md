# Gestion Admin

Sistema de administración para gestionar inventario, mantenimiento y ventas.

## Descripción

Gestion Admin es una aplicación web desarrollada en PHP que permite administrar múltiples módulos de negocio de manera centralizada. Utiliza sesiones para autenticación y almacenamiento de datos en sesión del servidor.

## Requisitos

- Apache 2.4 o superior
- PHP 8.2 o superior
- XAMPP (recomendado para desarrollo local)

## Instalación

1. Clonar o descargar los archivos en la carpeta `htdocs` de XAMPP:
   ```
   C:\xampp\htdocs\jacinta
   ```

2. Asegurar que la estructura de carpetas sea correcta:
   ```
   jacinta/
   ├── index.php
   ├── login.php
   ├── logout.php
   ├── schemas.sql
   ├── assets/
   │   └── styles.css
   └── includes/
       ├── config.php
       └── data.php
   ```

3. Iniciar Apache y MySQL desde el panel de control de XAMPP.

## Uso

### Acceso a la Aplicación

1. Abrir navegador y acceder a:
   ```
   http://localhost/jacinta/login.php
   ```

2. Credenciales por defecto (demostración):
   - Usuario: `admin`
   - Contraseña: `admin123`

3. Después de autenticarse, acceder al panel principal:
   ```
   http://localhost/jacinta/index.php
   ```

### Módulos Disponibles

La aplicación incluye los siguientes módulos:

- **Panel Principal**: Dashboard con estadísticas generales
- **Categorías**: Administración de categorías de productos
- **Productos**: CRUD de productos con relación a categorías
- **Almacenes**: Gestión de ubicaciones de almacenamiento
- **Stock**: Control de inventario por producto y almacén
- **Clientes**: Base de datos de clientes
- **Empleados**: Información del personal
- **Ventas**: Registro de transacciones
- **Detalle de Ventas**: Detalles específicos de cada venta
- **Pagos**: Registro de pagos realizados
- **Mantenimiento**: Historial de mantenimiento de equipos
- **Proveedores**: Gestión de proveedores
- **Compras**: Registro de compras a proveedores

## Funcionalidades

- Autenticación de usuarios
- Gestión de datos mediante sesiones
- Relaciones entre módulos
- Operaciones CRUD (Crear, Leer, Actualizar, Eliminar)
- Interfaz responsiva con CSS personalizado
- Validación de datos en formularios

## Archivos Principales

### index.php
Página principal del panel de administración. Requiere autenticación.

### login.php
Página de login con validación de credenciales.

### logout.php
Cierra la sesión del usuario.

### includes/config.php
Configuración general de la aplicación:
- Datos de conexión a base de datos (si aplica)
- Nombre de la aplicación
- Otros parámetros globales

### includes/data.php
Funciones para manejar datos:
- `init_demo_data()`: Inicializa datos de demostración
- `get_modules()`: Retorna definición de módulos
- `get_records()`: Obtiene registros de un módulo
- `save_records()`: Guarda registros de un módulo
- `get_next_id()`: Obtiene el siguiente ID disponible
- `get_relation_options()`: Obtiene opciones de relaciones
- `map_relation_label()`: Convierte IDs a etiquetas de relaciones

### assets/styles.css
Estilos CSS de la aplicación con tema oscuro.

## Estructura de Datos

Los datos se almacenan en sesión (`$_SESSION['data']`) con la siguiente estructura:

```php
$_SESSION['data'] = [
    'categorias' => [...],
    'productos' => [...],
    'almacenes' => [...],
    'stock' => [...],
    'clientes' => [...],
    'empleados' => [...],
    'ventas' => [...],
    'detalle_ventas' => [...],
    'pagos' => [...],
    'mantenimiento_equipos' => [...],
    'proveedores' => [...],
    'compras' => [...],
]
```

## Notas Importantes

- Los datos se almacenan en sesión y se perderán al cerrar el navegador o terminar la sesión.
- Este es un sistema de demostración sin base de datos persistente.
- Para producción, se recomienda migrar a una base de datos real (MySQL, PostgreSQL, etc.).
- Las credenciales son solo para demostración. En producción, implementar autenticación segura.

## Desarrollo Futuro

Posibles mejoras:
- Integración con base de datos MySQL o PostgreSQL
- Sistema de permisos y roles más avanzado
- Auditoría de cambios
- Exportación de reportes
- API REST
- Interfaz de usuario mejorada

## Troubleshooting

### Pantalla en blanco en index.php
1. Verificar que los archivos `includes/config.php` y `includes/data.php` no estén vacíos.
2. Revisar los logs de Apache en `C:\xampp\apache\logs\error.log`.
3. Activar `display_errors` en PHP para ver los errores.

### No se carga el CSS
1. Verificar que la carpeta `assets/` tenga el archivo `styles.css`.
2. Comprobar las rutas en las etiquetas `<link>` del HTML.
3. Limpiar la caché del navegador (Ctrl + Shift + Supr).

### Error de sesión
1. Asegurar que PHP está correctamente instalado y configurado.
2. Verificar que la carpeta de sesiones de PHP tiene permisos de escritura.
3. Reiniciar Apache desde el panel de control de XAMPP.

## Licencia

Este proyecto es de demostración educativa.

## Contacto

Para preguntas o soporte, contactar al desarrollador.

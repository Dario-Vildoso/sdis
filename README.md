# SDIS

SDIS es una aplicación web para administrar formularios de captura y consultar información periódica de establecimientos. Los datos se organizan por sistema, gestión, formulario, periodo y variable; los reportes permiten analizarlos por red, municipio y establecimiento.

## Funcionamiento

1. **Configuración:** los usuarios con permisos de administración mantienen los sistemas, gestiones, redes, municipios y establecimientos.

![Inicio](./public/assets/img/readme/AdminSettings.png)

2. **Preparación de formularios:** se crean formularios y periodos, y se les asignan variables, subvariables, cabeceras y los establecimientos que deben responder.

![Forms](./public/assets/img/readme/VariableCreation.png)

3. **Captura:** cada establecimiento accede a los formularios y periodos que tiene asignados, registra sus valores y los guarda. También puede indicar que no tuvo producción para el periodo.

![Collect](./public/assets/img/readme/FillFormH.png)
![Collect](./public/assets/img/readme/FillFormV.png)

4. **Consulta y análisis:** los usuarios autorizados filtran reportes por formulario, variable, rango de periodos y ámbito geográfico. Los reportes consolidados muestran los datos capturados y pueden exportarse a Excel.

![Reports](./public/assets/img/readme/ReportConfig.png)
![Reports](./public/assets/img/readme/Report1.png)
![Reports](./public/assets/img/readme/Report2.png)
![Reports](./public/assets/img/readme/Report3.png)
![Reports](./public/assets/img/readme/Report4.png)

## Funcionalidades principales

- Gestión de usuarios, roles y permisos.
- Organización de establecimientos por redes y municipios, y asignación de ámbitos de acceso.
- Administración de formularios, gestiones, periodos y estructura de variables.
- Captura y actualización de datos por establecimiento y periodo.
- Reportes tabulares y tipo tabla dinámica, con filtros para consolidar información.
- Exportación de información a Excel.

El acceso a las pantallas y acciones se controla mediante autenticación y permisos. Los datos y opciones disponibles en captura y reportes dependen del sistema y del ámbito asignado al usuario.

## Tecnologías

- PHP 8.2 o superior
- Laravel 12
- Node.js y npm para compilar los recursos del frontend
- Una base de datos configurada para Laravel

## Instalación local

1. Instala las dependencias de PHP:

   ```bash
   composer install
   ```

2. Crea el archivo de entorno a partir de la plantilla y configura la conexión a la base de datos:

   ```bash
   cp .env.example .env
   ```

   En Windows, también puedes copiar `.env.example` y nombrar la copia `.env`.

3. Genera la clave de la aplicación y crea las tablas:

   ```bash
   php artisan key:generate
   php artisan migrate
   ```

4. Instala y compila los recursos del frontend:

   ```bash
   npm install
   npm run build
   ```

5. Inicia el servidor de desarrollo:

   ```bash
   php artisan serve
   ```

Para desarrollar con recarga de recursos, ejecuta `npm run dev` en otra terminal.

## Pruebas

Ejecuta la suite de pruebas configurada en el proyecto con:

```bash
php artisan test
```

## Despliegue de demo en Render

1. Sube el proyecto a un repositorio Git y crea en Render una base PostgreSQL y un Web Service conectado a ese repositorio.
2. Elige Docker como entorno y usa el Dockerfile de la raiz. El contenedor compila los recursos, ejecuta las migraciones y escucha en el puerto 10000.
3. Configura estas variables en el Web Service:

   - APP_NAME=SDIS
   - APP_ENV=production
   - APP_DEBUG=false
   - APP_KEY: genera una clave con php artisan key:generate --show y guardala en Render.
   - APP_URL y ASSET_URL: el origen HTTPS asignado por Render, por ejemplo `https://sdis-q1x8.onrender.com`; no agregues `/login` ni otra ruta.
   - DB_CONNECTION=pgsql
   - DATABASE_URL: la URL interna de la base PostgreSQL de Render.
   - SESSION_DRIVER=database, CACHE_STORE=database y QUEUE_CONNECTION=database
   - SESSION_SECURE_COOKIE=true; deja SESSION_DOMAIN sin configurar para el subdominio onrender.com.
   - SEED_DEMO_DATA=true para cargar los datos iniciales de ejemplo.

   Conserva el mismo `APP_KEY` entre despliegues. Laravel lo usa para proteger la cookie de sesión; cambiarlo invalida las sesiones existentes. Si el login devuelve `419 Page Expired`, confirma también que `DATABASE_URL` apunta a la base activa, que las migraciones terminaron y que `SESSION_DOMAIN` está vacío (no pongas el esquema `https://` ni una ruta ahí). Después de corregir las variables, elimina las cookies del sitio y vuelve a iniciar sesión.

4. Para crear las cuentas de demostracion, configura tambien estos pares de variables. Usa correos de prueba y contrasenas temporales distintas; guardalas como variables secretas en Render:

   - DEMO_SUPER_ADMIN_EMAIL y DEMO_SUPER_ADMIN_PASSWORD
   - DEMO_ADMIN_SDIS_EMAIL y DEMO_ADMIN_SDIS_PASSWORD
   - DEMO_ADMIN_HOSPITALES_EMAIL y DEMO_ADMIN_HOSPITALES_PASSWORD
   - DEMO_ADMIN_VIGILANCIA_EMAIL y DEMO_ADMIN_VIGILANCIA_PASSWORD

El seeder de demo se ejecuta en una transaccion y registra que termino, para no duplicar datos al reiniciar el servicio. Los archivos guardados en el disco local del servicio pueden perderse al reiniciarlo; esta configuracion esta pensada para demostraciones.

No subas .env al repositorio. Para una demo temporal, revisa los limites del plan gratuito de Render, incluyendo la expiracion de la base de datos gratuita.
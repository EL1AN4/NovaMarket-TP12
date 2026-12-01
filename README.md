# NovaMarket

**Sistema web de gestión de productos, usuarios y notificaciones en tiempo real.**

NovaMarket es una aplicación web desarrollada como proyecto integrador para la materia Diseño de Interface de la Tecnicatura Superior en Desarrollo de Software del Instituto de Educación Superior N.º 11.

El proyecto reúne las funcionalidades desarrolladas durante los trabajos prácticos y permite administrar productos, gestionar usuarios, visualizar indicadores y recibir notificaciones en tiempo real.

## 🌐 Aplicación en producción

- **Aplicación web:** https://novamarket-e06v.onrender.com
- **Repositorio:** https://github.com/EL1AN4/NovaMarket-TP12
- **Servidor WebSocket:** https://novamarket-ws.onrender.com

## ✨ Funcionalidades principales

- **Autenticación de usuarios:** inicio de sesión, gestión de sesiones y control de acceso según roles.
- **Panel administrativo:** visualización de indicadores y estadísticas mediante gráficos.
- **Gestión de productos:** registro, consulta, edición, eliminación y búsqueda de productos.
- **Gestión de usuarios:** administración de cuentas y permisos.
- **Formularios validados:** controles de datos y validaciones mediante JavaScript.
- **Notificaciones en tiempo real:** comunicación entre navegadores mediante WebSocket.
- **Persistencia de notificaciones:** almacenamiento y consulta de notificaciones en la base de datos.
- **Diseño responsive:** interfaz adaptable a diferentes tamaños de pantalla.

## 🛠️ Tecnologías utilizadas

| Tecnología | Aplicación |
|---|---|
| PHP 8.3 | Lógica del servidor y operaciones del sistema. |
| MySQL / TiDB Cloud | Almacenamiento de información. |
| PDO | Conexión y consultas a la base de datos. |
| HTML5 y CSS3 | Estructura y estilos de la interfaz. |
| JavaScript | Interacciones y validaciones. |
| Bootstrap 5.3.3 | Componentes y diseño responsive. |
| Chart.js | Gráficos estadísticos. |
| Ratchet | Servidor WebSocket en PHP. |
| Composer | Gestión de dependencias. |
| Docker | Configuración del entorno de ejecución. |

## 🧰 Herramientas y servicios

- Visual Studio Code.
- XAMPP.
- phpMyAdmin.
- Git y GitHub.
- Render.
- TiDB Cloud.

## 📁 Estructura general del proyecto

```text
NovaMarket/
│
├── api/
│   └── Endpoints de notificaciones
│
├── assets/
│   ├── css/
│   ├── js/
│   └── img/
│
├── certs/
│   └── ca.pem
│
├── config/
│   ├── conexion.php
│   └── seguridad.php
│
├── includes/
│   ├── header.php
│   └── Componentes compartidos
│
├── websocket/
│   └── servidor.php
│
├── vendor/
│
├── composer.json
├── composer.lock
├── Dockerfile
├── index.php
└── README.md
```

*La estructura es orientativa y representa los directorios principales del proyecto.*

## 💻 Instalación y ejecución local

### Requisitos

- PHP 8.3 o compatible.
- XAMPP con Apache y MySQL.
- Composer.
- Git.

### 1. Clonar el repositorio

```bash
git clone https://github.com/EL1AN4/NovaMarket-TP12.git
```

### 2. Ubicar el proyecto

Copiar o ubicar la carpeta dentro del directorio `htdocs` de XAMPP.

### 3. Instalar dependencias

Desde la terminal, ingresar a la carpeta del proyecto y ejecutar:

```bash
composer install
```

### 4. Configurar la base de datos

Crear la base de datos `novamarket_tp9` desde phpMyAdmin e importar el archivo SQL de estructura y datos que acompaña la entrega.

La configuración local utiliza los siguientes parámetros:

- Servidor: `localhost`
- Puerto: `3306`
- Base de datos: `novamarket_tp9`
- Usuario: `root`
- Contraseña: vacía, según la configuración local predeterminada de XAMPP.

### 5. Iniciar la aplicación

Iniciar Apache y MySQL desde XAMPP y acceder desde el navegador:

```text
http://localhost/NovaMarket%20-%20TP9%20a%20TP12%20-%20Giron%20Eliana/
```

### 6. Iniciar el servidor WebSocket

Desde una terminal ubicada en la carpeta principal del proyecto, ejecutar:

```bash
php websocket/servidor.php
```

El servidor WebSocket local utiliza el puerto 8080.

## ☁️ Despliegue en producción

La aplicación se encuentra desplegada en Render y utiliza TiDB Cloud como base de datos externa.

La configuración de producción se realiza mediante variables de entorno, evitando almacenar credenciales directamente en el código fuente.

Las principales variables utilizadas son:

```text
APP_ENV
DB_HOST
DB_PORT
DB_NAME
DB_USER
DB_PASS
DB_SSL_CA
WEBSOCKET_URL
```

El servidor WebSocket se ejecuta como un servicio independiente en Render y utiliza una conexión segura mediante `wss://`.

## 🔔 Sistema de notificaciones

El sistema utiliza WebSocket mediante Ratchet para mantener una comunicación bidireccional entre el servidor y los navegadores conectados.

Cuando se registra un producto nuevo:

1. La aplicación prepara la notificación.
2. El navegador establece la conexión con el servidor WebSocket.
3. El servidor recibe el mensaje y lo almacena en TiDB Cloud.
4. La notificación se envía a los navegadores conectados.
5. Los usuarios pueden consultar las notificaciones y marcarlas como leídas.

## 📚 Trabajos prácticos integrados

NovaMarket reúne los conocimientos y funcionalidades desarrollados durante diferentes etapas:

- **TP6A:** formularios de registro de productos y validaciones.
- **TP6B:** sistema CRUD de productos con PHP y MySQL.
- **TP7:** formulario de registro de usuarios y validaciones avanzadas.
- **TP9:** autenticación, sesiones y roles de usuario.
- **TP10:** dashboard administrativo, indicadores y gráficos.
- **TP11:** sistema de notificaciones en tiempo real mediante WebSocket.
- **TP12:** publicación del proyecto en GitHub y despliegue en Render con base de datos en TiDB Cloud.

## 🔐 Seguridad

- Las contraseñas se almacenan utilizando mecanismos de hash.
- Las consultas a la base de datos utilizan sentencias preparadas mediante PDO.
- Las credenciales de producción se administran mediante variables de entorno.
- La conexión con TiDB Cloud utiliza SSL.
- El acceso a las funcionalidades está protegido mediante sesiones y roles.

**Importante:** no publicar contraseñas, archivos `.env`, credenciales de TiDB Cloud ni claves privadas dentro del repositorio.

## 👩‍💻 Autora

**Giron Eliana**

Tecnicatura Superior en Desarrollo de Software  
Instituto de Educación Superior N.º 11  
Materia: Diseño de Interface

---

*Proyecto académico desarrollado con fines educativos.*
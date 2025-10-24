# Proyecto Telus - Backend y Frontend

## Requisitos del Sistema

- XAMPP con PHP 8.2
- Composer
- Git
- MySQL
- Extensiones PHP requeridas:
  - php_curl
  - php_openssl
  - php_pdo_mysql
  - php_mbstring
  - php_xml
  - php_zip

## Instrucciones de Instalación

1. **Actualizar XAMPP**
   - Descargar XAMPP con PHP 8.2 desde [https://www.apachefriends.org/download.html](https://www.apachefriends.org/download.html)
   - Hacer backup de tus archivos de configuración actuales
   - Desinstalar la versión actual de XAMPP
   - Instalar la nueva versión de XAMPP

2. **Verificar la instalación**
   ```powershell
   php -v   # Debe mostrar PHP 8.2.x
   ```

3. **Clonar el repositorio**
   ```powershell
   git clone https://github.com/coca118118-sudo/telus.git
   cd telus
   ```

4. **Configurar el proyecto**
   - Más instrucciones serán agregadas conforme el proyecto se desarrolle

## Estructura del Proyecto

```
telus/
├── backend/         # Aplicación Symfony para el Backend (API y ETL)
├── frontend/        # Aplicación Symfony para el Frontend
└── database/        # Scripts SQL y documentación de la base de datos
```

## Estado Actual

⚠️ El proyecto está en desarrollo inicial. Por favor, asegúrate de tener instalada la versión correcta de PHP (8.2) antes de continuar.
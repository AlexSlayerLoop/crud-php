## Características de Seguridad

### Prevención de SQL Injection

- Prepared Statements: Todas las consultas a la base de datos utilizan prepared statements de MySQLi con bindings parametrizados
- Cada entrada del usuario es correctamente escapada y vinculada para prevenir ataques de SQL injection
- Ejemplo: `$stmt->bind_param('s', $email)` asegura que solo se use el tipo de dato esperado

## Prevención de XSS (Cross-Site Scripting)

- Codificación de Salida: Todos los datos mostrados al usuario están envueltos con `htmlspecialchars(ENT_QUOTES, 'UTF-8')`
- Previene la ejecución de scripts maliciosos en el navegador
- Aplicado en todos los archivos de vistas para mostrar datos de usuarios
- Funciones adicionales de sanitización del lado del cliente incluidas en main.js

## Validación de Entradas

- **Validación RegEx del Lado del Servidor**:
  - Nombre: /^[a-zA-Z\s\-]{2,100}$/ - Solo letras, espacios y guiones
  - Email: Usa filter_var(FILTER_VALIDATE_EMAIL) de PHP
  - Teléfono: /^[\d\s\-\+\(\)]{10,15}$/ - Números telefónicos con símbolos comunes
  - Fecha de nacimiento: Validación de formato y lógica de fecha

- **Validación del Lado del Cliente**: Validación + coincidencia RegEx con JavaScript
  - Mejora la experiencia del usuario con retroalimentación en tiempo real
  - Previene solicitudes innecesarias al servidor

## Seguridad de Contraseñas

- Hashing Bcrypt: Las contraseñas se cifran usando password_hash() con algoritmo bcrypt
- Verificación: Usa password_verify() para comparación segura de contraseñas
- Resistente a ataques de rainbow tables y fuerza bruta

## Gestión de Sesiones

- Autenticación basada en sesiones con almacenamiento del lado del servidor
- Expiración de sesión después de 1 hora de inactividad
- Redirección automática al login para usuarios no autenticados

## Seguridad de Base de Datos

- Restricciones únicas en el campo email para prevenir cuentas duplicadas
- Charset configurado en utf8mb4 para soporte completo de Unicode
- Timestamps para auditoría (created_at, updated_at)

## Project Structure

```
crud-fullstack/
├── config/
│   └── config.php                 # Application configuration
├── src/
│   ├── controllers/
│   │   ├── AuthController.php     # Authentication logic
│   │   └── UserController.php     # User CRUD logic
│   ├── models/
│   │   ├── Database.php           # Database connection & queries
│   │   └── User.php               # User data model
│   └── views/
│       ├── login.php              # Login page
│       ├── dashboard.php          # Dashboard page
│       ├── user_list.php          # Users table
│       ├── user_form.php          # Create user form
│       ├── edit_user.php          # Edit user form
│       └── delete_user.php        # Delete confirmation
├── public/
│   ├── index.php                  # Application router
│   ├── css/
│   │   └── styles.css             # Application styles
│   └── js/
│       └── main.js                # Form validation
├── database/
│   └── schema.sql                 # Database schema & seed data
├── docker/
│   └── Dockerfile                 # PHP Apache Docker image
├── docker-compose.yml             # Docker services configuration
└── README.md                       # This file
```

## Instalación y Configuración

### Prerequisitos

- Docker

### Quick Start

1. **clonar o descargar el proyecto**

```bash
cd crud-fullstack
```

2. **inicializa con docker**

```bash
docker-compose up --build
```

This command will:

- Build the PHP Apache image
- Start MySQL database
- Run the initial SQL schema and seed data
- Expose the application at `http://localhost:8080`

3. **Access the application**

Open your browser and navigate to:

```
http://localhost:8080
```

### Demo Credentials

La base de datos esta llenada con estos datos de prueba:

```
Email:    john@example.com
Password: password123
```

Other demo accounts:

- jane@example.com
- bob@example.com
- alice@example.com
- charlie@example.com

password: `password123`

## Database Schema

### Users Table

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    birthdate DATE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email)
);
```

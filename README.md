# Sistema de Gestión de Usuarios 🚀

Un sistema completo de gestión de usuarios desarrollado con **Java Spring Boot**, **PostgreSQL** y **PHP**, completamente containerizado con **Docker**.

## 🏗️ Arquitectura

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Frontend      │    │      API        │    │   Base Datos    │
│   PHP + Apache  │◄──►│ Spring Boot     │◄──►│   PostgreSQL    │
│   Port: 80      │    │ Port: 8080      │    │   Port: 5432    │
└─────────────────┘    └─────────────────┘    └─────────────────┘
                                ▲
                                │
                       ┌─────────────────┐
                       │    PgAdmin      │
                       │   Port: 8081    │
                       └─────────────────┘
```

## ✨ Características

- 🔥 **CRUD Completo**: Crear, leer, actualizar y eliminar usuarios
- 📅 **Cálculo de Edad**: Automático en tiempo real desde fecha de nacimiento
- 🎨 **Interfaz Responsive**: Bootstrap 5 con diseño moderno
- 🔒 **Validaciones**: Backend y frontend integrados
- 🐳 **Containerizado**: Docker Compose para fácil despliegue
- 📊 **Admin DB**: PgAdmin incluido para gestión de base de datos
- 🔍 **Búsqueda**: Por nombre y apellido
- 📱 **API REST**: Endpoints completos para integración

## 🚀 Inicio Rápido

### Pre-requisitos
- Docker
- Docker Compose

### 1. Clonar el repositorio
```bash
git clone https://github.com/tu-usuario/sistema-usuarios-docker.git
cd sistema-usuarios-docker
```

### 2. Iniciar el sistema
```bash
./start.sh
```

### 3. Acceder a las aplicaciones
- **Frontend**: [http://localhost](http://localhost)
- **API**: [http://localhost:8080/api/usuarios](http://localhost:8080/api/usuarios)
- **PgAdmin**: [http://localhost:8081](http://localhost:8081)

## 🛠️ Tecnologías

### Backend
- **Java 17**
- **Spring Boot 3.2**
- **Spring Data JPA**
- **Maven**
- **Bean Validation**

### Frontend
- **PHP 8.2**
- **Apache HTTP Server**
- **Bootstrap 5**
- **FontAwesome 6**

### Base de Datos
- **PostgreSQL 15**
- **PgAdmin 4**

### DevOps
- **Docker**
- **Docker Compose**
- **Multi-stage builds**

## 📚 API Endpoints

### Usuarios
| Método | Endpoint | Descripción |
|--------|----------|-------------|
| `GET` | `/api/usuarios` | Listar todos los usuarios |
| `POST` | `/api/usuarios` | Crear nuevo usuario |
| `GET` | `/api/usuarios/{id}` | Obtener usuario por ID |
| `GET` | `/api/usuarios/{id}/edad` | Obtener edad calculada |
| `PUT` | `/api/usuarios/{id}` | Actualizar usuario |
| `DELETE` | `/api/usuarios/{id}` | Eliminar usuario |
| `GET` | `/api/usuarios/buscar/nombre/{nombre}` | Buscar por nombre |
| `GET` | `/api/usuarios/buscar/apellido/{apellido}` | Buscar por apellido |

### Ejemplo de Usuario
```json
{
  "id": 1,
  "nombre": "Juan",
  "apellido": "Pérez",
  "fechaNacimiento": "1990-05-15"
}
```

### Ejemplo de Edad
```json
{
  "id": 1,
  "nombre": "Juan Pérez",
  "fechaNacimiento": "1990-05-15",
  "edad": 35,
  "edadTexto": "35 años"
}
```

## 🌐 URLs de Acceso

| Servicio | URL | Descripción |
|----------|-----|-------------|
| Frontend Web | `http://localhost` | Interfaz principal de usuarios |
| API REST | `http://localhost:8080/api/usuarios` | Endpoints JSON |
| PgAdmin | `http://localhost:8081` | Administración de BD |
| PostgreSQL | `localhost:5432` | Conexión directa a BD |

## 🔐 Credenciales

### PgAdmin
- **Email**: admin@admin.com
- **Password**: admin123

### PostgreSQL
- **Usuario**: postgres
- **Password**: password123
- **Base de datos**: usuarios_db

## 🔧 Scripts de Gestión

```bash
./start.sh    # Iniciar todos los servicios
./stop.sh     # Detener y limpiar
./manage.sh   # Gestión avanzada (start/stop/clean/logs)
```

## 📂 Estructura del Proyecto

```
├── API/                    # Backend Spring Boot
│   ├── src/main/java/
│   │   └── com/example/userapi/
│   │       ├── controller/ # Controladores REST
│   │       ├── model/      # Entidades JPA
│   │       ├── repository/ # Repositorios Spring Data
│   │       └── service/    # Lógica de negocio
│   ├── Dockerfile
│   └── pom.xml
├── Front/                  # Frontend PHP
│   ├── public/
│   │   └── index.php      # Aplicación principal
│   └── Dockerfile
├── BaseDATOS/             # Configuración PostgreSQL
│   ├── init.sql           # Datos iniciales
│   └── Dockerfile
├── docker-compose.yml     # Orquestación
└── scripts/               # Scripts de gestión
    ├── start.sh
    ├── stop.sh
    └── manage.sh
```

## 🚀 Deploy en la Nube

### Opciones Recomendadas
- **Railway** - Gratis con PostgreSQL incluido
- **Render** - Deploy automático desde GitHub
- **DigitalOcean** - $5/mes con base de datos managed

Ver [DEPLOY.md](DEPLOY.md) para instrucciones detalladas.

## 🛠️ Comandos Útiles

### Docker
```bash
# Ver logs de servicios
docker-compose logs -f api
docker-compose logs -f frontend

# Reconstruir un servicio
docker-compose build api
docker-compose up api

# Parar todos los servicios
docker-compose down

# Parar y eliminar volúmenes
docker-compose down -v
```

### Base de Datos
```bash
# Conectar a PostgreSQL
docker-compose exec postgres psql -U postgres -d usuarios_db

# Backup de la base de datos
docker-compose exec postgres pg_dump -U postgres usuarios_db > backup.sql
```

## 🔒 Seguridad

- **CORS** habilitado en la API para desarrollo
- **Validación** de datos en frontend y backend
- **Sanitización** de entradas SQL con JPA/Hibernate
- **Variables de entorno** para credenciales

## 🤝 Contribuciones

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/nueva-caracteristica`)
3. Commit tus cambios (`git commit -m 'Añadir nueva característica'`)
4. Push a la rama (`git push origin feature/nueva-caracteristica`)
5. Abre un Pull Request

## 📄 Licencia

Este proyecto está bajo la Licencia MIT - ver el archivo [LICENSE](LICENSE) para detalles.

---

⭐ **¡Dale una estrella si te gustó este proyecto!** ⭐
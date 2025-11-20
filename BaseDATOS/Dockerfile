FROM postgres:15

# Copiar script de inicialización
COPY init.sql /docker-entrypoint-initdb.d/

# Variables de entorno por defecto
ENV POSTGRES_DB=usuarios_db
ENV POSTGRES_USER=postgres
ENV POSTGRES_PASSWORD=password123

# Exponer puerto
EXPOSE 5432
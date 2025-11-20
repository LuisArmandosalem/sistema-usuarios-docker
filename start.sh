#!/bin/bash

# Script para iniciar el proyecto completo de gestión de usuarios
# Autor: Sistema de Gestión de Usuarios
# Fecha: $(date)

echo "🚀 Iniciando Sistema de Gestión de Usuarios..."
echo "=============================================="

# Verificar si Docker está instalado
if ! command -v docker &> /dev/null; then
    echo "❌ Error: Docker no está instalado"
    echo "Por favor instala Docker desde: https://docs.docker.com/get-docker/"
    exit 1
fi

# Verificar si Docker Compose está instalado
if ! command -v docker-compose &> /dev/null; then
    echo "❌ Error: Docker Compose no está instalado"
    echo "Por favor instala Docker Compose desde: https://docs.docker.com/compose/install/"
    exit 1
fi

# Verificar si Docker está ejecutándose
if ! docker info &> /dev/null; then
    echo "❌ Error: Docker no está ejecutándose"
    echo "Por favor inicia el servicio de Docker"
    exit 1
fi

echo "✅ Docker está disponible y ejecutándose"

# Verificar puertos disponibles
echo "🔍 Verificando puertos disponibles..."

ports=(80 5432 8080 8081)
for port in "${ports[@]}"; do
    if netstat -tuln 2>/dev/null | grep -q ":$port "; then
        echo "⚠️  Advertencia: Puerto $port está en uso"
        echo "   El servicio podría no iniciarse correctamente"
    else
        echo "✅ Puerto $port disponible"
    fi
done

echo ""
echo "🐳 Construyendo e iniciando contenedores..."
echo "Esto puede tardar varios minutos la primera vez..."

# Construir y levantar todos los servicios
if docker-compose up --build -d; then
    echo ""
    echo "🎉 ¡Sistema iniciado correctamente!"
    echo "=================================="
    echo ""
    echo "🌐 URLs de acceso:"
    echo "   Frontend:    http://localhost"
    echo "   API:         http://localhost:8080/api/usuarios"
    echo "   PgAdmin:     http://localhost:8081"
    echo "   PostgreSQL:  localhost:5432"
    echo ""
    echo "🔐 Credenciales:"
    echo "   PgAdmin:     admin@admin.com / admin123"
    echo "   PostgreSQL:  postgres / password123"
    echo ""
    echo "📊 Estado de los servicios:"
    docker-compose ps
    echo ""
    echo "📝 Para ver logs en tiempo real:"
    echo "   docker-compose logs -f"
    echo ""
    echo "🛑 Para detener el sistema:"
    echo "   docker-compose down"
    echo ""
    echo "🔧 Para acceso directo a la base de datos:"
    echo "   docker-compose exec postgres psql -U postgres -d usuarios_db"
    echo ""
else
    echo "❌ Error al iniciar el sistema"
    echo "Verificar logs con: docker-compose logs"
    exit 1
fi
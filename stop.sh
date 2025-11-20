#!/bin/bash

# Script para detener y limpiar el Sistema de Gestión de Usuarios
# Autor: Sistema de Gestión de Usuarios
# Fecha: $(date)

echo "🛑 Deteniendo Sistema de Gestión de Usuarios..."
echo "=============================================="

# Verificar si Docker está instalado
if ! command -v docker &> /dev/null; then
    echo "❌ Error: Docker no está instalado"
    exit 1
fi

# Verificar si Docker Compose está instalado
if ! command -v docker-compose &> /dev/null; then
    echo "❌ Error: Docker Compose no está instalado"
    exit 1
fi

echo "🔍 Verificando contenedores en ejecución..."

# Mostrar contenedores actuales
if docker-compose ps | grep -q "usuarios_"; then
    echo "📊 Estado actual de los contenedores:"
    docker-compose ps
    echo ""
    
    echo "🛑 Deteniendo todos los servicios..."
    docker-compose down
    
    echo ""
    echo "✅ Todos los servicios han sido detenidos"
    echo ""
    
    # Preguntar si quiere limpiar completamente
    read -p "🗑️  ¿Deseas eliminar también los datos (volúmenes)? [y/N]: " -n 1 -r
    echo
    if [[ $REPLY =~ ^[Yy]$ ]]; then
        echo "🗑️  Eliminando volúmenes y datos..."
        docker-compose down -v
        echo "✅ Volúmenes eliminados"
    fi
    
    # Preguntar si quiere limpiar imágenes
    read -p "🧹 ¿Deseas eliminar también las imágenes Docker? [y/N]: " -n 1 -r
    echo
    if [[ $REPLY =~ ^[Yy]$ ]]; then
        echo "🧹 Eliminando imágenes del proyecto..."
        docker rmi dokerjava-api dokerjava-frontend dokerjava-postgres 2>/dev/null || true
        echo "✅ Imágenes eliminadas"
    fi
    
    # Preguntar si quiere limpiar todo Docker
    read -p "🚨 ¿Deseas limpiar TODO Docker (CUIDADO: afecta otros proyectos)? [y/N]: " -n 1 -r
    echo
    if [[ $REPLY =~ ^[Yy]$ ]]; then
        echo "🚨 LIMPIEZA TOTAL DE DOCKER..."
        echo "⚠️  Esto eliminará TODOS los contenedores, imágenes y volúmenes de Docker"
        read -p "⚠️  ¿Estás SEGURO? Escribe 'SI' para continuar: " confirm
        if [[ $confirm == "SI" ]]; then
            docker system prune -a --volumes --force
            echo "💥 Limpieza total completada"
        else
            echo "❌ Limpieza total cancelada"
        fi
    fi
    
else
    echo "ℹ️  No hay contenedores del proyecto ejecutándose"
fi

echo ""
echo "📋 Comandos útiles para el futuro:"
echo "   ./start.sh          - Iniciar el sistema"
echo "   ./stop.sh           - Detener el sistema (este script)"
echo "   docker-compose logs - Ver logs"
echo "   docker-compose ps   - Ver estado"
echo ""
echo "✨ ¡Listo! El sistema ha sido gestionado correctamente"
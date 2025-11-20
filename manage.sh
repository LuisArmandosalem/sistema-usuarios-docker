#!/bin/bash

# Script para comandos rápidos del Sistema de Gestión de Usuarios
# Uso: ./manage.sh [start|stop|clean|logs|status|restart]

case $1 in
    start)
        echo "🚀 Iniciando sistema..."
        ./start.sh
        ;;
    stop)
        echo "🛑 Deteniendo sistema..."
        docker-compose down
        ;;
    clean)
        echo "🗑️  Limpieza completa..."
        docker-compose down -v
        docker rmi dokerjava-api dokerjava-frontend dokerjava-postgres 2>/dev/null || true
        echo "✅ Sistema limpio"
        ;;
    logs)
        echo "📝 Mostrando logs en tiempo real..."
        docker-compose logs -f
        ;;
    status)
        echo "📊 Estado del sistema:"
        docker-compose ps
        ;;
    restart)
        echo "🔄 Reiniciando sistema..."
        docker-compose restart
        ;;
    *)
        echo "🎯 Uso: $0 {start|stop|clean|logs|status|restart}"
        echo ""
        echo "Comandos disponibles:"
        echo "  start   - Iniciar el sistema completo"
        echo "  stop    - Detener todos los servicios"
        echo "  clean   - Detener y limpiar todo (datos incluidos)"
        echo "  logs    - Ver logs en tiempo real"
        echo "  status  - Ver estado de los contenedores"
        echo "  restart - Reiniciar todos los servicios"
        echo ""
        echo "Ejemplos:"
        echo "  ./manage.sh start"
        echo "  ./manage.sh logs"
        echo "  ./manage.sh clean"
        ;;
esac
#!/bin/bash

echo "🚂 Preparando proyecto para Railway..."

# 1. Crear railway.json
cat > railway.json << 'EOF'
{
  "$schema": "https://railway.app/railway.schema.json",
  "build": {
    "builder": "dockercompose"
  },
  "deploy": {
    "restartPolicyType": "ON_FAILURE",
    "restartPolicyMaxRetries": 10
  }
}
EOF

# 2. Crear variables de entorno para Railway
cat > .env.railway << 'EOF'
# Railway PostgreSQL (automático)
SPRING_PROFILES_ACTIVE=prod
SPRING_DATASOURCE_URL=${DATABASE_URL}
SPRING_DATASOURCE_USERNAME=${DATABASE_USER}
SPRING_DATASOURCE_PASSWORD=${DATABASE_PASSWORD}
SPRING_DATASOURCE_DRIVER_CLASS_NAME=org.postgresql.Driver

# JPA/Hibernate
SPRING_JPA_HIBERNATE_DDL_AUTO=update
SPRING_JPA_SHOW_SQL=false
SPRING_JPA_DATABASE_PLATFORM=org.hibernate.dialect.PostgreSQLDialect

# Server
SERVER_PORT=8080
EOF

# 3. Actualizar docker-compose para producción
cat > docker-compose.railway.yml << 'EOF'
version: '3.8'

services:
  # PostgreSQL - Railway lo maneja automáticamente
  
  # API
  api:
    build:
      context: ./API
      dockerfile: Dockerfile
    ports:
      - "8080:8080"
    environment:
      - SPRING_DATASOURCE_URL=${DATABASE_URL}
      - SPRING_DATASOURCE_USERNAME=${DATABASE_USER}
      - SPRING_DATASOURCE_PASSWORD=${DATABASE_PASSWORD}
      - SPRING_PROFILES_ACTIVE=prod
    restart: unless-stopped

  # Frontend
  frontend:
    build:
      context: ./Front
      dockerfile: Dockerfile
    ports:
      - "80:80"
    depends_on:
      - api
    environment:
      - API_BASE_URL=http://api:8080/api
    restart: unless-stopped
EOF

# 4. Crear Procfile para Railway
cat > Procfile << 'EOF'
web: docker-compose -f docker-compose.railway.yml up
EOF

# 5. Crear .railwayignore
cat > .railwayignore << 'EOF'
node_modules
.git
.env
*.log
target/
.mvn/
EOF

echo "✅ Proyecto preparado para Railway!"
echo ""
echo "🚀 Próximos pasos:"
echo "1. Subir a GitHub:"
echo "   git init"
echo "   git add ."
echo "   git commit -m 'Deploy to Railway'"
echo "   git push origin main"
echo ""
echo "2. Ir a railway.app y conectar tu repo de GitHub"
echo "3. Railway detectará automáticamente Docker y desplegará 🎉"
echo ""
echo "📝 Nota: Railway incluye PostgreSQL gratuito automáticamente"
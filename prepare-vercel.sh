#!/bin/bash

# Script para preparar el frontend para Vercel
echo "🚀 Preparando proyecto para Vercel..."

# Crear estructura Next.js compatible
mkdir -p vercel-deploy/pages/api
mkdir -p vercel-deploy/public
mkdir -p vercel-deploy/components

# Crear package.json para Vercel
cat > vercel-deploy/package.json << EOF
{
  "name": "usuarios-vercel",
  "version": "1.0.0",
  "scripts": {
    "dev": "next dev",
    "build": "next build",
    "start": "next start"
  },
  "dependencies": {
    "next": "^14.0.0",
    "react": "^18.0.0",
    "react-dom": "^18.0.0",
    "axios": "^1.6.0"
  }
}
EOF

# Crear vercel.json
cat > vercel-deploy/vercel.json << EOF
{
  "version": 2,
  "env": {
    "API_BASE_URL": "https://tu-api-en-railway.com/api"
  },
  "builds": [
    {
      "src": "package.json",
      "use": "@vercel/node"
    }
  ]
}
EOF

echo "✅ Estructura para Vercel creada en ./vercel-deploy/"
echo "📝 Próximos pasos:"
echo "   1. Subir API a Railway/Render"
echo "   2. Subir frontend a Vercel"
echo "   3. Configurar variables de entorno"
# 🚀 Guía Completa de Deploy en la Nube

## 🌟 Opción 1: Railway (RECOMENDADO para Docker)

### ✅ Ventajas:
- ✅ Soporte completo de Docker Compose
- ✅ PostgreSQL gratuito incluido
- ✅ Deploy automático desde GitHub
- ✅ Variables de entorno fáciles
- ✅ Dominios HTTPS automáticos

### 📋 Pasos:
1. **Crear cuenta en Railway.app**
2. **Conectar GitHub repo**
3. **Deploy automático:**
   ```bash
   git add .
   git commit -m "Deploy to Railway"
   git push origin main
   ```

---

## 🎨 Opción 2: Vercel (Frontend) + Railway (Backend)

### Frontend en Vercel:
```bash
# 1. Adaptar a Next.js
npm create next-app@latest usuarios-frontend
# 2. Convertir PHP a React/Next.js
# 3. Deploy con un click en Vercel
```

### Backend en Railway:
```bash
# Mantener Docker actual
# Solo cambiar variables de entorno para producción
```

---

## ☁️ Opción 3: DigitalOcean App Platform

### 🔧 Preparación:
1. **Crear `digitalocean.yml`:**
```yaml
name: usuarios-app
services:
  - name: api
    source_dir: /API
    dockerfile_path: /API/Dockerfile
    http_port: 8080
    
  - name: frontend  
    source_dir: /Front
    dockerfile_path: /Front/Dockerfile
    http_port: 80

databases:
  - name: usuarios-db
    engine: PG
    version: "15"
```

2. **Variables de entorno automáticas**
3. **Deploy desde GitHub**

---

## 🌊 Opción 4: Render.com

### ✅ Pasos simples:
1. **Conectar GitHub**
2. **Detecta Docker automáticamente**
3. **PostgreSQL gratuito**
4. **HTTPS automático**

---

## 💰 Comparación de Costos:

| Plataforma | Costo | Docker | Base Datos | Facilidad |
|------------|-------|--------|------------|-----------|
| **Railway** | Gratis* | ✅ | ✅ PostgreSQL | ⭐⭐⭐⭐⭐ |
| **Render** | Gratis* | ✅ | ✅ PostgreSQL | ⭐⭐⭐⭐ |
| **DigitalOcean** | $5/mes | ✅ | ✅ Managed | ⭐⭐⭐⭐ |
| **Vercel** | Solo frontend | ❌ | ❌ | ⭐⭐⭐ |

*Plan gratuito con limitaciones

---

## 🚀 Deploy Recomendado (Railway):

```bash
# 1. Preparar para Railway
./prepare-railway.sh

# 2. Push a GitHub
git init
git add .
git commit -m "Initial commit"
git push origin main

# 3. Conectar Railway a GitHub repo

# 4. ¡Auto-deploy! 🎉
```

---

## 🔧 Variables de Entorno para Producción:

```env
# Base de datos (automática en Railway)
SPRING_DATASOURCE_URL=${DATABASE_URL}
SPRING_DATASOURCE_USERNAME=${DATABASE_USER}
SPRING_DATASOURCE_PASSWORD=${DATABASE_PASSWORD}

# URLs públicas
API_BASE_URL=https://tu-app.railway.app/api
FRONTEND_URL=https://tu-frontend.railway.app
```
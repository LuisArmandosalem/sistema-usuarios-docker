# Configuración SonarQube para el proyecto

## 🎯 **Archivos Excluidos del Análisis:**

### **📁 Frontend Legacy (No usado actualmente):**
- `**/Front/resources/views/**` - Archivos Blade de Laravel (no utilizados)
- `**/Front/app/**` - Controladores Laravel (no utilizados) 
- `**/Front/routes/**` - Rutas Laravel (no utilizadas)
- `**/Front/composer.json` - Dependencias Laravel (no utilizadas)

### **🗄️ Base de Datos:**
- `**/BaseDATOS/**` - Scripts SQL y configuración PostgreSQL

### **🔧 Archivos Compilados:**
- `**/target/**` - Archivos compilados de Maven

## ✅ **Archivos INCLUIDOS en Análisis:**

### **☕ Backend Java (Principal):**
- `API/src/main/java/**/*.java` - Código fuente principal
- `API/pom.xml` - Configuración Maven

### **🌐 Frontend PHP (Activo):**
- `Front/public/index.php` - Aplicación web principal

## 🎯 **Foco del Análisis:**

SonarQube ahora se enfoca en:
1. **Calidad del código Java** (API Spring Boot)
2. **Seguridad de la API** REST
3. **Mejores prácticas Spring Boot**
4. **Código PHP del frontend** real

## 📊 **Beneficios de la Configuración:**

✅ **Menos ruido** - Solo analiza código que realmente usas
✅ **Análisis relevante** - Se enfoca en tu arquitectura actual  
✅ **Mejor rendimiento** - SonarQube procesa menos archivos
✅ **Reportes limpios** - Solo issues de código en producción

## 🔧 **Cómo aplicar exclusiones adicionales:**

```bash
# Para excluir más archivos/carpetas:
# Usar el comando SonarQube > Exclude from Analysis
# Ejemplo de patrones:
**/test/**          # Excluir tests
**/*.md             # Excluir documentación
**/node_modules/**  # Excluir dependencias JS
```

---

**🎯 Resultado:** SonarQube ahora solo analiza el código Java de calidad profesional que mejoramos!
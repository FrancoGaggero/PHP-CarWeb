# 🚗 CarWeb - Marketplace de Vehículos

Sistema web completo para la compra y venta de vehículos desarrollado en PHP con MySQL.

## 🚀 Características

- **Sistema de usuarios** con roles (Admin/Usuario)
- **CRUD completo** de publicaciones de vehículos
- **Panel de administración** con estadísticas
- **Panel de usuario** personalizado
- **Sistema de categorías** de vehículos
- **Subida y gestión de imágenes**
- **Diseño responsive** con Bootstrap 5
- **Seguridad robusta** con prepared statements

## 🛠️ Tecnologías

- **Backend**: PHP 8.2
- **Base de datos**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, Bootstrap 5
- **Framework CSS**: Bootstrap 5 (CDN)
- **Iconos**: Font Awesome
- **Servidor**: Apache (XAMPP)

## 📦 Instalación

1. **Clonar el repositorio**
   ```bash
   git clone [url-del-repositorio]
   cd CarWeb
   ```

2. **Configurar base de datos**
   - Importar `carweb.sql` en phpMyAdmin
   - Configurar credenciales en `components/conf/conf.php`

3. **Configurar servidor**
   - Mover proyecto a carpeta `htdocs` de XAMPP
   - Iniciar Apache y MySQL
   - Acceder a `http://localhost/CarWeb`

## 🏗️ Estructura del Proyecto

```
CarWeb/
├── admin/                  # Panel de administración
│   ├── acciones/          # Acciones administrativas
│   ├── alta/              # Crear registros
│   └── index.php          # Dashboard admin
├── asset/css/             # Estilos personalizados
├── components/            # Componentes reutilizables
│   ├── conf/              # Configuración DB
│   ├── include/           # Header/Footer
│   └── security/          # Autenticación
├── imgs/                  # Imágenes de vehículos
├── pages/                 # Páginas públicas
├── user/                  # Panel de usuarios
│   └── alta/              # Crear publicaciones
└── index.php              # Página principal
```

## 👥 Roles de Usuario

### Administrador
- Gestión completa de publicaciones
- Administración de usuarios
- Gestión de categorías
- Estadísticas del sistema

### Usuario
- Crear publicaciones de vehículos
- Editar/eliminar sus publicaciones
- Panel personal con estadísticas

## 🔐 Características de Seguridad

- ✅ Prepared statements (prevención SQL injection)
- ✅ Validación de sesiones
- ✅ Control de acceso por roles
- ✅ Sanitización de datos
- ✅ Verificación de permisos

## 🎨 Características de UI/UX

- ✅ Diseño responsive para móviles
- ✅ Interface moderna con Bootstrap 5
- ✅ Iconografía con Font Awesome
- ✅ Formularios validados
- ✅ Mensajes informativos
- ✅ Navegación intuitiva

## 📋 Funcionalidades

### Usuarios
- [x] Registro e inicio de sesión
- [x] Panel personal con estadísticas
- [x] Crear publicaciones de vehículos
- [x] Editar/eliminar publicaciones propias
- [x] Ver detalles de vehículos

### Administradores
- [x] Dashboard con estadísticas
- [x] Gestión de usuarios (crear, eliminar, cambiar roles)
- [x] Gestión de publicaciones (ver, eliminar)
- [x] Gestión de categorías (crear, editar, eliminar)
- [x] Crear publicaciones para cualquier usuario

### Sistema
- [x] Subida y validación de imágenes
- [x] Categorización de vehículos
- [x] Búsqueda por categorías
- [x] Páginas de detalle de vehículos
- [x] Sistema de alertas y notificaciones

## 🚀 Roadmap Futuro

- [ ] Sistema de búsqueda avanzada
- [ ] Filtros por precio y características
- [ ] Sistema de favoritos
- [ ] Mensajería entre usuarios
- [ ] API REST
- [ ] Panel de analytics avanzado

## 📄 Licencia

Este proyecto es de código abierto y está disponible bajo la licencia MIT.

## 🤝 Contribución

Las contribuciones son bienvenidas. Por favor:

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

---

**Desarrollado con ❤️ usando PHP y Bootstrap**

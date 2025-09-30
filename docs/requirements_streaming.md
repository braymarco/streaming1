# Especificación Funcional y Técnica — Plataforma de Gestión de Cuentas de Streaming (Laravel)

## 1. Objetivo
Construir un sistema de gestión de **ventas y renovaciones de perfiles de servicios OTT** (p.ej., Netflix), administración de **cuentas/perfiles**, **clientes**, **proveedores**, **movimientos (ingresos/gastos)**, **cortes**, **cuentas caídas**, **roles y permisos**, **webhooks**, **temas** y **seguridad** (sesiones y 2FA), con **emisión de recibos PDF** y **copiado de credenciales** tras completar operaciones.

## 2. Alcance
- **Front**: Laravel Blade + Tailwind (opcional), Alpine.js opcional (sin Livewire).
- **Back**: Laravel 12 (Controllers/Services/Jobs), Policies + Gates, Validations FormRequest.
- **DB**: MySQL/MariaDB o PostgreSQL.
- **Infra**: Storage local/S3 para PDFs, colas (Redis) para envíos/recibos.
- **Auth**: Laravel Fortify o Breeze (sin Livewire), sesiones tradicionales; soporte 2FA.
- **APIs**: Endpoints REST internos para flujos async (webhooks entrantes/salientes).
- **PDF**: Dompdf o Snappy para recibos de venta/renovación.

## 3. Roles y Permisos
- **Roles**: *Superadmin, Admin, Vendedor, Operador, Contador, Soporte*.
- **Permisos**: ver/crear/editar/borrar para *Cuentas, Perfiles, Clientes, Servicios, Proveedores, Movimientos, Cortes, Cuentas Caídas, Renovaciones, Usuarios, Roles, Webhooks, Ajustes*.

## 4. Módulos y Requisitos Funcionales

### 4.1. Dashboard
KPIs diarios/mensuales, acciones rápidas: **Venta Rápida** y **Renovar Perfil**.

### 4.2. Tienda → Venta Rápida
Flujo: seleccionar servicio → elegir perfil → asignar cliente + datos → confirmar → generar recibo PDF y copiar credenciales.
Notas: Validar disponibilidad, registrar ingreso, bloqueo optimista.

### 4.3. Renovación de Perfil
**Flujo**
1. Buscar cliente/perfil.
2. Mostrar vencimiento actual y un **selector de fecha de nuevo vencimiento**.
3. Botones de atajo (+15 días, +1m, +3m, etc.) que rellenan el selector pero el usuario puede editar libremente.
4. Confirmar → registrar renovación, actualizar `profiles.due_at` a la fecha elegida, registrar movimiento, generar PDF, copiar credenciales.

**Notas de negocio**
- La renovación **no suma automáticamente meses fijos**.
- La **fuente de verdad** es la **fecha elegida por el operador**.
- Los atajos son sugerencias editables.

### 4.4. Movimientos
Histórico de ingresos y gastos, registrar manual o automáticos desde ventas/renovaciones.

### 4.5. Cuentas (por Servicio)
ABM de cuentas; importar por CSV; ver perfiles disponibles/asignados; mover, vender, renovar, eliminar perfil.

### 4.6. Panel de Renovaciones
Listado de perfiles próximos a vencer.

### 4.7. Cortes
Listado de perfiles vencidos con acción cortar.

### 4.8. Cuentas Caídas
Reportar, gestionar estado (pendiente/resuelta).

### 4.9. Clientes
ABM de clientes; importar por CSV; detalle con perfiles activos.

### 4.10. Servicios
ABM de servicios; URL de acceso y plantillas de entrega/renovación.

### 4.11. Proveedores
ABM de proveedores y asociación a cuentas.

### 4.12. Equipo (Roles y Permisos)
CRUD de roles y usuarios.

### 4.13. Ajustes
Generales: nombre de tienda, zona horaria, moneda, tema.  
API & Webhooks, tareas y recordatorios.

### 4.14. Cuenta & Perfil
Datos personales, cambiar contraseña, eliminar cuenta.

### 4.15. Seguridad
Sesiones activas, 2FA, cierre remoto.

## 5. Requisitos No Funcionales
- Rendimiento <200ms p95.
- Concurrencia con bloqueo a nivel perfil.
- Auditoría de cambios sensibles.
- Seguridad: cifrado de contraseñas de cuentas, 2FA, rate limiting.
- UX: confirmaciones explícitas en acciones destructivas.

## 6. Modelo de Datos (resumen)
- users, roles, permissions, clients, services, providers
- accounts, profiles, sales, renewals (`due_before`, `due_after`, `months` opcional)
- transactions, drops, cuts, webhooks, api_tokens, settings, audit_logs

## 7. Casos de Uso y Procesos

### 7.1. Venta Rápida
Precondiciones: perfil disponible.  
Proceso: seleccionar servicio, perfil, cliente, confirmar, actualizar perfil, registrar ingreso, PDF, copiar credenciales.

### 7.2. Renovación de Perfil
Proceso: buscar perfil, elegir fecha de vencimiento, confirmar, actualizar `due_at`, registrar ingreso, PDF, copiar credenciales.  
Postcondiciones: perfil con nuevo vencimiento, recibo generado.

### 7.3. Cortes
Ejecutar corte sobre cuentas/perfiles vencidos.

### 7.4. Cuentas Caídas
Reportar y gestionar ciclo de vida.

### 7.5. Gestión de Perfiles
Mover/eliminar perfiles, registrar auditoría.

### 7.6. Movimientos
Ingreso/gasto manual y automático.

### 7.7. Servicios y Plantillas
Definir mensajes con placeholders.

### 7.8. Equipo
Roles y permisos.

### 7.9. Ajustes y Webhooks
Configurar tokens, registrar endpoints.

### 7.10. Seguridad
2FA, sesiones activas, cierre remoto.

## 8. Reglas de Negocio
- Un perfil pertenece a una sola cuenta y cliente.
- Renovar = establecer **fecha elegida** como vencimiento (atajos son sugerencias).

## 9. Validaciones
- Email único por servicio.
- due_after obligatorio, debe ser fecha válida.
- Advertir si due_after <= due_before.
- Guardar auditoría de cambios.

## 10. Auditoría
Registrar before/after de cambios sensibles.

## 11. Webhooks
Eventos: sale.created, renewal.created, etc.  
Formato JSON con firma HMAC.

## 12. Configuración Renovaciones
- Base de atajos: desde vencimiento actual o desde hoy.  
- Retroactividad permitida.  
- Periodos editables.

## 13. QA (Casos de prueba)
1. Renovación manual con fecha distinta.  
2. Renovación con atajo y edición posterior.  
3. Renovación retroactiva.  
4. Renovación con fecha menor o igual al vencimiento actual (requiere confirmación).  
5. Renovación fuera de rango → error.

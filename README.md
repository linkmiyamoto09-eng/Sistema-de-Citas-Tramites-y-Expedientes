# Sistema de Expedientes de Trámites y Citas (SETC)

Plataforma web desarrollada con **PHP 8.4** y **Laravel 13** bajo arquitectura **MVC** para digitalizar la atención ciudadana, la recepción y evaluación técnica de documentos en PDF, el agendamiento de citas con pase QR, la emisión de resoluciones oficiales y la trazabilidad en bitácora.

---

## 1. Problema que resuelve

La gestión tradicional en ventanilla genera filas presenciales, extravío o deterioro de expedientes en papel, falta de visibilidad sobre el estado del trámite y reparto desigual de carga entre revisores. **SETC** centraliza todo el ciclo en un flujo de cinco etapas en línea:

1. **Registro de solicitud:** Carga validada de documentos PDF (máximo 10 MB) y asignación atómica de folio único (`SETC-YYYY-NNNNN`).
2. **Asignación:** Distribución equilibrada de expedientes hacia los revisores técnicos desde la matriz de cargas.
3. **Revisión y subsanaciones:** Evaluación por requisito en visor PDF integrado, observaciones puntuales y carga de nuevas versiones sin sobrescribir archivos previos.
4. **Dictamen técnico:** Emisión de pronunciamiento (`Aprobado`, `Observado` o `Rechazado`) sujeto a la calificación previa de los documentos.
5. **Resolución final y citas:** Formalización de resolución oficial en PDF con código QR de verificación y agendamiento de citas presenciales con pase digital QR.

---

## 2. Requisitos del entorno

* **PHP:** 8.4+ (extensiones `pdo`, `pdo_mysql`, `pdo_sqlite`, `gd`, `intl`, `mbstring`, `opcache`)
* **Composer:** 2.8+
* **Node.js / npm:** Node 22+
* **Base de datos:** MariaDB 11 / MySQL 8+ (o SQLite 3 para desarrollo ligero)
* **Contenedores (opcional):** Docker y Docker Compose v2

---

## 3. Instalación local (sin Docker)

```bash
# 1. Instalar dependencias de PHP y JavaScript
composer install
npm install

# 2. Copiar configuración base y generar clave de aplicación
cp .env.example .env
php artisan key:generate

# 3. Configurar base de datos en .env (MySQL/MariaDB o SQLite) y ejecutar migraciones + seeders
php artisan migrate --seed

# 4. Compilar recursos front-end (Tailwind CSS y Alpine.js / Vite)
npm run build

# 5. Iniciar servidor local
php artisan serve
```

---

## 4. Despliegue con Docker (`Dockerfile` + `compose.yaml`)

El proyecto incluye `Dockerfile` multi-etapa (Node 22 → Composer 2.8 → PHP 8.4 FPM + Nginx + Supervisor) y `compose.yaml` con aplicación, servidor web, **MariaDB 11** con volumen persistente (`mariadb_data`), worker de colas, scheduler y Mailpit:

```bash
# 1. Definir variables de entorno para Docker (opcional, o copiar .env.example a .env.docker)
cp .env.example .env.docker
# Ajustar APP_KEY, APP_DEBUG=false y credenciales de BD en .env.docker

# 2. Construir e iniciar todos los servicios
docker compose -f compose.yaml up -d --build

# 3. Ejecutar seeders de demostración en el primer arranque
docker exec -it setc_app php artisan db:seed --force
```

* Aplicación web: `http://localhost:8080`
* Bandeja de correos (Mailpit): `http://localhost:8025`

*(Para desarrollo local ligero con SQLite también se conserva `docker-compose.yaml`).*

---

## 5. Roles del sistema y cuentas de demostración

Después de ejecutar `SistemaTramitesCitasSeeder`, quedan disponibles las siguientes cuentas de prueba por rol:

| Rol | Correo | Contraseña | Capacidades principales |
| :--- | :--- | :--- | :--- |
| **Administrador** | `admin@tramites.gob.mx` | `admin123` | Gestión de usuarios y roles, catálogo de trámites/versiones/requisitos, bitácora completa de expedientes y eventos de usuario. |
| **Supervisor** | `supervisor@tramites.gob.mx` | `supervisor123` | Tablero de cargas, matriz de asignación/reasignación, formalización de resoluciones finales, supervisión de citas y bitácora. |
| **Revisor Técnico** | `revisor@tramites.gob.mx` | `revisor123` | Mesa de dictamen con visor PDF, calificación de recaudos, emisión de dictamen técnico y control de citas asignadas. |
| **Ciudadano** | `carlos.mendoza@email.com` | `password123` | Registro de solicitudes, seguimiento en línea de tiempo de 5 fases, subsanaciones, agenda de citas y descarga de pase QR / resolución PDF. |

---

## 6. Endpoint JSON y reportes

### Endpoint JSON (`fetch`)
* **`POST /asistente/chat`** (`asistente.chat` → `ChatbotController@chat`):
  * **Consumo:** Invocado desde el widget del asistente virtual en `resources/js/chatbot.js` mediante `fetch()`.
  * **Entrada JSON:** `{ "mensaje": "¿Qué requisitos pide el trámite?" }`
  * **Respuesta JSON:** `{ "ok": true, "respuesta": "...", "fuente": "gemini|local" }`

### Reportes y exportación
* Tableros operativos para Administrador, Supervisor y Revisor Técnico.
* Bitácora institucional filtrable con **exportación a CSV** (`GET /portal/auditoria?export=csv`).
* Comprobantes oficiales en **PDF** mediante Spatie Laravel PDF (Pase digital de cita y Resolución oficial con código QR).

---

## 7. Guía breve de respaldo y actualización

### Respaldo de base de datos (MariaDB en `compose.yaml`)
```bash
docker exec setc_db mariadb-dump -u setc -psetc_secret setc > respaldo_setc_$(date +%F).sql
```

### Restauración
```bash
docker exec -i setc_db mariadb -u setc -psetc_secret setc < respaldo_setc_YYYY-MM-DD.sql
```

### Actualización de la aplicación
```bash
git pull origin main
docker compose -f compose.yaml up -d --build
docker exec setc_app php artisan migrate --force
```

---

## 8. Pruebas automatizadas

```bash
php artisan test --compact
```

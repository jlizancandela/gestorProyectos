# Requisitos — Task Manager API (Laravel)

## Descripción del proyecto

API REST para gestión de tareas organizadas por proyectos. Varios usuarios pueden colaborar en un mismo proyecto, con control de acceso por rol y seguimiento de estado de tareas.

**Stack:** Laravel 11, MySQL, Sanctum, Pest, Scribe (docs)

---

## Roles

| Rol | Descripción |
|-----|-------------|
| `owner` | Crea el proyecto, puede eliminar, invitar y gestionar todo |
| `member` | Puede crear y gestionar tareas del proyecto |

---

## Módulos y User Stories

---

### Módulo 1 — Autenticación

---

#### US-01: Registro de usuario

- **Summary:** Permitir a un nuevo usuario crear una cuenta para acceder a la API

**Use Case:**
- **As a** visitante sin cuenta
- **I want to** registrarme con nombre, email y contraseña
- **so that** puedo acceder a la API y gestionar mis proyectos

**Acceptance Criteria:**
- **Scenario:** Registro exitoso con datos válidos
- **Given:** No tengo cuenta en la aplicación
- **When:** Hago POST /api/v1/register con nombre, email y contraseña válidos
- **Then:** Se crea mi cuenta y recibo un token de acceso

---

#### US-02: Login

- **Summary:** Autenticar al usuario para obtener un token de acceso

**Use Case:**
- **As a** usuario registrado
- **I want to** hacer login con mi email y contraseña
- **so that** obtengo un token para hacer peticiones autenticadas

**Acceptance Criteria:**
- **Scenario:** Login exitoso
- **Given:** Tengo una cuenta registrada
- **When:** Hago POST /api/v1/login con credenciales correctas
- **Then:** Recibo un token Bearer de Sanctum

---

#### US-03: Logout

- **Summary:** Invalidar el token actual del usuario

**Use Case:**
- **As a** usuario autenticado
- **I want to** cerrar sesión
- **so that** mi token queda invalidado y no puede usarse más

**Acceptance Criteria:**
- **Scenario:** Logout exitoso
- **Given:** Tengo un token activo
- **When:** Hago POST /api/v1/logout con el token en la cabecera
- **Then:** El token queda eliminado y las siguientes peticiones con ese token devuelven 401

---

### Módulo 2 — Proyectos

---

#### US-04: Crear proyecto

- **Summary:** Permitir al usuario crear un proyecto del que será owner

**Use Case:**
- **As a** usuario autenticado
- **I want to** crear un proyecto con nombre y descripción
- **so that** puedo organizar mis tareas dentro de él

**Acceptance Criteria:**
- **Scenario:** Creación de proyecto exitosa
- **Given:** Estoy autenticado
- **When:** Hago POST /api/v1/projects con nombre y descripción
- **Then:** Se crea el proyecto y quedo asignado como owner

---

#### US-05: Listar mis proyectos

- **Summary:** Ver todos los proyectos en los que participo

**Use Case:**
- **As a** usuario autenticado
- **I want to** ver la lista de proyectos donde soy owner o member
- **so that** puedo acceder rápidamente a cualquiera de ellos

**Acceptance Criteria:**
- **Scenario:** Listado paginado de proyectos
- **Given:** Estoy autenticado y tengo proyectos asociados
- **When:** Hago GET /api/v1/projects
- **Then:** Recibo una lista paginada solo con mis proyectos, no los de otros usuarios

---

#### US-06: Ver detalle de un proyecto

- **Summary:** Consultar la información completa de un proyecto concreto

**Use Case:**
- **As a** usuario autenticado y miembro del proyecto
- **I want to** ver los detalles de un proyecto
- **so that** conozco su descripción, miembros y estado general

**Acceptance Criteria:**
- **Scenario:** Acceso a proyecto propio
- **Given:** Soy owner o member del proyecto
- **When:** Hago GET /api/v1/projects/{id}
- **Then:** Recibo los datos del proyecto con la lista de miembros

---

#### US-07: Actualizar proyecto

- **Summary:** Editar nombre o descripción de un proyecto

**Use Case:**
- **As a** owner del proyecto
- **I want to** editar el nombre o descripción del proyecto
- **so that** la información se mantiene actualizada

**Acceptance Criteria:**
- **Scenario:** Edición exitosa por el owner
- **Given:** Soy owner del proyecto
- **When:** Hago PUT /api/v1/projects/{id} con los nuevos datos
- **Then:** El proyecto queda actualizado y recibo los datos nuevos

---

#### US-08: Eliminar proyecto

- **Summary:** Borrar un proyecto y todas sus tareas asociadas

**Use Case:**
- **As a** owner del proyecto
- **I want to** eliminar un proyecto
- **so that** desaparece junto con todas sus tareas y miembros

**Acceptance Criteria:**
- **Scenario:** Eliminación exitosa por el owner
- **Given:** Soy owner del proyecto
- **When:** Hago DELETE /api/v1/projects/{id}
- **Then:** El proyecto y sus tareas quedan eliminados, los members reciben 404 al intentar acceder

---

#### US-09: Invitar miembro al proyecto

- **Summary:** Añadir otro usuario como miembro de un proyecto

**Use Case:**
- **As a** owner del proyecto
- **I want to** invitar a otro usuario por email
- **so that** pueda colaborar en el proyecto y gestionar tareas

**Acceptance Criteria:**
- **Scenario:** Invitación exitosa
- **Given:** Soy owner y el email corresponde a un usuario registrado
- **When:** Hago POST /api/v1/projects/{id}/members con el email
- **Then:** El usuario queda añadido como member del proyecto

---

#### US-10: Eliminar miembro del proyecto

- **Summary:** Retirar a un miembro de un proyecto

**Use Case:**
- **As a** owner del proyecto
- **I want to** eliminar a un miembro del proyecto
- **so that** pierde acceso a las tareas y al proyecto

**Acceptance Criteria:**
- **Scenario:** Expulsión exitosa
- **Given:** Soy owner y el usuario es member del proyecto
- **When:** Hago DELETE /api/v1/projects/{id}/members/{userId}
- **Then:** El usuario pierde acceso al proyecto y recibe 403 en futuras peticiones

---

### Módulo 3 — Tareas

---

#### US-11: Crear tarea

- **Summary:** Añadir una tarea a un proyecto

**Use Case:**
- **As a** miembro o owner del proyecto
- **I want to** crear una tarea con título, descripción, prioridad y fecha límite
- **so that** queda registrada y asignable dentro del proyecto

**Acceptance Criteria:**
- **Scenario:** Creación de tarea exitosa
- **Given:** Soy miembro o owner del proyecto
- **When:** Hago POST /api/v1/projects/{id}/tasks con los datos de la tarea
- **Then:** La tarea se crea con estado `pending` por defecto

---

#### US-12: Listar tareas de un proyecto

- **Summary:** Ver todas las tareas de un proyecto con filtros

**Use Case:**
- **As a** miembro o owner del proyecto
- **I want to** listar las tareas filtrando por estado o prioridad
- **so that** puedo ver rápidamente qué tareas están pendientes o son urgentes

**Acceptance Criteria:**
- **Scenario:** Listado con filtro por estado
- **Given:** Soy miembro del proyecto y hay tareas creadas
- **When:** Hago GET /api/v1/projects/{id}/tasks?status=pending
- **Then:** Recibo solo las tareas con ese estado, paginadas

---

#### US-13: Ver detalle de una tarea

- **Summary:** Consultar toda la información de una tarea concreta

**Use Case:**
- **As a** miembro o owner del proyecto
- **I want to** ver el detalle completo de una tarea
- **so that** conozco su descripción, estado, prioridad, asignado y fecha límite

**Acceptance Criteria:**
- **Scenario:** Consulta exitosa de tarea
- **Given:** Soy miembro del proyecto al que pertenece la tarea
- **When:** Hago GET /api/v1/projects/{projectId}/tasks/{taskId}
- **Then:** Recibo todos los datos de la tarea incluido el usuario asignado

---

#### US-14: Actualizar tarea

- **Summary:** Editar los datos de una tarea existente

**Use Case:**
- **As a** miembro o owner del proyecto
- **I want to** editar el título, descripción, prioridad o fecha límite de una tarea
- **so that** la tarea refleja la información más actual

**Acceptance Criteria:**
- **Scenario:** Edición exitosa
- **Given:** Soy miembro del proyecto
- **When:** Hago PUT /api/v1/projects/{projectId}/tasks/{taskId} con los nuevos datos
- **Then:** La tarea queda actualizada y recibo los datos nuevos

---

#### US-15: Cambiar estado de una tarea

- **Summary:** Avanzar o retroceder el estado de una tarea

**Use Case:**
- **As a** miembro o owner del proyecto
- **I want to** cambiar el estado de una tarea (pending → in_progress → done)
- **so that** el equipo sabe en qué punto está cada tarea

**Acceptance Criteria:**
- **Scenario:** Cambio de estado válido
- **Given:** Soy miembro del proyecto y la tarea existe
- **When:** Hago PATCH /api/v1/projects/{projectId}/tasks/{taskId}/status con el nuevo estado
- **Then:** El estado de la tarea se actualiza y recibo la tarea con el estado nuevo

---

#### US-16: Asignar tarea a un miembro

- **Summary:** Asignar una tarea a un usuario del proyecto

**Use Case:**
- **As a** owner o miembro del proyecto
- **I want to** asignar una tarea a otro miembro
- **so that** queda claro quién es responsable de completarla

**Acceptance Criteria:**
- **Scenario:** Asignación exitosa
- **Given:** Soy miembro del proyecto y el usuario asignado también lo es
- **When:** Hago PATCH /api/v1/projects/{projectId}/tasks/{taskId}/assign con el userId
- **Then:** La tarea queda asignada al usuario indicado

---

#### US-17: Eliminar tarea

- **Summary:** Borrar una tarea de un proyecto

**Use Case:**
- **As a** owner del proyecto
- **I want to** eliminar una tarea
- **so that** desaparece del proyecto sin dejar rastro

**Acceptance Criteria:**
- **Scenario:** Eliminación exitosa
- **Given:** Soy owner del proyecto
- **When:** Hago DELETE /api/v1/projects/{projectId}/tasks/{taskId}
- **Then:** La tarea queda eliminada y devuelve 204

---

## Modelo de datos (esquema básico)

```
users
  id, name, email, password, created_at, updated_at

projects
  id, name, description, owner_id (FK users), created_at, updated_at

project_user (pivot)
  project_id (FK), user_id (FK), role (owner|member)

tasks
  id, project_id (FK), title, description,
  status (pending|in_progress|done),
  priority (low|medium|high),
  due_date, assigned_to (FK users nullable),
  created_at, updated_at
```

---

## Endpoints resumen

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| POST | /api/v1/register | Registro |
| POST | /api/v1/login | Login |
| POST | /api/v1/logout | Logout |
| GET | /api/v1/projects | Listar proyectos |
| POST | /api/v1/projects | Crear proyecto |
| GET | /api/v1/projects/{id} | Ver proyecto |
| PUT | /api/v1/projects/{id} | Actualizar proyecto |
| DELETE | /api/v1/projects/{id} | Eliminar proyecto |
| POST | /api/v1/projects/{id}/members | Añadir miembro |
| DELETE | /api/v1/projects/{id}/members/{userId} | Eliminar miembro |
| GET | /api/v1/projects/{id}/tasks | Listar tareas |
| POST | /api/v1/projects/{id}/tasks | Crear tarea |
| GET | /api/v1/projects/{id}/tasks/{taskId} | Ver tarea |
| PUT | /api/v1/projects/{id}/tasks/{taskId} | Actualizar tarea |
| PATCH | /api/v1/projects/{id}/tasks/{taskId}/status | Cambiar estado |
| PATCH | /api/v1/projects/{id}/tasks/{taskId}/assign | Asignar tarea |
| DELETE | /api/v1/projects/{id}/tasks/{taskId} | Eliminar tarea |

---

## Conceptos de Laravel que cubre este proyecto

| Concepto | Dónde aparece |
|----------|---------------|
| Migrations | Todas las tablas |
| Eloquent relationships | User → Projects, Project → Tasks, pivot |
| Sanctum | Autenticación |
| Form Requests | Validaciones de entrada |
| API Resources | Transformación de respuestas JSON |
| Policies | Control de acceso owner vs member |
| Scopes | Filtros en tareas (por estado, prioridad) |
| Pest | Tests de todos los endpoints |
| Scribe | Documentación automática de la API |

---

## Lo que NO incluye (por ahora)

- Notificaciones por email
- Comentarios en tareas
- Adjuntos / ficheros
- Frontend de ningún tipo

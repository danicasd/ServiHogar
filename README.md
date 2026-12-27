# Castro Delgado Daniela Beatriz
# ServiHogar  — REST API

Proyecto final del Módulo 9 — PHP
Diplomado en Desarrollo y Optimización de Sitios Web
DGTIC — Universidad Nacional Autónoma de México (UNAM)

## 1. Descripción del proyecto

ServiHogar es una API REST desarrollada con PHP y Laravel
para gestionar un catálogo de servicios para el hogar y sus
reservaciones.

El proyecto retoma el concepto de ServiHogar y lo adapta
a una arquitectura backend basada en servicios REST,
incorporando persistencia de datos, validaciones, restricciones
de integridad y respuestas en formato JSON.

El sistema permite:

- Consultar y registrar categorías.
- Consultar y registrar servicios.
- Consultar y registrar reservaciones.
- Validar la información recibida mediante solicitudes HTTP.
- Mantener la integridad de las relaciones entre entidades.
- Calcular automáticamente el total de una reservación.
- Gestionar respuestas HTTP de acuerdo con el resultado
  de cada operación.

## 2. Tecnologías utilizadas

| Tecnología | Versión |
|---|---|
| PHP | 8.5.12 |
| Laravel | ^13.17 |
| MySQL | 8.4 |
| Composer | 2.8 |
| phpMyAdmin | 5.2 |
| Apache | Incluido en la imagen de PHP |
| Docker | Docker Engine |
| Docker Compose | Compose V2 |
| Eloquent ORM | Incluido en Laravel |
| PDO | Extensión de PHP |

El entorno de desarrollo está contenerizado mediante Docker,
lo que facilita su instalación y ejecución sin necesidad de
configurar PHP, Apache o MySQL directamente en el equipo.

## 3. Arquitectura del proyecto

El proyecto utiliza una arquitectura basada en la separación
de responsabilidades que proporciona Laravel.

Flujo general de una solicitud:

```text
Cliente HTTP
     |
     v
Rutas de la API
     |
     v
Form Requests (cuando aplica)
     |
     v
Controladores
     |
     v
Modelos Eloquent
     |
     v
Query Builder / PDO
     |
     v
MySQL
     |
     v
Controladores
     |
     v
API Resources
     |
     v
Respuesta JSON
     |
     v
Middleware de formato
     |
     v
Cliente HTTP
```

### Componentes principales

- **Routes:** definen los endpoints y métodos HTTP disponibles.
- **Form Requests:** validan los datos recibidos.
- **Controllers:** coordinan las operaciones y generan respuestas HTTP.
- **Models:** representan las entidades y sus relaciones.
- **Migrations:** definen la estructura y restricciones de la base de datos.
- **Middleware:** establece el formato legible de las respuestas JSON
  procesadas por la API.
- **Eloquent ORM:** gestiona la persistencia y el acceso a datos.
- **API Resources:** transforman los modelos Eloquent en
  representaciones JSON, controlando los atributos y las
  relaciones que se exponen al cliente.

## 4. Estructura del proyecto

```text
servihogar/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── CategoryController.php
│   │   │   ├── ServiceController.php
│   │   │   └── BookingController.php
│   │   ├── Middleware/
│   │   │   └── FormatJsonResponse.php
│   │   └── Requests/
│   │   |   ├── StoreCategoryRequest.php
│   │   |   ├── StoreServiceRequest.php
│   │   |   └── StoreBookingRequest.php
│   │   ├── Resources/
│   │   │   ├── CategoryResource.php
│   │   │   ├── ServiceResource.php
│   │   │   └── BookingResource.php
│   └── Models/
│       ├── Category.php
│       ├── Service.php
│       └── Booking.php
├── bootstrap/
│   └── app.php
├── database/
│   ├── migrations/
│   └── sql/
│       ├── servihogar.sql
│       └── sample_data.sql
├── docker/
│   └── php/
│       ├── Dockerfile
│       ├── php.ini
│       ├── vhost.conf
│       └── xdebug.ini
├── routes/
│   └── api.php
├── .env.example
├── composer.json
├── composer.lock
└── README.md
```

Se muestran únicamente los archivos y directorios principales
relacionados con la implementación.

## 5. Modelo de datos

La base de datos está compuesta por tres entidades de negocio
relacionadas: categorías, servicios y reservaciones.

### Diagrama de relaciones

```text
+------------------+
|    categories    |
+------------------+
| PK id            |
|    name (UNIQUE) |
|    description   |
|    status        |
+------------------+
         |
         | 1
         |
         | N
+----------------------+
|       services       |
+----------------------+
| PK id                |
| FK category_id       |
|    name              |
|    description       |
|    base_price        |
|    estimated_duration|
|    status            |
+----------------------+
         |
         | 1
         |
         | N
+------------------+
|     bookings     |
+------------------+
| PK id            |
| FK service_id    |
|    scheduled_at  |
|    status        |
|    total         |
|    notes         |
+------------------+
```

### 5.1. Categorías (categories)

Almacena las clasificaciones de los servicios disponibles.

| Campo | Tipo | Restricción |
|---|---|---|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT |
| name | VARCHAR(255) | NOT NULL, UNIQUE |
| description | TEXT | NULL |
| status | BOOLEAN | DEFAULT TRUE |
| created_at | TIMESTAMP | NULL |
| updated_at | TIMESTAMP | NULL |

### 5.2. Servicios (services)

Almacena los servicios ofrecidos dentro de cada categoría.

| Campo | Tipo | Restricción |
|---|---|---|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT |
| name | VARCHAR(255) | NOT NULL |
| category_id | BIGINT UNSIGNED | FK, NOT NULL |
| description | TEXT | NULL |
| base_price | DECIMAL(10,2) | NOT NULL |
| estimated_duration | INT | NULL |
| status | BOOLEAN | DEFAULT TRUE |
| created_at | TIMESTAMP | NULL |
| updated_at | TIMESTAMP | NULL |

La duración estimada se expresa en minutos.

### 5.3. Reservaciones (bookings)

Almacena las solicitudes de reservación de servicios.

| Campo | Tipo | Restricción |
|---|---|---|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT |
| service_id | BIGINT UNSIGNED | FK, NOT NULL |
| scheduled_at | DATETIME | NOT NULL |
| status | VARCHAR(45) | DEFAULT 'pendiente' |
| total | DECIMAL(10,2) | NOT NULL |
| notes | TEXT | NULL |
| created_at | TIMESTAMP | NULL |
| updated_at | TIMESTAMP | NULL |

### 5.4. Restricciones de integridad

La base de datos implementa las siguientes restricciones:

- Claves primarias en las tres entidades.
- Restricción UNIQUE sobre el nombre de las categorías.
- Clave foránea entre services y categories.
- Clave foránea entre bookings y services.
- ON DELETE RESTRICT en ambas relaciones.
- ON UPDATE CASCADE en ambas relaciones.

Estas restricciones permiten mantener la integridad referencial
y evitar registros relacionados con entidades inexistentes.

## 6. Requisitos previos

Para ejecutar el proyecto se requiere:

- Docker Desktop o Docker Engine.
- Docker Compose V2.
- Una terminal de comandos.
- Un navegador web o cliente HTTP, como Postman.
- Conexión a Internet para descargar las imágenes y dependencias
  durante la primera instalación.

No es necesario instalar PHP, Composer, MySQL, Node.js ni XAMPP
directamente en el equipo para consumir la API.

## 7. Instalación y ejecución

Los siguientes comandos están orientados a Windows PowerShell.

### 7.1. Acceder al proyecto

Descomprimir el archivo entregado y abrir una terminal en la
carpeta raíz del proyecto.

### 7.2. Crear el archivo de configuración

```powershell
Copy-Item .env.example .env
```

El archivo .env.example contiene la configuración necesaria
para establecer la conexión con MySQL dentro de Docker.

### 7.3. Construir e iniciar los contenedores

```powershell
docker compose up -d --build
```

Verificar que los servicios estén disponibles:

```powershell
docker compose ps
```

### 7.4. Instalar las dependencias

```powershell
docker compose exec web composer install
```

### 7.5. Generar la clave de Laravel

```powershell
docker compose exec web php artisan key:generate
```

### 7.6. Ejecutar las migraciones

```powershell
docker compose exec web php artisan migrate
```

Este comando crea las tablas y restricciones necesarias
para el funcionamiento de la aplicación.

### 7.7. Cargar los datos de ejemplo

Acceder a phpMyAdmin:

http://localhost:8082

Seleccionar la base de datos servihogar, ingresar a la pestaña
Importar y seleccionar el archivo:

```text
database/sql/sample_data.sql
```

La importación debe realizarse una sola vez sobre las tablas
de negocio vacías creadas mediante las migraciones.

Se cargarán los siguientes registros:

| Entidad | Registros |
|---|---:|
| Categorías | 3 |
| Servicios | 6 |
| Reservaciones | 4 |
| Total | 13 |

### 7.8. Verificar el funcionamiento

Consultar el listado de categorías:

http://localhost:8090/api/categories

Consultar el listado de servicios:

http://localhost:8090/api/services

Consultar el listado de reservaciones:

http://localhost:8090/api/bookings

### 7.9. Detener los contenedores

```powershell
docker compose down
```

Los datos permanecen almacenados en el volumen persistente
de MySQL.

## 8. Configuración del entorno Docker

El proyecto utiliza tres servicios:

| Servicio | Función | Puerto externo |
|---|---|---|
| web | PHP, Apache y Laravel | 8090 |
| db | MySQL | 3308 |
| phpmyadmin | Administración de la base de datos | 8082 |

La comunicación entre Laravel y MySQL se realiza mediante
la red interna de Docker, utilizando el host db y el puerto 3306.

La base de datos utiliza un volumen persistente denominado
servihogar_db_data.

El servicio MySQL cuenta con un healthcheck para verificar
su disponibilidad antes de iniciar los servicios dependientes.

## 9. Endpoints de la API REST

URL base:

```text
http://localhost:8090/api
```

### Categorías

| Método | Endpoint | Descripción |
|---|---|---|
| GET | /categories | Consultar todas las categorías |
| GET | /categories/{id} | Consultar una categoría |
| POST | /categories | Registrar una categoría |

### Servicios

| Método | Endpoint | Descripción |
|---|---|---|
| GET | /services | Consultar todos los servicios |
| GET | /services/{id} | Consultar un servicio |
| POST | /services | Registrar un servicio |

### Reservaciones

| Método | Endpoint | Descripción |
|---|---|---|
| GET | /bookings | Consultar todas las reservaciones |
| GET | /bookings/{id} | Consultar una reservación |
| POST | /bookings | Registrar una reservación |

Las solicitudes POST deben utilizar los encabezados:

```http
Content-Type: application/json
Accept: application/json
```

Se recomienda utilizar Accept: application/json también
en las solicitudes GET para recibir errores en formato JSON.

## 10. Ejemplos de consumo

### 10.1. Consultar un servicio

```http
GET /api/services/3
Accept: application/json
```

Código de respuesta esperado:

```text
200 OK
```

### 10.2. Registrar una categoría

```http
POST /api/categories
Content-Type: application/json
Accept: application/json
```

Cuerpo de la solicitud:

```json
{
    "name": "Jardinería",
    "description": "Servicios de mantenimiento de jardines.",
    "status": true
}
```

Código de respuesta esperado:

```text
201 Created
```

### 10.3. Registrar un servicio

```http
POST /api/services
Content-Type: application/json
Accept: application/json
```

Cuerpo de la solicitud:

```json
{
    "name": "Limpieza de ventanas",
    "category_id": 1,
    "description": "Limpieza de ventanas del hogar.",
    "base_price": 250.00,
    "estimated_duration": 60,
    "status": true
}
```

Código de respuesta esperado:

```text
201 Created
```

### 10.4. Registrar una reservación

```http
POST /api/bookings
Content-Type: application/json
Accept: application/json
```

Cuerpo de la solicitud:

```json
{
    "service_id": 3,
    "scheduled_at": "2027-12-15 10:00:00",
    "notes": "Revisar una fuga de agua en la cocina."
}
```

La fecha debe ser posterior al momento de ejecutar la solicitud.

El sistema obtiene automáticamente el precio del servicio
y establece el estado inicial de la reservación como pendiente.

Código de respuesta esperado:

```text
201 Created
```

## 11. Validación de datos

Las validaciones se implementan mediante Form Requests,
separando esta responsabilidad de los controladores.

### 11.1. Categorías

| Campo | Validación |
|---|---|
| name | Obligatorio, cadena, máximo 255 caracteres |
| description | Opcional, cadena |
| status | Opcional, booleano |

La duplicidad del nombre se controla mediante la restricción
UNIQUE de MySQL y el manejo de excepciones en el controlador.

### 11.2. Servicios

| Campo | Validación |
|---|---|
| name | Obligatorio, cadena, máximo 255 caracteres |
| category_id | Obligatorio, entero, categoría existente |
| description | Opcional, cadena |
| base_price | Obligatorio, numérico, mayor o igual a cero, hasta dos decimales |
| estimated_duration | Opcional, entero, mínimo 1 |
| status | Opcional, booleano |

### 11.3. Reservaciones

| Campo | Validación |
|---|---|
| service_id | Obligatorio, entero, servicio existente |
| scheduled_at | Obligatorio, formato Y-m-d H:i:s, fecha futura |
| notes | Opcional, cadena |

Los campos total y status no son establecidos por el cliente.

El total se obtiene del precio base del servicio seleccionado
y el estado inicial se establece automáticamente como pendiente.

## 12. Códigos de respuesta HTTP

| Código | Significado | Aplicación |
|---|---|---|
| 200 | OK | Consulta realizada correctamente |
| 201 | Created | Registro creado correctamente |
| 404 | Not Found | Recurso inexistente |
| 409 | Conflict | Nombre de categoría duplicado |
| 422 | Unprocessable Content | Error de validación |

La API utiliza los códigos HTTP correspondientes al resultado
de cada operación.

## 13. Acceso a datos y seguridad

El acceso a la base de datos se realiza mediante Eloquent ORM,
que utiliza internamente PDO y consultas preparadas con
parámetros vinculados.

Esto permite separar las instrucciones SQL de los valores
proporcionados por el usuario, evitando la concatenación
directa de datos en las consultas.

Por ejemplo:

```php
$service = Service::findOrFail($data['service_id']);
```

Eloquent genera una consulta parametrizada equivalente a:

```sql
SELECT * FROM services WHERE id = ? LIMIT 1;
```

El identificador se proporciona como un parámetro independiente.

### 13.1. Verificación mediante Laravel Tinker

Durante el desarrollo se comprobó la generación de consultas
parametrizadas utilizando:

```powershell
docker compose exec web php artisan tinker
```

```php
$query = \App\Models\Service::where('id', 3);

$query->toSql();

$query->getBindings();

$query->first();
```

Resultados obtenidos:

```text
select * from `services` where `id` = ?

Bindings: [3]
```

También se verificó la conexión mediante PDO:

```php
$pdo = \Illuminate\Support\Facades\DB::connection()->getPdo();

$pdo instanceof \PDO;

$pdo->getAttribute(\PDO::ATTR_DRIVER_NAME);

$pdo->getAttribute(\PDO::ATTR_EMULATE_PREPARES);
```

Resultados obtenidos:

| Verificación | Resultado |
|---|---|
| Instancia de PDO | true |
| Controlador | mysql |
| Emulación de consultas preparadas | false |

Estos resultados confirman que la conexión utiliza PDO
y está configurada para consultas preparadas nativas.

### 13.2. Medidas adicionales

- Validación de datos mediante Form Requests.
- Restricciones de integridad en la base de datos.
- Uso de atributos fillable para controlar la asignación masiva.
- Generación del total de reservaciones desde el servidor.
- APP_DEBUG desactivado para evitar exponer trazas internas.
- Exclusión del archivo .env de la entrega.
- Generación de una clave de aplicación durante la instalación.

Las credenciales incluidas en Docker Compose corresponden
exclusivamente a un entorno académico de demostración.

Esta configuración no está destinada a producción.

## 14. Representación y formato de las respuestas JSON

### 14.1. API Resources

Se implementaron tres clases que extienden JsonResource
de Laravel:

- CategoryResource.
- ServiceResource.
- BookingResource.

Estas clases permiten definir explícitamente los atributos
que se incluyen en las respuestas JSON, separando la
representación de los datos de su persistencia.

También se utilizan Resources anidados para representar
las relaciones entre entidades:

- ServiceResource incorpora CategoryResource.
- BookingResource incorpora ServiceResource.

Las relaciones se cargan mediante Eloquent utilizando
with() y load(), mientras que los Resources utilizan
whenLoaded() para incluir las relaciones previamente cargadas.

Esta implementación favorece la reutilización de código,
la separación de responsabilidades y la consistencia
del contrato de la API.

### 14.2. Middleware de formato JSON

Se implementó el middleware FormatJsonResponse para mejorar
la legibilidad de las respuestas JSON procesadas por la API.

El middleware utiliza las opciones:

```php
JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
```

Esto facilita la inspección de las respuestas y la visualización
de caracteres especiales durante las pruebas.

## 15. Archivos SQL

El proyecto incluye dos archivos SQL:

### servihogar.sql

Contiene la estructura, restricciones y datos de ejemplo
de las tres entidades de negocio.

Puede utilizarse como respaldo o referencia del modelo
relacional implementado.

No debe importarse después de ejecutar las migraciones,
ya que contiene instrucciones CREATE TABLE.

### sample_data.sql

Contiene únicamente los registros de ejemplo.

Está diseñado para ejecutarse después de las migraciones
sobre las tablas de negocio vacías.

Los registros se insertan en el siguiente orden:

1. Categorías.
2. Servicios.
3. Reservaciones.

De esta manera se respetan las restricciones de claves foráneas
sin necesidad de desactivarlas.

## 16. Pruebas funcionales realizadas

Durante el desarrollo se realizaron pruebas manuales
mediante solicitudes HTTP y consultas a la base de datos.

| Prueba | Resultado esperado | Estado |
|---|---|---|
| Consultar categorías | 200 | Correcto |
| Consultar categoría por ID | 200 | Correcto |
| Crear categoría válida | 201 | Correcto |
| Crear categoría sin nombre | 422 | Correcto |
| Crear categoría duplicada | 409 | Correcto |
| Consultar categoría inexistente | 404 | Correcto |
| Consultar servicios | 200 | Correcto |
| Consultar servicio por ID | 200 | Correcto |
| Crear servicio válido | 201 | Correcto |
| Crear servicio con precio negativo | 422 | Correcto |
| Crear servicio con categoría inexistente | 422 | Correcto |
| Consultar servicio inexistente | 404 | Correcto |
| Consultar reservaciones | 200 | Correcto |
| Consultar reservación por ID | 200 | Correcto |
| Crear reservación válida | 201 | Correcto |
| Crear reservación con fecha pasada | 422 | Correcto |
| Crear reservación con servicio inexistente | 422 | Correcto |
| Consultar reservación inexistente | 404 | Correcto |
| Intentar modificar total y estado desde el cliente | Valores establecidos por el servidor | Correcto |
| Verificar consultas parametrizadas | SQL y parámetros separados | Correcto |
| Verificar conexión PDO | Conexión MySQL mediante PDO | Correcto |
| Consultar categorías mediante API Resources | 200 | Correcto |
| Crear categoría mediante API Resources | 201 | Correcto |
| Verificar duplicidad después de integrar Resources | 409 | Correcto |
| Consultar servicios con categorías anidadas | 200 | Correcto |
| Crear servicio mediante API Resources | 201 | Correcto |
| Consultar reservaciones con servicios y categorías anidadas | 200 | Correcto |
| Crear reservación mediante API Resources | 201 | Correcto |

Adicionalmente, se verificó la persistencia de los registros
y las restricciones de integridad mediante phpMyAdmin.

## 17. Alcance y limitaciones

ServiHogar se desarrolló como un proyecto académico
enfocado en los fundamentos de PHP, persistencia de datos,
validación y desarrollo de servicios REST.

El alcance actual comprende las operaciones de consulta
y creación de categorías, servicios y reservaciones.

Como posibles mejoras futuras se consideran:

- Autenticación y autorización de usuarios.
- Administración de clientes y prestadores de servicios.
- Actualización y eliminación de registros.
- Gestión de disponibilidad y horarios.
- Cancelación de reservaciones.
- Procesamiento de pagos.
- Paginación y filtros de búsqueda.
- Implementación de pruebas automatizadas.
- Desarrollo de una interfaz gráfica.

## 18. Conclusión

El desarrollo de ServiHogar permitió aplicar los
conocimientos adquiridos durante el módulo de PHP mediante
la implementación de una API REST con Laravel y MySQL.

La utilización de modelos, controladores, Form Requests,
API Resources y migraciones permitió organizar el código
y separar las responsabilidades de validación, persistencia,
procesamiento y representación de la información.

Asimismo, el uso de Eloquent, PDO, consultas parametrizadas
y restricciones de integridad permitió implementar un acceso
a datos más seguro y consistente.

Finalmente, Docker facilitó la configuración de un entorno
de desarrollo reproducible y la distribución del proyecto
junto con sus dependencias y archivos de configuración.
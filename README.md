#  API REST TodoCamisetas

## 1. Descripción General del Proyecto

El presente proyecto corresponde al desarrollo de una API REST para la empresa **TodoCamisetas**, orientada a la gestión de inventario de camisetas de fútbol y administración de clientes B2B. La solución fue implementada utilizando **Laravel, MySQL, Nginx y Docker**, siguiendo el stack técnico definido para la asignatura.

La API permite realizar operaciones CRUD sobre las entidades principales del sistema:

* **Camisetas**
* **Clientes**
* **Tallas**

Además, incorpora una regla de negocio específica para calcular el precio final de una camiseta según el cliente que la consulta, tal como exige el caso planteado.

---

## 2. Arquitectura del Proyecto

La solución fue organizada siguiendo una estructura basada en capas, separando responsabilidades entre rutas, controladores, modelos, configuración y base de datos. Esta organización responde al objetivo de mantener una solución modular, clara y mantenible, facilitando el desarrollo y las pruebas del sistema.

### Estructura Principal de Carpetas

📦 todocamisetas-api
 ┣ 📂 app                  # Código principal de la aplicación
 ┃ ┣ 📂 Http
 ┃ ┃ ┗ 📂 Controllers      # Controladores de la API (ej. CamisetaController)
 ┃ ┣ 📂 Models             # Modelos Eloquent (Camiseta, Cliente, Talla, etc.)
 ┃ ┗ 📂 Providers          # Proveedores de servicios
 ┣ 📂 bootstrap            # Archivos de arranque del framework
 ┣ 📂 config               # Configuraciones globales (base de datos, auth, etc.)
 ┣ 📂 database             # Gestión de la base de datos
 ┃ ┣ 📂 factories          # Fábricas de datos para pruebas
 ┃ ┣ 📂 migrations         # Migraciones de las tablas
 ┃ ┗ 📂 seeders            # Semillas para poblar la base de datos
 ┣ 📂 docker               # Configuración de contenedores
 ┃ ┣ 📂 nginx              # Archivos de configuración de Nginx
 ┃ ┗ 📂 php                # Dockerfile de PHP
 ┣ 📂 public               # Entrada pública de la app (index.php)
 ┣ 📂 resources            # Vistas (Blade) y recursos estáticos
 ┣ 📂 routes               # Definición de rutas (api.php, web.php)
 ┣ 📂 storage              # Archivos privados, caché, logs y sesiones
 ┣ 📂 tests                # Pruebas unitarias y de integración (PHPUnit/Pest)
 ┣ 📂 vendor               # Dependencias de Composer (ignorado en git)
 ┣ 📜 .env.example         # Plantilla de variables de entorno
 ┣ 📜 artisan              # CLI de Laravel
 ┣ 📜 composer.json        # Gestión de dependencias de PHP
 ┣ 📜 docker-compose.yml   # Orquestación de servicios
 ┗ 📜 README.md            # Documentación del proyecto
---

##  3. Modelo de Datos

Para cubrir los requerimientos del caso se diseñó un modelo de datos compuesto por cuatro tablas principales:

### 3.1 Tabla `camisetas`

Almacena la información de cada producto. El campo `codigo_producto` se definió como único (representa el SKU). El campo `precio_oferta` es opcional para permitir aplicar la regla de negocio del precio final.

* **Campos principales:** `id`, `titulo`, `club`, `pais`, `tipo`, `color`, `precio`, `precio_oferta`, `detalles`, `codigo_producto`, `created_at`, `updated_at`.

### 3.2 Tabla `clientes`

Almacena los clientes B2B de la empresa. La categoría del cliente puede ser **Regular** o **Preferencial**.

* **Campos principales:** `id`, `nombre_comercial`, `rut_comercial`, `direccion`, `categoria`, `contacto_nombre`, `contacto_email`, `porcentaje_oferta`, `created_at`, `updated_at`.

### 3.3 Tabla `tallas`

Almacena las tallas disponibles.

* **Campos principales:** `id`, `nombre`, `created_at`, `updated_at`.

### 3.4 Tabla `camiseta_talla` (Pivote)

Tabla que resuelve la relación **muchos a muchos** entre camisetas y tallas. Se añadió una restricción única sobre la combinación `camiseta_id` y `talla_id` para evitar duplicados.

* **Campos principales:** `id`, `camiseta_id`, `talla_id`, `created_at`, `updated_at`.

> **Relaciones:**
> * Una camiseta puede tener muchas tallas.
> * Una talla puede pertenecer a muchas camisetas.
> 
> 

---

## 4. Endpoints Implementados

La API fue desarrollada con endpoints RESTful para cada recurso principal, consumibles desde herramientas como Postman y documentables mediante Swagger/OpenAPI.

### Camisetas

| Método | Endpoint | Descripción |
| --- | --- | --- |
| `GET` | `/api/camisetas` | Lista todas las camisetas. |
| `POST` | `/api/camisetas` | Crea una nueva camiseta. |
| `GET` | `/api/camisetas/{id}` | Obtiene una camiseta específica. |
| `PUT` | `/api/camisetas/{id}` | Actualiza una camiseta existente. |
| `DELETE` | `/api/camisetas/{id}` | Elimina una camiseta. |

### Clientes

| Método | Endpoint | Descripción |
| --- | --- | --- |
| `GET` | `/api/clientes` | Lista todos los clientes. |
| `POST` | `/api/clientes` | Crea un nuevo cliente. |
| `GET` | `/api/clientes/{id}` | Obtiene un cliente específico. |
| `PUT` | `/api/clientes/{id}` | Actualiza un cliente existente. |
| `DELETE` | `/api/clientes/{id}` | Elimina un cliente. |

### Tallas

| Método | Endpoint | Descripción |
| --- | --- | --- |
| `GET` | `/api/tallas` | Lista todas las tallas. |
| `POST` | `/api/tallas` | Crea una nueva talla. |
| `GET` | `/api/tallas/{id}` | Obtiene una talla específica. |
| `PUT` | `/api/tallas/{id}` | Actualiza una talla existente. |
| `DELETE` | `/api/tallas/{id}` | Elimina una talla. |

### Endpoints Especiales (Regla de Negocio)

| Método | Endpoint | Descripción |
| --- | --- | --- |
| `GET` | `/api/camisetas/{camiseta}/precio-final/{cliente}` | Retorna la camiseta junto con el cálculo del `precio_final` según el cliente. |
| `GET` | `/api/clientes/{cliente}/camisetas` | Lista las camisetas considerando el precio final aplicable al cliente. |

---

## 5. Validaciones Implementadas

Para asegurar integridad de datos y respuestas consistentes, se implementaron validaciones en los controladores:

* `codigo_producto` único para camisetas.
* `rut_comercial` único para clientes.
* `contacto_email` con formato email válido.
* `precio` y `precio_oferta` con valores numéricos no negativos.
* `categoria` restringida a "Regular" o "Preferencial".
* Validación de existencia de tallas al asociarlas a una camiseta.
* **Restricción de eliminación:** No se puede eliminar una talla si está asociada a una o más camisetas (evita relaciones inválidas en la BD).

---

## 6. Regla de Negocio: Precio Final

Uno de los requerimientos principales del caso es la lógica de precios de oferta según el cliente. El sistema implementa la siguiente regla en sus endpoints especiales:

> 1. Si el cliente corresponde a **90minutos**, su categoría es **Preferencial** y la camiseta posee `precio_oferta`, entonces el campo `precio_final` toma el valor de `precio_oferta`.
> 2. Si el cliente corresponde a **tdeportes** o **no existe oferta** para la camiseta, entonces el campo `precio_final` toma el valor del precio base.
> 
> 

---

##  7. Documentación y Pruebas

* **Postman:** La API fue probada generando solicitudes para crear, listar, actualizar y eliminar recursos, verificando además el funcionamiento del endpoint especial de precio final con clientes reales del caso.
* **Swagger / OpenAPI:** Se integró para documentar los endpoints, sus parámetros, request bodies, respuestas y códigos de error, permitiendo una visualización interactiva de la API en navegador.

---

## 8. Conclusión

La solución desarrollada cumple con los requerimientos principales del caso TodoCamisetas, permitiendo administrar camisetas, clientes y tallas mediante una API REST funcional. Se implementó además la relación muchos a muchos entre camisetas y tallas, junto con la lógica de precio final según cliente, lo que resuelve la necesidad de negocio planteada.

El uso de Laravel, MySQL, Nginx y Docker permitió trabajar en un entorno estructurado, reproducible y alineado con el stack definido en la asignatura. La documentación en Swagger y las pruebas en Postman facilitan la validación y consumo de la API por terceros.

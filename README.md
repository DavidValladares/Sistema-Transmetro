# Sistema-Transmetro
Proyecto Final - Con el objetivo de optimizar la gestión operativa del Transmetro, se desarrolló una aplicación web centralizada que permite a las municipalidades del área metropolitana gestionar en tiempo real todas las operaciones del servicio.
# Sistema de Control Transmetro

Sistema de información para la gestión y control operativo del Transmetro de la Ciudad de Guatemala y municipios aledaños. Desarrollado como proyecto final del curso de Análisis de Sistemas I — Universidad Mariano Gálvez de Guatemala.

---

## Descripción

El sistema permite a las municipalidades gestionar de forma centralizada las operaciones del Transmetro: líneas, estaciones, buses, pilotos, operadores de estación y guardias de seguridad. Incluye un módulo de simulación en tiempo real del recorrido de los buses con alertas automáticas de capacidad.

---

## Características principales

- **Dashboard general** con métricas en tiempo real: líneas activas, buses en ruta, pilotos y alertas
- **Gestión de líneas y estaciones** con orden de recorrido, distancias y cálculo automático de buses mínimos y máximos
- **Control de buses** con barras de ocupación y alertas automáticas al 50% de capacidad
- **Espera automática** de 5 minutos adicionales cuando un bus no alcanza el 25% de su capacidad
- **Gestión de pilotos** con historial educativo, datos de residencia y comunicación
- **Operadores de estación** asignados por turno (Matutino, Vespertino, Nocturno)
- **Guardias de seguridad** asignados por acceso específico de cada estación
- **Simulación de recorrido** con diagrama visual de la ruta, bus en movimiento y registro de eventos
- **Diseño responsivo** adaptado para PC, iPad y teléfono móvil
- **Paleta de colores** oficial del Transmetro de Guatemala

---

## Tecnologías utilizadas

| Capa | Tecnología |
|------|-----------|
| Frontend | HTML5, CSS3, JavaScript (Vanilla) |
| Backend | PHP 8.x |
| Base de datos | MySQL 8.x |
| Iconos | Tabler Icons |
| Servidor local | XAMPP |

---

## Requisitos

- PHP 8.0 o superior
- MySQL 8.0 o superior
- Servidor web (Apache vía XAMPP, o hosting con soporte PHP)

---

## Estructura del proyecto

```
SistemaTransmetro/
├── index.php               # Aplicación principal
├── transmetro_db.sql       # Script de base de datos con datos de ejemplo
└── api/
    ├── config.php          # Configuración de conexión a MySQL
    ├── lineas.php          # CRUD de líneas y estaciones
    ├── estaciones.php      # CRUD de estaciones
    ├── buses.php           # CRUD de buses
    ├── pilotos.php         # CRUD de pilotos
    ├── operadores.php      # CRUD de operadores de estación
    ├── guardias.php        # CRUD de guardias de seguridad
    └── parqueos.php        # CRUD de parqueos
```

---

## Base de datos

El sistema cuenta con las siguientes tablas:

| Tabla | Descripción |
|-------|-------------|
| `municipalidad` | Municipalidades de Guatemala |
| `linea` | Líneas del Transmetro |
| `estacion` | Estaciones por línea con orden y distancias |
| `parqueo` | Parqueos asignados a buses |
| `piloto` | Pilotos con historial educativo y datos de contacto |
| `bus` | Buses con asignación de línea, piloto y parqueo |
| `operador` | Operadores asignados por estación y turno |
| `guardia` | Guardias asignados por acceso de estación y turno |

---

## Datos de ejemplo incluidos

El archivo `transmetro_db.sql` incluye:

- 4 líneas con 23 estaciones en total
- 30 buses con ocupaciones variadas (alertas activas, esperas y estado normal)
- 20 pilotos
- 23 operadores — uno por estación
- 64 guardias distribuidos por acceso
- 5 parqueos

---

## Autor

**David Efraín Valladares Vásquez**  
Carné: 090-20-25247  
Ingeniería en Sistemas de la Información y Ciencias de la Computación  
Universidad Mariano Gálvez de Guatemala  
Curso: Análisis de Sistemas I  

---

## Licencia

Proyecto académico — Universidad Mariano Gálvez de Guatemala, 2026.

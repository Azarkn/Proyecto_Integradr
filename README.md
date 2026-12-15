# Cuentas Claras

Aplicación web para que estudiantes y jóvenes registren sus ingresos y gastos y sepan en qué se les va el dinero.

**URL pública:** https://grandiose-man-fiv.mnz.dom.my.id

## Capturas
![Movimientos](capturas/movimientos.png)
![Resumen](capturas/resumen.png)

## Funciones
- Registro, inicio y cierre de sesión.
- Alta, lista, edición y borrado de movimientos y categorías.
- Búsqueda por texto, con filtros de mes y categoría, sin recargar.
- Resumen del mes: ingresos, gastos, saldo y gasto por categoría.
- Cada usuario ve solo sus datos.

## Tecnologías
PHP 8, MySQL (mysqli con consultas preparadas), HTML, CSS y JavaScript sin frameworks. Publicado en DomCloud.

## Instalación local
1. `git clone https://github.com/Azarkn/Proyecto_Integradr.git`
2. En MySQL: `CREATE DATABASE cuentas_claras CHARACTER SET utf8mb4;`
3. Importa `db.sql` y, si quieres datos de ejemplo, `datos_demo.sql`.
4. Copia `conexion.ejemplo.php` como `conexion.php` y pon tus datos.
5. `php -S localhost:8000`

## Cuentas de prueba
| Correo | Contraseña |
|---|---|
| ana@demo.mx | Demo12345 |
| luis@demo.mx | Demo12345 |

## Cómo usé la IA
Usé Claude en todas las fases: propuso el análisis y el modelo de datos, generó el código, preparó y ejecutó pruebas en local y mejoró la lista de movimientos después de que mi mamá probó la aplicación. Yo creé el repositorio, publiqué en DomCloud, configuré la base de datos y la conexión, y conseguí la prueba con usuario.

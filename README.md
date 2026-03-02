# CRUD-Users-MVC-PHP
Proyecto para la gestion de usuarios (CRUD) donde se aplica MVC en PHP usando MySqlServer en UniServerZ, implementando Bootstrap para los estilos.
Tambien implementa un sistema de control horario (entradas/salidas)

Nuevas Implementaciones
- Login
- Sistema de control horario (entradas/salidas) usando tabla `signing` (id,id_user,time_in,time_out,total_time,date,observaciones)
- los users pueden ver sus propios registros de horario y los admins pueden ver todos los registros de horario.

Tablas de la base de datos:
- Users (id, name, surname, username, pass, rol)
- Signing (id,id_user,time_in,time_out,total_time,date,observaciones)

Funcionalidades:
- Login
- CRUD de usuarios
- Sistema de control horario (entradas/salidas).
    - los users pueden ver sus propios registros de horario y los admins pueden ver todos los registros de horario.
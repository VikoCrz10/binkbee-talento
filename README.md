# BinkBee Talento - Prueba Técnica

Este proyecto es una implementación de una página de listado de talento inspirada en el diseño de **binkbe.com**.  
El objetivo fue recrear una interfaz moderna que permita visualizar profesionales y filtrarlos de manera dinámica.

---

# Tecnologías utilizadas

- **PHP** para generar dinámicamente las tarjetas de talento.
- **HTML5** para la estructura de la interfaz.
- **CSS3** para estilos y diseño responsive.
- **JavaScript (Vanilla)** para la interacción del usuario.
- **LocalStorage** para guardar favoritos del usuario.

---

# Configuración del entorno local

1.Para ejecutar este proyecto localmente se utilizó XAMPP, que incluye Apache y PHP.
2. Copiar el proyecto en la carpeta de XAMPP

Mover la carpeta del proyecto a:
C:\xampp\htdocs\binkbee-talento
3. Iniciar XAMPP

Abrir XAMPP Control Panel

Iniciar el servicio Apache
4. Abrir el proyecto en el navegador

Ir a:
http://localhost/binkbee-talento
Esto ejecutará el archivo principal:
index.php
---

# Decisiones técnicas

Para replicar el diseño de binkbe.com, se tomaron las siguientes decisiones:

1. Generación dinámica de tarjetas

Las tarjetas de talento se generan usando PHP mediante un arreglo de datos en:

data_services.php

Esto permite simular una fuente de datos que posteriormente podría provenir de una base de datos o API.

2. Grid responsive

Se utilizó CSS Grid para construir un layout adaptable:

grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));

Esto permite que las tarjetas se ajusten automáticamente según el tamaño de pantalla.

3. Filtro dinámico de talentos

Se implementó un sistema de búsqueda que permite filtrar por:

nombre

categoría

especialidad

El filtrado se realiza con JavaScript usando atributos data-*.

4. Sistema de favoritos

Cada tarjeta tiene un botón de favoritos.

Los favoritos se almacenan utilizando:

localStorage

Esto permite mantener el estado incluso al recargar la página.
---

# Funcionalidades implementadas

✔ Buscador dinámico de talento
✔ Filtro por categorías
✔ Tarjetas generadas dinámicamente con PHP
✔ Grid responsive
✔ Sistema de favoritos persistente
✔ Interfaz inspirada en el diseño original
---

# Extras añadidos

Además de los requerimientos base se agregaron algunas mejoras visuales:

Animaciones
Mejoras visuales
Tarjetas con sombra y diseño moderno
Botones con efectos hover
Header sticky
Optimización de interfaz

Uso de flexbox y grid para mantener el diseño adaptable

Organización de estilos en archivos separados.


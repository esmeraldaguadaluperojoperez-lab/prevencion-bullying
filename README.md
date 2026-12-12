# Documentación Técnica (README.md)
> **Materia:** Implementación de Aplicaciones Web  
> **Semana 14:** Documentación Técnica, Estructura y Proceso de Despliegue

## 1. Información General del Proyecto

* **Nombre del Proyecto:** YEM - Ya Es Mañana, Unidos Contra el Bullying
* **Institución:** CBTis 49 - Ocotlán, Jalisco
* **Equipo de Desarrollo / Autores:**
    * Esmeralda Rojo - Rol: Líder de Proyecto / Backend / Frontend
    * Cesar Mateo Marin Serrano - Rol: Frontend / UI Designer
    * Yessica Abril Hernandez Luna - Rol: Contenido / QA Tester
* **Grupo y Turno:** 5to Semestre - Grupo E
* **Profesor(a):** Dunia Luna Martinez
* **Enlace al Repositorio en GitHub:** [PON TU ENLACE DE GITHUB AQUÍ]
* **Enlace al Sitio Web Publicado:** http://100.115.92.26/prevencion_bullying/portada.php (Servidor local en Chromebook)
  
## 2. Descripción General y Propósito del Sitio

### 2.1 ¿Qué es este sitio web?
YEM - Ya Es Mañana, Unidos Contra el Bullying es una plataforma interactiva diseñada para concientizar a los estudiantes sobre la convivencia escolar y la prevención del bullying. El sitio permite a los usuarios informarse sobre qué es el bullying, sus tipos y cómo prevenirlo, contestar una encuesta anónima de 15 preguntas y dejar mensajes de apoyo en el Muro de Apoyo. También cuenta con un botón de ayuda urgente para llamar al 911 y un panel privado con contraseña para que solo la administradora vea los mensajes y respuestas.

### 2.2 Problema que resuelve
* Canal digital seguro y anónimo para que los estudiantes expresen cómo se sienten y reporten situaciones de convivencia sin miedo.
* Divulgación de recursos informativos y de apoyo para estudiantes, con información clara, mensajes positivos y acceso rápido a ayuda urgente.

### 2.3 Público Objetivo
1. **Estudiantes de 12 a 18 años:** Para informarse, contestar la encuesta y enviar mensajes de apoyo.
2. **Docentes y Orientadores:** Para revisar las inquietudes recibidas y apoyar a los estudiantes.

## 💻 3. Requisitos del Sistema y Stack Tecnológico

| Capa / Herramienta | Tecnología / Programa | Versión Recomendada | Función en el Proyecto |
| :--- | :--- | :--- | :--- |
| **Frontend** | HTML + CSS | HTML5 / CSS3 | Diseño, colores, tarjetas, portada y formularios |
| **Backend** | PHP | PHP 8.1 | Procesa formularios, guarda mensajes y encuestas, sanitización |
| **Base de Datos** | Archivos .txt | - | Guarda mensajes en `mensajes_apoyo.txt` y respuestas en `respuestas_encuesta.txt` |
| **Servidor Local** | Apache en Chromebook (Linux / Crostini) | Apache 2.4 | Sirve el proyecto en `http://100.115.92.26/prevencion_bullying/` |
| **Hosting Remoto** | No aplica / Servidor local | - | El proyecto se presenta en red local del salón |
| **Gestión BD Remota** | No aplica | - | No se usa phpMyAdmin, se usan archivos .txt |
| **Transferencia FTP** | No aplica / Copia directa | - | Se copian archivos con `cp` a `/var/www/html/` |
| **Control de Versiones** | Git + GitHub | Git 2.x | Guardar versiones y subir el proyecto |
| **Editor de Código** | Nano en Terminal de Linux | - | Edición de archivos .php |

## 📂 4. Estructura de Directorios del Proyecto

```text
prevencion_bullying/
├── portada.php               # Portada con logo YEM y botón Entrar
├── index.php                 # Página principal / Prevención del Bullying
├── que-es.php                # ¿Qué es el bullying?
├── tipos.php                 # Tipos de bullying
├── prevenir.php              # ¿Cómo prevenirlo?
├── encuesta.php              # Encuesta anónima de 15 preguntas
├── muro_apoyo.php            # Muro de Apoyo para dejar mensajes
├── ver_mensajes.php          # Panel privado para ver mensajes (con contraseña)
├── ver_encuestas.php         # Panel privado para ver respuestas (con contraseña)
├── mensajes_apoyo.txt        # Mensajes guardados del muro
├── respuestas_encuesta.txt   # Respuestas guardadas de la encuesta
├── imagenes/
│   ├── logo.jpg              # Logo YEM - Ya Es Mañana
│   ├── bullying1.jpg         # Imagen ¿Qué es el bullying?
│   ├── bullying2.jpg         # Imagen Tipos de bullying
│   └── bullying3.jpg         # Imagen ¿Cómo prevenirlo?
└── README.md                 # Documentación técnica oficial del proyecto

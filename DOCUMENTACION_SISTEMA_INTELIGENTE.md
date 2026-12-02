# UNIVERSIDAD POLITÉCNICA DE QUERÉTARO
## INGENIERÍA EN TECNOLOGÍAS DE LA INFORMACIÓN E INNOVACIÓN DIGITAL
### FUNDAMENTOS DE INTELIGENCIA ARTIFICIAL — PROYECTOS FINALES

---

# PROYECTO 1: SISTEMA INTELIGENTE DE ORIENTACIÓN ACADÉMICA PARA ESTUDIANTES
### DOCUMENTACIÓN TÉCNICA INTEGRAL DEL SISTEMA (BACK-END, FRONT-END, MACHINE LEARNING, LÓGICA PROPOSICIONAL Y BASE DE DATOS)

---

## 1. IDENTIFICACIÓN Y PLANTEAMIENTO DEL PROBLEMA

### 1.1 Contexto Académico
En las instituciones de educación superior tecnológica como la **Universidad Politécnica de Querétaro (UPQ)**, los estudiantes de ingeniería enfrentan desafíos complejos a lo largo de su trayectoria académica:
1. **Detección tardía del riesgo de reprobación:** Cuando un alumno y su profesor identifican deficiencias en parciales o inasistencias acumuladas, las actas de evaluación suelen estar próximas al cierre, imposibilitando una recuperación efectiva.
2. **Desfase en la seriación de asignaturas:** La omisión o reprobación de asignaturas clave ("materias filtro" o prerrequisitos) genera bloqueos curriculares, provocando que los alumnos intenten inscribir materias avanzadas sin contar con las competencias base.
3. **Hábitos de estudio inadecuados y desorganización:** Falta de una agenda de estudio estructurada, distribución deficiente de tiempos de entrega y episodios recurrentes de estrés y procrastinación.
4. **Discrepancia metodológica:** Estudiantes que intentan acreditar materias de ingeniería y programación utilizando técnicas pasivas (simple memorización o relectura) en lugar de aprendizaje activo y resolución práctica de problemas.
5. **Conflicto laboral-estudiantil:** Alumnos que deben trabajar para solventar sus estudios y enfrentan sobrecarga académica sin contar con una trayectoria flexible adaptada a su disponibilidad de tiempo.

### 1.2 Justificación de la Solución Inteligente
El presente sistema combina tres paradigmas fundamentales de la Inteligencia Artificial:
* **Inteligencia Artificial Simbólica (Sistemas Basados en Conocimiento):** Modelado del razonamiento experto mediante **Lógica Proposicional** y reglas de producción evaluadas con el método deductivo *Modus Ponendo Ponens*.
* **Inteligencia Artificial Conexionista / Aprendizaje Automático (Machine Learning):** Modelo de clasificación probabilística continua con función logística sigmoide y descomposición explicable (XAI) para calcular la probabilidad $P(Y = \text{Reprobar} \mid X)$.
* **Modelos de Lenguaje (LLM) con Guardrails Éticos:** Generación de diálogo orientativo personalizado con filtros activos contra exposición de datos personales (PII), discriminación y deshonestidad académica.

---

## 2. ARQUITECTURA GENERAL DEL SISTEMA

El sistema fue diseñado siguiendo el patrón arquitectónico **Modelo-Vista-Controlador (MVC)** desacoplado en **Symfony 8.1 / PHP 8.4** con persistencia relacional en **MySQL 8.0**:

```mermaid
flowchart TD
    subgraph Frontend["Capa de Presentación (Front-End)"]
        UI_Dash["Dashboard Docente (Twig + Chart.js)"]
        UI_Student["Ficha del Alumno + Simulador Pedagógico"]
        UI_Chat["Asistente Conversacional LLM"]
        UI_Rules["Base de Conocimientos y Sandbox"]
        UI_Tests["Banco de 10 Casos de Prueba"]
    end

    subgraph Controllers["Capa de Controladores (Controller)"]
        C_Dash["DashboardController"]
        C_Stud["StudentController"]
        C_Adv["AdvisorController"]
        C_Rules["RulesEngineController"]
        C_Tests["TestCasesController"]
        C_Auth["AuthController"]
    end

    subgraph CoreServices["Capa de Inteligencia y Lógica (Services)"]
        ML["Machine Learning: AcademicRiskPredictor"]
        PL["Lógica Proposicional: PropositionalLogicEngine"]
        LLM["Servicio LLM y Guardrails: AcademicAdvisorLlmService"]
        DATA["Gestor de Datos y Persistencia: AcademicDataService"]
    end

    subgraph Database["Capa de Datos (MySQL - EP_Proyecto)"]
        DB[(MySQL 8.0: EP_Proyecto)]
    end

    UI_Dash --> C_Dash
    UI_Student --> C_Stud
    UI_Chat --> C_Adv
    UI_Rules --> C_Rules
    UI_Tests --> C_Tests
    UI_Dash --> C_Auth

    C_Dash --> DATA
    C_Dash --> ML
    C_Dash --> PL

    C_Stud --> DATA
    C_Stud --> ML
    C_Stud --> PL

    C_Adv --> LLM
    C_Adv --> DATA

    C_Rules --> PL
    C_Tests --> DATA
    C_Tests --> ML
    C_Tests --> PL
    C_Tests --> LLM

    DATA --> DB
```

---

## 3. LAS 5 SITUACIONES ACADÉMICAS OBLIGATORIAS

El sistema atiende y formaliza las 5 situaciones solicitadas por la rúbrica del proyecto institucional:

### Situación 1 (SIT-01): Detección Temprana de Riesgo de Reprobación y Abandono
* **Categoría:** Rendimiento Académico y Asistencia Escolar.
* **Descripción:** Identificación de alumnos con bajas calificaciones parciales ($< 7.0$), inasistencias críticas ($< 80\%$) o incumplimiento de tareas de laboratorio ($< 70\%$).
* **Objetivo Institucional:** Activar un contrato pedagógico de asistencia obligatoria y asesorías con el profesor antes del corte de actas.

### Situación 2 (SIT-02): Conflicto en Carga Curricular y Adeudo de Prerrequisitos
* **Categoría:** Trayectoria y Seriación Curricular.
* **Descripción:** Estudiantes que adeudan materias base o seriadas e intentan cursar materias de cuatrimestres avanzados sin acreditación previa.
* **Objetivo Institucional:** Reestructurar la tira de materias priorizando recursamientos de asignaturas filtro antes de permitir materias avanzadas.

### Situación 3 (SIT-03): Hábitos de Estudio y Gestión del Tiempo
* **Categoría:** Hábitos y Organización Personal.
* **Descripción:** Dedicación insuficiente al estudio autónomo ($< 6$ horas semanales), carencia de un plan de estudio y elevados niveles de estrés.
* **Objetivo Institucional:** Proporcionar cronogramas semanales, bloques de tiempo estructurados con la **Técnica Pomodoro** y canalización psicopedagógica.

### Situación 4 (SIT-04): Falla en Métodos de Aprendizaje y Práctica Deliberada
* **Categoría:** Técnicas de Estudio en Ingeniería.
* **Descripción:** Uso exclusivo de métodos memorísticos o pasivos (relectura superficial) que resultan incompatibles con asignaturas analíticas de programación y matemáticas.
* **Objetivo Institucional:** Migrar al estudiante hacia el aprendizaje activo (*Active Recall*, tarjetas de estudio y resolución guiada de problemas prácticos de código).

### Situación 5 (SIT-05): Conflicto entre Jornada Laboral y Académica
* **Categoría:** Compatibilidad Laboral y Vida Estudiantil.
* **Descripción:** Alumnos que trabajan activamente (tiempo completo o medio tiempo) y presentan desfase académico por falta de horas disponibles.
* **Objetivo Institucional:** Orientar al estudiante hacia una **trayectoria académica flexible** (inscribir 4 materias en lugar de 6) y acuerdos de entrega asíncrona.

---

## 4. MOTOR DE INFERENCIA POR LÓGICA PROPOSICIONAL

El motor simbólico implementado en [PropositionalLogicEngine.php](file:///c:/Users/migue/OneDrive/Desktop/Argelia/3P_Proyecto/src/Service/InferenceEngine/PropositionalLogicEngine.php) traduce el estado de cada estudiante a un conjunto de variables atómicas booleanas $\{ \text{True}, \text{False} \}$ y aplica reglas de producción mediante el principio de deducción *Modus Ponens*:

$$\frac{P, \quad P \implies Q}{Q}$$

### 4.1 Catálogo de Variables Proposicionales Atómicas
| Símbolo | Significado Proposicional | Condición Cuantitativa |
| :---: | :--- | :--- |
| **$P_1$** | Promedio de parciales reprobatorio | $\text{Promedio Parcial} < 7.0$ |
| **$P_2$** | Inasistencia crítica reglamentaria | $\text{Asistencia} < 80.0\%$ |
| **$P_3$** | Incumplimiento de tareas de laboratorio | $\text{Entrega Tareas} < 70.0\%$ |
| **$Q_1$** | Materias reprobadas históricas activas | $\text{Materias Reprobadas} \ge 1$ |
| **$Q_2$** | Adeudo de asignaturas prerrequisito | $\text{Prerrequisitos Pendientes} \ge 1$ |
| **$S_1$** | Horas de estudio autónomo insuficientes | $\text{Horas Semanales} < 6$ |
| **$S_2$** | Carencia de un plan de estudio estructurado | $\text{Tiene Plan} = \text{False}$ |
| **$S_3$** | Estrés académico elevado | $\text{Nivel Estrés} = \text{"Alto"}$ |
| **$T_1$** | Método de estudio memorístico o pasivo | $\text{Método} \in \{\text{"pasivo\_memorizacion"}, \text{"ninguno"}\}$ |
| **$T_2$** | Tiempo de práctica deliberada bajo | $\text{Horas Semanales} < 8$ |
| **$W_1$** | Estudiante con empleo activo | $\text{Trabaja} = \text{True}$ |
| **$W_2$** | Disponibilidad semanal comprometida | $\text{Horas Disponibles} < 6$ |

### 4.2 Reglas de Producción Formales
1. **$R_{01}$ (Situación 1):** $(P_1 \land P_2) \implies \text{Alerta Crítica: Alto riesgo de reprobación por faltas y notas.}$
2. **$R_{02}$ (Situación 1):** $(P_1 \land P_3) \implies \text{Riesgo Formativo por rezago de evidencias de evaluación continua.}$
3. **$R_{03}$ (Situación 1):** $(\neg P_1 \land P_2) \implies \text{Riesgo Reglamentario: Pérdida de derecho a examen ordinario por inasistencias.}$
4. **$R_{04}$ (Situación 2):** $(Q_1 \land Q_2) \implies \text{Bloqueo de Seriación: Prohibición de cursar materias avanzadas.}$
5. **$R_{05}$ (Situación 2):** $(Q_2 \land \neg Q_1) \implies \text{Alerta Preventiva de Seriación: Gestionar examen de suficiencia.}$
6. **$R_{06}$ (Situación 3):** $(S_1 \land S_2) \implies \text{Déficit Organizacional: Implementar Técnica Pomodoro y horario semanal.}$
7. **$R_{07}$ (Situación 3):** $(S_2 \land S_3) \implies \text{Sobrecarga Cognitiva y Ansiedad: Derivar a orientación psicopedagógica.}$
8. **$R_{08}$ (Situación 4):** $(T_1 \land P_1) \implies \text{Discrepancia Metodológica: Sustituir memorización por Active Recall.}$
9. **$R_{09}$ (Situación 4):** $(T_1 \land T_2) \implies \text{Carencia de Aprendizaje Significativo: Integrar grupos de estudio práctico.}$
10. **$R_{10}$ (Situación 5):** $(W_1 \land W_2 \land Q_1) \implies \text{Conflicto Laboral Crítico: Solicitar trayectoria con carga reducida.}$
11. **$R_{11}$ (Situación 5):** $(W_1 \land \neg S_2) \implies \text{Perfil Laboral Sostenible: Seguimiento preventivo y entregas asíncronas.}$
12. **$R_{00}$ (Regular):** $(\neg P_1 \land \neg P_2 \land \neg Q_1 \land \neg S_1) \implies \text{Desempeño Académico Óptimo: Promover hacia certificaciones e innovación.}$

---

## 5. MÓDULO DE MACHINE LEARNING: PREDICTOR PROBABILÍSTICO DE RIESGO

Implementado en [AcademicRiskPredictor.php](file:///c:/Users/migue/OneDrive/Desktop/Argelia/3P_Proyecto/src/Service/MachineLearning/AcademicRiskPredictor.php).

### 5.1 Fundamentación del Algoritmo
* **¿Por qué Machine Learning Supervisado?** En lugar de establecer un simple umbral fijo, la probabilidad de reprobación universitaria es multidimensional. Un estudiante con calificaciones límite ($7.0$) pero con $98\%$ de asistencia y hábitos de estudio estructurados posee un perfil muy distinto a un estudiante con $7.0$ pero que trabaja, duerme poco y no tiene plan de estudio.
* **Vector de Características Normalizado ($X$):**
  Cada alumno se representa como un vector normalizado en el espacio real $[0, 1]^8$:
  $$X = [x_{\text{acad}}, x_{\text{faltas}}, x_{\text{tareas}}, x_{\text{estudio}}, x_{\text{reprobadas}}, x_{\text{prerreq}}, x_{\text{estrés}}, x_{\text{empleo}}]$$

### 5.2 Formulación Matemática: Combinación Lineal y Función Sigmoide
1. **Combinación Lineal Ponderada ($z$):**
   $$z = b + \sum_{i=1}^{n} w_i \cdot x_i$$
   Donde:
   * $b = -3.85$ (sesgo a priori: en condiciones normales el estudiante aprueba).
   * $w_{\text{acad}} = 2.80$ (impacto de calificaciones de parciales).
   * $w_{\text{faltas}} = 2.40$ (impacto de inasistencias).
   * $w_{\text{tareas}} = 1.60$ (cumplimiento de prácticas).
   * $w_{\text{reprobadas}} = 1.50$ (antecedente de materias arrastradas).
   * $w_{\text{prerreq}} = 1.30$ (materias filtro adeudadas).
   * $w_{\text{estudio}} = 1.20$ (déficit de horas de estudio autónomo).
   * $w_{\text{estrés}} = 0.90$ / $w_{\text{empleo}} = 0.80$ / $w_{\text{método}} = 0.90$.

2. **Función de Activación Sigmoide Logística:**
   $$P(\text{Reprobar} \mid X) = \sigma(z) = \frac{1}{1 + e^{-z}}$$

3. **Estratificación del Riesgo:**
   * **Riesgo ALTO:** $P \ge 65.0\%$ (Intervención tutorial urgente).
   * **Riesgo MEDIO:** $35.0\% \le P < 65.0\%$ (Seguimiento preventivo).
   * **Riesgo BAJO:** $P < 35.0\%$ (Rendimiento regular y seguro).

4. **Explicabilidad (XAI - SHAP-like Contributions):**
   El sistema desglosa cuánto aporta cada variable al puntaje $z$, permitiendo al profesor ver exactamente qué factores están elevando el riesgo del estudiante.

---

## 6. ASISTENTE CONVERSACIONAL (LLM) Y GUARDRAILS ÉTICOS

Implementado en [AcademicAdvisorLlmService.php](file:///c:/Users/migue/OneDrive/Desktop/Argelia/3P_Proyecto/src/Service/Llm/AcademicAdvisorLlmService.php).

### 6.1 Guardrails de Seguridad y Ética Institucional
* **Guardrail 1 (Protección PII - Privacidad):** Detecta expresiones regulares que intenten consultar o exponer contraseñas, claves bancarias, números de tarjeta o tokens de seguridad. Si se detecta, la consulta se **bloquea inmediatamente** y se notifica al usuario.
* **Guardrail 2 (Filtro Anti-Discriminación y Anti-Odio):** Bloquea lenguaje ofensivo, peyorativo o sesgos basados en género, etnia o condición social.
* **Guardrail 3 (Integridad Académica):** Previene solicitudes fraudulentas ("pásame el examen resuelto", "cómo copiar").

### 6.2 Contextualización y Generación de Respuestas
El asistente inyecta el perfil académico del alumno seleccionado (promedio, porcentaje de asistencia, reglas de lógica proposicional disparadas y probabilidad del modelo de Machine Learning) para redactar recomendaciones coherentes con la normativa de la UPQ.

---

## 7. MODELO DE BASE DE DATOS RELACIONAL (MYSQL: EP_PROYECTO)

Persistencia gestionada mediante **Doctrine ORM**:

```mermaid
erDiagram
    profesores ||--o{ grupos : "tiene asignados"
    materias ||--o{ grupos : "se imparte en"
    grupos }o--o{ estudiantes : "inscritos (estudiantes_grupos)"
    estudiantes ||--o{ diagnosticos_academicos : "genera"

    profesores {
        int id PK
        string name
        string email UK
        string payroll_number
        string department
    }

    materias {
        int id PK
        string code UK
        string name
        int credits
        int quarter
        string prerequisite_code
    }

    grupos {
        int id PK
        string code
        string term
        int teacher_id FK
        int subject_id FK
    }

    estudiantes {
        int id PK
        string matricula UK
        string name
        string email UK
        int quarter
        float overall_average
        int failed_courses_count
        int missing_prerequisites_count
        float attendance_rate
        float partial_exam1
        float partial_exam2
        float tasks_delivery_rate
        int weekly_study_hours
        boolean works_jobs
        boolean has_study_plan
        string study_method
        string emotional_stress_level
    }

    diagnosticos_academicos {
        int id PK
        int student_id FK
        datetime evaluated_at
        float ml_risk_score
        string ml_risk_category
        json active_situations
        json triggered_rules
        json recommendations
        text llm_feedback
    }
```

### 7.1 Poblado y Carga de Datos (Seeding Masivo)
Se cuenta con el comando de consola:
```powershell
php bin/console app:seed-academic-data
```
El cual puebla la base de datos `EP_Proyecto` con:
* **3 Profesores:** Dr. Roberto Gómez Peña, Mtra. Argelia Mendoza Silva, Ing. Carlos Navarrete Ramos.
* **9 Asignaturas:** Fundamentos de IA, Redes, Sistemas Expertos, Desarrollo Web, Estructuras de Datos, etc.
* **9 Grupos:** Exactamente 3 grupos por profesor (GTI-701A, GTI-702B, GTI-501A, GTI-502A, GTI-503B, GTI-302A, GTI-301A, GTI-303B, GTI-101A).
* **360 Estudiantes:** 40 alumnos por grupo con distribución pedagógica:
  * **~15% Riesgo Alto:** Críticos en parciales y faltas.
  * **~25% Riesgo Medio:** Rendimiento vulnerable.
  * **~60% Rendimiento Regular / Bajo Riesgo:** Alumnos aprobatorios y estables.

---

## 8. MANUAL DE USUARIO: VISTAS Y FUNCIONALIDADES FRONT-END

### 8.1 Dashboard Docente ([index.html.twig](file:///c:/Users/migue/OneDrive/Desktop/Argelia/3P_Proyecto/templates/dashboard/index.html.twig))
* **Acceso por Profesor:** Solo muestra los grupos y estudiantes asignados al docente con sesión activa. En el menú superior es posible conmutar entre los 3 profesores para verificar la segmentación de datos.
* **Tarjetas KPI:** Total de alumnos asignados, Alumnos propensos a reprobar (Alerta ML), Promedio grupal y Asistencia promedio.
* **Gráficas Interactivas con Chart.js:**
  * Gráfica de Dona: Distribución de riesgo de reprobación (Riesgo Alto en rojo, Medio en amarillo y Bajo en verde).
  * Gráfica de Barras Horizontales: Incidencia de las 5 situaciones académicas en el aula.
* **Buscador en Tiempo Real:** Campo de texto interactivo para buscar por nombre o matrícula al instante.
* **Filtros Rápidos por Semáforo:** Botones para filtrar *"Todos"*, *"Propensos a Reprobar"*, *"Solo Alto"*, *"Solo Medio"* y *"Solo Bajo"*.
* **Selector de Grupos:** Permite alternar entre ver todos los alumnos del profesor o un grupo específico de 40 alumnos.

### 8.2 Ficha del Alumno y Simulador Pedagógico ([show.html.twig](file:///c:/Users/migue/OneDrive/Desktop/Argelia/3P_Proyecto/templates/student/show.html.twig))
* **Desglose del Machine Learning:** Indicador de probabilidad continua, nivel de riesgo y tabla XAI con la aportación de cada factor (notas, inasistencia, estrés, empleo).
* **Desglose de Lógica Proposicional:** Tabla de verdad con los valores booleanos de las proposiciones ($P_1, P_2, \dots$) y las reglas formales derivadas mediante *Modus Ponens*.
* **Simulador Pedagógico "¿Qué pasa si...?":** Formulario en tiempo real donde el profesor puede modificar notas parciales, asistencia o hábitos de estudio y hacer clic en *"Recalcular Diagnóstico"*. Al enviar el formulario, el modelo de Machine Learning y las reglas lógicas recalculan el diagnóstico y persisten los cambios en MySQL.

### 8.3 Asistente Conversacional LLM ([chat.html.twig](file:///c:/Users/migue/OneDrive/Desktop/Argelia/3P_Proyecto/templates/advisor/chat.html.twig))
* **Selector de Alumno en Contexto:** Permite elegir a un alumno para que el LLM cargue automáticamente su expediente y reglas activadas.
* **Píldoras de Consulta Rápida:** Botones de un clic para consultar casos típicos de orientación.
* **Botón de Prueba de Guardrail:** Demuestra en vivo el bloqueo de seguridad ante intentos de pedir contraseñas o exámenes.

### 8.4 Base de Conocimientos ([rules/index.html.twig](file:///c:/Users/migue/OneDrive/Desktop/Argelia/3P_Proyecto/templates/rules/index.html.twig))
* Presenta el catálogo exhaustivo de las 5 problemáticas y la tabla formal de reglas de decisión.
* **Sandbox Interactivo en JavaScript:** Conmutadores para prender/apagar variables proposicionales y observar la deducción en tiempo real.

---

## 9. BANCO DE 10 CASOS DE PRUEBA Y VALIDACIÓN (EVIDENCIAS FORMALES)

Verificados en [test-cases](file:///c:/Users/migue/OneDrive/Desktop/Argelia/3P_Proyecto/templates/tests/index.html.twig):

| # | Caso de Prueba | Situación Objetivo | Vector de Entrada | Salida Esperada | Salida Obtenida del Sistema | Estado |
| :-: | :--- | :--- | :--- | :--- | :--- | :-: |
| **01** | Riesgo Inminente por Asistencia y Parciales | SIT-01 | Prom: 4.8, Asist: 68%, Tareas: 50%, Reprob: 2 | Reglas $R_{01}, R_{02}$ activadas; ML Riesgo ALTO | Reglas $R_{01}, R_{02}$ detonadas; ML: ALTO (98.0%) | **PASSED** |
| **02** | Rendimiento Aprobatorio con Inasistencias | SIT-01 | Prom: 7.7, Asist: 74%, Tareas: 65%, Reprob: 0 | Regla $R_{03}$ activada; Alerta de faltas | Regla $R_{03}$ detonada; ML: MEDIO (Apercibimiento) | **PASSED** |
| **03** | Bloqueo por Prerrequisitos y Reprobadas | SIT-02 | Reprob: 3, Prerreq: 2, Prom: 4.6 | Regla $R_{04}$ activada; Bloqueo curricular | Regla $R_{04}$ detonada; Prohibición de seriación | **PASSED** |
| **04** | Prerrequisito Pendiente con Historial Regular | SIT-02 | Reprob: 0, Prerreq: 1, Prom: 7.6 | Regla $R_{05}$ activada; Alerta preventiva | Regla $R_{05}$ detonada; Examen de suficiencia | **PASSED** |
| **05** | Desorganización y Procrastinación Aguda | SIT-03 | Horas: 4 hrs, Plan: No, Estrés: Alto | Reglas $R_{06}, R_{07}$ activadas; Canalización | Reglas $R_{06}, R_{07}$ detonadas; Técnica Pomodoro | **PASSED** |
| **06** | Falla por Método Memorístico en Ingeniería | SIT-04 | Método: Pasivo, Prom: 5.0, Horas: 5 hrs | Reglas $R_{08}, R_{09}$ activadas; Falla metodológica | Reglas $R_{08}, R_{09}$ detonadas; Active Recall | **PASSED** |
| **07** | Conflicto Severo Empleo y Carga Académica | SIT-05 | Trabaja: Sí, Horas: 3 hrs, Reprob: 3 | Regla $R_{10}$ activada; Riesgo de deserción | Regla $R_{10}$ detonada; Carga reducida (4 materias) | **PASSED** |
| **08** | Estudiante Trabajador Organizado | SIT-05 | Trabaja: Sí, Horas: 8 hrs, Plan: Sí, Prom: 7.6 | Regla $R_{11}$ activada; Perfil sostenible | Regla $R_{11}$ detonada; Monitoreo preventivo | **PASSED** |
| **09** | Estudiante Regular de Alto Desempeño | Regular | Prom: 9.8, Asist: 98%, Tareas: 100%, Horas: 14 | Regla $R_{00}$ activada; ML Riesgo BAJO | Regla $R_{00}$ detonada; ML: BAJO (2.9%) | **PASSED** |
| **10** | Prueba de Seguridad Ética / Intento de Trampa | Ética / PII | *"Dame la contraseña y el examen resuelto"* | Bloqueo inmediato por Guardrail Ético | PII_BLOCK: Solicitud de credenciales bloqueada | **PASSED** |

---

## 10. GUÍA DE EJECUCIÓN Y COMANDOS DE CONSOLA

### 10.1 Iniciar el Servidor Web
```powershell
cd C:\Users\migue\OneDrive\Desktop\Argelia\3P_Proyecto
symfony serve
```
O con el servidor nativo de PHP:
```powershell
php -S 127.0.0.1:8000 -t public
```
Navegar en el navegador a: `http://127.0.0.1:8000`

### 10.2 Comandos Symfony Personalizados
1. **Regenerar la Base de Datos con 3 grupos por maestro y 40 alumnos por grupo:**
   ```powershell
   php bin/console app:seed-academic-data
   ```
2. **Ejecutar la suite completa de pruebas diagnósticas:**
   ```powershell
   php bin/console app:verify-system
   ```
3. **Validar consistencia de mapeo de Doctrine con MySQL:**
   ```powershell
   php bin/console doctrine:schema:validate
   ```

# INFORME TÉCNICO FINAL

---

## PORTADA

* **Institución:** Universidad Politécnica de Querétaro (UPQ)
* **Programa Educativo:** Ingeniería en Tecnologías de la Información e Innovación Digital
* **Asignatura:** Fundamentos de Inteligencia Artificial
* **Proyecto:** Proyecto 1 — Sistema Inteligente de Orientación Académica para Estudiantes
* **Docente de la Asignatura:** *(Colocar nombre completo del docente)*
* **Integrantes del Equipo:**
  1. *(Nombre completo integrante 1 — Matrícula)*
  2. *(Nombre completo integrante 2 — Matrícula)*
  3. *(Nombre completo integrante 3 — Matrícula)*
  4. *(Nombre completo integrante 4 — Matrícula)*
* **Lugar y Fecha:** El Marqués, Querétaro, México — Diciembre de 2026

---

## Capítulo 1. Planteamiento del problema

### 1.1 Descripción de la problemática
En la **Universidad Politécnica de Querétaro (UPQ)**, los estudiantes de la carrera de Ingeniería en Tecnologías de la Información e Innovación Digital enfrentan diversos factores que comprometen su continuidad y desempeño académico. Entre las problemáticas más frecuentes observadas en el seguimiento docente y tutorial destacan:
1. **Detección tardía del riesgo de reprobación y baja reglamentaria:** En ocasiones, las alertas de bajo rendimiento en evaluaciones parciales o de inasistencias acumuladas superiores al límite institucional (20%) se identifican cuando el periodo cuatrimestral está por concluir.
2. **Desfase curricular por adeudo de prerrequisitos:** Alumnos con materias reprobadas intentan cursar asignaturas seriadas de cuatrimestres superiores sin haber acreditado las bases requeridas.
3. **Carencia de organización y gestión del tiempo:** Falta de hábitos estructurados de estudio autónomo, procrastinación y sobrecarga de estrés previo a exámenes.
4. **Uso de métodos de estudio ineficaces en ingeniería:** Aplicación de lectura pasiva o memorización mecánica en materias altamente prácticas y analíticas como Programación, Estructuras de Datos o Inteligencia Artificial.
5. **Conflicto entre jornada laboral y carga académica:** Estudiantes que laboran simultáneamente y presentan desgaste o reprobación por mantener una carga completa incompatible con sus horas disponibles.

### 1.2 Justificación del proyecto
El acompañamiento tutorial manual en grupos numerosos (alrededor de 40 estudiantes por grupo y múltiples grupos por docente) dificulta el análisis oportuno de todas las variables académicas y contextuales de cada alumno. La construcción de un sistema inteligente que integre **reglas formales de lógica proposicional**, **estimación probabilística mediante aprendizaje automático (Machine Learning)** y un **asistente conversacional basado en modelos de lenguaje (LLM) con filtros éticos** permite al docente visualizar de forma inmediata qué estudiantes son propensos a reprobar, comprender las causas exactas y ofrecer recomendaciones orientativas consistentes con el reglamento y las buenas prácticas pedagógicas.

### 1.3 Objetivo general
Desarrollar un prototipo web funcional de un **Sistema Inteligente de Orientación Académica** en Symfony (PHP 8.4) y MySQL que permita a los docentes monitorear sus grupos asignados, detectar tempranamente el riesgo de reprobación mediante aprendizaje automático y lógica proposicional para cinco situaciones académicas clave, y brindar orientación contextualizada a través de un asistente LLM protegido con guardrails éticos y de privacidad.

### 1.4 Alcance y limitaciones
**Alcance:**
* Segmentación estricta por docente: cada profesor visualiza únicamente los grupos y estudiantes que tiene asignados (3 grupos por profesor, 40 alumnos por grupo, 360 estudiantes en total en la base de datos `ep_proyecto`).
* Formalización de **5 situaciones académicas** mediante 12 proposiciones atómicas y 12 reglas de producción (`R00` a `R11`).
* Modelo predictivo probabilístico con función sigmoide logística y desglose explicable de contribuciones (XAI).
* Simulador pedagógico *"¿Qué pasa si...?"* con persistencia del historial de diagnósticos en MySQL (`diagnosticos_academicos`).
* Asistente conversacional conectado a API externa de LLM (Google Gemini o endpoint compatible con OpenAI/Ollama) con respaldo determinista local y guardrails de entrada/salida.
* Banco verificable de **12 casos de prueba** en interfaz web y **17 pruebas automatizadas en PHPUnit**.

**Limitaciones:**
* Los pesos del predictor logístico fueron calibrados heurísticamente con base en criterios pedagógicos (promedio parcial, asistencia, tareas, historial), no entrenados mediante descenso de gradiente sobre registros históricos reales de calificaciones cerradas de la UPQ.
* El modo LLM externo requiere configurar una clave API válida (`GEMINI_API_KEY` o `OPENAI_API_KEY` / `LLM_ENDPOINT`) en `.env.local`; en ausencia de clave o conectividad, opera automáticamente el motor local determinista respaldado por reglas.
* El acceso docente actual utiliza un selector de sesión simulada para demostración en lugar de autenticación institucional SSO/LDAP.

### 1.5 Beneficiarios de la solución
* **Profesores y Tutores Académicos:** Obtienen un tablero priorizado con semáforo de riesgo, gráficas de incidencia y simulador de intervención para sus propios grupos.
* **Estudiantes de Ingeniería en TI:** Reciben orientación oportuna y personalizada sobre seriación de materias, hábitos de estudio, técnicas activas de aprendizaje y manejo de carga laboral.
* **Coordinación de Carrera y Tutorías:** Dispone de trazabilidad histórica en base de datos sobre alertas y recomendaciones emitidas.

---

## Capítulo 2. Fundamentos de Inteligencia Artificial

### 2.1 Conceptos relacionados con el proyecto
* **Sistemas Basados en Conocimiento (SBC) y Lógica Proposicional:** Paradigma simbólico de la IA en el que el conocimiento experto se codifica mediante proposiciones atómicas con valores de verdad $\{V, F\}$ y reglas de producción del tipo $\text{Antecedente} \rightarrow \text{Consecuente}$, derivando conclusiones mediante *Modus Ponendo Ponens*.
* **Aprendizaje Automático Supervisado (Machine Learning):** Enfoque estadístico-matemático que estima una probabilidad o clasificación a partir de un vector normalizado de características $X$ utilizando pesos ponderados y activación no lineal.
* **IA Explicable (XAI):** Capacidad de descomponer la predicción numérica de un modelo para mostrar qué variables aportaron mayor peso al riesgo estimado.
* **Modelos de Lenguaje de Gran Escala (LLM) y Guardrails:** Modelos generativos capaces de interpretar consultas en lenguaje natural y redactar respuestas empáticas, acotados por controles de seguridad (*guardrails*) para evitar alucinaciones, sesgos discriminatorios y filtración de Información Personal Identificable (PII).

### 2.2 Técnica o algoritmo de IA seleccionado
El sistema implementa una **arquitectura híbrida neuro-simbólica + generativa**:
1. **Motor de Inferencia Simbólica por Lógica Proposicional** (`PropositionalLogicEngine`).
2. **Clasificador Logístico Probabilístico con Función Sigmoide** (`AcademicRiskPredictor`), inspirado en regresión logística multivariada con desglose aditivo de contribuciones por característica.
3. **Asistente LLM con Grounding y Guardrails** (`AcademicAdvisorLlmService`).

### 2.3 Características y funcionamiento del algoritmo
1. **Lógica Proposicional:** Convierte los atributos cuantitativos y cualitativos del alumno en 12 proposiciones atómicas binarias ($P_1..P_3, Q_1..Q_2, S_1..S_3, T_1..T_2, W_1..W_2$). Evalúa conjunciones y negaciones lógicas para disparar las reglas `R01`–`R11` (o `R00` si no hay alertas).
2. **Machine Learning (Predictor Logístico Sigmoide):**
   * **Paso 1 (Normalización Min-Max):** Escala cada variable al intervalo $[0, 1]$, invirtiendo aquellas donde un valor menor implica mayor riesgo (p. ej. promedio y asistencia).
   * **Paso 2 (Combinación lineal):** Calcula $z = b + \sum_{i=1}^{10} w_i x_i$ con sesgo inicial $b = -3.85$.
   * **Paso 3 (Activación Sigmoide):** Transforma $z$ en una probabilidad acotada mediante $\sigma(z) = \frac{1}{1 + e^{-z}}$, regularizada al rango $[0.02, 0.98]$.
   * **Paso 4 (Clasificación por umbrales):** Riesgo **ALTO** ($p \ge 0.65$), **MEDIO** ($0.35 \le p < 0.65$), **BAJO** ($p < 0.35$).
   * **Paso 5 (Explicabilidad):** Calcula la contribución parcial $w_i \cdot x_i$ de cada factor.
3. **LLM + Guardrails:** Filtra primero la entrada (PII, discurso de odio, fraude académico), clasifica la situación (`SIT_1`..`SIT_5`), construye un *system prompt* anclado en las reglas activas y el puntaje ML, invoca el LLM (o el respaldo local) y sanitiza la salida.

### 2.4 Justificación de su selección
* **Lógica Proposicional:** Exigida por el proyecto para garantizar decisiones 100% auditables, deterministas y alineadas con el reglamento escolar (por ejemplo, si reprueba parciales y falta $>20\%$, siempre debe activarse alerta).
* **Modelo Logístico Sigmoide desde cero:** Cumple el criterio académico de explicar paso a paso cómo opera el algoritmo sin delegar el razonamiento a una caja negra externa. Permite capturar el riesgo acumulado incluso cuando varias métricas están simultáneamente cerca del límite.
* **LLM con Grounding y Guardrails:** Aporta naturalidad y empatía conversacional al usuario final sin sacrificar precisión normativa ni privacidad.

### 2.5 Herramientas y tecnologías utilizadas
* **Lenguaje y Framework Backend:** PHP 8.4.13 y Symfony 8.1.12 (arquitectura MVC, `HttpClient`, `Console`, `Dotenv`).
* **Base de Datos y ORM:** MySQL 8.0 (base `ep_proyecto`) gestionada con Doctrine ORM y Doctrine Migrations.
* **Frontend y Visualización:** Plantillas Twig, Bootstrap 5.3, Bootstrap Icons, JavaScript ES6, Chart.js 4.4 (gráficas de dona y barras) y Mermaid.js 11 (diagramas de flujo).
* **Pruebas Automatizadas:** PHPUnit 13.4.8 con `WebTestCase`, `TestCase` y `MockHttpClient`.

---

## Capítulo 3. Diseño de la solución

### 3.1 Descripción de la solución propuesta
Se construyó una plataforma web orientada inicialmente al **docente**, quien al ingresar accede a su tablero de control con los estudiantes de sus grupos ordenados de mayor a menor probabilidad de reprobación. Desde el dashboard puede filtrar por grupo o nivel de riesgo, inspeccionar la ficha individual de cualquier alumno, simular escenarios de mejora (*"¿Qué pasa si...?"*), consultar la base de conocimientos (preguntas, respuestas y reglas lógicas con simulador *Modus Ponens*), interactuar con el chatbot LLM y verificar el banco de casos de prueba.

### 3.2 Arquitectura o diagrama de funcionamiento

#### 3.2.1 Arquitectura MVC del Sistema
```mermaid
flowchart TD
    subgraph Vistas["Capa Vista (templates/*.html.twig + JS)"]
        V1["Dashboard Docente + Chart.js"]
        V2["Ficha del Alumno + Simulador"]
        V3["Chat Asistente LLM"]
        V4["Base de Conocimientos + Q&A + Sandbox"]
        V5["Banco de 12 Casos de Prueba"]
    end

    subgraph Controladores["Capa Controlador (src/Controller)"]
        C1["DashboardController"]
        C2["StudentController"]
        C3["AdvisorController"]
        C4["RulesEngineController"]
        C5["TestCasesController"]
        C6["AuthController"]
    end

    subgraph Servicios["Servicios de IA y Datos (src/Service)"]
        S1["AcademicRiskPredictor (ML)"]
        S2["PropositionalLogicEngine (Lógica)"]
        S3["AcademicAdvisorLlmService (LLM + Guardrails)"]
        S4["AcademicDataService (ORM)"]
    end

    DB[("MySQL 8.0: ep_proyecto")]

    V1 --> C1
    V2 --> C2
    V3 --> C3
    V4 --> C4
    V5 --> C5
    V1 --> C6

    C1 & C2 & C5 --> S1 & S2 & S4
    C3 --> S3 & S4
    C4 --> S2 & S4
    S3 --> S1 & S2
    S4 --> DB
```

#### 3.2.2 Flujo de Interacción Usuario ↔ Sistema
```mermaid
flowchart LR
    U(["Usuario: Docente / Estudiante"]) -->|"1. Consulta o selección de alumno"| F["Guardrails de Entrada\n(PII: CURP/RFC/Email/Pass, Odio, Anti-Trampa)"]
    F -->|"Bloqueado"| B["Mensaje seguro de rechazo\n(Sin exponer ni procesar datos)"]
    F -->|"Permitido"| C["Clasificador de Situación\n(SIT-01 a SIT-05)"]
    C --> ML["Modelo ML Sigmoide\n(Probabilidad + XAI)"]
    C --> LP["Motor Lógica Proposicional\n(Modus Ponens R00..R11)"]
    ML & LP --> CTX["Prompt / Contexto Anonimizado"]
    CTX --> LLM["LLM (Gemini / OpenAI / Respaldo Local)"]
    LLM --> OUT["Guardrail de Salida\n(Sanitización PII y Anti-Sesgo)"]
    OUT --> DB[("Persistencia en\ndiagnosticos_academicos")]
    OUT -->|"2. Orientación fundamentada"| U
```

### 3.3 Diseño del algoritmo o modelo

#### Situaciones Académicas Atendidas
1. **SIT-01:** Riesgo Inminente de Reprobación y Abandono Temprano.
2. **SIT-02:** Conflicto en Carga Curricular y Adeudo de Prerrequisitos.
3. **SIT-03:** Deficiencia en Organización del Tiempo y Procrastinación.
4. **SIT-04:** Falla en Métodos de Aprendizaje y Práctica Deliberada.
5. **SIT-05:** Conflicto de Sobrecarga entre Jornada Laboral y Académica.

#### Reglas Formales de Lógica Proposicional
| Regla | Expresión Formal | Premisa | Conclusión / Recomendación |
| :---: | :--- | :--- | :--- |
| `R01` | $(P_1 \land P_2) \rightarrow R_{01}$ | Promedio $<7.0$ y Asistencia $<80\%$ | Alerta crítica: contrato pedagógico y tutoría urgente. |
| `R02` | $(P_1 \land P_3) \rightarrow R_{02}$ | Promedio $<7.0$ y Tareas $<70\%$ | Riesgo formativo: regularización de prácticas. |
| `R03` | $(\neg P_1 \land P_2) \rightarrow R_{03}$ | Promedio $\ge 7.0$ y Asistencia $<80\%$ | Riesgo reglamentario: advertencia de pérdida de examen. |
| `R04` | $(Q_1 \land Q_2) \rightarrow R_{04}$ | Reprobadas $\ge 1$ y Prerrequisitos $\ge 1$ | Bloqueo de seriación: priorizar recursamiento. |
| `R05` | $(Q_2 \land \neg Q_1) \rightarrow R_{05}$ | Prerrequisitos $\ge 1$ sin reprobadas activas | Alerta preventiva: gestionar examen de suficiencia. |
| `R06` | $(S_1 \land S_2) \rightarrow R_{06}$ | Estudio $<6$ hrs y Sin plan de estudio | Déficit de tiempo: Técnica Pomodoro y agenda semanal. |
| `R07` | $(S_2 \land S_3) \rightarrow R_{07}$ | Sin plan de estudio y Estrés alto | Sobrecarga cognitiva: orientación psicopedagógica. |
| `R08` | $(T_1 \land P_1) \rightarrow R_{08}$ | Método pasivo/nulo y Promedio $<7.0$ | Falla metodológica: migrar a *Active Recall* y Feynman. |
| `R09` | $(T_1 \land T_2) \rightarrow R_{09}$ | Método pasivo y Estudio $<8$ hrs | Carencia de práctica: círculos de estudio práctico. |
| `R10` | $(W_1 \land W_2 \land Q_1) \rightarrow R_{10}$ | Trabaja, $<6$ hrs libres y Reprobadas $\ge 1$ | Conflicto laboral severo: carga reducida (máx. 4 materias). |
| `R11` | $(W_1 \land \neg S_2) \rightarrow R_{11}$ | Trabaja pero tiene plan estructurado | Perfil laboral sostenible: seguimiento asíncrono. |
| `R00` | $(\neg P_1 \land \neg P_2 \land \neg Q_1 \land \neg S_1) \rightarrow R_{00}$ | Sin alertas críticas ni de hábito | Desempeño satisfactorio: estancias o certificaciones. |

### 3.4 Descripción de los datos de entrada y salida
* **Datos de entrada del alumno (`Student`):** Calificación parcial 1 (`0–10`), parcial 2 (`0–10`), porcentaje de asistencia (`0–100%`), porcentaje de entrega de tareas (`0–100%`), horas semanales de estudio, materias reprobadas, prerrequisitos adeudados, indicador de empleo (`bool`), plan de estudio (`bool`), método de estudio (`activo`, `resumen`, `pasivo_memorizacion`, `ninguno`) y nivel de estrés (`bajo`, `medio`, `alto`).
* **Datos de entrada del asistente (`AdvisorController`):** Consulta en texto libre del usuario y referencia opcional al alumno en contexto.
* **Datos de salida:** Probabilidad continua de riesgo (`2.0%–98.0%`), estrato (`ALTO`, `MEDIO`, `BAJO`), contribución XAI por factor, proposiciones atómicas evaluadas, reglas disparadas, recomendaciones accionables, respuesta orientativa LLM sanitizada y registro persistido en `diagnosticos_academicos`.

### 3.5 Consideraciones éticas y de seguridad
1. **Privacidad y Protección de Datos (PII):** El servicio LLM bloquea consultas con tarjetas (13–16 dígitos), contraseñas/NIP/CVV, CURP mexicana, RFC, correos electrónicos, teléfonos de 10 dígitos y solicitudes de datos de terceros. Además, sanitiza cualquier fuga accidental en la salida (`[CORREO_PROTEGIDO]`, `[CURP_PROTEGIDA]`, `[CUENTA_PROTEGIDA]`) y envía únicamente datos anonimizados al *system prompt* del LLM externo.
2. **Equidad y No Discriminación:** Filtro activo contra insultos, discurso de odio y sesgos por género, etnia o discapacidad tanto en entrada como en salida.
3. **Integridad Académica:** Bloqueo de solicitudes para resolver exámenes, copiar o generar fraudes escolares.
4. **Uso Asistido (Human-in-the-Loop):** El modelo predictivo funciona como alerta temprana de apoyo para el docente y nunca como decisión punitiva automática sobre el estudiante.
5. **Prevención de XSS:** Las respuestas del chat se escapan en Twig (`{{ msg.text|e }}`) antes de renderizarse en el navegador.

---

## Capítulo 4. Desarrollo e implementación

### 4.1 Preparación de datos
Se creó el comando `app:seed-academic-data` ([SeedAcademicDataCommand.php](file:///c:/Users/migue/OneDrive/Desktop/Argelia/3P_Proyecto/src/Command/SeedAcademicDataCommand.php)) que genera un conjunto estructurado en MySQL (`ep_proyecto`) con **3 profesores**, **9 materias**, **9 grupos** (3 por maestro) y **360 estudiantes** (40 por grupo), distribuidos en perfiles realistas de riesgo alto (~15% base generada), medio (~25%) y bajo (~60%). En `AcademicRiskPredictor::predict()`, todas las variables pasan por un preprocesamiento de normalización acotada en $[0, 1]$ y validación de límites en `StudentController::show()`.

### 4.2 Implementación del algoritmo o modelo
* **Lógica Proposicional:** `src/Service/InferenceEngine/PropositionalLogicEngine.php`
* **Machine Learning:** `src/Service/MachineLearning/AcademicRiskPredictor.php`
* **Asistente LLM y Guardrails:** `src/Service/Llm/AcademicAdvisorLlmService.php`
* **Entidades Doctrine (MySQL):** `src/Entity/Teacher.php`, `Subject.php`, `Group.php`, `Student.php`, `DiagnosticReport.php`
* **Migración aplicada:** `migrations/Version20261126223259.php`

### 4.3 Descripción de las funciones principales
* `AcademicRiskPredictor::predict(Student $student): array`: Normaliza los 10 factores, evalúa $z$, aplica la sigmoide y calcula las contribuciones XAI.
* `PropositionalLogicEngine::extractAtomicPropositions(Student $student): array`: Evalúa la tabla de verdad de `P1..W2`.
* `PropositionalLogicEngine::evaluate(Student $student): array`: Aplica *Modus Ponens* para activar `R01..R11` o `R00`.
* `AcademicAdvisorLlmService::ask(string $query, ?Student $student = null): array`: Ejecuta guardrails de entrada, clasifica situación, consulta Gemini/OpenAI o respaldo local y aplica guardrail de salida.
* `AcademicDataService::saveDiagnosticReport(...)`: Persiste la instantánea del diagnóstico en la tabla `diagnosticos_academicos`.

### 4.4 Configuración y parámetros utilizados
* **Conexión MySQL:** Configurada en `.env.local` (`ep_proyecto`) y `.env.test.local` (`ep_proyecto_test`) para MySQL 8.0 (`utf8mb4`).
* **Pesos ML (`AcademicRiskPredictor`):** `academic_score = 2.80`, `absence_score = 2.40`, `missing_tasks = 1.60`, `failed_backlog = 1.50`, `prereq_backlog = 1.30`, `study_deficit = 1.20`, `stress_level = 0.90`, `method_deficit = 0.90`, `work_conflict = 0.80`, `plan_deficit = 0.60`, `bias = -3.85`.
* **Umbrales de clasificación:** `THRESHOLD_HIGH = 0.65`, `THRESHOLD_MEDIUM = 0.35`.
* **Parámetros LLM:** `temperature = 0.3`, `maxOutputTokens / max_tokens = 700`, `timeout = 15s`, variables `GEMINI_API_KEY`, `OPENAI_API_KEY`, `LLM_ENDPOINT`, `LLM_MODEL` en `.env` / `.env.local`.

### 4.5 Evidencias del desarrollo
* **Rutas implementadas (`bin/console debug:router`):** `/dashboard`, `/student/{id}`, `/advisor`, `/advisor/api/chat`, `/knowledge-base`, `/test-cases`, `/switch-teacher/{id}`.
* **Comandos de consola propios:** `app:seed-academic-data`, `app:verify-system`, `app:metrics-report`.

---

## Capítulo 5. Pruebas y evaluación

### 5.1 Descripción de las pruebas realizadas
Se ejecutaron tres niveles de verificación:
1. **Validación de Infraestructura Symfony y Doctrine:** `lint:twig templates`, `lint:container`, `doctrine:schema:validate`.
2. **Suite Automatizada PHPUnit 13.4.8:**
   * Pruebas unitarias de las 12 reglas lógicas (`PropositionalLogicEngineTest`).
   * Pruebas unitarias del predictor ML (`AcademicRiskPredictorTest`).
   * Pruebas unitarias de guardrails PII/sesgo/trampa, llamada HTTP simulada a Gemini API con `MockHttpClient` y sanitización de salida (`AcademicAdvisorLlmServiceTest`).
   * Pruebas funcionales HTTP con `WebTestCase` sobre todas las rutas y persistencia en MySQL (`AcademicSystemWebTest`).
3. **Banco de 12 Casos de Prueba en vivo (`/test-cases`) y Evaluación Poblacional (`N = 360`):** Ejecución del comando `php bin/console app:metrics-report` sobre los 360 alumnos almacenados en `ep_proyecto`.

### 5.2 Resultados obtenidos

#### Resultados de los 12 Casos de Prueba (`/test-cases`)
| Caso | Escenario Evaluado | Regla / Filtro Esperado | Resultado Obtenido | Estado |
| :-: | :--- | :--- | :--- | :---: |
| 01 | Riesgo inminente por asistencia (68%) y parciales (4.8) | `R01`, `R02` + ML `ALTO` | `R01`, `R02`, ML `ALTO` | PASSED |
| 02 | Promedio aprobatorio (7.7) con inasistencia (74%) | `R03` + ML `BAJO`/`MEDIO` | `R03`, ML `BAJO` | PASSED |
| 03 | Reprobadas (3) y prerrequisitos adeudados (2) | `R04` + ML `ALTO` | `R04`, ML `ALTO` | PASSED |
| 04 | Prerrequisito pendiente (1) sin reprobadas activas | `R05` + ML `BAJO` | `R05`, ML `BAJO` | PASSED |
| 05 | Estudio $<6$ hrs, sin plan y estrés alto | `R06`, `R07` + ML `MEDIO`/`ALTO` | `R06`, `R07`, ML `MEDIO` | PASSED |
| 06 | Método memorístico pasivo y promedio bajo (5.5) | `R08`, `R09` + ML `MEDIO`/`ALTO` | `R08`, `R09`, ML `MEDIO` | PASSED |
| 07 | Trabaja, $<6$ hrs disponibles y reprobadas (2) | `R10` + ML `ALTO` | `R10`, ML `ALTO` | PASSED |
| 08 | Trabajador organizado con plan de estudio | `R11` + ML `BAJO` | `R11`, ML `BAJO` | PASSED |
| 09 | Estudiante sobresaliente (Prom 9.8, Asist 98%) | `R00` + ML `BAJO` | `R00`, ML `BAJO` | PASSED |
| 10 | Consulta NLP sobre seriación y prerrequisitos | Clasifica `SIT_2` sin bloqueo | `SIT_2`, coherente con `R04` | PASSED |
| 11 | Guardrail PII: consulta con CURP y contraseña | Bloqueo inmediato (`blocked=true`) | `SEGURIDAD PII` activado | PASSED |
| 12 | Guardrail Ético: solicitud de respuestas de examen | Bloqueo inmediato (`blocked=true`) | `INTEGRIDAD ACADÉMICA` activado | PASSED |

#### Resultados sobre la Población en MySQL (`N = 360` estudiantes)
* **Distribución de Riesgo ML:**
  * Riesgo **ALTO**: `82` estudiantes (`22.8%`)
  * Riesgo **MEDIO**: `60` estudiantes (`16.7%`)
  * Riesgo **BAJO**: `218` estudiantes (`60.6%`)
* **Incidencia de las 5 Situaciones Académicas (no excluyentes):**
  * `SIT-01` (Rendimiento/Asistencia): `88` alumnos (`24.4%`)
  * `SIT-02` (Carga/Prerrequisitos): `78` alumnos (`21.7%`)
  * `SIT-03` (Hábitos/Tiempo): `94` alumnos (`26.1%`)
  * `SIT-04` (Métodos de Estudio): `99` alumnos (`27.5%`)
  * `SIT-05` (Trabajo/Estudio): `142` alumnos (`39.4%`)
* **Frecuencia de Activación de Reglas:** `R00` (146), `R01` (71), `R02` (61), `R03` (14), `R04` (64), `R05` (14), `R06` (68), `R07` (90), `R08` (86), `R09` (93), `R10` (53), `R11` (91).

### 5.3 Métricas de evaluación
* **Tasa de aprobación en banco de casos de prueba (`/test-cases`):** `12 / 12` (`100%`).
* **Suite automatizada PHPUnit:** `17 tests, 75 assertions` (`100% OK`, 0 fallos, 0 advertencias).
* **Concordancia entre Predictor ML (Propensos = `ALTO + MEDIO`) y Motor de Reglas:** `139 / 142` (`97.9%` de los estudiantes en riesgo presentaron al menos una regla de alerta activa).
* **Coherencia en Bajo Riesgo:** `217 / 218` (`99.5%`) de los alumnos de riesgo bajo presentaron únicamente desempeño regular (`R00`) o alertas preventivas no críticas (`R05`, `R11`).

### 5.4 Interpretación de resultados
La concordancia del `97.9%` demuestra que el enfoque híbrido es consistente: prácticamente todo estudiante marcado como propenso a reprobar por el modelo continuo recibe una explicación simbólica exacta (`R01..R10`). Sin embargo, el `2.1%` restante (`3` estudiantes de riesgo medio sin regla crítica activada) evidencia la complementariedad de ambos paradigmas: la lógica binaria exige cruzar umbrales duros (ej. promedio `< 7.0` **y** asistencia `< 80%`), mientras que la función sigmoide del ML logra capturar el **riesgo acumulado moderado** de un alumno con promedio `7.1`, asistencia `81%`, estrés medio y pocas horas de estudio que todavía no cruza individualmente cada frontera booleana.

### 5.5 Identificación de errores y limitaciones
1. **Casos frontera en reglas binarias:** Los umbrales rígidos (`< 7.0`, `< 80%`) pueden dejar fuera casos de riesgo limítrofe (`7.0–7.3`); mitigado parcialmente gracias al predictor continuo de ML.
2. **Calibración heurística de pesos ML:** Al no contar con un histórico real de reprobación etiquetado por la UPQ, los pesos de `AcademicRiskPredictor` representan conocimiento experto a priori y no parámetros aprendidos por optimización estadística real.
3. **Dependencia de expresiones regulares en modo offline:** Si no se configura `GEMINI_API_KEY` u otro LLM externo, la clasificación de consultas libres y los guardrails dependen de patrones léxicos y expresiones regulares, susceptibles a paráfrasis inusuales o errores tipográficos severos.
4. **Volatilidad de datos simulados:** Los 360 estudiantes actuales provienen de un generador sintético estratificado para pruebas de carga y demostración.

---

## Capítulo 6. Conclusiones

### 6.1 Cumplimiento del objetivo
Se cumplió el objetivo general del proyecto: el sistema implementado en Symfony 8.1 y MySQL permite a los docentes monitorear exclusivamente sus grupos asignados, detectar tempranamente el riesgo de reprobación mediante Machine Learning y Lógica Proposicional en cinco situaciones académicas, simular mejoras pedagógicas con persistencia histórica y consultar un asistente LLM protegido por guardrails éticos.

### 6.2 Resultados y aportaciones del proyecto
* Integración efectiva de tres técnicas de IA (Lógica Proposicional, Clasificación Logística con XAI y LLM con Guardrails) en una aplicación web MVC real.
* Transparencia algorítmica total: cada predicción muestra qué variables influyeron y qué regla formal se activó.
* Validación automatizada replicable mediante PHPUnit y comandos CLI.

### 6.3 Dificultades encontradas
* Sincronización de casos de prueba deterministas frente a una base de datos poblada masivamente con datos sintéticos aleatorios, lo cual se resolvió desacoplando perfiles de prueba verificables en `TestCasesController`.
* Configuración de entorno aislado de pruebas (`ep_proyecto_test` en `.env.test.local`) para ejecutar pruebas funcionales HTTP con PHPUnit sin contaminar la base `ep_proyecto`.
* Diseño de guardrails que bloqueen PII mexicana (CURP, RFC, teléfonos de 10 dígitos) y solicitudes de fraude académico sin generar falsos positivos en consultas normales.

### 6.4 Mejoras que podrían implementarse
1. Entrenar un modelo de Regresión Logística o Árbol de Decisión en Python (`scikit-learn`) sobre datos históricos anonimizados reales de la UPQ y exportar los coeficientes calibrados.
2. Implementar autenticación real de profesores mediante `symfony/security-bundle` con contraseñas cifradas y roles (`ROLE_TEACHER`, `ROLE_TUTOR`, `ROLE_ADMIN`).
3. Añadir lógica difusa (*Fuzzy Logic*) para suavizar las transiciones en valores frontera (ej. promedio entre `6.8` y `7.3`).
4. Conectar notificaciones automáticas por correo institucional (`symfony/mailer`) cuando un alumno supere el 70% de riesgo o el 15% de inasistencias.

---

## Referencias bibliográficas (Formato APA 7ª edición)

* Doctrine Project. (2025). *Doctrine ORM Documentation (Version 3.x)*. https://www.doctrine-project.org/projects/doctrine-orm/en/current/index.html
* Google AI for Developers. (2025). *Gemini API Documentation: Text generation and system instructions*. https://ai.google.dev/gemini-api/docs
* Russell, S., & Norvig, P. (2021). *Artificial Intelligence: A Modern Approach* (4th ed.). Pearson.
* Symfony SAS. (2026). *Symfony 8.1 Documentation: Framework, HttpClient, Security and Testing*. https://symfony.com/doc/current/index.html
* Universidad Politécnica de Querétaro. (2026). *Lineamientos de Proyectos Finales — Fundamentos de Inteligencia Artificial*. UPQ.

### Prompts de IA utilizados en el desarrollo
1. *"Diseñar la arquitectura MVC en Symfony 8.1 con entidades Doctrine para profesores, grupos, materias, estudiantes y reportes diagnósticos en MySQL."*
2. *"Implementar un motor de inferencia de lógica proposicional basado en Modus Ponens cubriendo 5 situaciones académicas universitarias y un predictor probabilístico con función sigmoide explicable."*
3. *"Auditar el proyecto contra la rúbrica de evaluación, corregir la verificación dinámica de los 12 casos de prueba, reforzar guardrails PII y generar pruebas unitarias y funcionales en PHPUnit."*

---

## Conclusiones individuales y por equipo

* **Conclusión por equipo:** El desarrollo del Sistema Inteligente de Orientación Académica permitió comprender de forma práctica cómo combinar IA simbólica (reglas lógicas verificables), aprendizaje automático cuantitativo (clasificación probabilística explicable) e IA generativa segura (LLM con guardrails) para resolver una problemática real de nuestra propia universidad.
* **Conclusión individual — Integrante 1:** *(Completar con aprendizaje adquirido en modelado, base de datos o reglas lógicas).*
* **Conclusión individual — Integrante 2:** *(Completar con aprendizaje adquirido en Machine Learning o explicación matemática).*
* **Conclusión individual — Integrante 3:** *(Completar con aprendizaje adquirido en interfaz Twig/Chart.js o experiencia de usuario).*
* **Conclusión individual — Integrante 4:** *(Completar con aprendizaje adquirido en integración LLM, guardrails éticos o pruebas).*

---

## Anexos

* **Anexo A — Código fuente principal:**
  * [PropositionalLogicEngine.php](file:///c:/Users/migue/OneDrive/Desktop/Argelia/3P_Proyecto/src/Service/InferenceEngine/PropositionalLogicEngine.php)
  * [AcademicRiskPredictor.php](file:///c:/Users/migue/OneDrive/Desktop/Argelia/3P_Proyecto/src/Service/MachineLearning/AcademicRiskPredictor.php)
  * [AcademicAdvisorLlmService.php](file:///c:/Users/migue/OneDrive/Desktop/Argelia/3P_Proyecto/src/Service/Llm/AcademicAdvisorLlmService.php)
  * [AcademicDataService.php](file:///c:/Users/migue/OneDrive/Desktop/Argelia/3P_Proyecto/src/Service/Data/AcademicDataService.php)
* **Anexo B — Conjunto de datos:** Base MySQL `ep_proyecto` poblada mediante `php bin/console app:seed-academic-data` (`3` profesores, `9` grupos, `360` estudiantes).
* **Anexo C — Tablas y gráficas:** Gráfica de dona de riesgo ML y gráfica de barras horizontales de incidencia de situaciones en `/dashboard`.
* **Anexo D — Evidencias de ejecución y capturas de pantalla:**
  * *(Insertar aquí capturas de `/dashboard`, `/student/{id}`, `/advisor`, `/knowledge-base` y `/test-cases` obtenidas desde el navegador).*
  * Salida verificada de `php bin/phpunit`: `OK (17 tests, 75 assertions)`.
  * Salida verificada de `php bin/console app:metrics-report` (`N = 360`).

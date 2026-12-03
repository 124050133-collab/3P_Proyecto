<?php

namespace App\Service\InferenceEngine;

use App\Entity\Student;

/**
 * Motor de Inferencia basado en Lógica Proposicional y Sistemas Basados en Reglas.
 *
 * Explicación didáctica:
 * En Inteligencia Artificial clásica (Sistemas Expertos), modelamos el razonamiento del orientador
 * mediante Lógica Proposicional:
 * 1. Definimos variables atómicas o proposiciones (p, q, r, s...) que toman valores de verdad (true / false).
 * 2. Formulamos reglas de producción condicionales: Antecedente -> Consecuente (Premisa -> Conclusión).
 * 3. Aplicamos el método de inferencia Modus Ponens:
 *      Si la premisa P es Verdadera, y la regla P -> Q es Verdadera, entonces deducimos que Q es Verdadera.
 * 4. Cubrimos las 5 situaciones académicas obligatorias del proyecto.
 */
class PropositionalLogicEngine
{
    /**
     * Catálogo maestro de las 5 situaciones académicas evaluables por el sistema.
     */
    public const SITUATIONS = [
        'SIT_1' => [
            'id' => 'SIT_1',
            'code' => 'SIT-01',
            'title' => 'Riesgo Inminente de Reprobación y Abandono Temprano',
            'category' => 'Rendimiento y Asistencia',
            'description' => 'Evaluación de estudiantes que presentan calificaciones bajas en parciales combinadas con inasistencias críticas o falta de entregas.',
            'objective' => 'Detectar a tiempo el riesgo de reprobación antes del cierre de actas y activar tutoría correctiva.'
        ],
        'SIT_2' => [
            'id' => 'SIT_2',
            'code' => 'SIT-02',
            'title' => 'Conflicto en Carga Curricular y Adeudo de Prerrequisitos',
            'category' => 'Trayectoria Curricular',
            'description' => 'Estudiantes con materias reprobadas acumuladas que intentan cursar materias seriadas sin haber acreditado los requisitos previos.',
            'objective' => 'Reestructurar la carga de materias priorizando materias filtro y evitando saturación con materias bloqueadas.'
        ],
        'SIT_3' => [
            'id' => 'SIT_3',
            'code' => 'SIT-03',
            'title' => 'Deficiencia en Organización del Tiempo y Procrastinación',
            'category' => 'Hábitos de Estudio',
            'description' => 'Falta de estructura en horas de estudio independiente, carencia de agenda de estudio y altos niveles de estrés.',
            'objective' => 'Proporcionar métodos de gestión del tiempo (técnica Pomodoro, matriz de Eisenhower) y cronograma de actividades.'
        ],
        'SIT_4' => [
            'id' => 'SIT_4',
            'code' => 'SIT-04',
            'title' => 'Falla en Métodos de Aprendizaje y Práctica Deliberada',
            'category' => 'Técnicas de Estudio',
            'description' => 'Uso exclusivo de memorización pasiva o lectura superficial para asignaturas analíticas de ingeniería.',
            'objective' => 'Migrar al estudiante hacia el aprendizaje activo (Active Recall, resolución de problemas y mapas conceptuales).'
        ],
        'SIT_5' => [
            'id' => 'SIT_5',
            'code' => 'SIT-05',
            'title' => 'Conflicto de Sobrecarga entre Jornada Laboral y Académica',
            'category' => 'Compatibilidad Laboral/Académica',
            'description' => 'Estudiantes que trabajan más de medio tiempo o tienen compromisos externos que colisionan con sus horas de estudio.',
            'objective' => 'Adaptar una trayectoria académica flexible (menos materias por cuatrimestre) para evitar el agotamiento y deserción.'
        ],
    ];

    /**
     * Evalúa a un estudiante con todas las reglas lógicas y devuelve el desglose de premisas,
     * deducciones activadas y recomendaciones.
     */
    public function evaluate(Student $student): array
    {
        // Lógia Proposicional usando reglas de producción
        // 1. EVALUACIÓN DE PROPOSICIONES ATÓMICAS (Verdad o Falsedad)
        $atomicPropositions = $this->extractAtomicPropositions($student);

        // 2. APLICACIÓN DE REGLAS DE PRODUCCIÓN (MODUS PONENS)
        $triggeredRules = [];
        $activeSituations = [];
        $recommendations = [];

        // REGLA 1 (Situación 1): Riesgo crítico por promedio reprobatorio y asistencia baja
        // (P1 ^ P2) -> Alerta Roja
        if ($atomicPropositions['P1']['val'] && $atomicPropositions['P2']['val']) {
            $triggeredRules[] = [
                'rule_id' => 'R01',
                'situation_id' => 'SIT_1',
                'formal_expression' => '(P1 ∧ P2) → R01',
                'premise_description' => 'El estudiante tiene promedio parcial < 7.0 (P1=V) Y asistencia < 80% (P2=V).',
                'conclusion' => 'ALERTA CRÍTICA: Alto riesgo de reprobación por inasistencia y bajo rendimiento.',
                'severity' => 'danger',
                'recommendation' => 'Derivar urgentemente al departamento de tutorías. Establecer un contrato pedagógico de asistencia obligatoria y asesorías con el profesor titular.'
            ];
            $activeSituations['SIT_1'] = true;
            $recommendations[] = 'Establecer plan de regularización inmediata y seguimiento de asistencia diaria.';
        }

        // REGLA 2 (Situación 1): Riesgo por incumplimiento de evidencias formativas
        // (P1 ^ P3) -> Riesgo de entregas
        if ($atomicPropositions['P1']['val'] && $atomicPropositions['P3']['val']) {
            $triggeredRules[] = [
                'rule_id' => 'R02',
                'situation_id' => 'SIT_1',
                'formal_expression' => '(P1 ∧ P3) → R02',
                'premise_description' => 'El estudiante tiene promedio parcial < 7.0 (P1=V) Y entrega de tareas < 70% (P3=V).',
                'conclusion' => 'RIESGO FORMATIVO: Incumplimiento sistemático de entregas continuas.',
                'severity' => 'warning',
                'recommendation' => 'Habilitar entrega extemporánea de prácticas clave con ponderación parcial y verificar si existen dudas conceptuales en el laboratorio.'
            ];
            $activeSituations['SIT_1'] = true;
            $recommendations[] = 'Revisar entregas atrasadas y canalizar con monitor o profesor para resolución de dudas prácticas.';
        }

        // REGLA 3 (Situación 1): Riesgo de derecho a examen
        // (¬P1 ^ P2) -> Alerta administrativa de inasistencia
        if (!$atomicPropositions['P1']['val'] && $atomicPropositions['P2']['val']) {
            $triggeredRules[] = [
                'rule_id' => 'R03',
                'situation_id' => 'SIT_1',
                'formal_expression' => '(¬P1 ∧ P2) → R03',
                'premise_description' => 'El estudiante aprueba evaluaciones (¬P1=V) PERO tiene inasistencias > 20% (P2=V).',
                'conclusion' => 'RIESGO REGLAMENTARIO: Peligro de perder derecho a examen final por reglamento de asistencia escolar.',
                'severity' => 'warning',
                'recommendation' => 'Notificar al alumno su porcentaje de faltas antes del corte del cuatrimestre para evitar la baja reglamentaria.'
            ];
            $activeSituations['SIT_1'] = true;
            $recommendations[] = 'Advertir al estudiante sobre el límite de faltas reglamentario para no anular sus buenas calificaciones.';
        }

        // REGLA 4 (Situación 2): Materias reprobadas y prerrequisitos pendientes
        // (Q1 ^ Q2) -> Bloqueo curricular
        if ($atomicPropositions['Q1']['val'] && $atomicPropositions['Q2']['val']) {
            $triggeredRules[] = [
                'rule_id' => 'R04',
                'situation_id' => 'SIT_2',
                'formal_expression' => '(Q1 ∧ Q2) → R04',
                'premise_description' => 'El alumno tiene materias reprobadas (Q1=V) Y adeuda prerrequisitos obligatorios (Q2=V).',
                'conclusion' => 'SITUACIÓN CURRICULAR COMPROMETIDA: Bloqueo de seriación de asignaturas.',
                'severity' => 'danger',
                'recommendation' => 'Prohibir la inscripción de materias avanzadas seriadas. Agendar recursamiento prioritario en el próximo periodo y orientación de trayectoria con la dirección de carrera.'
            ];
            $activeSituations['SIT_2'] = true;
            $recommendations[] = 'Reorganizar la tira de materias: acreditar primero prerrequisitos antes de adelantar materias de cuatrimestres superiores.';
        }

        // REGLA 5 (Situación 2): Prerrequisitos pendientes pero promedio general aceptable
        // (Q2 ^ ¬Q1) -> Orientación preventiva de seriación
        if ($atomicPropositions['Q2']['val'] && !$atomicPropositions['Q1']['val']) {
            $triggeredRules[] = [
                'rule_id' => 'R05',
                'situation_id' => 'SIT_2',
                'formal_expression' => '(Q2 ∧ ¬Q1) → R05',
                'premise_description' => 'El alumno adeuda prerrequisitos (Q2=V) pero no tiene materias reprobadas activas (¬Q1=V).',
                'conclusion' => 'ALERTA PREVENTIVA DE SERIACIÓN: Desfase curricular leve.',
                'severity' => 'info',
                'recommendation' => 'Validar si procede convalidación o examen de competencias para liberar el prerrequisito.'
            ];
            $activeSituations['SIT_2'] = true;
            $recommendations[] = 'Verificar fechas de exámenes extraordinarios o suficiencia para liberar asignaturas llave.';
        }

        // REGLA 6 (Situación 3): Déficit de hábitos de estudio y desorganización
        // (S1 ^ S2) -> Déficit de estudio
        if ($atomicPropositions['S1']['val'] && $atomicPropositions['S2']['val']) {
            $triggeredRules[] = [
                'rule_id' => 'R06',
                'situation_id' => 'SIT_3',
                'formal_expression' => '(S1 ∧ S2) → R06',
                'premise_description' => 'Estudia menos de 6 horas a la semana (S1=V) Y NO cuenta con plan o agenda de estudio (S2=V).',
                'conclusion' => 'DÉFICIT DE GESTIÓN DEL TIEMPO Y PROPOSITIVIDAD ACADÉMICA.',
                'severity' => 'warning',
                'recommendation' => 'Recomendar el uso de la técnica Pomodoro (25 min estudio / 5 min descanso) y elaborar un horario semanal con bloques fijos de estudio no negociables.'
            ];
            $activeSituations['SIT_3'] = true;
            $recommendations[] = 'Diseñar un cronograma semanal de estudio estructurado con al menos 2 horas diarias de repaso.';
        }

        // REGLA 7 (Situación 3): Estrés agudo por falta de organización
        // (S2 ^ S3) -> Burnout académico
        if ($atomicPropositions['S2']['val'] && $atomicPropositions['S3']['val']) {
            $triggeredRules[] = [
                'rule_id' => 'R07',
                'situation_id' => 'SIT_3',
                'formal_expression' => '(S2 ∧ S3) → R07',
                'premise_description' => 'No tiene plan de estudio (S2=V) Y presenta nivel de estrés alto (S3=V).',
                'conclusion' => 'SOBRECARGA COGNITIVA Y RIESGO DE ANSIEDAD ANTE EXÁMENES.',
                'severity' => 'danger',
                'recommendation' => 'Canalizar con el área de orientación psicopedagógica para manejo del estrés y enseñar priorización de tareas mediante la Matriz de Eisenhower.'
            ];
            $activeSituations['SIT_3'] = true;
            $recommendations[] = 'Canalizar con psicopedagogía para apoyo en manejo de ansiedad y técnicas de descompresión emocional.';
        }

        // REGLA 8 (Situación 4): Falla en técnica de estudio (memorización en materias prácticas)
        // (T1 ^ P1) -> Técnica inadecuada
        if ($atomicPropositions['T1']['val'] && $atomicPropositions['P1']['val']) {
            $triggeredRules[] = [
                'rule_id' => 'R08',
                'situation_id' => 'SIT_4',
                'formal_expression' => '(T1 ∧ P1) → R08',
                'premise_description' => 'Aplica técnica memorística o pasiva (T1=V) Y presenta reprobación de parciales (P1=V).',
                'conclusion' => 'DISCREPANCIA METODOLÓGICA: Incompatibilidad entre método de estudio y exigencia analítica.',
                'severity' => 'warning',
                'recommendation' => 'Abandonar la relectura pasiva. Emplear "Active Recall" (recordación activa), elaboración de tarjetas anki y programación continua de ejercicios prácticos de lógica.'
            ];
            $activeSituations['SIT_4'] = true;
            $recommendations[] = 'Sustituir la lectura pasiva por resolución guiada de problemas y explicación en voz alta (técnica Feynman).';
        }

        // REGLA 9 (Situación 4): No realiza prácticas independientes
        // (T1 ^ T2) -> Carencia de práctica deliberada
        if ($atomicPropositions['T1']['val'] && $atomicPropositions['T2']['val']) {
            $triggeredRules[] = [
                'rule_id' => 'R09',
                'situation_id' => 'SIT_4',
                'formal_expression' => '(T1 ∧ T2) → R09',
                'premise_description' => 'Aplica técnica pasiva (T1=V) Y no tiene horas suficientes de práctica deliberada (T2=V).',
                'conclusion' => 'CARENCIA DE APRENDIZAJE SIGNIFICATIVO EN INGENIERÍA.',
                'severity' => 'warning',
                'recommendation' => 'Unirse a círculos de estudio de pares o talleres extracurriculares de programación y algoritmos en la universidad.'
            ];
            $activeSituations['SIT_4'] = true;
            $recommendations[] = 'Integrarse a grupos de estudio colaborativo con compañeros de alto rendimiento.';
        }

        // REGLA 10 (Situación 5): Colisión entre empleo y carga académica
        // (W1 ^ W2 ^ Q1) -> Conflicto severo trabajo-estudio
        if ($atomicPropositions['W1']['val'] && $atomicPropositions['W2']['val'] && $atomicPropositions['Q1']['val']) {
            $triggeredRules[] = [
                'rule_id' => 'R10',
                'situation_id' => 'SIT_5',
                'formal_expression' => '(W1 ∧ W2 ∧ Q1) → R10',
                'premise_description' => 'El estudiante trabaja (W1=V), tiene poco tiempo libre (W2=V) Y arrastra materias reprobadas (Q1=V).',
                'conclusion' => 'RIESGO DE DESERCIÓN POR SOBRECARGA LABORAL-ESTUDIANTIL.',
                'severity' => 'danger',
                'recommendation' => 'Solicitar cambio a modalidad de carga reducida o baja temporal controlada de 2 asignaturas para no descuidar el núcleo formativo.'
            ];
            $activeSituations['SIT_5'] = true;
            $recommendations[] = 'Ajustar la trayectoria a carga reducida (4 materias máximo) para conciliar horarios de trabajo.';
        }

        // REGLA 11 (Situación 5): Estudiante trabajador pero con hábitos ordenados
        // (W1 ^ ¬S2) -> Recomendación de sostenibilidad
        if ($atomicPropositions['W1']['val'] && !$atomicPropositions['S2']['val']) {
            $triggeredRules[] = [
                'rule_id' => 'R11',
                'situation_id' => 'SIT_5',
                'formal_expression' => '(W1 ∧ ¬S2) → R11',
                'premise_description' => 'El alumno trabaja (W1=V) PERO cuenta con un plan de estudio estructurado (¬S2=V).',
                'conclusion' => 'PERFIL LABORAL SOSTENIBLE CON SEGUIMIENTO PREVENTIVO.',
                'severity' => 'info',
                'recommendation' => 'Mantener esquema de entregas asíncronas y evaluar justificaciones laborales con anticipación ante fechas de parciales.'
            ];
            $activeSituations['SIT_5'] = true;
            $recommendations[] = 'Coordinar con los docentes la entrega de proyectos con anticipación en semanas de alta demanda laboral.';
        }

        // Si ninguna regla crítica detonó:
        if (empty($triggeredRules)) {
            $triggeredRules[] = [
                'rule_id' => 'R00',
                'situation_id' => 'SIT_1',
                'formal_expression' => '(¬P1 ∧ ¬P2 ∧ ¬Q1 ∧ ¬S1) → R00',
                'premise_description' => 'El estudiante cumple con asistencia, promedio aprobatorio, no adeuda materias y mantiene horas de estudio óptimas.',
                'conclusion' => 'DESEMPEÑO ACADÉMICO SATISFACTORIO Y REGULAR.',
                'severity' => 'success',
                'recommendation' => 'El alumno tiene un rendimiento óptimo. Se recomienda orientarlo hacia proyectos de innovación, investigación o preparación para certificaciones profesionales.'
            ];
            $recommendations[] = 'Continuar con el ritmo actual y explorar oportunidades de servicio social o proyectos de investigación.';
        }

        return [
            'atomic_propositions' => $atomicPropositions,
            'triggered_rules' => $triggeredRules,
            'active_situations' => array_keys($activeSituations),
            'recommendations' => array_unique($recommendations),
            'situations_catalog' => self::SITUATIONS,
        ];
    }

    /**
     * Mapea el estado del alumno a variables proposicionales binarias {True, False}.
     */
    public function extractAtomicPropositions(Student $student): array
    {
        $currentAverage = $student->getCurrentTermAverage();

        return [
            // Situación 1
            'P1' => [
                'symbol' => 'P1',
                'name' => 'Promedio parcial reprobatorio (< 7.0)',
                'val' => $currentAverage < 7.0,
                'detail' => sprintf('Promedio actual: %.1f / 10', $currentAverage)
            ],
            'P2' => [
                'symbol' => 'P2',
                'name' => 'Inasistencia crítica (< 80%)',
                'val' => $student->getAttendanceRate() < 80.0,
                'detail' => sprintf('Asistencia acumulada: %.1f%%', $student->getAttendanceRate())
            ],
            'P3' => [
                'symbol' => 'P3',
                'name' => 'Incumplimiento de tareas (< 70%)',
                'val' => $student->getTasksDeliveryRate() < 70.0,
                'detail' => sprintf('Tareas entregadas: %.1f%%', $student->getTasksDeliveryRate())
            ],

            // Situación 2
            'Q1' => [
                'symbol' => 'Q1',
                'name' => 'Materias reprobadas históricas (≥ 1)',
                'val' => $student->getFailedCoursesCount() > 0,
                'detail' => sprintf('%d materias reprobadas', $student->getFailedCoursesCount())
            ],
            'Q2' => [
                'symbol' => 'Q2',
                'name' => 'Adeuda prerrequisitos obligatorios (≥ 1)',
                'val' => $student->getMissingPrerequisitesCount() > 0,
                'detail' => sprintf('%d prerrequisitos pendientes', $student->getMissingPrerequisitesCount())
            ],

            // Situación 3
            'S1' => [
                'symbol' => 'S1',
                'name' => 'Tiempo de estudio insuficiente (< 6 hrs/sem)',
                'val' => $student->getWeeklyStudyHours() < 6,
                'detail' => sprintf('%d horas/semana reportadas', $student->getWeeklyStudyHours())
            ],
            'S2' => [
                'symbol' => 'S2',
                'name' => 'Carencia de plan estructurado de estudio',
                'val' => !$student->isHasStudyPlan(),
                'detail' => $student->isHasStudyPlan() ? 'Cuenta con agenda' : 'Sin plan de estudio'
            ],
            'S3' => [
                'symbol' => 'S3',
                'name' => 'Estrés académico elevado (Alto)',
                'val' => strtolower($student->getEmotionalStressLevel()) === 'alto',
                'detail' => sprintf('Nivel de estrés: %s', ucfirst($student->getEmotionalStressLevel()))
            ],

            // Situación 4
            'T1' => [
                'symbol' => 'T1',
                'name' => 'Técnica de aprendizaje pasiva o memorística',
                'val' => in_array($student->getStudyMethod(), ['pasivo_memorizacion', 'ninguno']),
                'detail' => sprintf('Método actual: %s', $student->getStudyMethod())
            ],
            'T2' => [
                'symbol' => 'T2',
                'name' => 'Horas de estudio autónomo bajas (< 8 hrs/sem)',
                'val' => $student->getWeeklyStudyHours() < 8,
                'detail' => sprintf('%d horas semanales dedicadas', $student->getWeeklyStudyHours())
            ],

            // Situación 5
            'W1' => [
                'symbol' => 'W1',
                'name' => 'Estudiante con empleo activo',
                'val' => $student->isWorksJobs(),
                'detail' => $student->isWorksJobs() ? 'Trabajador activo' : 'Estudiante de tiempo completo'
            ],
            'W2' => [
                'symbol' => 'W2',
                'name' => 'Disponibilidad de tiempo comprometida (< 6 hrs)',
                'val' => $student->getWeeklyStudyHours() < 6,
                'detail' => sprintf('%d horas disponibles para tareas', $student->getWeeklyStudyHours())
            ],
        ];
    }
}

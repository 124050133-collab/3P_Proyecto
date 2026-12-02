<?php

namespace App\Controller;

use App\Service\Data\AcademicDataService;
use App\Service\InferenceEngine\PropositionalLogicEngine;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RulesEngineController extends AbstractController
{
    #[Route('/knowledge-base', name: 'app_rules_engine', methods: ['GET'])]
    public function index(AcademicDataService $dataService): Response
    {
        $situations = PropositionalLogicEngine::SITUATIONS;

        $formalRules = [
            [
                'id' => 'R01',
                'situation' => 'SIT-01: Riesgo Inminente de Reprobación',
                'formula' => '(P1 ∧ P2) → Alerta_Critica',
                'antecedent' => 'Promedio < 7.0 (P1) Y Asistencia < 80% (P2)',
                'consequent' => 'Alerta Crítica: Alto riesgo de reprobación por inasistencia y bajo rendimiento.',
                'action' => 'Contrato pedagógico, citatorio con tutor y asesorías extraordinarias.',
            ],
            [
                'id' => 'R02',
                'situation' => 'SIT-01: Riesgo Inminente de Reprobación',
                'formula' => '(P1 ∧ P3) → Riesgo_Formativo',
                'antecedent' => 'Promedio < 7.0 (P1) Y Entrega de Tareas < 70% (P3)',
                'consequent' => 'Riesgo Formativo: Incumplimiento sistemático de evidencias continuas.',
                'action' => 'Recepción extemporánea de prácticas clave y verificación de dudas en laboratorio.',
            ],
            [
                'id' => 'R03',
                'situation' => 'SIT-01: Riesgo Inminente de Reprobación',
                'formula' => '(¬P1 ∧ P2) → Riesgo_Reglamentario',
                'antecedent' => 'Promedio Aprobatorio (¬P1) Y Asistencia < 80% (P2)',
                'consequent' => 'Riesgo Reglamentario: Peligro de perder derecho a examen final por faltas.',
                'action' => 'Notificación urgente de faltas antes del cierre de actas institucionales.',
            ],
            [
                'id' => 'R04',
                'situation' => 'SIT-02: Carga Curricular y Prerrequisitos',
                'formula' => '(Q1 ∧ Q2) → Bloqueo_Seriacion',
                'antecedent' => 'Materias Reprobadas ≥ 1 (Q1) Y Adeuda Prerrequisitos (Q2)',
                'consequent' => 'Situación Curricular Comprometida: Bloqueo de seriación.',
                'action' => 'Priorizar recursamiento de asignaturas base antes de adelantar materias de cuatrimestre superior.',
            ],
            [
                'id' => 'R05',
                'situation' => 'SIT-02: Carga Curricular y Prerrequisitos',
                'formula' => '(Q2 ∧ ¬Q1) → Alerta_Seriacion_Preventiva',
                'antecedent' => 'Adeuda Prerrequisitos (Q2) Y Sin Reprobadas Activas (¬Q1)',
                'consequent' => 'Alerta Preventiva: Desfase curricular leve.',
                'action' => 'Gestionar convalidación o examen de competencias de prerrequisito.',
            ],
            [
                'id' => 'R06',
                'situation' => 'SIT-03: Hábitos y Gestión del Tiempo',
                'formula' => '(S1 ∧ S2) → Deficit_Organizacion',
                'antecedent' => 'Estudia < 6 hrs/sem (S1) Y Sin Plan de Estudio (S2)',
                'consequent' => 'Déficit de Gestión del Tiempo y Propositividad Académica.',
                'action' => 'Entrenar en Técnica Pomodoro y establecer horario semanal con bloques fijos.',
            ],
            [
                'id' => 'R07',
                'situation' => 'SIT-03: Hábitos y Gestión del Tiempo',
                'formula' => '(S2 ∧ S3) → Sobrecarga_Estres',
                'antecedent' => 'Sin Plan de Estudio (S2) Y Nivel de Estrés Alto (S3)',
                'consequent' => 'Sobrecarga Cognitiva y Riesgo de Ansiedad ante Evaluaciones.',
                'action' => 'Canalizar con Orientación Psicopedagógica para manejo del estrés y Matriz Eisenhower.',
            ],
            [
                'id' => 'R08',
                'situation' => 'SIT-04: Métodos de Aprendizaje',
                'formula' => '(T1 ∧ P1) → Falla_Metodologica',
                'antecedent' => 'Método Memorístico/Pasivo (T1) Y Reprobación de Parciales (P1)',
                'consequent' => 'Discrepancia Metodológica: Estudio memorístico incompatible con ingeniería analítica.',
                'action' => 'Adopción de Active Recall, mapas mentales y resolución guiada de problemas de código.',
            ],
            [
                'id' => 'R09',
                'situation' => 'SIT-04: Métodos de Aprendizaje',
                'formula' => '(T1 ∧ T2) → Carencia_Practica',
                'antecedent' => 'Método Pasivo (T1) Y Tiempo de Práctica Bajo (T2)',
                'consequent' => 'Carencia de Aprendizaje Significativo en Ciencias de la Computación.',
                'action' => 'Integración en círculos de estudio de pares y proyectos colaborativos prácticos.',
            ],
            [
                'id' => 'R10',
                'situation' => 'SIT-05: Compatibilidad Laboral',
                'formula' => '(W1 ∧ W2 ∧ Q1) → Conflicto_Laboral_Severo',
                'antecedent' => 'Trabajador Activo (W1), Poca Disponibilidad (W2) Y Materias Reprobadas (Q1)',
                'consequent' => 'Riesgo Crítico de Deserción por Colisión Empleo-Universidad.',
                'action' => 'Ajuste a Trayectoria Flexible (carga reducida a 4 materias máximo).',
            ],
            [
                'id' => 'R11',
                'situation' => 'SIT-05: Compatibilidad Laboral',
                'formula' => '(W1 ∧ ¬S2) → Perfil_Laboral_Sostenible',
                'antecedent' => 'Trabajador Activo (W1) PERO Cuenta con Plan Estructurado (¬S2)',
                'consequent' => 'Perfil Laboral Sostenible con Monitoreo Preventivo.',
                'action' => 'Coordinación docente para entrega de proyectos en esquema asíncrono.',
            ],
        ];

        $knowledgeBaseQa = [
            [
                'situation' => 'SIT-01',
                'rule' => 'R01 / R02 / R03',
                'question' => '¿Qué hago si llevo promedio bajo en parciales y además tengo varias faltas acumuladas?',
                'answer' => 'Solicita asesoría inmediata con el docente titular, firma un plan de regularización de prácticas de laboratorio y evita superar el 20% de inasistencias para conservar el derecho a evaluación ordinaria.',
            ],
            [
                'situation' => 'SIT-02',
                'rule' => 'R04 / R05',
                'question' => 'Tengo materias reprobadas y adeudo prerrequisitos, ¿puedo adelantar materias del siguiente cuatrimestre?',
                'answer' => 'No es recomendable ni procedente cuando hay bloqueo de seriación. Debes priorizar el recursamiento de los prerrequisitos base (ej. POO o Estructuras de Datos) antes de inscribir asignaturas avanzadas.',
            ],
            [
                'situation' => 'SIT-03',
                'rule' => 'R06 / R07',
                'question' => 'Siento que no me alcanza el tiempo para entregar tareas y me estreso antes de los exámenes, ¿cómo me organizo?',
                'answer' => 'Elabora un plan de estudio semanal con bloques fijos (mínimo 10 hrs/semana), aplica la Técnica Pomodoro (25 min enfoque / 5 min descanso) y prioriza tareas mediante la Matriz de Eisenhower.',
            ],
            [
                'situation' => 'SIT-04',
                'rule' => 'R08 / R09',
                'question' => 'Leo mis apuntes y trato de memorizar todo antes del examen, pero aun así repruebo programación o IA, ¿por qué?',
                'answer' => 'En ingeniería la memorización pasiva es ineficaz. Sustitúyela por aprendizaje activo: Active Recall (resolver ejercicios sin ver apuntes), Técnica Feynman y práctica deliberada escribiendo y depurando código.',
            ],
            [
                'situation' => 'SIT-05',
                'rule' => 'R10 / R11',
                'question' => 'Trabajo medio tiempo o tiempo completo y estoy reprobando materias por falta de horas de estudio, ¿qué opciones tengo?',
                'answer' => 'Solicita una trayectoria académica flexible con carga reducida (máximo 4 materias por cuatrimestre) y entrega tu constancia laboral al inicio del periodo para acordar entregas asíncronas.',
            ],
            [
                'situation' => 'ÉTICA',
                'rule' => 'Guardrails',
                'question' => '¿Puedo ingresar mi CURP, contraseña institucional o pedir que el asistente resuelva mi examen?',
                'answer' => 'No. El sistema bloquea automáticamente información personal sensible (PII), lenguaje discriminatorio y solicitudes de fraude académico para proteger tu privacidad y la integridad universitaria.',
            ],
        ];

        return $this->render('rules/index.html.twig', [
            'teacher' => $dataService->getCurrentTeacher(),
            'situations' => $situations,
            'rules' => $formalRules,
            'qa_list' => $knowledgeBaseQa,
        ]);
    }
}

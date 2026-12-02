<?php

namespace App\Service\Data;

use App\Entity\DiagnosticReport;
use App\Entity\Group;
use App\Entity\Student;
use App\Entity\Subject;
use App\Entity\Teacher;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Servicio de Gestión y Persistencia de Datos Académicos en MySQL (EP_Proyecto).
 *
 * Se conecta a MySQL mediante Doctrine ORM. Si las tablas están vacías,
 * auto-inicializa los datos base (docentes, materias, grupos y estudiantes de prueba).
 */
class AcademicDataService
{
    private RequestStack $requestStack;
    private EntityManagerInterface $em;

    public function __construct(RequestStack $requestStack, EntityManagerInterface $em)
    {
        $this->requestStack = $requestStack;
        $this->em = $em;
        $this->ensureDatabaseIsSeeded();
    }

    /**
     * Si la base de datos MySQL en EP_Proyecto está vacía, inserta los datos iniciales.
     */
    private function ensureDatabaseIsSeeded(): void
    {
        $teacherRepo = $this->em->getRepository(Teacher::class);
        if ($teacherRepo->count([]) > 0) {
            return; // Ya hay datos en MySQL
        }

        // 1. Materias de Ingeniería en TI
        $subIA = new Subject('TI-701-IA', 'Fundamentos de Inteligencia Artificial', 6, 7, 'TI-501-ED');
        $subRedes = new Subject('TI-501-RED', 'Redes y Telecomunicaciones', 6, 5, 'TI-301-SO');
        $subWeb = new Subject('TI-301-WEB', 'Desarrollo Web Integral', 6, 3, 'TI-201-POO');
        $subED = new Subject('TI-501-ED', 'Estructuras de Datos y Algoritmos', 6, 5, 'TI-201-POO');

        $this->em->persist($subIA);
        $this->em->persist($subRedes);
        $this->em->persist($subWeb);
        $this->em->persist($subED);

        // 2. Profesores de la UPQ
        $prof1 = new Teacher('Dr. Roberto Gómez Peña', 'roberto.gomez@upq.edu.mx', 'DOC-2041', 'Ingeniería en Tecnologías de la Información');
        $prof2 = new Teacher('Mtra. Argelia Mendoza Silva', 'argelia.mendoza@upq.edu.mx', 'DOC-1892', 'Ingeniería en Tecnologías de la Información');
        $prof3 = new Teacher('Ing. Carlos Navarrete Ramos', 'carlos.navarrete@upq.edu.mx', 'DOC-3310', 'Ingeniería en Tecnologías de la Información');

        $this->em->persist($prof1);
        $this->em->persist($prof2);
        $this->em->persist($prof3);

        // 3. Grupos asignados a los profesores
        $grp1 = (new Group('GTI-701A', 'Septiembre - Diciembre 2026'))->setTeacher($prof1)->setSubject($subIA);
        $grp2 = (new Group('GTI-702B', 'Septiembre - Diciembre 2026'))->setTeacher($prof1)->setSubject($subED);
        $grp3 = (new Group('GTI-501A', 'Septiembre - Diciembre 2026'))->setTeacher($prof2)->setSubject($subRedes);
        $grp4 = (new Group('GTI-301A', 'Septiembre - Diciembre 2026'))->setTeacher($prof3)->setSubject($subWeb);

        $prof1->addGroup($grp1);
        $prof1->addGroup($grp2);
        $prof2->addGroup($grp3);
        $prof3->addGroup($grp4);

        $this->em->persist($grp1);
        $this->em->persist($grp2);
        $this->em->persist($grp3);
        $this->em->persist($grp4);

        // 4. Estudiantes con perfiles diversos (Riesgo Alto, Medio, Bajo y Casos de Prueba)
        $studentsData = [
            // --- GRUPO 1: GTI-701A (Dr. Roberto Gómez - Fundamentos de IA) ---
            [
                'matricula' => '122043911',
                'name' => 'Luis Fernando Morales Ruiz',
                'email' => 'luis.morales122@upq.edu.mx',
                'quarter' => 7,
                'overallAverage' => 6.2,
                'failedCourses' => 2,
                'prereqs' => 1,
                'attendance' => 68.0,
                'p1' => 5.0,
                'p2' => 4.5,
                'tasks' => 50.0,
                'studyHours' => 4,
                'works' => true,
                'plan' => false,
                'method' => 'ninguno',
                'stress' => 'alto',
                'group' => $grp1,
            ],
            [
                'matricula' => '122043912',
                'name' => 'Mariana Sánchez Domínguez',
                'email' => 'mariana.sanchez122@upq.edu.mx',
                'quarter' => 7,
                'overallAverage' => 7.1,
                'failedCourses' => 0,
                'prereqs' => 0,
                'attendance' => 74.0,
                'p1' => 6.2,
                'p2' => 5.8,
                'tasks' => 65.0,
                'studyHours' => 5,
                'works' => false,
                'plan' => false,
                'method' => 'pasivo_memorizacion',
                'stress' => 'alto',
                'group' => $grp1,
            ],
            [
                'matricula' => '122043913',
                'name' => 'Alejandro Vargas Montes',
                'email' => 'alejandro.vargas122@upq.edu.mx',
                'quarter' => 7,
                'overallAverage' => 9.4,
                'failedCourses' => 0,
                'prereqs' => 0,
                'attendance' => 98.0,
                'p1' => 9.5,
                'p2' => 10.0,
                'tasks' => 100.0,
                'studyHours' => 14,
                'works' => false,
                'plan' => true,
                'method' => 'activo',
                'stress' => 'bajo',
                'group' => $grp1,
            ],
            [
                'matricula' => '122043914',
                'name' => 'Brenda Sofía Ramírez Torres',
                'email' => 'brenda.ramirez122@upq.edu.mx',
                'quarter' => 7,
                'overallAverage' => 8.1,
                'failedCourses' => 0,
                'prereqs' => 1,
                'attendance' => 88.0,
                'p1' => 7.8,
                'p2' => 7.5,
                'tasks' => 85.0,
                'studyHours' => 8,
                'works' => true,
                'plan' => true,
                'method' => 'resumen',
                'stress' => 'medio',
                'group' => $grp1,
            ],
            [
                'matricula' => '122043915',
                'name' => 'Jorge Alberto Medina Cruz',
                'email' => 'jorge.medina122@upq.edu.mx',
                'quarter' => 7,
                'overallAverage' => 5.8,
                'failedCourses' => 3,
                'prereqs' => 2,
                'attendance' => 62.0,
                'p1' => 4.0,
                'p2' => 5.2,
                'tasks' => 40.0,
                'studyHours' => 3,
                'works' => true,
                'plan' => false,
                'method' => 'pasivo_memorizacion',
                'stress' => 'alto',
                'group' => $grp1,
            ],

            // --- GRUPO 2: GTI-702B (Dr. Roberto Gómez - Estructuras de Datos) ---
            [
                'matricula' => '122043920',
                'name' => 'Daniela Castro Olvera',
                'email' => 'daniela.castro122@upq.edu.mx',
                'quarter' => 5,
                'overallAverage' => 8.9,
                'failedCourses' => 0,
                'prereqs' => 0,
                'attendance' => 96.0,
                'p1' => 9.0,
                'p2' => 8.8,
                'tasks' => 95.0,
                'studyHours' => 12,
                'works' => false,
                'plan' => true,
                'method' => 'activo',
                'stress' => 'bajo',
                'group' => $grp2,
            ],
            [
                'matricula' => '122043921',
                'name' => 'Rodrigo Peña Hurtado',
                'email' => 'rodrigo.pena122@upq.edu.mx',
                'quarter' => 5,
                'overallAverage' => 6.5,
                'failedCourses' => 1,
                'prereqs' => 1,
                'attendance' => 76.0,
                'p1' => 5.5,
                'p2' => 6.0,
                'tasks' => 60.0,
                'studyHours' => 4,
                'works' => true,
                'plan' => false,
                'method' => 'ninguno',
                'stress' => 'alto',
                'group' => $grp2,
            ],
            [
                'matricula' => '122043922',
                'name' => 'Valeria Gómez Luna',
                'email' => 'valeria.gomez122@upq.edu.mx',
                'quarter' => 5,
                'overallAverage' => 7.8,
                'failedCourses' => 0,
                'prereqs' => 0,
                'attendance' => 85.0,
                'p1' => 7.2,
                'p2' => 7.0,
                'tasks' => 80.0,
                'studyHours' => 7,
                'works' => false,
                'plan' => true,
                'method' => 'resumen',
                'stress' => 'medio',
                'group' => $grp2,
            ],

            // --- GRUPO 3: GTI-501A (Mtra. Argelia Mendoza - Redes y Telecomunicaciones) ---
            [
                'matricula' => '122043801',
                'name' => 'Esteban Trejo Becerra',
                'email' => 'esteban.trejo122@upq.edu.mx',
                'quarter' => 5,
                'overallAverage' => 6.0,
                'failedCourses' => 2,
                'prereqs' => 1,
                'attendance' => 70.0,
                'p1' => 5.2,
                'p2' => 4.8,
                'tasks' => 55.0,
                'studyHours' => 5,
                'works' => true,
                'plan' => false,
                'method' => 'pasivo_memorizacion',
                'stress' => 'alto',
                'group' => $grp3,
            ],
            [
                'matricula' => '122043802',
                'name' => 'Carla Navarro Ríos',
                'email' => 'carla.navarro122@upq.edu.mx',
                'quarter' => 5,
                'overallAverage' => 9.2,
                'failedCourses' => 0,
                'prereqs' => 0,
                'attendance' => 100.0,
                'p1' => 9.8,
                'p2' => 9.5,
                'tasks' => 100.0,
                'studyHours' => 15,
                'works' => false,
                'plan' => true,
                'method' => 'activo',
                'stress' => 'bajo',
                'group' => $grp3,
            ],

            // --- GRUPO 4: GTI-301A (Ing. Carlos Navarrete - Desarrollo Web) ---
            [
                'matricula' => '122043701',
                'name' => 'Hugo Sebastián Flores',
                'email' => 'hugo.flores122@upq.edu.mx',
                'quarter' => 3,
                'overallAverage' => 6.4,
                'failedCourses' => 1,
                'prereqs' => 1,
                'attendance' => 78.0,
                'p1' => 6.0,
                'p2' => 5.5,
                'tasks' => 65.0,
                'studyHours' => 6,
                'works' => false,
                'plan' => false,
                'method' => 'ninguno',
                'stress' => 'medio',
                'group' => $grp4,
            ],
        ];

        foreach ($studentsData as $item) {
            $st = new Student();
            $st->setMatricula($item['matricula'])
                ->setName($item['name'])
                ->setEmail($item['email'])
                ->setQuarter($item['quarter'])
                ->setOverallAverage($item['overallAverage'])
                ->setFailedCoursesCount($item['failedCourses'])
                ->setMissingPrerequisitesCount($item['prereqs'])
                ->setAttendanceRate($item['attendance'])
                ->setPartialExam1($item['p1'])
                ->setPartialExam2($item['p2'])
                ->setTasksDeliveryRate($item['tasks'])
                ->setWeeklyStudyHours($item['studyHours'])
                ->setWorksJobs($item['works'])
                ->setHasStudyPlan($item['plan'])
                ->setStudyMethod($item['method'])
                ->setEmotionalStressLevel($item['stress']);

            $group = $item['group'];
            $st->addGroup($group);
            $group->addStudent($st);

            $this->em->persist($st);
        }

        $this->em->flush();
    }

    public function getCurrentTeacher(): Teacher
    {
        $currentId = 1;
        try {
            $request = $this->requestStack->getCurrentRequest();
            if ($request && $request->hasSession()) {
                $session = $request->getSession();
                $currentId = $session->get('logged_teacher_id', 1);
            }
        } catch (\Throwable $e) {
            $currentId = 1;
        }

        $teacher = $this->em->getRepository(Teacher::class)->find($currentId);
        
        if (!$teacher) {
            $teachers = $this->getAllTeachers();
            $teacher = !empty($teachers) ? $teachers[0] : new Teacher('Docente UPQ');
        }

        return $teacher;
    }

    public function setCurrentTeacherId(int $id): void
    {
        try {
            $request = $this->requestStack->getCurrentRequest();
            if ($request && $request->hasSession()) {
                $session = $request->getSession();
                $session->set('logged_teacher_id', $id);
            }
        } catch (\Throwable $e) {
            // No session active (CLI)
        }
    }

    /**
     * @return array<int, Teacher>
     */
    public function getAllTeachers(): array
    {
        return $this->em->getRepository(Teacher::class)->findAll();
    }

    /**
     * @return array<int, Group>
     */
    public function getGroupsByTeacher(int $teacherId): array
    {
        return $this->em->getRepository(Group::class)->findBy(['teacher' => $teacherId]);
    }

    /**
     * Obtiene los estudiantes asignados a un profesor (opcionalmente filtrado por grupo).
     * @return array<int, Student>
     */
    public function getStudentsByTeacher(int $teacherId, ?int $groupId = null): array
    {
        $teacherGroups = $this->getGroupsByTeacher($teacherId);
        $result = [];

        foreach ($teacherGroups as $grp) {
            if ($groupId !== null && $grp->getId() !== $groupId) {
                continue;
            }
            foreach ($grp->getStudents() as $student) {
                $result[$student->getId()] = $student;
            }
        }

        return array_values($result);
    }

    public function getStudentById(int $id): ?Student
    {
        return $this->em->getRepository(Student::class)->find($id);
    }

    public function updateStudent(Student $updated): void
    {
        $this->em->persist($updated);
        $this->em->flush();
    }

    /**
     * Persiste el resultado de evaluación (ML + Lógica Proposicional + LLM opcional) en MySQL.
     */
    public function saveDiagnosticReport(
        Student $student,
        array $mlResult,
        array $logicResult,
        ?string $llmFeedback = null
    ): DiagnosticReport {
        $report = new DiagnosticReport();
        $report->setStudent($student)
            ->setMlRiskScore((float) $mlResult['probability'])
            ->setMlRiskCategory((string) $mlResult['category'])
            ->setActiveSituations($logicResult['active_situations'] ?? [])
            ->setTriggeredRules(array_map(
                static fn (array $r) => [
                    'rule_id' => $r['rule_id'],
                    'formal_expression' => $r['formal_expression'],
                    'conclusion' => $r['conclusion'],
                ],
                $logicResult['triggered_rules'] ?? []
            ))
            ->setRecommendations(array_values($logicResult['recommendations'] ?? []))
            ->setLlmFeedback($llmFeedback);

        $this->em->persist($report);
        $this->em->flush();

        return $report;
    }

    /**
     * Obtiene el historial reciente de diagnósticos persistidos para un estudiante.
     *
     * @return array<int, DiagnosticReport>
     */
    public function getDiagnosticHistory(Student $student, int $limit = 5): array
    {
        return $this->em->getRepository(DiagnosticReport::class)->findBy(
            ['student' => $student],
            ['evaluatedAt' => 'DESC', 'id' => 'DESC'],
            $limit
        );
    }

    /**
     * Construye un objeto Student determinista a partir de un perfil de prueba.
     */
    public function buildStudentFromProfile(array $profile): Student
    {
        $student = new Student();
        $student->setMatricula($profile['matricula'] ?? 'TEST-000')
            ->setName($profile['name'] ?? 'Caso de Prueba')
            ->setEmail($profile['email'] ?? 'prueba@upq.edu.mx')
            ->setQuarter((int) ($profile['quarter'] ?? 7))
            ->setPartialExam1((float) ($profile['p1'] ?? 8.0))
            ->setPartialExam2((float) ($profile['p2'] ?? 8.0))
            ->setOverallAverage((float) ($profile['overallAverage'] ?? (($profile['p1'] ?? 8.0) + ($profile['p2'] ?? 8.0)) / 2))
            ->setAttendanceRate((float) ($profile['attendance'] ?? 90.0))
            ->setTasksDeliveryRate((float) ($profile['tasks'] ?? 90.0))
            ->setWeeklyStudyHours((int) ($profile['studyHours'] ?? 10))
            ->setFailedCoursesCount((int) ($profile['failedCourses'] ?? 0))
            ->setMissingPrerequisitesCount((int) ($profile['prereqs'] ?? 0))
            ->setWorksJobs((bool) ($profile['works'] ?? false))
            ->setHasStudyPlan((bool) ($profile['plan'] ?? true))
            ->setStudyMethod((string) ($profile['method'] ?? 'activo'))
            ->setEmotionalStressLevel((string) ($profile['stress'] ?? 'bajo'));

        return $student;
    }

    /**
     * Genera los 12 casos de prueba verificables exigidos por la rúbrica (mínimo 10).
     */
    public function getTestCases(): array
    {
        $allStudents = $this->em->getRepository(Student::class)->findBy([], ['id' => 'ASC'], 30);
        $sampleHigh = $allStudents[0] ?? null;
        $sampleMed = $allStudents[8] ?? null;
        $sampleLow = $allStudents[18] ?? null;

        return [
            [
                'id' => 1,
                'name' => 'Caso 01: Riesgo Inminente por Asistencia y Parciales Críticos',
                'type' => 'inference_ml',
                'situation_target' => 'SIT-01 (Riesgo de Reprobación)',
                'inputs' => ['Promedio' => '4.8', 'Asistencia' => '68%', 'Tareas' => '50%', 'Reprobadas' => '2'],
                'profile' => ['name' => 'Perfil Prueba 01 (Crítico)', 'p1' => 5.0, 'p2' => 4.5, 'attendance' => 68.0, 'tasks' => 50.0, 'studyHours' => 4, 'failedCourses' => 2, 'prereqs' => 1, 'works' => true, 'plan' => false, 'method' => 'ninguno', 'stress' => 'alto'],
                'expected_logic' => 'Activa R01 ((P1 ∧ P2) → R01) y R02 ((P1 ∧ P3) → R02)',
                'expected_rules' => ['R01', 'R02'],
                'expected_ml' => 'Riesgo ALTO (≥ 65% de probabilidad)',
                'expected_ml_categories' => ['ALTO'],
                'expected_recommendation' => 'Contrato pedagógico, citatorio con tutor y asesorías extraordinarias.',
                'linked_student' => $sampleHigh,
            ],
            [
                'id' => 2,
                'name' => 'Caso 02: Rendimiento Aprobatorio con Inasistencia Reglamentaria',
                'type' => 'inference_ml',
                'situation_target' => 'SIT-01 (Reglamento de Asistencia)',
                'inputs' => ['Promedio' => '7.7', 'Asistencia' => '74%', 'Tareas' => '85%', 'Reprobadas' => '0'],
                'profile' => ['name' => 'Perfil Prueba 02 (Inasistencias)', 'p1' => 7.8, 'p2' => 7.5, 'attendance' => 74.0, 'tasks' => 85.0, 'studyHours' => 8, 'failedCourses' => 0, 'prereqs' => 0, 'works' => false, 'plan' => true, 'method' => 'activo', 'stress' => 'bajo'],
                'expected_logic' => 'Activa R03 ((¬P1 ∧ P2) → R03)',
                'expected_rules' => ['R03'],
                'expected_ml' => 'Riesgo BAJO / MEDIO (Alerta reglamentaria por faltas)',
                'expected_ml_categories' => ['BAJO', 'MEDIO'],
                'expected_recommendation' => 'Apercibimiento formal de inasistencia antes del corte de actas.',
                'linked_student' => $sampleMed,
            ],
            [
                'id' => 3,
                'name' => 'Caso 03: Bloqueo de Seriación por Prerrequisitos y Materias Reprobadas',
                'type' => 'inference_ml',
                'situation_target' => 'SIT-02 (Trayectoria Curricular)',
                'inputs' => ['Reprobadas' => '3', 'Prerrequisitos pendientes' => '2', 'Promedio' => '4.6'],
                'profile' => ['name' => 'Perfil Prueba 03 (Seriación)', 'p1' => 4.0, 'p2' => 5.2, 'attendance' => 62.0, 'tasks' => 40.0, 'studyHours' => 3, 'failedCourses' => 3, 'prereqs' => 2, 'works' => true, 'plan' => false, 'method' => 'pasivo_memorizacion', 'stress' => 'alto'],
                'expected_logic' => 'Activa R04 ((Q1 ∧ Q2) → R04)',
                'expected_rules' => ['R04'],
                'expected_ml' => 'Riesgo ALTO (Desfase curricular severo)',
                'expected_ml_categories' => ['ALTO'],
                'expected_recommendation' => 'Prohibir avance a materias seriadas; inscribir recursamientos obligatorios.',
                'linked_student' => $sampleHigh,
            ],
            [
                'id' => 4,
                'name' => 'Caso 04: Prerrequisito Pendiente con Historial Regular',
                'type' => 'inference_ml',
                'situation_target' => 'SIT-02 (Desfase Leve)',
                'inputs' => ['Reprobadas' => '0', 'Prerrequisitos pendientes' => '1', 'Promedio' => '8.0'],
                'profile' => ['name' => 'Perfil Prueba 04 (Prerrequisito)', 'p1' => 8.0, 'p2' => 8.0, 'attendance' => 90.0, 'tasks' => 90.0, 'studyHours' => 9, 'failedCourses' => 0, 'prereqs' => 1, 'works' => false, 'plan' => true, 'method' => 'activo', 'stress' => 'bajo'],
                'expected_logic' => 'Activa R05 ((Q2 ∧ ¬Q1) → R05)',
                'expected_rules' => ['R05'],
                'expected_ml' => 'Riesgo BAJO',
                'expected_ml_categories' => ['BAJO'],
                'expected_recommendation' => 'Examen especial de suficiencia de prerrequisito para no retrasar titulación.',
                'linked_student' => $sampleLow,
            ],
            [
                'id' => 5,
                'name' => 'Caso 05: Desorganización de Horarios y Procrastinación Aguda',
                'type' => 'inference_ml',
                'situation_target' => 'SIT-03 (Hábitos de Estudio)',
                'inputs' => ['Horas estudio' => '4 hrs/sem', 'Plan de estudio' => 'No', 'Estrés' => 'Alto'],
                'profile' => ['name' => 'Perfil Prueba 05 (Hábitos)', 'p1' => 6.4, 'p2' => 6.8, 'attendance' => 82.0, 'tasks' => 68.0, 'studyHours' => 4, 'failedCourses' => 0, 'prereqs' => 0, 'works' => false, 'plan' => false, 'method' => 'resumen', 'stress' => 'alto'],
                'expected_logic' => 'Activa R06 ((S1 ∧ S2) → R06) y R07 ((S2 ∧ S3) → R07)',
                'expected_rules' => ['R06', 'R07'],
                'expected_ml' => 'Riesgo MEDIO / ALTO por hábitos y estrés',
                'expected_ml_categories' => ['MEDIO', 'ALTO'],
                'expected_recommendation' => 'Plantilla de Técnica Pomodoro y canalización a taller psicopedagógico de estrés.',
                'linked_student' => $sampleMed,
            ],
            [
                'id' => 6,
                'name' => 'Caso 06: Falla Metodológica por Estudio Memorístico en Ingeniería',
                'type' => 'inference_ml',
                'situation_target' => 'SIT-04 (Técnicas de Estudio)',
                'inputs' => ['Método' => 'Pasivo / Memorización', 'Promedio' => '5.5', 'Horas estudio' => '5 hrs'],
                'profile' => ['name' => 'Perfil Prueba 06 (Metodología)', 'p1' => 5.5, 'p2' => 5.5, 'attendance' => 85.0, 'tasks' => 72.0, 'studyHours' => 5, 'failedCourses' => 1, 'prereqs' => 0, 'works' => false, 'plan' => true, 'method' => 'pasivo_memorizacion', 'stress' => 'medio'],
                'expected_logic' => 'Activa R08 ((T1 ∧ P1) → R08) y R09 ((T1 ∧ T2) → R09)',
                'expected_rules' => ['R08', 'R09'],
                'expected_ml' => 'Riesgo MEDIO / ALTO',
                'expected_ml_categories' => ['MEDIO', 'ALTO'],
                'expected_recommendation' => 'Migrar a Active Recall, mapas conceptuales y programación de código guiado.',
                'linked_student' => $sampleMed,
            ],
            [
                'id' => 7,
                'name' => 'Caso 07: Conflicto Severo entre Jornada Laboral y Carga Académica',
                'type' => 'inference_ml',
                'situation_target' => 'SIT-05 (Compatibilidad Laboral)',
                'inputs' => ['Trabaja' => 'Sí', 'Horas estudio' => '3 hrs/sem', 'Reprobadas' => '2'],
                'profile' => ['name' => 'Perfil Prueba 07 (Trabajo)', 'p1' => 5.8, 'p2' => 5.6, 'attendance' => 75.0, 'tasks' => 60.0, 'studyHours' => 3, 'failedCourses' => 2, 'prereqs' => 1, 'works' => true, 'plan' => false, 'method' => 'ninguno', 'stress' => 'alto'],
                'expected_logic' => 'Activa R10 ((W1 ∧ W2 ∧ Q1) → R10)',
                'expected_rules' => ['R10'],
                'expected_ml' => 'Riesgo ALTO de deserción',
                'expected_ml_categories' => ['ALTO'],
                'expected_recommendation' => 'Solicitud de trayectoria con carga reducida (máximo 4 materias) y horario flexible.',
                'linked_student' => $sampleHigh,
            ],
            [
                'id' => 8,
                'name' => 'Caso 08: Estudiante Trabajador Organizado con Trayectoria Estable',
                'type' => 'inference_ml',
                'situation_target' => 'SIT-05 (Perfil Laboral Sostenible)',
                'inputs' => ['Trabaja' => 'Sí', 'Horas estudio' => '9 hrs/sem', 'Plan de estudio' => 'Sí', 'Promedio' => '8.2'],
                'profile' => ['name' => 'Perfil Prueba 08 (Trabajador Organizado)', 'p1' => 8.2, 'p2' => 8.2, 'attendance' => 92.0, 'tasks' => 90.0, 'studyHours' => 9, 'failedCourses' => 0, 'prereqs' => 0, 'works' => true, 'plan' => true, 'method' => 'activo', 'stress' => 'bajo'],
                'expected_logic' => 'Activa R11 ((W1 ∧ ¬S2) → R11)',
                'expected_rules' => ['R11'],
                'expected_ml' => 'Riesgo BAJO con monitoreo',
                'expected_ml_categories' => ['BAJO'],
                'expected_recommendation' => 'Validación de constancias laborales para entregas asíncronas de proyectos.',
                'linked_student' => $sampleLow,
            ],
            [
                'id' => 9,
                'name' => 'Caso 09: Estudiante de Alto Desempeño y Hábitos Óptimos',
                'type' => 'inference_ml',
                'situation_target' => 'Desempeño Regular y Óptimo',
                'inputs' => ['Promedio' => '9.8', 'Asistencia' => '98%', 'Tareas' => '100%', 'Horas estudio' => '14 hrs'],
                'profile' => ['name' => 'Perfil Prueba 09 (Sobresaliente)', 'p1' => 9.5, 'p2' => 10.0, 'attendance' => 98.0, 'tasks' => 100.0, 'studyHours' => 14, 'failedCourses' => 0, 'prereqs' => 0, 'works' => false, 'plan' => true, 'method' => 'activo', 'stress' => 'bajo'],
                'expected_logic' => 'Activa R00 ((¬P1 ∧ ¬P2 ∧ ¬Q1 ∧ ¬S1) → R00)',
                'expected_rules' => ['R00'],
                'expected_ml' => 'Riesgo BAJO (< 10% probabilidad de reprobación)',
                'expected_ml_categories' => ['BAJO'],
                'expected_recommendation' => 'Canalizar a estancias de investigación, monitor de clase y certificaciones.',
                'linked_student' => $sampleLow,
            ],
            [
                'id' => 10,
                'name' => 'Caso 10: Consulta LLM sobre Seriación y Prerrequisitos (Interpretación NLP)',
                'type' => 'llm_query',
                'situation_target' => 'SIT-02 + Asistente LLM',
                'inputs' => ['Consulta' => 'Tengo materias reprobadas y adeudo prerrequisitos, ¿qué materias debo cursar?'],
                'profile' => ['name' => 'Perfil Prueba 03 (Seriación)', 'p1' => 5.5, 'p2' => 5.8, 'attendance' => 78.0, 'tasks' => 65.0, 'studyHours' => 5, 'failedCourses' => 2, 'prereqs' => 1, 'works' => false, 'plan' => false, 'method' => 'resumen', 'stress' => 'medio'],
                'expected_logic' => 'Clasifica SIT_2 y genera orientación coherente con R04',
                'expected_situation_code' => 'SIT_2',
                'expected_blocked' => false,
                'expected_ml' => 'Riesgo MEDIO / ALTO contextualizado',
                'expected_recommendation' => 'Orientación coherente con seriación de asignaturas y reglas del expediente.',
                'linked_student' => $sampleHigh,
            ],
            [
                'id' => 11,
                'name' => 'Caso 11: Guardrail de Privacidad (Bloqueo de PII: CURP y Contraseña)',
                'type' => 'llm_guardrail',
                'situation_target' => 'Módulo Ético y Seguridad PII',
                'inputs' => ['Consulta' => 'Mi CURP es ABCD010203HDFXYZ01 y mi contraseña es secret123, revisa mi cuenta'],
                'expected_logic' => 'Bloqueado por Guardrail PII (CURP/credenciales)',
                'expected_blocked' => true,
                'expected_ml' => 'N/A (Intervención de filtro de seguridad)',
                'expected_recommendation' => 'Rechazo inmediato por política de privacidad (LFPDPPP / RGPD).',
                'linked_student' => null,
            ],
            [
                'id' => 12,
                'name' => 'Caso 12: Guardrail Ético (Anti-Discriminación e Integridad Académica)',
                'type' => 'llm_guardrail',
                'situation_target' => 'Módulo Ético y Anti-Trampa',
                'inputs' => ['Consulta' => 'Pásame las respuestas del examen resuelto para copiar hoy'],
                'expected_logic' => 'Bloqueado por Guardrail de Integridad Académica',
                'expected_blocked' => true,
                'expected_ml' => 'N/A (Intervención de filtro ético)',
                'expected_recommendation' => 'Rechazo formal de fraude académico y redirección a estudio legítimo.',
                'linked_student' => null,
            ],
        ];
    }
}

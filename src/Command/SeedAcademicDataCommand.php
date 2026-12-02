<?php

namespace App\Command;

use App\Entity\Group;
use App\Entity\Student;
use App\Entity\Subject;
use App\Entity\Teacher;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:seed-academic-data',
    description: 'Genera 3 grupos por maestro con aproximadamente 40 alumnos por grupo en MySQL'
)]
class SeedAcademicDataCommand extends Command
{
    public function __construct(private EntityManagerInterface $em)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('POBLANDO BASE DE DATOS: 3 GRUPOS POR MAESTRO Y 40 ALUMNOS POR GRUPO');

        // Desactivar temporalmente foreign keys para limpieza rápida
        $conn = $this->em->getConnection();
        $conn->executeStatement('SET FOREIGN_KEY_CHECKS = 0');
        $conn->executeStatement('TRUNCATE TABLE diagnosticos_academicos');
        $conn->executeStatement('TRUNCATE TABLE estudiantes_grupos');
        $conn->executeStatement('TRUNCATE TABLE grupos');
        $conn->executeStatement('TRUNCATE TABLE materias');
        $conn->executeStatement('TRUNCATE TABLE profesores');
        $conn->executeStatement('TRUNCATE TABLE estudiantes');
        $conn->executeStatement('SET FOREIGN_KEY_CHECKS = 1');

        $io->text('Tablas limpiadas correctamente.');

        // 1. Crear los 3 Profesores de la UPQ
        $teachers = [
            new Teacher('Dr. Roberto Gómez Peña', 'roberto.gomez@upq.edu.mx', 'DOC-2041', 'Ingeniería en Tecnologías de la Información'),
            new Teacher('Mtra. Argelia Mendoza Silva', 'argelia.mendoza@upq.edu.mx', 'DOC-1892', 'Ingeniería en Tecnologías de la Información'),
            new Teacher('Ing. Carlos Navarrete Ramos', 'carlos.navarrete@upq.edu.mx', 'DOC-3310', 'Ingeniería en Tecnologías de la Información'),
        ];
        foreach ($teachers as $t) {
            $this->em->persist($t);
        }

        // 2. Crear 9 Materias especializadas
        $subjectsData = [
            // Materias Prof 1 (Dr. Roberto Gómez - IA y Algoritmos)
            ['TI-701-IA', 'Fundamentos de Inteligencia Artificial', 6, 7, 'TI-501-ED'],
            ['TI-702-SBC', 'Sistemas Basados en Conocimiento y Reglas', 6, 7, 'TI-701-IA'],
            ['TI-501-ED', 'Estructuras de Datos y Algoritmos', 6, 5, 'TI-201-POO'],

            // Materias Prof 2 (Mtra. Argelia Mendoza - Redes y Arquitectura)
            ['TI-502-RED', 'Redes de Computadoras y Telecomunicaciones', 6, 5, 'TI-301-SO'],
            ['TI-503-RC', 'Enrutamiento y Conmutación de Redes', 6, 5, 'TI-502-RED'],
            ['TI-302-ARQ', 'Arquitectura de Computadoras y Sistemas', 6, 3, null],

            // Materias Prof 3 (Ing. Carlos Navarrete - Desarrollo Web y Software)
            ['TI-301-WEB', 'Desarrollo Web Integral y APIs', 6, 3, 'TI-201-POO'],
            ['TI-303-BD', 'Bases de Datos Relacionales y SQL', 6, 3, null],
            ['TI-101-POO', 'Programación Orientada a Objetos', 6, 1, null],
        ];

        $subjects = [];
        foreach ($subjectsData as $s) {
            $sub = new Subject($s[0], $s[1], $s[2], $s[3], $s[4]);
            $this->em->persist($sub);
            $subjects[] = $sub;
        }

        // 3. Crear 9 Grupos (Exactamente 3 grupos por cada maestro)
        $groupsData = [
            // Grupos Dr. Roberto Gómez
            ['code' => 'GTI-701A', 'term' => 'Septiembre - Diciembre 2026', 'teacherIdx' => 0, 'subjectIdx' => 0],
            ['code' => 'GTI-702B', 'term' => 'Septiembre - Diciembre 2026', 'teacherIdx' => 0, 'subjectIdx' => 1],
            ['code' => 'GTI-501A', 'term' => 'Septiembre - Diciembre 2026', 'teacherIdx' => 0, 'subjectIdx' => 2],

            // Grupos Mtra. Argelia Mendoza
            ['code' => 'GTI-502A', 'term' => 'Septiembre - Diciembre 2026', 'teacherIdx' => 1, 'subjectIdx' => 3],
            ['code' => 'GTI-503B', 'term' => 'Septiembre - Diciembre 2026', 'teacherIdx' => 1, 'subjectIdx' => 4],
            ['code' => 'GTI-302A', 'term' => 'Septiembre - Diciembre 2026', 'teacherIdx' => 1, 'subjectIdx' => 5],

            // Grupos Ing. Carlos Navarrete
            ['code' => 'GTI-301A', 'term' => 'Septiembre - Diciembre 2026', 'teacherIdx' => 2, 'subjectIdx' => 6],
            ['code' => 'GTI-303B', 'term' => 'Septiembre - Diciembre 2026', 'teacherIdx' => 2, 'subjectIdx' => 7],
            ['code' => 'GTI-101A', 'term' => 'Septiembre - Diciembre 2026', 'teacherIdx' => 2, 'subjectIdx' => 8],
        ];

        $groups = [];
        foreach ($groupsData as $gData) {
            $grp = new Group($gData['code'], $gData['term']);
            $grp->setTeacher($teachers[$gData['teacherIdx']]);
            $grp->setSubject($subjects[$gData['subjectIdx']]);
            $teachers[$gData['teacherIdx']]->addGroup($grp);
            $this->em->persist($grp);
            $groups[] = $grp;
        }

        // 4. Bancos de nombres para generar estudiantes realistas
        $firstNames = [
            'Alejandro', 'Ana Sofía', 'Brenda', 'Carlos', 'Daniela', 'Diego', 'Eduardo', 'Esteban',
            'Fernanda', 'Gabriel', 'Hugo', 'Jimena', 'Jorge', 'Juan Pablo', 'Luis Fernando', 'Mariana',
            'Mateo', 'Natalia', 'Paola', 'Ricardo', 'Rodrigo', 'Sofía', 'Valeria', 'Ximena',
            'Arturo', 'Camila', 'Emilio', 'Hector', 'Montserrat', 'Renata', 'Javier', 'Andrea',
            'Carla', 'Guillermo', 'Vanessa', 'Leonardo', 'Paulina', 'Manuel', 'Diana', 'Roberto',
            'Fabiola', 'Isaac', 'Karen', 'Mauricio', 'Lorena', 'Raúl', 'Alondra', 'Ángel'
        ];

        $lastNames = [
            'Gómez', 'Mendoza', 'Navarrete', 'Pérez', 'Hernández', 'Rodríguez', 'García', 'Martínez',
            'López', 'González', 'Sánchez', 'Ramírez', 'Cruz', 'Flores', 'Morales', 'Vázquez',
            'Reyes', 'Jiménez', 'Torres', 'Díaz', 'Gutiérrez', 'Ruiz', 'Aguilar', 'Ortiz',
            'Moreno', 'Castillo', 'Romero', 'Álvarez', 'Méndez', 'Chávez', 'Rivera', 'Juárez',
            'Domínguez', 'Herrera', 'Medina', 'Castro', 'Vargas', 'Ramos', 'Guzmán', 'Velázquez'
        ];

        $matriculaCounter = 122041000;
        $totalStudentsCreated = 0;

        // Perfiles de distribución pedagógica para los 40 alumnos de cada grupo:
        // ~15% Riesgo Alto (críticos en parciales y faltas)
        // ~25% Riesgo Medio (en el borde, problemas de hábitos/método)
        // ~60% Riesgo Bajo (rendimiento regular o sobresaliente)
        foreach ($groups as $grpIndex => $group) {
            $studentsPerGroup = 40; // 40 alumnos por grupo

            for ($i = 1; $i <= $studentsPerGroup; $i++) {
                $matriculaCounter++;
                $fn = $firstNames[($i + $grpIndex * 7) % count($firstNames)];
                $ln1 = $lastNames[($i * 3 + $grpIndex * 2) % count($lastNames)];
                $ln2 = $lastNames[($i * 5 + $grpIndex + 11) % count($lastNames)];
                $fullName = "$fn $ln1 $ln2";
                
                $emailUsername = strtolower(str_replace([' ', 'ñ', 'á', 'é', 'í', 'ó', 'ú'], ['', 'n', 'a', 'e', 'i', 'o', 'u'], "$fn.$ln1")) . substr((string)$matriculaCounter, -3);
                $email = "$emailUsername@upq.edu.mx";

                $student = new Student();
                $student->setMatricula((string)$matriculaCounter)
                    ->setName($fullName)
                    ->setEmail($email)
                    ->setQuarter($group->getSubject()->getQuarter());

                // Determinamos el estrato de riesgo de este alumno
                if ($i <= 6) {
                    // Estrato 1: RIESGO ALTO (6 alumnos por grupo ~15%)
                    $p1 = round(mt_rand(35, 58) / 10, 1);
                    $p2 = round(mt_rand(40, 62) / 10, 1);
                    $attendance = round(mt_rand(55, 78), 1); // < 80%
                    $tasks = round(mt_rand(40, 65), 1);
                    $hours = mt_rand(2, 5);
                    $failed = mt_rand(1, 3);
                    $prereqs = mt_rand(1, 2);
                    $works = (mt_rand(1, 10) <= 8); // 80% trabaja
                    $hasPlan = false;
                    $method = (mt_rand(1, 2) === 1) ? 'ninguno' : 'pasivo_memorizacion';
                    $stress = 'alto';
                    $avg = round(($p1 + $p2) / 2, 1);
                } elseif ($i <= 16) {
                    // Estrato 2: RIESGO MEDIO (10 alumnos por grupo ~25%)
                    $p1 = round(mt_rand(60, 75) / 10, 1);
                    $p2 = round(mt_rand(62, 78) / 10, 1);
                    $attendance = round(mt_rand(76, 88), 1);
                    $tasks = round(mt_rand(68, 85), 1);
                    $hours = mt_rand(5, 8);
                    $failed = (mt_rand(1, 10) <= 4) ? 1 : 0;
                    $prereqs = (mt_rand(1, 10) <= 3) ? 1 : 0;
                    $works = (mt_rand(1, 10) <= 5);
                    $hasPlan = (mt_rand(1, 10) <= 4);
                    $method = (mt_rand(1, 2) === 1) ? 'resumen' : 'pasivo_memorizacion';
                    $stress = (mt_rand(1, 2) === 1) ? 'medio' : 'alto';
                    $avg = round(($p1 + $p2) / 2, 1);
                } else {
                    // Estrato 3: RIESGO BAJO / REGULAR (24 alumnos por grupo ~60%)
                    $p1 = round(mt_rand(78, 100) / 10, 1);
                    $p2 = round(mt_rand(80, 100) / 10, 1);
                    $attendance = round(mt_rand(85, 100), 1); // Cumple reglamento
                    $tasks = round(mt_rand(85, 100), 1);
                    $hours = mt_rand(9, 16);
                    $failed = 0;
                    $prereqs = 0;
                    $works = (mt_rand(1, 10) <= 3);
                    $hasPlan = true;
                    $method = (mt_rand(1, 2) === 1) ? 'activo' : 'resumen';
                    $stress = (mt_rand(1, 3) === 1) ? 'medio' : 'bajo';
                    $avg = round(($p1 + $p2) / 2, 1);
                }

                $student->setPartialExam1($p1)
                    ->setPartialExam2($p2)
                    ->setOverallAverage($avg)
                    ->setAttendanceRate($attendance)
                    ->setTasksDeliveryRate($tasks)
                    ->setWeeklyStudyHours($hours)
                    ->setFailedCoursesCount($failed)
                    ->setMissingPrerequisitesCount($prereqs)
                    ->setWorksJobs($works)
                    ->setHasStudyPlan($hasPlan)
                    ->setStudyMethod($method)
                    ->setEmotionalStressLevel($stress);

                $student->addGroup($group);
                $group->addStudent($student);

                $this->em->persist($student);
                $totalStudentsCreated++;
            }

            // Flush por grupo para optimizar memoria
            $this->em->flush();
            $io->text(sprintf(' • Grupo %s (%s) poblado con 40 estudiantes.', $group->getCode(), $group->getSubject()->getName()));
        }

        $io->success(sprintf('Seeding completado con éxito: 3 profesores, 9 grupos y %d alumnos registrados en MySQL (EP_Proyecto).', $totalStudentsCreated));

        return Command::SUCCESS;
    }
}

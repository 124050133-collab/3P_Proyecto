<?php

namespace App\Controller;

use App\Service\Data\AcademicDataService;
use App\Service\InferenceEngine\PropositionalLogicEngine;
use App\Service\MachineLearning\AcademicRiskPredictor;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function home(): Response
    {
        return $this->redirectToRoute('app_dashboard');
    }

    #[Route('/dashboard', name: 'app_dashboard', methods: ['GET'])]
    public function index(
        Request $request,
        AcademicDataService $dataService,
        AcademicRiskPredictor $mlPredictor,
        PropositionalLogicEngine $logicEngine
    ): Response {
        $teacher = $dataService->getCurrentTeacher();
        $teachersList = $dataService->getAllTeachers();
        $teacherGroups = $dataService->getGroupsByTeacher($teacher->getId());

        $selectedGroupId = $request->query->get('group_id') ? (int) $request->query->get('group_id') : null;
        $students = $dataService->getStudentsByTeacher($teacher->getId(), $selectedGroupId);

        $evaluatedStudents = [];
        $highRiskCount = 0;
        $mediumRiskCount = 0;
        $lowRiskCount = 0;
        $totalAttendance = 0.0;
        $totalGrades = 0.0;
        $situationCounters = [
            'SIT_1' => 0,
            'SIT_2' => 0,
            'SIT_3' => 0,
            'SIT_4' => 0,
            'SIT_5' => 0,
        ];

        foreach ($students as $student) {
            $mlResult = $mlPredictor->predict($student);
            $logicResult = $logicEngine->evaluate($student);

            if ($mlResult['category'] === 'ALTO') {
                $highRiskCount++;
            } elseif ($mlResult['category'] === 'MEDIO') {
                $mediumRiskCount++;
            } else {
                $lowRiskCount++;
            }

            foreach ($logicResult['active_situations'] as $sitKey) {
                if (isset($situationCounters[$sitKey])) {
                    $situationCounters[$sitKey]++;
                }
            }

            $totalAttendance += $student->getAttendanceRate();
            $totalGrades += $student->getCurrentTermAverage();

            $evaluatedStudents[] = [
                'student' => $student,
                'ml' => $mlResult,
                'logic' => $logicResult,
            ];
        }

        // Ordenamos prioritariamente por mayor probabilidad de reprobación (ML)
        usort($evaluatedStudents, function ($a, $b) {
            return $b['ml']['probability'] <=> $a['ml']['probability'];
        });

        $count = count($students);
        $avgAttendance = $count > 0 ? round($totalAttendance / $count, 1) : 0.0;
        $avgGrade = $count > 0 ? round($totalGrades / $count, 1) : 0.0;

        return $this->render('dashboard/index.html.twig', [
            'teacher' => $teacher,
            'teachers_list' => $teachersList,
            'teacher_groups' => $teacherGroups,
            'selected_group_id' => $selectedGroupId,
            'evaluated_students' => $evaluatedStudents,
            'stats' => [
                'total_students' => $count,
                'high_risk' => $highRiskCount,
                'medium_risk' => $mediumRiskCount,
                'low_risk' => $lowRiskCount,
                'prone_to_fail' => $highRiskCount + $mediumRiskCount,
                'avg_attendance' => $avgAttendance,
                'avg_grade' => $avgGrade,
                'situations_summary' => $situationCounters,
            ],
            'situations_catalog' => PropositionalLogicEngine::SITUATIONS,
        ]);
    }
}

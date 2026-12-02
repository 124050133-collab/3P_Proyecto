<?php

namespace App\Controller;

use App\Service\Data\AcademicDataService;
use App\Service\InferenceEngine\PropositionalLogicEngine;
use App\Service\MachineLearning\AcademicRiskPredictor;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class StudentController extends AbstractController
{
    #[Route('/student/{id}', name: 'app_student_show', methods: ['GET', 'POST'])]
    public function show(
        int $id,
        Request $request,
        AcademicDataService $dataService,
        AcademicRiskPredictor $mlPredictor,
        PropositionalLogicEngine $logicEngine
    ): Response {
        $student = $dataService->getStudentById($id);

        if (!$student) {
            $this->addFlash('danger', 'Estudiante no encontrado en el sistema.');
            return $this->redirectToRoute('app_dashboard');
        }

        // Si se envió el formulario de simulación de variables pedagógicas
        if ($request->isMethod('POST')) {
            $p1 = max(0.0, min(10.0, (float) $request->request->get('partialExam1', $student->getPartialExam1())));
            $p2 = max(0.0, min(10.0, (float) $request->request->get('partialExam2', $student->getPartialExam2())));
            $att = max(0.0, min(100.0, (float) $request->request->get('attendanceRate', $student->getAttendanceRate())));
            $tasks = max(0.0, min(100.0, (float) $request->request->get('tasksDeliveryRate', $student->getTasksDeliveryRate())));
            $hours = max(0, min(80, (int) $request->request->get('weeklyStudyHours', $student->getWeeklyStudyHours())));
            $works = (bool) $request->request->get('worksJobs', false);
            $plan = (bool) $request->request->get('hasStudyPlan', false);
            $method = (string) $request->request->get('studyMethod', $student->getStudyMethod());
            $stress = (string) $request->request->get('emotionalStressLevel', $student->getEmotionalStressLevel());
            $failed = max(0, (int) $request->request->get('failedCoursesCount', $student->getFailedCoursesCount()));
            $prereqs = max(0, (int) $request->request->get('missingPrerequisitesCount', $student->getMissingPrerequisitesCount()));

            $student->setPartialExam1($p1)
                ->setPartialExam2($p2)
                ->setOverallAverage(round(($p1 + $p2) / 2, 1))
                ->setAttendanceRate($att)
                ->setTasksDeliveryRate($tasks)
                ->setWeeklyStudyHours($hours)
                ->setWorksJobs($works)
                ->setHasStudyPlan($plan)
                ->setStudyMethod($method)
                ->setEmotionalStressLevel($stress)
                ->setFailedCoursesCount($failed)
                ->setMissingPrerequisitesCount($prereqs);

            $dataService->updateStudent($student);

            $mlResult = $mlPredictor->predict($student);
            $logicResult = $logicEngine->evaluate($student);
            $dataService->saveDiagnosticReport($student, $mlResult, $logicResult);

            $this->addFlash('success', 'Variables académicas actualizadas y diagnóstico guardado en el historial de MySQL.');
        } else {
            $mlResult = $mlPredictor->predict($student);
            $logicResult = $logicEngine->evaluate($student);
        }

        return $this->render('student/show.html.twig', [
            'teacher' => $dataService->getCurrentTeacher(),
            'student' => $student,
            'ml' => $mlResult,
            'logic' => $logicResult,
            'diagnostic_history' => $dataService->getDiagnosticHistory($student, 5),
            'situations_catalog' => PropositionalLogicEngine::SITUATIONS,
        ]);
    }
}

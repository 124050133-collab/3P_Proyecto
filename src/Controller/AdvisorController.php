<?php

namespace App\Controller;

use App\Service\Data\AcademicDataService;
use App\Service\InferenceEngine\PropositionalLogicEngine;
use App\Service\Llm\AcademicAdvisorLlmService;
use App\Service\MachineLearning\AcademicRiskPredictor;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AdvisorController extends AbstractController
{
    #[Route('/advisor', name: 'app_advisor_chat', methods: ['GET', 'POST'])]
    public function index(
        Request $request,
        AcademicDataService $dataService,
        AcademicAdvisorLlmService $llmService,
        AcademicRiskPredictor $mlPredictor,
        PropositionalLogicEngine $logicEngine
    ): Response {
        $teacher = $dataService->getCurrentTeacher();
        $students = $dataService->getStudentsByTeacher($teacher->getId());

        $selectedStudentId = $request->query->get('student_id') ? (int) $request->query->get('student_id') : null;
        $selectedStudent = $selectedStudentId ? $dataService->getStudentById($selectedStudentId) : null;

        $chatHistory = $request->getSession()->get('advisor_chat_history', [
            [
                'role' => 'assistant',
                'text' => '👋 Hola, soy tu Asistente Inteligente de Orientación Académica. Estoy conectado al motor de Lógica Proposicional, al Modelo Predictivo de Rendimiento y a filtros éticos de seguridad. Puedes consultarme sobre hábitos de estudio, asignaturas por cursar, alertas de reprobación o estrategias para alumnos en riesgo.',
                'timestamp' => date('H:i'),
                'blocked' => false,
                'situation' => null,
                'llm_mode' => 'system_ready',
            ],
        ]);

        if ($request->isMethod('POST')) {
            $userQuery = trim((string) $request->request->get('query', ''));
            $studentIdPost = $request->request->get('student_id') ? (int) $request->request->get('student_id') : null;
            if ($studentIdPost) {
                $selectedStudent = $dataService->getStudentById($studentIdPost);
                $selectedStudentId = $studentIdPost;
            }

            if ($userQuery !== '') {
                $llmResult = $llmService->ask($userQuery, $selectedStudent);

                if ($selectedStudent !== null && !$llmResult['blocked']) {
                    $dataService->saveDiagnosticReport(
                        $selectedStudent,
                        $mlPredictor->predict($selectedStudent),
                        $logicEngine->evaluate($selectedStudent),
                        $llmResult['response_text']
                    );
                }

                $chatHistory[] = [
                    'role' => 'user',
                    'text' => $userQuery,
                    'timestamp' => date('H:i'),
                    'student_name' => $selectedStudent ? $selectedStudent->getName() : null,
                ];

                $chatHistory[] = [
                    'role' => 'assistant',
                    'text' => $llmResult['response_text'],
                    'timestamp' => date('H:i'),
                    'blocked' => $llmResult['blocked'],
                    'block_reason' => $llmResult['block_reason'],
                    'situation' => $llmResult['situation_identified'],
                    'llm_mode' => $llmResult['llm_mode'],
                    'rules' => $llmResult['applied_rules'],
                    'ml' => $llmResult['ml_context'],
                    'safety' => $llmResult['safety_checks'],
                ];

                $request->getSession()->set('advisor_chat_history', $chatHistory);
            }
        }

        return $this->render('advisor/chat.html.twig', [
            'teacher' => $teacher,
            'students' => $students,
            'selected_student' => $selectedStudent,
            'chat_history' => $chatHistory,
        ]);
    }

    #[Route('/advisor/api/chat', name: 'app_advisor_api_chat', methods: ['POST'])]
    public function apiChat(
        Request $request,
        AcademicDataService $dataService,
        AcademicAdvisorLlmService $llmService
    ): JsonResponse {
        $data = json_decode($request->getContent(), true) ?? $request->request->all();
        $query = trim((string) ($data['query'] ?? ''));
        $studentId = isset($data['student_id']) ? (int) $data['student_id'] : null;

        if ($query === '') {
            return new JsonResponse(['error' => 'La consulta no puede estar vacía.'], 400);
        }

        $student = $studentId ? $dataService->getStudentById($studentId) : null;
        $llmResult = $llmService->ask($query, $student);

        return new JsonResponse([
            'success' => $llmResult['success'],
            'blocked' => $llmResult['blocked'],
            'block_reason' => $llmResult['block_reason'],
            'response_text' => $llmResult['response_text'],
            'situation_code' => $llmResult['situation_code'],
            'situation_identified' => $llmResult['situation_identified'],
            'llm_mode' => $llmResult['llm_mode'],
            'safety_checks' => $llmResult['safety_checks'],
            'applied_rules' => $llmResult['applied_rules'],
            'ml_context' => $llmResult['ml_context'],
            'timestamp' => date('H:i'),
        ]);
    }

    #[Route('/advisor/clear', name: 'app_advisor_clear', methods: ['POST', 'GET'])]
    public function clear(Request $request): Response
    {
        $request->getSession()->remove('advisor_chat_history');
        $this->addFlash('info', 'Historial de conversación reiniciado.');
        return $this->redirectToRoute('app_advisor_chat');
    }
}

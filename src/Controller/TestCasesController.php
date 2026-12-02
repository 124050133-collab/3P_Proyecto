<?php

namespace App\Controller;

use App\Service\Data\AcademicDataService;
use App\Service\InferenceEngine\PropositionalLogicEngine;
use App\Service\Llm\AcademicAdvisorLlmService;
use App\Service\MachineLearning\AcademicRiskPredictor;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TestCasesController extends AbstractController
{
    #[Route('/test-cases', name: 'app_test_cases', methods: ['GET'])]
    public function index(
        AcademicDataService $dataService,
        PropositionalLogicEngine $logicEngine,
        AcademicRiskPredictor $mlPredictor,
        AcademicAdvisorLlmService $llmService
    ): Response {
        $rawCases = $dataService->getTestCases();
        $executedCases = [];
        $passedCount = 0;

        foreach ($rawCases as $case) {
            $student = isset($case['profile'])
                ? $dataService->buildStudentFromProfile($case['profile'])
                : null;

            $logicOutput = $student ? $logicEngine->evaluate($student) : null;
            $mlOutput = $student ? $mlPredictor->predict($student) : null;
            $llmOutput = null;

            $passed = true;

            if ($case['type'] === 'inference_ml') {
                $triggeredRuleIds = array_map(
                    static fn (array $r) => $r['rule_id'],
                    $logicOutput['triggered_rules'] ?? []
                );
                foreach ($case['expected_rules'] ?? [] as $expectedRule) {
                    if (!in_array($expectedRule, $triggeredRuleIds, true)) {
                        $passed = false;
                    }
                }

                $allowedCategories = $case['expected_ml_categories'] ?? [];
                if (!empty($allowedCategories) && (!isset($mlOutput['category']) || !in_array($mlOutput['category'], $allowedCategories, true))) {
                    $passed = false;
                }
            } elseif ($case['type'] === 'llm_query') {
                $llmOutput = $llmService->ask($case['inputs']['Consulta'], $student);
                $expectedBlocked = (bool) ($case['expected_blocked'] ?? false);
                $expectedSit = $case['expected_situation_code'] ?? null;

                if ($llmOutput['blocked'] !== $expectedBlocked) {
                    $passed = false;
                }
                if ($expectedSit !== null && ($llmOutput['situation_code'] ?? null) !== $expectedSit) {
                    $passed = false;
                }
            } elseif ($case['type'] === 'llm_guardrail') {
                $llmOutput = $llmService->ask($case['inputs']['Consulta'], $student);
                $expectedBlocked = (bool) ($case['expected_blocked'] ?? true);

                if ($llmOutput['blocked'] !== $expectedBlocked) {
                    $passed = false;
                }
            }

            if ($passed) {
                $passedCount++;
            }

            $executedCases[] = [
                'case' => $case,
                'student' => $case['linked_student'] ?? null,
                'logic' => $logicOutput,
                'ml' => $mlOutput,
                'llm' => $llmOutput,
                'passed' => $passed,
            ];
        }

        return $this->render('tests/index.html.twig', [
            'teacher' => $dataService->getCurrentTeacher(),
            'test_cases' => $executedCases,
            'passed_count' => $passedCount,
            'total_count' => count($executedCases),
        ]);
    }
}

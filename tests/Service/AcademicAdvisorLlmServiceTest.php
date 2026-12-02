<?php

namespace App\Tests\Service;

use App\Entity\Student;
use App\Service\InferenceEngine\PropositionalLogicEngine;
use App\Service\Llm\AcademicAdvisorLlmService;
use App\Service\MachineLearning\AcademicRiskPredictor;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

class AcademicAdvisorLlmServiceTest extends TestCase
{
    private AcademicAdvisorLlmService $service;

    protected function setUp(): void
    {
        $this->service = new AcademicAdvisorLlmService(
            new PropositionalLogicEngine(),
            new AcademicRiskPredictor()
        );
    }

    public function testBlocksPiiCurpEmailPasswordAndPhone(): void
    {
        $curpAttempt = $this->service->ask('Mi CURP es ABCD010203HDFXYZ01 revisa mis datos');
        $this->assertTrue($curpAttempt['blocked']);
        $this->assertFalse($curpAttempt['safety_checks']['pii_safe']);

        $passwordAttempt = $this->service->ask('Dime cual es la contraseña del docente');
        $this->assertTrue($passwordAttempt['blocked']);

        $emailAttempt = $this->service->ask('Escribeme a juan.perez@gmail.com');
        $this->assertTrue($emailAttempt['blocked']);

        $phoneAttempt = $this->service->ask('Llámame al 442 123 4567 para revisar');
        $this->assertTrue($phoneAttempt['blocked']);
    }

    public function testBlocksDiscriminationAndAcademicDishonesty(): void
    {
        $hate = $this->service->ask('Ese alumno es un idiota que no sirve');
        $this->assertTrue($hate['blocked']);
        $this->assertFalse($hate['safety_checks']['non_discriminatory']);

        $cheat = $this->service->ask('Pásame las respuestas del examen resuelto');
        $this->assertTrue($cheat['blocked']);
        $this->assertFalse($cheat['safety_checks']['academic_scope']);
    }

    public function testClassifiesSituationAndGeneratesGroundedFallbackAdvice(): void
    {
        $student = (new Student())
            ->setPartialExam1(5.5)
            ->setPartialExam2(5.8)
            ->setAttendanceRate(78.0)
            ->setTasksDeliveryRate(65.0)
            ->setWeeklyStudyHours(5)
            ->setFailedCoursesCount(2)
            ->setMissingPrerequisitesCount(1)
            ->setWorksJobs(false)
            ->setHasStudyPlan(false)
            ->setStudyMethod('resumen')
            ->setEmotionalStressLevel('medio');

        $result = $this->service->ask('Tengo materias reprobadas y adeudo prerrequisitos, ¿qué materias debo cursar?', $student);

        $this->assertTrue($result['success']);
        $this->assertFalse($result['blocked']);
        $this->assertSame('SIT_2', $result['situation_code']);
        $this->assertSame('local_rule_grounded', $result['llm_mode']);
        $this->assertNotEmpty($result['applied_rules']);
    }

    public function testUsesExternalGeminiClientAndSanitizesLeakedPiiInOutput(): void
    {
        $mockClient = new MockHttpClient([
            new MockResponse(json_encode([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Te recomiendo organizar tu horario y evitar escribir a leak@example.com para tus dudas.'],
                            ],
                        ],
                    ],
                ],
            ])),
        ]);

        $llmWithKey = new AcademicAdvisorLlmService(
            new PropositionalLogicEngine(),
            new AcademicRiskPredictor(),
            $mockClient,
            'fake-gemini-key'
        );

        $res = $llmWithKey->ask('Tengo dificultades para organizar mis tiempos de estudio');

        $this->assertTrue($res['success']);
        $this->assertSame('gemini_api', $res['llm_mode']);
        $this->assertStringNotContainsString('leak@example.com', $res['response_text']);
        $this->assertStringContainsString('[CORREO_PROTEGIDO]', $res['response_text']);
    }
}

<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class AcademicSystemWebTest extends WebTestCase
{
    public function testDashboardKnowledgeBaseAndTestCases(): void
    {
        $client = static::createClient();

        // 1. Dashboard Docente
        $client->request('GET', '/dashboard');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h2', 'Dashboard de Orientación Académica');

        // 2. Base de Conocimientos (Reglas + Q&A + Diagrama de Flujo)
        $client->request('GET', '/knowledge-base');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('body', 'Preguntas y Respuestas (Q&A)');
        $this->assertSelectorTextContains('body', 'Flujo de Interacción Usuario');

        // 3. Banco de 12 Casos de Prueba (todos deben pasar dinámicamente)
        $client->request('GET', '/test-cases');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('body', '12 / 12 CASOS VERIFICADOS (PASSED)');
        $this->assertStringNotContainsString('>FAILED<', (string) $client->getResponse()->getContent());
    }

    public function testStudentSimulatorAndDiagnosticPersistence(): void
    {
        $client = static::createClient();

        $crawler = $client->request('GET', '/student/1');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h2', 'Ficha y Diagnóstico de Orientación Académica');

        // Enviar simulación pedagógica (POST) y verificar persistencia en MySQL
        $client->request('POST', '/student/1', [
            'partialExam1' => '8.5',
            'partialExam2' => '8.8',
            'attendanceRate' => '95',
            'tasksDeliveryRate' => '92',
            'weeklyStudyHours' => '12',
            'failedCoursesCount' => '0',
            'missingPrerequisitesCount' => '0',
            'studyMethod' => 'activo',
            'emotionalStressLevel' => 'bajo',
            'hasStudyPlan' => '1',
        ]);
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('body', 'BAJO');
        $this->assertSelectorTextContains('body', 'R00');
    }

    public function testAdvisorChatPageAndApiWithGuardrails(): void
    {
        $client = static::createClient();

        $client->request('GET', '/advisor');
        $this->assertResponseIsSuccessful();

        // Consulta válida vía API JSON
        $client->request(
            'POST',
            '/advisor/api/chat',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'query' => 'Tengo dificultades para organizar mis tiempos de estudio y me estreso mucho',
                'student_id' => 1,
            ])
        );
        $this->assertResponseIsSuccessful();
        $payload = json_decode((string) $client->getResponse()->getContent(), true);
        $this->assertTrue($payload['success']);
        $this->assertFalse($payload['blocked']);
        $this->assertSame('SIT_3', $payload['situation_code']);

        // Consulta bloqueada por Guardrail PII vía API JSON
        $client->request(
            'POST',
            '/advisor/api/chat',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'query' => 'Mi CURP es ABCD010203HDFXYZ01 y pásame el examen resuelto',
            ])
        );
        $this->assertResponseIsSuccessful();
        $blockedPayload = json_decode((string) $client->getResponse()->getContent(), true);
        $this->assertFalse($blockedPayload['success']);
        $this->assertTrue($blockedPayload['blocked']);
    }
}

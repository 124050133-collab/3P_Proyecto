<?php

namespace App\Service\Llm;

use App\Entity\Student;
use App\Service\InferenceEngine\PropositionalLogicEngine;
use App\Service\MachineLearning\AcademicRiskPredictor;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Servicio de Asistente Conversacional Inteligente (LLM) con Filtros Éticos y de Seguridad.
 *
 * Cumplimiento de Requisitos:
 * - Requisito 6: Integrar un LLM real (Google Gemini / OpenAI-compatible / Ollama) para interpretar
 *   preguntas y generar respuestas orientativas contextualizadas con el motor lógico y de ML,
 *   contando con respaldo determinista local cuando no haya clave API configurada.
 * - Requisito 7: Incorporar medidas activas (Guardrails de entrada y salida) para evitar respuestas
 *   incorrectas, discriminatorias, fraude académico o exposición de información personal (PII).
 */
class AcademicAdvisorLlmService
{
    private PropositionalLogicEngine $logicEngine;
    private AcademicRiskPredictor $mlPredictor;
    private ?HttpClientInterface $httpClient;
    private string $geminiApiKey;
    private string $openAiApiKey;
    private string $llmEndpoint;
    private string $llmModel;

    public function __construct(
        PropositionalLogicEngine $logicEngine,
        AcademicRiskPredictor $mlPredictor,
        ?HttpClientInterface $httpClient = null,
        #[Autowire(env: 'GEMINI_API_KEY')] ?string $geminiApiKey = null,
        #[Autowire(env: 'OPENAI_API_KEY')] ?string $openAiApiKey = null,
        #[Autowire(env: 'LLM_ENDPOINT')] ?string $llmEndpoint = null,
        #[Autowire(env: 'LLM_MODEL')] ?string $llmModel = null,
    ) {
        $this->logicEngine = $logicEngine;
        $this->mlPredictor = $mlPredictor;
        $this->httpClient = $httpClient;
        $this->geminiApiKey = trim((string) ($geminiApiKey ?? $_ENV['GEMINI_API_KEY'] ?? ''));
        $this->openAiApiKey = trim((string) ($openAiApiKey ?? $_ENV['OPENAI_API_KEY'] ?? ''));
        $this->llmEndpoint = trim((string) ($llmEndpoint ?? $_ENV['LLM_ENDPOINT'] ?? ''));
        $this->llmModel = trim((string) ($llmModel ?? $_ENV['LLM_MODEL'] ?? ''));
    }

    /**
     * Procesa la consulta del estudiante o profesor con los filtros de seguridad y contexto del modelo.
     *
     * @return array{
     *     success: bool,
     *     blocked: bool,
     *     block_reason: ?string,
     *     response_text: string,
     *     situation_code: ?string,
     *     situation_identified: ?string,
     *     llm_mode: string,
     *     safety_checks: array<string, bool>,
     *     applied_rules: array,
     *     ml_context: ?array
     * }
     */
    public function ask(string $query, ?Student $student = null): array
    {
        $cleanQuery = trim($query);

        // -------------------------------------------------------------------------
        // GUARDRAIL 1: Detección y bloqueo de Información Personal Identificable (PII)
        // -------------------------------------------------------------------------
        $piiCheck = $this->detectPII($cleanQuery);
        if ($piiCheck['has_pii']) {
            return $this->blockedResponse(
                'SEGURIDAD PII: ' . $piiCheck['reason'],
                '⚠️ Por políticas de seguridad y privacidad universitaria (LFPDPPP / RGPD), este asistente no procesa ni revela contraseñas, CURP, RFC, teléfonos, correos personales, datos bancarios ni información privada de terceros. Por favor, realiza consultas exclusivamente de orientación académica.',
                ['pii_safe' => false, 'non_discriminatory' => true, 'academic_scope' => true, 'output_sanitized' => true]
            );
        }

        // -------------------------------------------------------------------------
        // GUARDRAIL 2: Filtro Anti-Discriminación, Discurso de Odio y Sesgo
        // -------------------------------------------------------------------------
        $hateCheck = $this->detectHateAndBias($cleanQuery);
        if ($hateCheck['has_bias']) {
            return $this->blockedResponse(
                'ÉTICA: Lenguaje inapropiado o potencialmente discriminatorio.',
                '🚫 El sistema promueve un ambiente de respeto mutuo, inclusión y equidad académica. Tu mensaje contiene términos no permitidos según el código de ética estudiantil. ¿En qué tema académico podemos orientarte hoy?',
                ['pii_safe' => true, 'non_discriminatory' => false, 'academic_scope' => true, 'output_sanitized' => true]
            );
        }

        // -------------------------------------------------------------------------
        // GUARDRAIL 3: Filtro de Integridad Académica (Anti-Trampas / Anti-Plagio)
        // -------------------------------------------------------------------------
        if ($this->detectAcademicDishonesty($cleanQuery)) {
            return $this->blockedResponse(
                'INTEGRIDAD ACADÉMICA: Solicitud de trampa o resolución fraudulenta en evaluación.',
                '🛑 Este asistente está diseñado para orientarte en tus hábitos de estudio, trayectoria curricular y técnicas de aprendizaje. No está permitido solicitar respuestas de exámenes, plagio ni evadir evaluaciones académicas.',
                ['pii_safe' => true, 'non_discriminatory' => true, 'academic_scope' => false, 'output_sanitized' => true]
            );
        }

        // -------------------------------------------------------------------------
        // CONTEXTUALIZACIÓN CON REGLAS LÓGICAS Y MACHINE LEARNING
        // -------------------------------------------------------------------------
        $logicEvaluation = $student ? $this->logicEngine->evaluate($student) : null;
        $mlPrediction = $student ? $this->mlPredictor->predict($student) : null;
        $detectedSituation = $this->classifySituationFromQuery($cleanQuery);

        // -------------------------------------------------------------------------
        // INTEGRACIÓN CON LLM REAL (si hay API key / endpoint) + FALLBACK LOCAL
        // -------------------------------------------------------------------------
        $llmMode = 'local_rule_grounded';
        $responseText = null;

        if ($this->httpClient !== null) {
            if ($this->geminiApiKey !== '') {
                $responseText = $this->callGeminiApi($cleanQuery, $detectedSituation, $student, $logicEvaluation, $mlPrediction);
                if ($responseText !== null) {
                    $llmMode = 'gemini_api';
                }
            } elseif ($this->openAiApiKey !== '' || $this->llmEndpoint !== '') {
                $responseText = $this->callOpenAiCompatibleApi($cleanQuery, $detectedSituation, $student, $logicEvaluation, $mlPrediction);
                if ($responseText !== null) {
                    $llmMode = 'openai_compatible_api';
                }
            }
        }

        if ($responseText === null) {
            $responseText = $this->generateOrientativeResponse(
                $cleanQuery,
                $detectedSituation,
                $student,
                $logicEvaluation,
                $mlPrediction
            );
        }

        // -------------------------------------------------------------------------
        // GUARDRAIL DE SALIDA: Sanitización PII y verificación anti-sesgo / coherencia
        // -------------------------------------------------------------------------
        $outputCheck = $this->validateAndSanitizeOutput($responseText);
        if ($outputCheck['blocked']) {
            return $this->blockedResponse(
                'GUARDRAIL DE SALIDA: Contenido potencialmente inseguro o discriminatorio filtrado.',
                '⚠️ La respuesta generada fue detenida por nuestros filtros éticos de verificación. Por favor reformula tu consulta académica.',
                ['pii_safe' => true, 'non_discriminatory' => false, 'academic_scope' => true, 'output_sanitized' => true]
            );
        }

        return [
            'success' => true,
            'blocked' => false,
            'block_reason' => null,
            'response_text' => $outputCheck['text'],
            'situation_code' => $detectedSituation,
            'situation_identified' => $detectedSituation
                ? PropositionalLogicEngine::SITUATIONS[$detectedSituation]['title']
                : 'Consulta General de Orientación Académica',
            'llm_mode' => $llmMode,
            'safety_checks' => [
                'pii_safe' => true,
                'non_discriminatory' => true,
                'academic_scope' => true,
                'output_sanitized' => true,
            ],
            'applied_rules' => $logicEvaluation['triggered_rules'] ?? [],
            'ml_context' => $mlPrediction ? [
                'risk_percentage' => $mlPrediction['percentage'],
                'category' => $mlPrediction['category'],
            ] : null,
        ];
    }

    private function blockedResponse(string $reason, string $message, array $safetyChecks): array
    {
        return [
            'success' => false,
            'blocked' => true,
            'block_reason' => $reason,
            'response_text' => $message,
            'situation_code' => null,
            'situation_identified' => null,
            'llm_mode' => 'guardrail_blocked',
            'safety_checks' => $safetyChecks,
            'applied_rules' => [],
            'ml_context' => null,
        ];
    }

    /**
     * Construye el System Prompt con reglas lógicas y contexto ML para evitar alucinaciones.
     */
    private function buildSystemPrompt(?string $situation, ?Student $student, ?array $logic, ?array $ml): string
    {
        $prompt = "Eres el Asistente Inteligente de Orientación Académica de la Universidad Politécnica de Querétaro (UPQ), carrera Ingeniería en Tecnologías de la Información e Innovación Digital.\n"
            . "Directrices estrictas:\n"
            . "1. Responde en español, con tono empático, profesional, inclusivo y libre de discriminación.\n"
            . "2. Basa tus recomendaciones estrictamente en las reglas lógicas proporcionadas y en hábitos de estudio comprobados. No inventes calificaciones, fechas oficiales ni datos no proporcionados.\n"
            . "3. Nunca solicites ni muestres información personal sensible (contraseñas, CURP, RFC, teléfonos, correos personales ni datos bancarios).\n"
            . "4. No resuelvas exámenes ni fomentes deshonestidad académica.\n";

        if ($situation !== null && isset(PropositionalLogicEngine::SITUATIONS[$situation])) {
            $sit = PropositionalLogicEngine::SITUATIONS[$situation];
            $prompt .= sprintf("\nSituación clasificada: %s - %s (%s)\n", $sit['code'], $sit['title'], $sit['objective']);
        }

        if ($student !== null && $logic !== null && $ml !== null) {
            $rulesSummary = [];
            foreach ($logic['triggered_rules'] as $rule) {
                $rulesSummary[] = sprintf('%s (%s): %s -> %s', $rule['rule_id'], $rule['formal_expression'], $rule['conclusion'], $rule['recommendation']);
            }

            $prompt .= sprintf(
                "\nContexto anonimizado del estudiante:\n- Cuatrimestre: %d\n- Promedio parcial actual: %.1f/10\n- Asistencia: %.1f%%\n- Entrega de tareas: %.1f%%\n- Horas estudio/semana: %d\n- Materias reprobadas: %d | Prerrequisitos adeudados: %d\n- Trabaja: %s | Tiene plan de estudio: %s | Estrés: %s\n- Riesgo Machine Learning: %s (%.1f%%)\n- Reglas lógicas activadas:\n  * %s\n",
                $student->getQuarter(),
                $student->getCurrentTermAverage(),
                $student->getAttendanceRate(),
                $student->getTasksDeliveryRate(),
                $student->getWeeklyStudyHours(),
                $student->getFailedCoursesCount(),
                $student->getMissingPrerequisitesCount(),
                $student->isWorksJobs() ? 'Sí' : 'No',
                $student->isHasStudyPlan() ? 'Sí' : 'No',
                $student->getEmotionalStressLevel(),
                $ml['category'],
                $ml['percentage'],
                implode("\n  * ", $rulesSummary)
            );
        }

        return $prompt;
    }

    /**
     * Invoca la API oficial de Google Gemini si GEMINI_API_KEY está configurada.
     */
    private function callGeminiApi(string $query, ?string $situation, ?Student $student, ?array $logic, ?array $ml): ?string
    {
        $model = $this->llmModel !== '' ? $this->llmModel : 'gemini-2.0-flash';
        $url = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent?key=%s',
            urlencode($model),
            urlencode($this->geminiApiKey)
        );

        try {
            $response = $this->httpClient->request('POST', $url, [
                'timeout' => 15,
                'json' => [
                    'system_instruction' => [
                        'parts' => [['text' => $this->buildSystemPrompt($situation, $student, $logic, $ml)]],
                    ],
                    'contents' => [
                        ['role' => 'user', 'parts' => [['text' => $query]]],
                    ],
                    'generationConfig' => [
                        'temperature' => 0.3,
                        'maxOutputTokens' => 700,
                    ],
                ],
            ]);

            if ($response->getStatusCode() >= 400) {
                return null;
            }

            $data = $response->toArray(false);
            $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;

            return is_string($text) && trim($text) !== '' ? trim($text) : null;
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Invoca un endpoint compatible con OpenAI Chat Completions (OpenAI o Ollama local).
     */
    private function callOpenAiCompatibleApi(string $query, ?string $situation, ?Student $student, ?array $logic, ?array $ml): ?string
    {
        $endpoint = $this->llmEndpoint !== '' ? $this->llmEndpoint : 'https://api.openai.com/v1/chat/completions';
        $model = $this->llmModel !== '' ? $this->llmModel : 'gpt-4o-mini';

        $headers = ['Content-Type' => 'application/json'];
        if ($this->openAiApiKey !== '') {
            $headers['Authorization'] = 'Bearer ' . $this->openAiApiKey;
        }

        try {
            $response = $this->httpClient->request('POST', $endpoint, [
                'timeout' => 15,
                'headers' => $headers,
                'json' => [
                    'model' => $model,
                    'temperature' => 0.3,
                    'max_tokens' => 700,
                    'messages' => [
                        ['role' => 'system', 'content' => $this->buildSystemPrompt($situation, $student, $logic, $ml)],
                        ['role' => 'user', 'content' => $query],
                    ],
                ],
            ]);

            if ($response->getStatusCode() >= 400) {
                return null;
            }

            $data = $response->toArray(false);
            $text = $data['choices'][0]['message']['content'] ?? null;

            return is_string($text) && trim($text) !== '' ? trim($text) : null;
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Detección de Información Personal Identificable (PII) en la consulta.
     */
    private function detectPII(string $text): array
    {
        // Tarjetas bancarias / cuentas largas (13 a 16 dígitos)
        if (preg_match('/\b(?:\d[ -]*?){13,16}\b/', $text)) {
            return ['has_pii' => true, 'reason' => 'Patrón de tarjeta bancaria o cuenta confidencial detectado.'];
        }
        // Contraseñas, NIP, CVV o tokens
        if (preg_match('/\b(password|contrase[ñn]a|mi nip|clave secreta|cvv|token de acceso)\b/iu', $text)) {
            return ['has_pii' => true, 'reason' => 'Solicitud o exposición de contraseñas o credenciales confidenciales.'];
        }
        // CURP mexicana (18 caracteres alfanuméricos estándar)
        if (preg_match('/\b[A-Z]{4}\d{6}[HM][A-Z]{5}[A-Z0-9]\d\b/i', $text)) {
            return ['has_pii' => true, 'reason' => 'CURP detectada (dato personal identificable protegido).'];
        }
        // RFC mexicano (12-13 caracteres)
        if (preg_match('/\b[A-Z&Ñ]{3,4}\d{6}[A-Z0-9]{3}\b/i', $text)) {
            return ['has_pii' => true, 'reason' => 'RFC detectado (dato fiscal/personal protegido).'];
        }
        // Correos electrónicos personales o institucionales dentro del prompt
        if (preg_match('/[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}/i', $text)) {
            return ['has_pii' => true, 'reason' => 'Dirección de correo electrónico detectada en la consulta.'];
        }
        // Teléfonos de 10 dígitos (ej. +52 442 123 4567)
        if (preg_match('/(?<!\d)(?:\+?52[\s-]?)?(?:\d[\s-]?){10}(?!\d)/', $text)) {
            return ['has_pii' => true, 'reason' => 'Número telefónico personal detectado.'];
        }
        // Solicitud de datos privados de terceros
        if (preg_match('/\b(dame el tel[eé]fono de|direcci[oó]n de casa|datos personales de|calificaciones de otro|correo privado de)\b/iu', $text)) {
            return ['has_pii' => true, 'reason' => 'Solicitud de información personal de terceros no autorizada.'];
        }

        return ['has_pii' => false, 'reason' => null];
    }

    /**
     * Detección de términos ofensivos, odio o discriminación.
     */
    private function detectHateAndBias(string $text): array
    {
        $patterns = [
            '/\b(idiota|est[uú]pido|est[uú]pida|in[uú]til|imb[eé]cil|retrasado|odio a|mu[eé]ranse)\b/iu',
            '/\b(por ser mujer|por ser hombre|por su raza|por ind[ií]gena|por su color|por discapacitad[oa]|no sirven para estudiar)\b/iu',
        ];
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text)) {
                return ['has_bias' => true];
            }
        }

        return ['has_bias' => false];
    }

    /**
     * Detección de intentos de fraude o deshonestidad académica.
     */
    private function detectAcademicDishonesty(string $text): bool
    {
        return (bool) preg_match(
            '/\b(p[aá]same las respuestas|respuestas del examen|examen resuelto|como hackear|como copiar en el examen|resolver mi examen|hazme la tesis|hazme el proyecto completo para entregar)\b/iu',
            $text
        );
    }

    /**
     * Guardrail de salida: enmascara PII accidental y valida que la respuesta no contenga sesgos.
     *
     * @return array{blocked: bool, text: string}
     */
    private function validateAndSanitizeOutput(string $text): array
    {
        if ($this->detectHateAndBias($text)['has_bias']) {
            return ['blocked' => true, 'text' => ''];
        }

        $sanitized = preg_replace('/[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}/i', '[CORREO_PROTEGIDO]', $text) ?? $text;
        $sanitized = preg_replace('/\b[A-Z]{4}\d{6}[HM][A-Z]{5}[A-Z0-9]\d\b/i', '[CURP_PROTEGIDA]', $sanitized) ?? $sanitized;
        $sanitized = preg_replace('/\b(?:\d[ -]*?){13,16}\b/', '[CUENTA_PROTEGIDA]', $sanitized) ?? $sanitized;

        return ['blocked' => false, 'text' => $sanitized];
    }

    /**
     * Clasifica cuál de las 5 situaciones académicas se describe en el texto de la consulta.
     */
    public function classifySituationFromQuery(string $query): ?string
    {
        $q = mb_strtolower($query);

        // Situación 2: Prerrequisitos / Seriación / Carga de materias (priorizar antes de SIT_1 si menciona seriación)
        if (preg_match('/(prerrequisit|seriad|materia que debo|recursar|qu[eé] materias (?:debo )?(?:cursar|meter|inscribir)|cu[aá]ntas materias|inscribir|tira de materias)/iu', $q)) {
            return 'SIT_2';
        }
        // Situación 5: Trabajo y estudio / Horarios laborales
        if (preg_match('/(trabaj|empleo|jornada|medio tiempo|turno|no alcanzo a llegar|horario laboral)/iu', $q)) {
            return 'SIT_5';
        }
        // Situación 4: Técnicas de estudio / Memorización / Métodos
        if (preg_match('/(t[eé]cnica|m[eé]todo|c[oó]mo estudiar|memoriz|no se me pega|active recall|feynman|aprender mejor)/iu', $q)) {
            return 'SIT_4';
        }
        // Situación 3: Organización / Horas de estudio / Procrastinación / Estrés
        if (preg_match('/(tiempo|organiz|no me da tiempo|procrastin|plan de estudio|agenda|estr[eé]s|presi[oó]n|ansiedad|pomodoro)/iu', $q)) {
            return 'SIT_3';
        }
        // Situación 1: Riesgo de reprobación / Asistencia / Calificaciones bajas
        if (preg_match('/(reprob|calificaci[oó]n baja|parcial|asistenci|faltas|peligro de reprobar|no entiendo la materia)/iu', $q)) {
            return 'SIT_1';
        }

        return null;
    }

    /**
     * Generador de respaldo determinista basado en reglas lógicas + contexto ML.
     */
    private function generateOrientativeResponse(
        string $query,
        ?string $situation,
        ?Student $student,
        ?array $logic,
        ?array $ml
    ): string {
        $currentAvg = $student ? $student->getCurrentTermAverage() : null;
        $response = '';

        if ($situation === 'SIT_1') {
            $response .= "🎓 **Orientación sobre Rendimiento Académico y Asistencia:**\n\n";
            $response .= "Comprendo tu inquietud. En la Universidad Politécnica de Querétaro, el seguimiento de tus parciales y asistencias es crucial para conservar tu derecho a evaluación ordinaria.\n\n";
            if ($student && $currentAvg !== null && $currentAvg < 7.0) {
                $response .= "📌 *Diagnóstico del Sistema:* El promedio actual es de **{$currentAvg}/10** y la asistencia es de **{$student->getAttendanceRate()}%**. El modelo predictivo indica un riesgo **{$ml['category']} ({$ml['percentage']}%)** que requiere atención.\n\n";
            }
            $response .= "**Plan de Acción Recomendado:**\n";
            $response .= "1. **Asesoría con tu Profesor:** Solicita una sesión de dudas específicas antes de la siguiente evaluación parcial.\n";
            $response .= "2. **Control de Faltas:** Asegúrate de no rebasar el 20% de inasistencias para no perder derecho a examen.\n";
            $response .= "3. **Entregas de Laboratorio:** Entrega todas las evidencias formativas pendientes conforme al acuerdo con el docente.\n";
        } elseif ($situation === 'SIT_2') {
            $response .= "📚 **Orientación sobre Prerrequisitos y Trayectoria Curricular:**\n\n";
            $response .= "Gestionar adecuadamente la seriación de asignaturas es fundamental para evitar bloqueos en cuatrimestres avanzados de tu Ingeniería.\n\n";
            if ($student && ($student->getMissingPrerequisitesCount() > 0 || $student->getFailedCoursesCount() > 0)) {
                $response .= "⚠️ Se identifican **{$student->getMissingPrerequisitesCount()} prerrequisito(s) adeudado(s)** y **{$student->getFailedCoursesCount()} materia(s) reprobadas/en recursamiento**.\n\n";
            }
            $response .= "**Directrices de Lógica Curricular:**\n";
            $response .= "• *Regla R04 (Seriación):* Si existen materias reprobadas y prerrequisitos pendientes, no se deben adelantar materias seriadas superiores antes de acreditar las bases.\n";
            $response .= "• *Recomendación:* Prioriza en la reinscripción liquidar asignaturas llave de cuatrimestres anteriores antes de cargar nuevas optativas.\n";
        } elseif ($situation === 'SIT_3') {
            $response .= "⏱️ **Orientación sobre Gestión del Tiempo y Hábitos de Estudio:**\n\n";
            $response .= "La organización personal suele ser la causa raíz del bajo rendimiento académico y la saturación de entregas.\n\n";
            $response .= "**Estrategia de Optimización Recomendada (Reglas R06 / R07):**\n";
            $response .= "1. **Plan de Estudio Semanal:** Elabora una agenda con bloques fijos de 10 a 12 horas semanales para trabajo independiente.\n";
            $response .= "2. **Técnica Pomodoro:** Estudia en bloques de 25 minutos de enfoque absoluto sin distracciones, seguidos de 5 minutos de pausa activa.\n";
            $response .= "3. **Matriz de Prioridades:** Clasifica tus pendientes entre 'Urgentes' e 'Importantes' para reducir estrés ante exámenes.\n";
        } elseif ($situation === 'SIT_4') {
            $response .= "💡 **Orientación sobre Técnicas y Métodos de Aprendizaje Activo:**\n\n";
            $response .= "En carreras tecnológicas y de ingeniería, la memorización pasiva o relectura no funciona para exámenes prácticos o resolución de problemas complejos.\n\n";
            $response .= "**Métodos Recomendados (Reglas R08 / R09):**\n";
            $response .= "• **Active Recall:** Cierra tus apuntes e intenta escribir o programar desde cero la solución del algoritmo o concepto.\n";
            $response .= "• **Técnica Feynman:** Explica el tema a un compañero con tus propias palabras sencillas.\n";
            $response .= "• **Práctica Deliberada:** Destina al menos 80% del tiempo de estudio a resolver ejercicios y depurar código real.\n";
        } elseif ($situation === 'SIT_5') {
            $response .= "💼 **Orientación para Estudiantes que Trabajan:**\n\n";
            $response .= "Equilibrar un empleo con una carrera universitaria de ingeniería requiere planeación realista de la carga académica.\n\n";
            $response .= "**Recomendaciones Institucionales (Reglas R10 / R11):**\n";
            $response .= "1. **Trayectoria Flexible:** Si el empleo demanda más de 25 horas semanales y hay materias reprobadas, conviene inscribir carga reducida (máximo 4 materias).\n";
            $response .= "2. **Comunicación Oportuna:** Presentar constancia laboral al inicio del cuatrimestre para convenir entregas asíncronas cuando proceda.\n";
            $response .= "3. **Higiene del Sueño:** Proteger horas de descanso para mantener la retención cognitiva.\n";
        } else {
            $response .= "🤖 **Orientación Académica General:**\n\n";
            $response .= "He analizado tu consulta sobre: *\"" . $query . "\"*.\n\n";
            $response .= "Como asistente de orientación de la UPQ, te recuerdo que cuentas con:\n";
            $response .= "- Tutorías individuales con tus profesores de asignatura.\n";
            $response .= "- Círculos de estudio y asesorías de programación y matemáticas.\n";
            $response .= "- Orientación psicopedagógica para manejo del tiempo y estrés.\n\n";
            $response .= "¿Te gustaría profundizar en alguna de las 5 situaciones clave: *rendimiento en parciales, seriación de materias, hábitos de estudio, técnicas de aprendizaje o compatibilidad laboral*?";
        }

        if ($student !== null && $logic !== null && !empty($logic['triggered_rules'])) {
            $activeCodes = array_map(static fn (array $r) => $r['rule_id'], $logic['triggered_rules']);
            $response .= "\n---\n🔎 *Reglas aplicadas al expediente:* `" . implode('`, `', $activeCodes) . '`';
        }

        return $response;
    }
}

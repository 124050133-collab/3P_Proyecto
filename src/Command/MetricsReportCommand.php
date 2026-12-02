<?php

namespace App\Command;

use App\Entity\Student;
use App\Service\InferenceEngine\PropositionalLogicEngine;
use App\Service\Llm\AcademicAdvisorLlmService;
use App\Service\MachineLearning\AcademicRiskPredictor;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:metrics-report',
    description: 'Calcula métricas cuantitativas reales sobre los 360 estudiantes y los 12 casos de prueba'
)]
class MetricsReportCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
        private AcademicRiskPredictor $mlPredictor,
        private PropositionalLogicEngine $logicEngine,
        private AcademicAdvisorLlmService $llmService
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $students = $this->em->getRepository(Student::class)->findAll();
        $total = count($students);

        $mlCounts = ['ALTO' => 0, 'MEDIO' => 0, 'BAJO' => 0];
        $sitCounts = ['SIT_1' => 0, 'SIT_2' => 0, 'SIT_3' => 0, 'SIT_4' => 0, 'SIT_5' => 0];
        $ruleCounts = [];
        $proneWithRules = 0;
        $proneTotal = 0;
        $lowRiskClean = 0;

        foreach ($students as $st) {
            $ml = $this->mlPredictor->predict($st);
            $logic = $this->logicEngine->evaluate($st);

            $mlCounts[$ml['category']]++;
            foreach ($logic['active_situations'] as $s) {
                if (isset($sitCounts[$s])) {
                    $sitCounts[$s]++;
                }
            }

            $triggeredIds = [];
            foreach ($logic['triggered_rules'] as $r) {
                $rid = $r['rule_id'];
                $triggeredIds[] = $rid;
                $ruleCounts[$rid] = ($ruleCounts[$rid] ?? 0) + 1;
            }

            $hasCriticalRule = !in_array('R00', $triggeredIds, true);
            if ($ml['category'] === 'ALTO' || $ml['category'] === 'MEDIO') {
                $proneTotal++;
                if ($hasCriticalRule) {
                    $proneWithRules++;
                }
            } else {
                if (!$hasCriticalRule || in_array('R11', $triggeredIds, true) || in_array('R05', $triggeredIds, true)) {
                    $lowRiskClean++;
                }
            }
        }

        ksort($ruleCounts);
        $io->title("MÉTRICAS DEL MODELO SOBRE POBLACIÓN MYSQL (N = {$total})");
        $io->text(sprintf('Distribución ML: ALTO=%d (%.1f%%), MEDIO=%d (%.1f%%), BAJO=%d (%.1f%%)',
            $mlCounts['ALTO'], $total ? ($mlCounts['ALTO'] * 100 / $total) : 0,
            $mlCounts['MEDIO'], $total ? ($mlCounts['MEDIO'] * 100 / $total) : 0,
            $mlCounts['BAJO'], $total ? ($mlCounts['BAJO'] * 100 / $total) : 0
        ));
        $io->text(sprintf('Propensos a reprobar (ALTO+MEDIO): %d | Con regla lógica activa: %d (%.1f%% concordancia)',
            $proneTotal, $proneWithRules, $proneTotal ? ($proneWithRules * 100 / $proneTotal) : 0
        ));
        $io->text(sprintf('Bajo riesgo coherentes con reglas regulares/preventivas: %d / %d',
            $lowRiskClean, $mlCounts['BAJO']
        ));
        $io->section('Incidencia por Situación Académica');
        foreach ($sitCounts as $k => $v) {
            $io->text(sprintf(' - %s: %d alumnos (%.1f%%)', $k, $v, $total ? ($v * 100 / $total) : 0));
        }
        $io->section('Frecuencia de Reglas Activadas');
        foreach ($ruleCounts as $k => $v) {
            $io->text(sprintf(' - %s: %d activaciones', $k, $v));
        }

        return Command::SUCCESS;
    }
}

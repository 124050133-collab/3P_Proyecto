<?php

namespace App\Tests\Service;

use App\Entity\Student;
use App\Service\InferenceEngine\PropositionalLogicEngine;
use PHPUnit\Framework\TestCase;

class PropositionalLogicEngineTest extends TestCase
{
    private PropositionalLogicEngine $engine;

    protected function setUp(): void
    {
        $this->engine = new PropositionalLogicEngine();
    }

    private function makeBaseStudent(): Student
    {
        return (new Student())
            ->setMatricula('122040001')
            ->setName('Estudiante Base')
            ->setEmail('base@upq.edu.mx')
            ->setQuarter(7)
            ->setPartialExam1(8.5)
            ->setPartialExam2(8.5)
            ->setOverallAverage(8.5)
            ->setAttendanceRate(95.0)
            ->setTasksDeliveryRate(95.0)
            ->setWeeklyStudyHours(10)
            ->setFailedCoursesCount(0)
            ->setMissingPrerequisitesCount(0)
            ->setWorksJobs(false)
            ->setHasStudyPlan(true)
            ->setStudyMethod('activo')
            ->setEmotionalStressLevel('bajo');
    }

    public function testCriticalFailureAndAttendanceTriggersR01AndR02(): void
    {
        $student = $this->makeBaseStudent()
            ->setPartialExam1(5.0)
            ->setPartialExam2(4.5)
            ->setAttendanceRate(68.0)
            ->setTasksDeliveryRate(50.0);

        $result = $this->engine->evaluate($student);
        $ruleIds = array_column($result['triggered_rules'], 'rule_id');

        $this->assertContains('R01', $ruleIds);
        $this->assertContains('R02', $ruleIds);
        $this->assertContains('SIT_1', $result['active_situations']);
    }

    public function testPassingGradesWithLowAttendanceTriggersR03(): void
    {
        $student = $this->makeBaseStudent()
            ->setPartialExam1(8.0)
            ->setPartialExam2(7.5)
            ->setAttendanceRate(74.0);

        $result = $this->engine->evaluate($student);
        $ruleIds = array_column($result['triggered_rules'], 'rule_id');

        $this->assertSame(['R03'], $ruleIds);
        $this->assertContains('SIT_1', $result['active_situations']);
    }

    public function testFailedCoursesAndMissingPrerequisitesTriggerR04(): void
    {
        $student = $this->makeBaseStudent()
            ->setFailedCoursesCount(2)
            ->setMissingPrerequisitesCount(1);

        $result = $this->engine->evaluate($student);
        $ruleIds = array_column($result['triggered_rules'], 'rule_id');

        $this->assertContains('R04', $ruleIds);
        $this->assertContains('SIT_2', $result['active_situations']);
    }

    public function testMissingPrerequisitesWithoutActiveFailsTriggersR05(): void
    {
        $student = $this->makeBaseStudent()
            ->setFailedCoursesCount(0)
            ->setMissingPrerequisitesCount(1);

        $result = $this->engine->evaluate($student);
        $ruleIds = array_column($result['triggered_rules'], 'rule_id');

        $this->assertContains('R05', $ruleIds);
        $this->assertContains('SIT_2', $result['active_situations']);
    }

    public function testPoorTimeManagementAndHighStressTriggerR06AndR07(): void
    {
        $student = $this->makeBaseStudent()
            ->setWeeklyStudyHours(4)
            ->setHasStudyPlan(false)
            ->setEmotionalStressLevel('alto');

        $result = $this->engine->evaluate($student);
        $ruleIds = array_column($result['triggered_rules'], 'rule_id');

        $this->assertContains('R06', $ruleIds);
        $this->assertContains('R07', $ruleIds);
        $this->assertContains('SIT_3', $result['active_situations']);
    }

    public function testPassiveStudyMethodTriggersR08AndR09(): void
    {
        $student = $this->makeBaseStudent()
            ->setPartialExam1(5.5)
            ->setPartialExam2(5.5)
            ->setWeeklyStudyHours(5)
            ->setStudyMethod('pasivo_memorizacion');

        $result = $this->engine->evaluate($student);
        $ruleIds = array_column($result['triggered_rules'], 'rule_id');

        $this->assertContains('R08', $ruleIds);
        $this->assertContains('R09', $ruleIds);
        $this->assertContains('SIT_4', $result['active_situations']);
    }

    public function testWorkConflictWithFailedCoursesTriggersR10AndSustainableWorkerTriggersR11(): void
    {
        $overloadedWorker = $this->makeBaseStudent()
            ->setWorksJobs(true)
            ->setWeeklyStudyHours(3)
            ->setHasStudyPlan(false)
            ->setFailedCoursesCount(2);

        $resOverloaded = $this->engine->evaluate($overloadedWorker);
        $this->assertContains('R10', array_column($resOverloaded['triggered_rules'], 'rule_id'));

        $organizedWorker = $this->makeBaseStudent()
            ->setWorksJobs(true)
            ->setWeeklyStudyHours(9)
            ->setHasStudyPlan(true);

        $resOrganized = $this->engine->evaluate($organizedWorker);
        $this->assertContains('R11', array_column($resOrganized['triggered_rules'], 'rule_id'));
    }

    public function testOptimalStudentTriggersR00Only(): void
    {
        $student = $this->makeBaseStudent();
        $result = $this->engine->evaluate($student);

        $this->assertSame(['R00'], array_column($result['triggered_rules'], 'rule_id'));
        $this->assertSame([], $result['active_situations']);
    }
}

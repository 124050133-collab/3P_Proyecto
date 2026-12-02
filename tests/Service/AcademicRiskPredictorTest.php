<?php

namespace App\Tests\Service;

use App\Entity\Student;
use App\Service\MachineLearning\AcademicRiskPredictor;
use PHPUnit\Framework\TestCase;

class AcademicRiskPredictorTest extends TestCase
{
    private AcademicRiskPredictor $predictor;

    protected function setUp(): void
    {
        $this->predictor = new AcademicRiskPredictor();
    }

    public function testHighRiskStudentPrediction(): void
    {
        $student = (new Student())
            ->setPartialExam1(4.5)
            ->setPartialExam2(5.0)
            ->setAttendanceRate(65.0)
            ->setTasksDeliveryRate(45.0)
            ->setWeeklyStudyHours(3)
            ->setFailedCoursesCount(3)
            ->setMissingPrerequisitesCount(2)
            ->setWorksJobs(true)
            ->setHasStudyPlan(false)
            ->setStudyMethod('ninguno')
            ->setEmotionalStressLevel('alto');

        $result = $this->predictor->predict($student);

        $this->assertSame('ALTO', $result['category']);
        $this->assertGreaterThanOrEqual(65.0, $result['percentage']);
        $this->assertLessThanOrEqual(98.0, $result['percentage']);
        $this->assertArrayHasKey('Bajo Promedio en Parciales', $result['feature_contributions']);
    }

    public function testLowRiskOptimalStudentPrediction(): void
    {
        $student = (new Student())
            ->setPartialExam1(9.5)
            ->setPartialExam2(10.0)
            ->setAttendanceRate(98.0)
            ->setTasksDeliveryRate(100.0)
            ->setWeeklyStudyHours(14)
            ->setFailedCoursesCount(0)
            ->setMissingPrerequisitesCount(0)
            ->setWorksJobs(false)
            ->setHasStudyPlan(true)
            ->setStudyMethod('activo')
            ->setEmotionalStressLevel('bajo');

        $result = $this->predictor->predict($student);

        $this->assertSame('BAJO', $result['category']);
        $this->assertLessThan(35.0, $result['percentage']);
        $this->assertGreaterThanOrEqual(2.0, $result['percentage']);
    }
}

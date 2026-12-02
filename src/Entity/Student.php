<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'estudiantes')]
class Student
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 20, unique: true)]
    private string $matricula;

    #[ORM\Column(type: 'string', length: 150)]
    private string $name;

    #[ORM\Column(type: 'string', length: 120, unique: true)]
    private string $email;

    #[ORM\Column(type: 'integer')]
    private int $quarter; // Cuatrimestre actual

    #[ORM\Column(type: 'float')]
    private float $overallAverage; // Promedio general acumulado

    #[ORM\Column(type: 'integer')]
    private int $failedCoursesCount = 0; // Materias reprobadas

    #[ORM\Column(type: 'integer')]
    private int $missingPrerequisitesCount = 0; // Prerrequisitos pendientes

    #[ORM\Column(type: 'float')]
    private float $attendanceRate = 100.0; // Porcentaje de asistencia (0 - 100)

    #[ORM\Column(type: 'float')]
    private float $partialExam1 = 10.0; // Nota primer parcial

    #[ORM\Column(type: 'float')]
    private float $partialExam2 = 10.0; // Nota segundo parcial

    #[ORM\Column(type: 'float')]
    private float $tasksDeliveryRate = 100.0; // Porcentaje de entrega de tareas (0 - 100)

    #[ORM\Column(type: 'integer')]
    private int $weeklyStudyHours = 10; // Horas semanales de estudio independiente

    #[ORM\Column(type: 'boolean')]
    private bool $worksJobs = false; // Trabaja además de estudiar

    #[ORM\Column(type: 'boolean')]
    private bool $hasStudyPlan = true; // Cuenta con plan de estudio / organización

    #[ORM\Column(type: 'string', length: 50)]
    private string $studyMethod = 'activo'; // 'activo', 'pasivo_memorizacion', 'resumen', 'ninguno'

    #[ORM\Column(type: 'string', length: 20)]
    private string $emotionalStressLevel = 'bajo'; // 'bajo', 'medio', 'alto'

    /**
     * @var Collection<int, Group>
     */
    #[ORM\ManyToMany(targetEntity: Group::class, inversedBy: 'students')]
    #[ORM\JoinTable(name: 'estudiantes_grupos')]
    private Collection $groups;

    public function __construct()
    {
        $this->groups = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getMatricula(): string
    {
        return $this->matricula;
    }

    public function setMatricula(string $matricula): self
    {
        $this->matricula = $matricula;
        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getQuarter(): int
    {
        return $this->quarter;
    }

    public function setQuarter(int $quarter): self
    {
        $this->quarter = $quarter;
        return $this;
    }

    public function getOverallAverage(): float
    {
        return $this->overallAverage;
    }

    public function setOverallAverage(float $overallAverage): self
    {
        $this->overallAverage = $overallAverage;
        return $this;
    }

    public function getFailedCoursesCount(): int
    {
        return $this->failedCoursesCount;
    }

    public function setFailedCoursesCount(int $failedCoursesCount): self
    {
        $this->failedCoursesCount = $failedCoursesCount;
        return $this;
    }

    public function getMissingPrerequisitesCount(): int
    {
        return $this->missingPrerequisitesCount;
    }

    public function setMissingPrerequisitesCount(int $missingPrerequisitesCount): self
    {
        $this->missingPrerequisitesCount = $missingPrerequisitesCount;
        return $this;
    }

    public function getAttendanceRate(): float
    {
        return $this->attendanceRate;
    }

    public function setAttendanceRate(float $attendanceRate): self
    {
        $this->attendanceRate = $attendanceRate;
        return $this;
    }

    public function getPartialExam1(): float
    {
        return $this->partialExam1;
    }

    public function setPartialExam1(float $partialExam1): self
    {
        $this->partialExam1 = $partialExam1;
        return $this;
    }

    public function getPartialExam2(): float
    {
        return $this->partialExam2;
    }

    public function setPartialExam2(float $partialExam2): self
    {
        $this->partialExam2 = $partialExam2;
        return $this;
    }

    public function getTasksDeliveryRate(): float
    {
        return $this->tasksDeliveryRate;
    }

    public function setTasksDeliveryRate(float $tasksDeliveryRate): self
    {
        $this->tasksDeliveryRate = $tasksDeliveryRate;
        return $this;
    }

    public function getWeeklyStudyHours(): int
    {
        return $this->weeklyStudyHours;
    }

    public function setWeeklyStudyHours(int $weeklyStudyHours): self
    {
        $this->weeklyStudyHours = $weeklyStudyHours;
        return $this;
    }

    public function isWorksJobs(): bool
    {
        return $this->worksJobs;
    }

    public function setWorksJobs(bool $worksJobs): self
    {
        $this->worksJobs = $worksJobs;
        return $this;
    }

    public function isHasStudyPlan(): bool
    {
        return $this->hasStudyPlan;
    }

    public function setHasStudyPlan(bool $hasStudyPlan): self
    {
        $this->hasStudyPlan = $hasStudyPlan;
        return $this;
    }

    public function getStudyMethod(): string
    {
        return $this->studyMethod;
    }

    public function setStudyMethod(string $studyMethod): self
    {
        $this->studyMethod = $studyMethod;
        return $this;
    }

    public function getEmotionalStressLevel(): string
    {
        return $this->emotionalStressLevel;
    }

    public function setEmotionalStressLevel(string $emotionalStressLevel): self
    {
        $this->emotionalStressLevel = $emotionalStressLevel;
        return $this;
    }

    /**
     * @return Collection<int, Group>
     */
    public function getGroups(): Collection
    {
        return $this->groups;
    }

    public function addGroup(Group $group): self
    {
        if (!$this->groups->contains($group)) {
            $this->groups->add($group);
        }
        return $this;
    }

    public function removeGroup(Group $group): self
    {
        $this->groups->removeElement($group);
        return $this;
    }

    /**
     * Calcula el promedio actual del cuatrimestre a partir de los parciales disponibles.
     */
    public function getCurrentTermAverage(): float
    {
        return round(($this->partialExam1 + $this->partialExam2) / 2, 1);
    }
}

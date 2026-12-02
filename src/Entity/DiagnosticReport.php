<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'diagnosticos_academicos')]
class DiagnosticReport
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Student::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Student $student = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $evaluatedAt;

    #[ORM\Column(type: 'float')]
    private float $mlRiskScore; // e.g. 0.82 (82% de riesgo de reprobación)

    #[ORM\Column(type: 'string', length: 30)]
    private string $mlRiskCategory; // 'ALTO', 'MEDIO', 'BAJO'

    #[ORM\Column(type: 'json')]
    private array $activeSituations = []; // Las situaciones detectadas de las 5

    #[ORM\Column(type: 'json')]
    private array $triggeredRules = []; // Reglas lógicas activadas (Premisa -> Conclusión)

    #[ORM\Column(type: 'json')]
    private array $recommendations = []; // Recomendaciones personalizadas generadas

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $llmFeedback = null; // Respuesta generada por el LLM

    public function __construct()
    {
        $this->evaluatedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStudent(): ?Student
    {
        return $this->student;
    }

    public function setStudent(?Student $student): self
    {
        $this->student = $student;
        return $this;
    }

    public function getEvaluatedAt(): \DateTimeImmutable
    {
        return $this->evaluatedAt;
    }

    public function setEvaluatedAt(\DateTimeImmutable $evaluatedAt): self
    {
        $this->evaluatedAt = $evaluatedAt;
        return $this;
    }

    public function getMlRiskScore(): float
    {
        return $this->mlRiskScore;
    }

    public function setMlRiskScore(float $mlRiskScore): self
    {
        $this->mlRiskScore = $mlRiskScore;
        return $this;
    }

    public function getMlRiskCategory(): string
    {
        return $this->mlRiskCategory;
    }

    public function setMlRiskCategory(string $mlRiskCategory): self
    {
        $this->mlRiskCategory = $mlRiskCategory;
        return $this;
    }

    public function getActiveSituations(): array
    {
        return $this->activeSituations;
    }

    public function setActiveSituations(array $activeSituations): self
    {
        $this->activeSituations = $activeSituations;
        return $this;
    }

    public function getTriggeredRules(): array
    {
        return $this->triggeredRules;
    }

    public function setTriggeredRules(array $triggeredRules): self
    {
        $this->triggeredRules = $triggeredRules;
        return $this;
    }

    public function getRecommendations(): array
    {
        return $this->recommendations;
    }

    public function setRecommendations(array $recommendations): self
    {
        $this->recommendations = $recommendations;
        return $this;
    }

    public function getLlmFeedback(): ?string
    {
        return $this->llmFeedback;
    }

    public function setLlmFeedback(?string $llmFeedback): self
    {
        $this->llmFeedback = $llmFeedback;
        return $this;
    }
}

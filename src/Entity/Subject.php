<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'materias')]
class Subject
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 50, unique: true)]
    private string $code;

    #[ORM\Column(type: 'string', length: 150)]
    private string $name;

    #[ORM\Column(type: 'integer')]
    private int $credits;

    #[ORM\Column(type: 'integer')]
    private int $quarter; // Cuatrimestre (1 al 10)

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $prerequisiteCode = null;

    public function __construct(string $code = '', string $name = '', int $credits = 6, int $quarter = 1, ?string $prerequisiteCode = null)
    {
        $this->code = $code;
        $this->name = $name;
        $this->credits = $credits;
        $this->quarter = $quarter;
        $this->prerequisiteCode = $prerequisiteCode;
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

    public function getCode(): string
    {
        return $this->code;
    }

    public function setCode(string $code): self
    {
        $this->code = $code;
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

    public function getCredits(): int
    {
        return $this->credits;
    }

    public function setCredits(int $credits): self
    {
        $this->credits = $credits;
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

    public function getPrerequisiteCode(): ?string
    {
        return $this->prerequisiteCode;
    }

    public function setPrerequisiteCode(?string $prerequisiteCode): self
    {
        $this->prerequisiteCode = $prerequisiteCode;
        return $this;
    }
}

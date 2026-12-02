<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'profesores')]
class Teacher
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 150)]
    private string $name;

    #[ORM\Column(type: 'string', length: 100, unique: true)]
    private string $email;

    #[ORM\Column(type: 'string', length: 50)]
    private string $payrollNumber; // Nómina docente

    #[ORM\Column(type: 'string', length: 100)]
    private string $department;

    /**
     * @var Collection<int, Group>
     */
    #[ORM\OneToMany(mappedBy: 'teacher', targetEntity: Group::class)]
    private Collection $groups;

    public function __construct(string $name = '', string $email = '', string $payrollNumber = '', string $department = 'Ingeniería en TI e Innovación Digital')
    {
        $this->name = $name;
        $this->email = $email;
        $this->payrollNumber = $payrollNumber;
        $this->department = $department;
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

    public function getPayrollNumber(): string
    {
        return $this->payrollNumber;
    }

    public function setPayrollNumber(string $payrollNumber): self
    {
        $this->payrollNumber = $payrollNumber;
        return $this;
    }

    public function getDepartment(): string
    {
        return $this->department;
    }

    public function setDepartment(string $department): self
    {
        $this->department = $department;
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
            $group->setTeacher($this);
        }
        return $this;
    }
}

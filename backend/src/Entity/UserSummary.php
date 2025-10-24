<?php

namespace App\Entity;

use App\Repository\UserSummaryRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UserSummaryRepository::class)]
class UserSummary
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $totalUsers = null;

    #[ORM\Column]
    private ?int $totalMale = null;

    #[ORM\Column]
    private ?int $totalFemale = null;

    #[ORM\Column]
    private ?float $averageAge = null;

    #[ORM\Column]
    private ?float $averageHeight = null;

    #[ORM\Column]
    private ?float $averageWeight = null;

    #[ORM\Column]
    private array $bloodGroupDistribution = [];

    #[ORM\Column]
    private array $universityDistribution = [];

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?ProcessHeader $processHeader = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTotalUsers(): ?int
    {
        return $this->totalUsers;
    }

    public function setTotalUsers(int $totalUsers): static
    {
        $this->totalUsers = $totalUsers;
        return $this;
    }

    public function getTotalMale(): ?int
    {
        return $this->totalMale;
    }

    public function setTotalMale(int $totalMale): static
    {
        $this->totalMale = $totalMale;
        return $this;
    }

    public function getTotalFemale(): ?int
    {
        return $this->totalFemale;
    }

    public function setTotalFemale(int $totalFemale): static
    {
        $this->totalFemale = $totalFemale;
        return $this;
    }

    public function getAverageAge(): ?float
    {
        return $this->averageAge;
    }

    public function setAverageAge(float $averageAge): static
    {
        $this->averageAge = $averageAge;
        return $this;
    }

    public function getAverageHeight(): ?float
    {
        return $this->averageHeight;
    }

    public function setAverageHeight(float $averageHeight): static
    {
        $this->averageHeight = $averageHeight;
        return $this;
    }

    public function getAverageWeight(): ?float
    {
        return $this->averageWeight;
    }

    public function setAverageWeight(float $averageWeight): static
    {
        $this->averageWeight = $averageWeight;
        return $this;
    }

    public function getBloodGroupDistribution(): array
    {
        return $this->bloodGroupDistribution;
    }

    public function setBloodGroupDistribution(array $bloodGroupDistribution): static
    {
        $this->bloodGroupDistribution = $bloodGroupDistribution;
        return $this;
    }

    public function getUniversityDistribution(): array
    {
        return $this->universityDistribution;
    }

    public function setUniversityDistribution(array $universityDistribution): static
    {
        $this->universityDistribution = $universityDistribution;
        return $this;
    }

    public function getProcessHeader(): ?ProcessHeader
    {
        return $this->processHeader;
    }

    public function setProcessHeader(?ProcessHeader $processHeader): static
    {
        $this->processHeader = $processHeader;
        return $this;
    }
}
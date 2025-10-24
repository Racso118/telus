<?php

namespace App\Entity;

use App\Repository\ProcessHeaderRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProcessHeaderRepository::class)]
class ProcessHeader
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $rawDataFile = null;

    #[ORM\Column(length: 255)]
    private ?string $etlFile = null;

    #[ORM\Column(length: 255)]
    private ?string $summaryFile = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $processDate = null;

    #[ORM\Column]
    private ?bool $uploadedToSftp = false;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRawDataFile(): ?string
    {
        return $this->rawDataFile;
    }

    public function setRawDataFile(string $rawDataFile): static
    {
        $this->rawDataFile = $rawDataFile;
        return $this;
    }

    public function getEtlFile(): ?string
    {
        return $this->etlFile;
    }

    public function setEtlFile(string $etlFile): static
    {
        $this->etlFile = $etlFile;
        return $this;
    }

    public function getSummaryFile(): ?string
    {
        return $this->summaryFile;
    }

    public function setSummaryFile(string $summaryFile): static
    {
        $this->summaryFile = $summaryFile;
        return $this;
    }

    public function getProcessDate(): ?\DateTimeImmutable
    {
        return $this->processDate;
    }

    public function setProcessDate(\DateTimeImmutable $processDate): static
    {
        $this->processDate = $processDate;
        return $this;
    }

    public function isUploadedToSftp(): ?bool
    {
        return $this->uploadedToSftp;
    }

    public function setUploadedToSftp(bool $uploadedToSftp): static
    {
        $this->uploadedToSftp = $uploadedToSftp;
        return $this;
    }
}
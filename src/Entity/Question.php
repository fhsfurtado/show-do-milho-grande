<?php

namespace App\Entity;

use App\Repository\QuestionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: QuestionRepository::class)]
class Question
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $statement = null;

    #[ORM\Column]
    private array $options = []; // Vai guardar um JSON com as 4 opções

    #[ORM\Column]
    private ?int $correctIndex = null; // 0, 1, 2 ou 3

    #[ORM\Column]
    private ?int $prizeLevel = null; // Nível de dificuldade (1 a 4)

    public function getId(): ?int { return $this->id; }
    
    public function getStatement(): ?string { return $this->statement; }
    public function setStatement(string $statement): static { $this->statement = $statement; return $this; }

    public function getOptions(): array { return $this->options; }
    public function setOptions(array $options): static { $this->options = $options; return $this; }

    public function getCorrectIndex(): ?int { return $this->correctIndex; }
    public function setCorrectIndex(int $correctIndex): static { $this->correctIndex = $correctIndex; return $this; }

    public function getPrizeLevel(): ?int { return $this->prizeLevel; }
    public function setPrizeLevel(int $prizeLevel): static { $this->prizeLevel = $prizeLevel; return $this; }
}
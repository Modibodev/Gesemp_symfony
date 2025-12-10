<?php

namespace App\Entity;

use App\Repository\EmployeRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: EmployeRepository::class)]
class Employe
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Assert\NotBlank()]
    #[Assert\Length(
        min: 4,
        max: 25,

    )]

    #[ORM\Column(length: 200)]
    private ?string $nomComplet = null;

    #[ORM\Column(length: 25, unique: true)]
    #[Assert\NotBlank()]
    #[Assert\Regex(
        pattern: '/^(77|78)\d{7}$/',
    )]
    private ?string $telephone = null;


    #[ORM\Column]
    private ?\DateTimeImmutable $creatAt = null;

    #[ORM\Column()]
    private ?\DateTimeImmutable $updateAt = null;

    #[ORM\ManyToOne(inversedBy: 'Employes')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull()]
    public ?Departement $departement = null;

    #[ORM\Column]
    private ?bool $isArchived = null;

   

    #[ORM\Column(nullable: true)]
    #[Assert\LessThanOrEqual(
        'today',

    )]
    private ?\DateTimeImmutable $embaucheAt = null;



    public function getId(): ?int
    {
        return $this->id;
    }

    public function __construct()
    {
        $this->isArchived = false;
        $this->creatAt = new \DateTimeImmutable();
        $this->updateAt = new \DateTimeImmutable();
    }




    public function getNomComplet(): ?string
    {
        return $this->nomComplet;
    }

    public function setNomComplet(string $nomComplet): static
    {
        $this->nomComplet = $nomComplet;

        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(string $telephone): static
    {
        $this->telephone = $telephone;

        return $this;
    }



    public function getCreatAt(): ?\DateTimeImmutable
    {
        return $this->creatAt;
    }

    public function setCreatAt(\DateTimeImmutable $creatAt): static
    {
        $this->creatAt = $creatAt;

        return $this;
    }

    public function getUpdateAt(): ?\DateTimeImmutable
    {
        return $this->updateAt;
    }

    public function setUpdateAt(\DateTimeImmutable $updateAt): static
    {
        $this->updateAt = $updateAt;

        return $this;
    }

    public function getDepartement(): ?Departement
    {
        return $this->departement;
    }

    public function setDepartement(?Departement $departement): static
    {
        $this->departement = $departement;

        return $this;
    }

    public function isArchived(): ?bool
    {
        return $this->isArchived;
    }

    public function setIsArchived(bool $isArchived): static
    {
        $this->isArchived = $isArchived;

        return $this;
    }

    

    public function getEmbaucheAt(): ?\DateTimeImmutable
    {
        return $this->embaucheAt;
    }

    public function setEmbaucheAt(?\DateTimeImmutable $embaucheAt): static
    {
        $this->embaucheAt = $embaucheAt;

        return $this;
    }
}

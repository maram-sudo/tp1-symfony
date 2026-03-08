<?php

namespace App\Entity;

use App\Repository\ArticleRepository;
use Doctrine\ORM\Mapping as ORM;

use Doctrine\DBAL\Types\Types;              // ← manquant

use Symfony\Component\Validator\Constraints as Assert;


#[ORM\Entity(repositoryClass: ArticleRepository::class)]
class Article
{
    #[ORM\Id]
    #[ORM\GeneratedValue]

    private ?int $id = null;


    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le titre ne peut pas être vide.')]
    #[Assert\Length(
        min: 5,
        max: 255,
        minMessage: 'Le titre doit contenir au moins {{ limit }} caractères.',
        maxMessage: 'Le titre ne peut pas dépasser {{ limit }} caractères.'
    )]
    private ?string $titre = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Le contenu ne peut pas être vide.')]
    #[Assert\Length(
        min: 20,
        minMessage: 'Le contenu doit contenir au moins {{ limit }} caractères.'
    )]
    private ?string $contenu = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'L\'auteur est obligatoire.')]
    #[Assert\Length(
        min: 2,
        max: 100,
        minMessage: 'Le nom de l\'auteur doit contenir au moins {{ limit }} caractères.'
    )]
    private ?string $auteur = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Assert\NotNull(message: 'La date de création est obligatoire.')]
    private ?\DateTimeInterface $dateCreation = null;

        #[ORM\Column]
    private ?bool $publie = null;

    #[Assert\Regex(
        pattern: '/^[a-zA-ZÀ-ÿ\s\-]+$/',
        message: 'Le nom de l\'auteur ne peut contenir que des lettres, espaces et tirets.'
    )]

    public function getId(): ?int
    {
        return $this->id;
    }

        public function getTitre(): ? string
    {  // ← manquant
        return $this->titre;
    }

      public function setTitre(string $titre): static   // ← manquant
    {
        $this->titre = $titre;
        return $this;
    }

        public function getContenu(): ?string      // ← manquant
    {
        return $this->contenu;
    }

        public function setContenu(string $contenu): static   // ← manquant
    {
        $this->contenu = $contenu;
        return $this;
    }

        public function getAuteur(): ?string       // ← manquant
    {
        return $this->auteur;
    }

        public function setAuteur(string $auteur): static   // ← manquant
    {
        $this->auteur = $auteur;
        return $this;
    }

        public function getDateCreation(): ?\DateTimeInterface   // ← manquant
    {
        return $this->dateCreation;
    }

        public function setDateCreation(\DateTimeInterface $dateCreation): static   // ← manquant
    {
        $this->dateCreation = $dateCreation;
        return $this;
    }

        public function isPublie(): ?bool          // ← manquant
    {
        return $this->publie;
    }

        public function setPublie(bool $publie): static
    {
        $this->publie = $publie;
        return $this;
    }

}

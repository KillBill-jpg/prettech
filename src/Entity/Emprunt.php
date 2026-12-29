<?php

namespace App\Entity;

use App\Repository\EmpruntRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: EmpruntRepository::class)]
class Emprunt
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Materiel::class, inversedBy: 'emprunts')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Le matériel est obligatoire.')]
    private ?Materiel $materiel = null;

    #[ORM\ManyToOne(targetEntity: Emprunteur::class, inversedBy: 'emprunts')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: "L'emprunteur est obligatoire.")]
    private ?Emprunteur $emprunteur = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Assert\NotNull(message: "La date d'emprunt est obligatoire.")]
    private ?\DateTimeImmutable $dateEmprunt = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Assert\NotNull(message: 'La date de retour prévue est obligatoire.')]
    #[Assert\GreaterThan(propertyPath: 'dateEmprunt', message: "La date de retour prévue doit être postérieure à la date d'emprunt.")]
    private ?\DateTimeImmutable $dateRetourPrevue = null;

    // null tant que le matériel n'est pas rendu
    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dateRetour = null;

    public function __construct()
    {
        $this->dateEmprunt = new \DateTimeImmutable('today');
    }

    // Règles métier : appelée automatiquement quand le formulaire est validé.
    // Seul l'enregistrement d'un emprunt passe par un formulaire, pas le retour.
    #[Assert\Callback]
    public function verifierDisponibilite(ExecutionContextInterface $context): void
    {
        if ($this->materiel === null) {
            return;
        }

        if ($this->materiel->getEtat() !== 'en_service') {
            $context->buildViolation('Ce matériel est en réparation ou hors service.')
                ->atPath('materiel')
                ->addViolation();
        }

        if ($this->materiel->isEmprunte()) {
            $context->buildViolation('Ce matériel est déjà emprunté et non rendu.')
                ->atPath('materiel')
                ->addViolation();
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMateriel(): ?Materiel
    {
        return $this->materiel;
    }

    public function setMateriel(?Materiel $materiel): static
    {
        $this->materiel = $materiel;

        return $this;
    }

    public function getEmprunteur(): ?Emprunteur
    {
        return $this->emprunteur;
    }

    public function setEmprunteur(?Emprunteur $emprunteur): static
    {
        $this->emprunteur = $emprunteur;

        return $this;
    }

    public function getDateEmprunt(): ?\DateTimeImmutable
    {
        return $this->dateEmprunt;
    }

    public function setDateEmprunt(?\DateTimeImmutable $dateEmprunt): static
    {
        $this->dateEmprunt = $dateEmprunt;

        return $this;
    }

    public function getDateRetourPrevue(): ?\DateTimeImmutable
    {
        return $this->dateRetourPrevue;
    }

    public function setDateRetourPrevue(?\DateTimeImmutable $dateRetourPrevue): static
    {
        $this->dateRetourPrevue = $dateRetourPrevue;

        return $this;
    }

    public function getDateRetour(): ?\DateTimeImmutable
    {
        return $this->dateRetour;
    }

    public function setDateRetour(?\DateTimeImmutable $dateRetour): static
    {
        $this->dateRetour = $dateRetour;

        return $this;
    }
}

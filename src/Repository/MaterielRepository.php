<?php

namespace App\Repository;

use App\Entity\Materiel;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Materiel>
 */
class MaterielRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Materiel::class);
    }

    /**
     * Une chaîne vide signifie que le filtre n'est pas utilisé.
     *
     * @return Materiel[]
     */
    public function rechercher(string $categorie, string $etat, string $motCle): array
    {
        // addSelect charge aussi les catégories : une seule requête pour toute la liste
        $qb = $this->createQueryBuilder('m')
            ->join('m.categorie', 'c')
            ->addSelect('c')
            ->orderBy('m.nom', 'ASC');

        if ($categorie !== '') {
            $qb->andWhere('c.id = :categorie')
                ->setParameter('categorie', $categorie);
        }

        if ($etat !== '') {
            $qb->andWhere('m.etat = :etat')
                ->setParameter('etat', $etat);
        }

        if ($motCle !== '') {
            $qb->andWhere('m.nom LIKE :motCle OR m.reference LIKE :motCle OR m.description LIKE :motCle')
                ->setParameter('motCle', '%' . $motCle . '%');
        }

        return $qb->getQuery()->getResult();
    }
}

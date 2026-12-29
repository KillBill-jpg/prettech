<?php

namespace App\Repository;

use App\Entity\Categorie;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Categorie>
 */
class CategorieRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Categorie::class);
    }

    /**
     * Chaque ligne du résultat contient : libelle, nombre.
     */
    public function compterMateriels(): array
    {
        // leftJoin : une catégorie sans matériel apparaît quand même, avec 0
        return $this->createQueryBuilder('c')
            ->select('c.libelle', 'COUNT(m.id) AS nombre')
            ->leftJoin('c.materiels', 'm')
            ->groupBy('c.id')
            ->orderBy('c.libelle', 'ASC')
            ->getQuery()
            ->getResult();
    }
}

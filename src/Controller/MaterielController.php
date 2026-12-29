<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MaterielController extends AbstractController
{
    // Données fictives, remplacées par la base au jalon 3.
    // La clé du tableau est l'id du matériel.
    private const MATERIELS = [
        1 => ['id' => 1, 'reference' => 'PC-001', 'nom' => 'Dell Latitude 5440', 'description' => 'Ordinateur portable 14 pouces, 16 Go de RAM', 'dateAchat' => '2025-09-01', 'valeur' => 1150, 'etat' => 'en_service', 'categorie' => 'Ordinateurs portables'],
        2 => ['id' => 2, 'reference' => 'PC-002', 'nom' => 'Lenovo ThinkPad E14', 'description' => 'Ordinateur portable 14 pouces, 8 Go de RAM', 'dateAchat' => '2024-09-10', 'valeur' => 890, 'etat' => 'en_reparation', 'categorie' => 'Ordinateurs portables'],
        3 => ['id' => 3, 'reference' => 'CAM-001', 'nom' => 'Canon EOS M50', 'description' => 'Appareil photo et caméra 4K', 'dateAchat' => '2023-02-15', 'valeur' => 620, 'etat' => 'en_service', 'categorie' => 'Caméras'],
        4 => ['id' => 4, 'reference' => 'VID-001', 'nom' => 'Epson EB-W52', 'description' => 'Vidéoprojecteur WXGA', 'dateAchat' => '2021-11-20', 'valeur' => 480, 'etat' => 'hors_service', 'categorie' => 'Vidéoprojecteurs'],
        5 => ['id' => 5, 'reference' => 'RES-001', 'nom' => 'Kit réseau Cisco', 'description' => 'Un routeur, un switch et des câbles RJ45', 'dateAchat' => '2024-01-08', 'valeur' => 350, 'etat' => 'en_service', 'categorie' => 'Kits réseau'],
    ];

    #[Route('/materiels', name: 'materiel_index', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('materiel/index.html.twig', [
            'materiels' => self::MATERIELS,
        ]);
    }

    #[Route('/materiels/{id}', name: 'materiel_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id): Response
    {
        $materiel = self::MATERIELS[$id] ?? null;

        if ($materiel === null) {
            throw $this->createNotFoundException('Matériel introuvable.');
        }

        return $this->render('materiel/show.html.twig', [
            'materiel' => $materiel,
        ]);
    }
}

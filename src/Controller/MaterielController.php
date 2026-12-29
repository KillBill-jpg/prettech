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
        1 => ['id' => 1, 'reference' => 'ORD-01', 'nom' => 'MacBook Air M2', 'description' => 'Portable 13 pouces pour le montage et le développement', 'dateAchat' => '2024-10-14', 'valeur' => 1099, 'etat' => 'en_service', 'categorie' => 'Portables'],
        2 => ['id' => 2, 'reference' => 'ORD-03', 'nom' => 'Acer Aspire 5', 'description' => 'Portable 15 pouces, clavier à remplacer', 'dateAchat' => '2022-09-05', 'valeur' => 579, 'etat' => 'en_reparation', 'categorie' => 'Portables'],
        3 => ['id' => 3, 'reference' => 'VUE-01', 'nom' => 'Panasonic Lumix G100', 'description' => 'Appareil hybride pour photo et vidéo', 'dateAchat' => '2023-04-18', 'valeur' => 599, 'etat' => 'en_service', 'categorie' => 'Prise de vue'],
        4 => ['id' => 4, 'reference' => 'PRO-02', 'nom' => 'ViewSonic PA503S', 'description' => "Projecteur d'appoint, lampe grillée", 'dateAchat' => '2020-02-11', 'valeur' => 329, 'etat' => 'hors_service', 'categorie' => 'Projection'],
        5 => ['id' => 5, 'reference' => 'RSX-01', 'nom' => 'Kit TP-Link Omada', 'description' => 'Un switch 8 ports, une borne Wi-Fi et des câbles', 'dateAchat' => '2024-12-02', 'valeur' => 280, 'etat' => 'en_service', 'categorie' => 'Réseau'],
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

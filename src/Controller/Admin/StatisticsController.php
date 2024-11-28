<?php
// src/Controller/Admin/StatisticsController.php

namespace App\Controller\Admin;

use App\Repository\LivreRepository;
use App\Repository\AuteurRepository;
use App\Repository\CategorieRepository;
use App\Repository\EditeurRepository;
use App\Repository\UtilisateurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class StatisticsController extends AbstractController
{
    #[Route('/admin/statistiques/livres', name: 'admin_statistics_books')]
    public function booksStatistics(LivreRepository $livreRepository): Response
    {
        $bookCount = $livreRepository->count([]);
        return $this->render('admin/statistics/books.html.twig', [
            'bookCount' => $bookCount,
        ]);
    }

    #[Route('/admin/statistiques/auteurs', name: 'admin_statistics_authors')]
    public function authorsStatistics(AuteurRepository $auteurRepository): Response
    {
        $authorCount = $auteurRepository->count([]);
        return $this->render('admin/statistics/authors.html.twig', [
            'authorCount' => $authorCount,
        ]);
    }

    #[Route('/admin/statistiques/categories', name: 'admin_statistics_categories')]
    public function categoriesStatistics(CategorieRepository $categorieRepository): Response
    {
        $categoryCount = $categorieRepository->count([]);
        return $this->render('admin/statistics/categories.html.twig', [
            'categoryCount' => $categoryCount,
        ]);
    }

    #[Route('/admin/statistiques/editeurs', name: 'admin_statistics_publishers')]
    public function publishersStatistics(EditeurRepository $editeurRepository): Response
    {
        $publisherCount = $editeurRepository->count([]);
        return $this->render('admin/statistics/publishers.html.twig', [
            'publisherCount' => $publisherCount,
        ]);
    }

    #[Route('/admin/statistiques/utilisateurs', name: 'admin_statistics_users')]
    public function usersStatistics(UtilisateurRepository $utilisateurRepository): Response
    {
        $userCount = $utilisateurRepository->count([]);
        return $this->render('admin/statistics/users.html.twig', [
            'userCount' => $userCount,
        ]);
    }
}
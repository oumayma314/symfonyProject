<?php

namespace App\Controller;

use App\Repository\CategorieRepository;
use App\Repository\LivreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


class AcceuilController extends AbstractController
{
    #[Route('/about', name: 'about')]
    public function about(CategorieRepository $categorieRepository): Response
    {
        $categories = $categorieRepository->findAll();

        // Rendre la vue avec la variable "categories"
        return $this->render('acceuil/about.html.twig', [
            'categories' => $categories,
        ]);
    }
    #[Route('/', name: 'app_acceuil')]
    public function index(LivreRepository $livreRepository, CategorieRepository $categorieRepository): Response
    {
        $livres = $livreRepository->findAll();
        $categories = $categorieRepository->findAll();

        return $this->render('acceuil/index.html.twig', [
            'livres' => $livres,
            'categories' => $categories,
        ]);
    }

    #[Route('/categorie/{id}', name: 'livres_par_categorie')]
    public function livresParCategorie(
        int $id,
        LivreRepository $livreRepository,
        CategorieRepository $categorieRepository
    ): Response {
        $livres = $livreRepository->findBy(['categorie' => $id]);
        $categories = $categorieRepository->findAll();

        return $this->render('acceuil/index.html.twig', [
            'livres' => $livres,
            'categories' => $categories,
            'activeCategory' => $id,
        ]);
    }

    #[Route('/livre/{id}', name: 'livre_detail')]
    public function detail(int $id, LivreRepository $livreRepository): Response
    {
        $livre = $livreRepository->find($id);

        if (!$livre) {
            throw $this->createNotFoundException('Livre non trouvé');
        }

        return $this->render('livre/show.html.twig', [
            'livre' => $livre,
        ]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }
}
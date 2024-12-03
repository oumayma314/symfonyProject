<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class LivreDetailController extends AbstractController
{
    #[Route('/admin/livre/detail', name: 'app_admin_livre_detail')]
    public function index(): Response
    {
        return $this->render('admin/livre_detail/index.html.twig', [
            'controller_name' => 'LivreDetailController',
        ]);
    }
}

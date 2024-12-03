<?php

namespace App\Controller\Admin;

use App\Entity\Livre;
use App\Form\LivreType;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\MoneyField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
class LivreCrudController extends AbstractCrudController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public static function getEntityFqcn(): string
    {
        return Livre::class;
    }

    public function uploadPdf(UploadedFile $file): string
    {
        $destination = $this->getParameter('kernel.project_dir').'/public/uploads/pdf';

        $newFilename = uniqid().'.'.$file->guessExtension();
        try {
            $file->move($destination, $newFilename);
        } catch (FileException $e) {
            // Handle exception
        }

        return '/uploads/pdf/'.$newFilename;
    }

    public function createAction(Request $request)
    {
        $livre = new Livre();
        $form = $this->createForm(LivreType::class, $livre);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $pdfFile = $form->get('pdf')->getData();  // Get the PDF file from the form

            if ($pdfFile) {
                // Call uploadPdf to move the file
                $pdfPath = $this->uploadPdf($pdfFile);

                // Store the file path in the Livre entity
                $livre->setPdf($pdfPath);
            }

            // Persist the entity
            $this->entityManager->persist($livre);
            $this->entityManager->flush();

            return $this->redirectToRoute('admin_livre_index'); // Redirect to the index page
        }

        return $this->render('admin/livre/create.html.twig', [
            'form' => $form->createView(),
        ]);
    }


    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(), // Cache le champ ID dans le formulaire
            TextField::new('titre', 'Titre'), // Champ pour le titre
            IntegerField::new('nbPages', 'Nombre de pages'), // Champ pour le nombre de pages
            DateField::new('dateEdition', 'Date d\'édition'), // Champ pour la date d'édition
            IntegerField::new('nbExemplaire', 'Nombre d\'exemplaires'), // Champ pour le nombre d'exemplaires
            MoneyField::new('prix', 'Prix')->setCurrency('EUR'), // Champ pour le prix avec devise EUR
            AssociationField::new('categorie', 'Catégorie')
                ->setFormTypeOption('choice_label', 'designation'), // Association pour la catégorie
            AssociationField::new('auteur', 'Auteurs')->setFormTypeOption('by_reference', false), // Association multiple pour les auteurs
            AssociationField::new('editeur', 'Éditeur'), // Association pour l'éditeur
            ImageField::new('image', 'Image')
                ->setBasePath('uploads/images') // Path for displaying images
                ->setUploadDir('public/uploads/images') // Directory for uploaded images
                ->setUploadedFileNamePattern('[slug]-[timestamp].[extension]') // File naming pattern
                ->setRequired(false), // Optional image field

            TextField::new('pdf', 'Chemin du fichier PDF')
                ->setHelp('Entrez le chemin ou l\'URL du fichier PDF') // Ajoute une aide pour l\'utilisateur
                ->setRequired(false), // Champ optionnel
        ];
    }
}

<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Livre;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CategorieType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('designation')
            ->add('description')
            ->add('livre', EntityType::class, [
                'label' => 'Auteur(s)',
                'attr' => [
                    'class' => 'form-control',
                    'data-livre' => 'selection',
                    'style' => 'border: 1px solid #007bff; color: #333;'
                ],
                'label_attr' => [
                    'class' => 'form-label',
                    'style' => 'font-weight: bold; color: #007bff;',
                ],
                'class' => Livre::class,
                'choice_label' => function (Livre $livre) {
                    return $livre->getTitre();
                },
                'expanded' => false,
                'multiple' => true
            ]);
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Categorie::class,
        ]);
    }
}

<?php

namespace App\Form;

use App\Entity\Haie;
use App\Entity\Tailler;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TaillerType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('hauteur', NumberType::class, [
                'scale' => 2,
                'html5' => true,
                'label' => 'Hauteur (m)',
            ])
            ->add('longeur', NumberType::class, [
                'scale' => 2,
                'html5' => true,
                'label' => 'Longueur (m)',
            ])
            ->add('haie', EntityType::class, [
                'class' => Haie::class,
                'choice_label' => function (Haie $h) {
                    return $h->getNom() . ' — ' . $h->getCode();
                },
                'choice_attr' => function (Haie $h) {
                    return ['data-price' => (string) $h->getPrix()];
                },
                'placeholder' => '-- Choisir un type de haie --',
                'label' => 'Type de haie',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Tailler::class,
        ]);
    }
}

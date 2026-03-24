<?php

namespace App\Form;

use App\Entity\Client;
use App\Entity\Devis;
use App\Form\TaillerType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DevisType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('date')
            ->add('client', EntityType::class, [
                'class' => Client::class,
                'choice_label' => function (Client $c) {
                    return $c->getNom() . ' ' . $c->getPrenom();
                },
                'choice_attr' => function (Client $c) {
                    return ['data-pro' => $c->getTypeClient() ? '1' : '0'];
                },
                'placeholder' => '-- Choisir un client --',
            ])
            ->add('tailler', CollectionType::class, [
                'entry_type' => TaillerType::class,
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
                'prototype' => true,
                'label' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Devis::class,
        ]);
    }
}

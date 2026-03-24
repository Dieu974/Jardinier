<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Client;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(Request $request, UserPasswordHasherInterface $passwordHasher, EntityManagerInterface $entityManager): Response
    {
        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Hachage du mot de passe
            $user->setPassword(
                $passwordHasher->hashPassword(
                    $user,
                    $form->get('plainPassword')->getData()
                )
            );

            // Création du client
            $client = new Client();
            $client->setNom($form->get('nom')->getData());
            $client->setPrenom($form->get('prenom')->getData());
            $client->setAdresse($form->get('adresse')->getData());
            $client->setVille($form->get('ville')->getData());
            $client->setCp($form->get('cp')->getData());
            $client->setTypeClient($form->get('type_client')->getData());

            // Lier le client à l'utilisateur
            $client->setUser($user);

            // Persister les entités
            $entityManager->persist($user);
            $entityManager->persist($client);
            $entityManager->flush();

            // Redirection après inscription
            return $this->redirectToRoute('app_acceuil');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }
}

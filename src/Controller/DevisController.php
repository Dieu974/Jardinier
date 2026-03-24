<?php

namespace App\Controller;

use App\Entity\Devis;
use App\Form\DevisType;
use App\Repository\DevisRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/devis')]
final class DevisController extends AbstractController
{
    #[Route(name: 'app_devis_index', methods: ['GET'])]
    public function index(DevisRepository $devisRepository): Response
    {
        return $this->render('devis/index.html.twig', [
            'devis' => $devisRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_devis_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $devi = new Devis();
        $form = $this->createForm(DevisType::class, $devi);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $subtotal = 0.0;
            // ensure the parent is known to the EM before persisting children
            $entityManager->persist($devi);
            foreach ($devi->getTailler() as $ligne) {
                $ligne->setDevis($devi);
                $entityManager->persist($ligne);

                $haie = $ligne->getHaie();
                if ($haie) {
                    $unit = (float) $haie->getPrix();
                    $length = (float) $ligne->getLongeur();
                    $height = (float) $ligne->getHauteur();

                    // apply multiplier: if height > 1.5m multiply by 1.5, otherwise 1.0
                    if ($height > 1.5) $mult = 1.5;
                    else $mult = 1.0;

                    $subtotal += $unit * $length * $mult;
                }
            }

            // total is computed on the fly; do not store it in the entity

            $entityManager->persist($devi);
            $entityManager->flush();

            return $this->redirectToRoute('app_devis_show', ['id' => $devi->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('devis/new.html.twig', [
            'devi' => $devi,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'app_devis_show', methods: ['GET'])]
    public function show(Devis $devi): Response
    {
        return $this->render('devis/show.html.twig', [
            'devi' => $devi,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_devis_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Devis $devi, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(DevisType::class, $devi);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $subtotal = 0.0;
            foreach ($devi->getTailler() as $ligne) {
                $ligne->setDevis($devi);
                $entityManager->persist($ligne);

                $haie = $ligne->getHaie();
                if ($haie) {
                    $unit = (float) $haie->getPrix();
                    $length = (float) $ligne->getLongeur();
                    $height = (float) $ligne->getHauteur();

                    // apply multiplier: if height > 1.5m multiply by 1.5, otherwise 1.0
                    if ($height > 1.5) $mult = 1.5;
                    else $mult = 1.0;

                    $subtotal += $unit * $length * $mult;
                }
            }

            // total is computed on the fly; do not store it in the entity

            $entityManager->flush();

            return $this->redirectToRoute('app_devis_show', ['id' => $devi->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('devis/edit.html.twig', [
            'devi' => $devi,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'app_devis_delete', methods: ['POST'])]
    public function delete(Request $request, Devis $devi, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$devi->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($devi);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_devis_index', [], Response::HTTP_SEE_OTHER);
    }
}

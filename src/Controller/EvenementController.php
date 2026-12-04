<?php

namespace App\Controller;

use App\Entity\Evenement;
use App\Form\EvenementType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

// Administration evenements
#[IsGranted('ROLE_ADMIN')]
#[Route('/admin/evenement')]
final class EvenementController extends AbstractController
{
    // Evenement liste
    #[Route(name: 'app_evenement_index', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        $evenements = $em->getRepository(Evenement::class)->findAll();

        return $this->render('evenement/index.html.twig', [
            'evenements' => $evenements,
        ]);
    }

    // Evenement ajout
    #[Route('/new', name: 'app_evenement_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        // Formulaire ajout
        $evenement = new Evenement();
        $form = $this->createForm(EvenementType::class, $evenement);

        // Soumission + validation
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // Upload affiche
            /** @var UploadedFile $afficheFile */
            $afficheFile = $form->get('affiche')->getData();

            if ($afficheFile) {
                $newFilename = uniqid() . '.' . $afficheFile->guessExtension();

                try {
                    $afficheFile->move(
                        $this->getParameter('upload_directory'),
                        $newFilename
                    );
                } catch (FileException $e) {
                    $this->addFlash('error', $translator->trans('evenement.flash.upload_echec'));

                    return $this->redirectToRoute('app_evenement_new');
                }

                $evenement->setAffiche($newFilename);
            }

            $em->persist($evenement);
            $em->flush();

            $this->addFlash('success', $translator->trans('evenement.flash.ajout'));

            return $this->redirectToRoute('app_evenement_index');
        }

        // Formulaire invalide
        if ($form->isSubmitted()) {
            $this->addFlash('error', $translator->trans('flash.formulaire_invalide'));
        }

        return $this->render('evenement/new.html.twig', [
            'evenement' => $evenement,
            'form' => $form,
        ]);
    }

    // Evenement detail admin
    #[Route('/{id}', name: 'app_evenement_show', methods: ['GET'])]
    public function show(Evenement $evenement): Response
    {
        return $this->render('evenement/show.html.twig', [
            'evenement' => $evenement,
        ]);
    }

    // Evenement modification
    #[Route('/{id}/edit', name: 'app_evenement_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Evenement $evenement, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        // Formulaire edition
        $form = $this->createForm(EvenementType::class, $evenement);

        // Soumission + validation
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // Upload nouvelle affiche
            /** @var UploadedFile $afficheFile */
            $afficheFile = $form->get('affiche')->getData();

            if ($afficheFile) {
                $newFilename = uniqid() . '.' . $afficheFile->guessExtension();

                try {
                    $afficheFile->move(
                        $this->getParameter('upload_directory'),
                        $newFilename
                    );
                } catch (FileException $e) {
                    $this->addFlash('error', $translator->trans('evenement.flash.upload_echec'));

                    return $this->redirectToRoute('app_evenement_edit', ['id' => $evenement->getId()]);
                }

                // Suppression ancienne affiche
                $ancienneAffiche = $evenement->getAffiche();
                if ($ancienneAffiche != null && file_exists($this->getParameter('upload_directory') . '/' . $ancienneAffiche)) {
                    unlink($this->getParameter('upload_directory') . '/' . $ancienneAffiche);
                }

                $evenement->setAffiche($newFilename);
            }

            $em->persist($evenement);
            $em->flush();

            $this->addFlash('success', $translator->trans('evenement.flash.modification'));

            return $this->redirectToRoute('app_evenement_index');
        }

        // Formulaire invalide
        if ($form->isSubmitted()) {
            $this->addFlash('error', $translator->trans('flash.formulaire_invalide'));
        }

        return $this->render('evenement/edit.html.twig', [
            'evenement' => $evenement,
            'form' => $form,
        ]);
    }

    // Evenement suppression (affiche via PostRemove, reservations via orphanRemoval)
    #[Route('/{id}/delete', name: 'app_evenement_delete', methods: ['POST'])]
    public function delete(Request $request, Evenement $evenement, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        // Verification CSRF
        if ($this->isCsrfTokenValid('delete' . $evenement->getId(), $request->request->get('csrf'))) {
            $em->remove($evenement);
            $em->flush();

            $this->addFlash('success', $translator->trans('evenement.flash.suppression'));
        } else {
            $this->addFlash('error', $translator->trans('flash.jeton_invalide'));
        }

        return $this->redirectToRoute('app_evenement_index');
    }
}

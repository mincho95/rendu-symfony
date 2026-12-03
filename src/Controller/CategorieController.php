<?php

namespace App\Controller;

use App\Entity\Categorie;
use App\Form\CategorieType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

// Administration categories
#[IsGranted('ROLE_ADMIN')]
#[Route('/admin/categorie')]
final class CategorieController extends AbstractController
{
    // Categorie liste
    #[Route(name: 'app_categorie_index', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        $categories = $em->getRepository(Categorie::class)->findAll();

        return $this->render('categorie/index.html.twig', [
            'categories' => $categories,
        ]);
    }

    // Categorie ajout
    #[Route('/new', name: 'app_categorie_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        // Formulaire ajout
        $categorie = new Categorie();
        $form = $this->createForm(CategorieType::class, $categorie);

        // Soumission + validation
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($categorie);
            $em->flush();

            $this->addFlash('success', $translator->trans('categorie.flash.ajout'));

            return $this->redirectToRoute('app_categorie_index');
        }

        // Formulaire invalide
        if ($form->isSubmitted()) {
            $this->addFlash('error', $translator->trans('flash.formulaire_invalide'));
        }

        return $this->render('categorie/new.html.twig', [
            'categorie' => $categorie,
            'form' => $form,
        ]);
    }

    // Categorie detail
    #[Route('/{id}', name: 'app_categorie_show', methods: ['GET'])]
    public function show(Categorie $categorie): Response
    {
        return $this->render('categorie/show.html.twig', [
            'categorie' => $categorie,
        ]);
    }

    // Categorie modification
    #[Route('/{id}/edit', name: 'app_categorie_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Categorie $categorie, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        // Formulaire edition
        $form = $this->createForm(CategorieType::class, $categorie);

        // Soumission + validation
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($categorie);
            $em->flush();

            $this->addFlash('success', $translator->trans('categorie.flash.modification'));

            return $this->redirectToRoute('app_categorie_index');
        }

        // Formulaire invalide
        if ($form->isSubmitted()) {
            $this->addFlash('error', $translator->trans('flash.formulaire_invalide'));
        }

        return $this->render('categorie/edit.html.twig', [
            'categorie' => $categorie,
            'form' => $form,
        ]);
    }

    // Categorie suppression
    #[Route('/{id}/delete', name: 'app_categorie_delete', methods: ['POST'])]
    public function delete(Request $request, Categorie $categorie, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        // Verification CSRF
        if (!$this->isCsrfTokenValid('delete' . $categorie->getId(), $request->request->get('csrf'))) {
            $this->addFlash('error', $translator->trans('flash.jeton_invalide'));

            return $this->redirectToRoute('app_categorie_index');
        }

        // Refus si evenements lies
        if (count($categorie->getEvenements()) > 0) {
            $this->addFlash('error', $translator->trans('categorie.flash.suppression_refusee'));

            return $this->redirectToRoute('app_categorie_index');
        }

        $em->remove($categorie);
        $em->flush();

        $this->addFlash('success', $translator->trans('categorie.flash.suppression'));

        return $this->redirectToRoute('app_categorie_index');
    }
}

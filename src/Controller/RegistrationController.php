<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

class RegistrationController extends AbstractController
{
    // Inscription
    #[Route('/register', name: 'app_register')]
    public function register(Request $request, UserPasswordHasherInterface $userPasswordHasher, Security $security, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        // Formulaire inscription
        $user = new Utilisateur();
        $form = $this->createForm(RegistrationFormType::class, $user);

        // Soumission + validation
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // Hashage mot de passe
            /** @var string $plainPassword */
            $plainPassword = $form->get('plainPassword')->getData();
            $user->setPassword($userPasswordHasher->hashPassword($user, $plainPassword));

            $em->persist($user);
            $em->flush();

            $this->addFlash('success', $translator->trans('inscription.succes'));

            // Connexion automatique
            return $security->login($user, 'form_login', 'main');
        }

        // Formulaire invalide
        if ($form->isSubmitted()) {
            $this->addFlash('error', $translator->trans('inscription.echec'));
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form,
        ]);
    }
}

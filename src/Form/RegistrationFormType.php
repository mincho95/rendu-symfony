<?php

namespace App\Form;

use App\Entity\Utilisateur;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class RegistrationFormType extends AbstractType
{
    // Formulaire inscription
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, ['label' => 'utilisateur.nom'])
            ->add('prenom', TextType::class, ['label' => 'utilisateur.prenom'])
            ->add('email', null, ['label' => 'utilisateur.email'])
            // Mot de passe non mappe
            ->add('plainPassword', PasswordType::class, [
                'label' => 'utilisateur.mot_de_passe',
                'mapped' => false,
                'attr' => ['autocomplete' => 'new-password'],
                'constraints' => [
                    new NotBlank(
                        message: 'utilisateur.mot_de_passe.not_blank',
                    ),
                    new Length(
                        min: 6,
                        minMessage: 'utilisateur.mot_de_passe.min',
                        max: 4096,
                    ),
                ],
            ])
            ->add('inscription', SubmitType::class, ['label' => 'inscription.bouton'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Utilisateur::class,
        ]);
    }
}

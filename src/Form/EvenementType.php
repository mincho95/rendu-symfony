<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Evenement;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class EvenementType extends AbstractType
{
    // Formulaire evenement (sans dateCreation)
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', TextType::class, ['label' => 'evenement.champ.titre'])
            ->add('description', null, ['label' => 'evenement.champ.description'])
            ->add('dateEvenement', null, [
                'label' => 'evenement.champ.date_evenement',
                'widget' => 'single_text',
            ])
            ->add('lieu', TextType::class, ['label' => 'evenement.champ.lieu'])
            ->add('nbPlaces', null, ['label' => 'evenement.champ.nb_places'])
            ->add('prix', null, ['label' => 'evenement.champ.prix'])
            // Categorie liste deroulante
            ->add('categorie', EntityType::class, [
                'label' => 'evenement.champ.categorie',
                'class' => Categorie::class,
                'choice_label' => 'nom',
                'placeholder' => 'evenement.champ.categorie_choix',
            ])
            // Upload affiche non mappe
            ->add('affiche', FileType::class, [
                'label' => 'evenement.champ.affiche',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new File(
                        maxSize: '2M',
                        mimeTypes: [
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                        ],
                        maxSizeMessage: 'evenement.affiche.max_size',
                        mimeTypesMessage: 'evenement.affiche.mime_types',
                    )
                ],
            ])
            ->add('enregistrer', SubmitType::class, ['label' => 'commun.enregistrer'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Evenement::class,
        ]);
    }
}

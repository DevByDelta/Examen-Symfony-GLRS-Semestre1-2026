<?php

namespace App\Form;

use App\Entity\Demande;
use App\Enum\Prestation;
use App\Enum\Specialite;
use App\Enum\TypeDemande;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DemandeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('type', EnumType:: class, [
                'class' => TypeDemande::class,
                'choice_label' => fn(TypeDemande $type) => $type->getLabel(),
                'label' => 'Type',
                'placeholder' => 'Choisir le type',
                'attr' => [
                    'class' => 'form-control',
                    'id' => 'demande_type_select',
                ],
            ])
            ->add('specialite', EnumType::class, [
                'class' => Specialite::class,
                'choice_label' => fn(Specialite $spec) => $spec->getLabel(),
                'label' => 'Spécialité',
                'placeholder' => 'Sélectionner',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
            ->add('prestation', EnumType::class, [
                'class' => Prestation::class,
                'choice_label' => fn(Prestation $prest) => $prest->getLabel(),
                'label' => 'Type de prestation',
                'placeholder' => 'Sélectionner',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
            ->add('dateSouhaitee', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date',
                'data' => new \DateTime(), // Date par défaut = aujourd'hui
                'attr' => ['class' => 'form-control'],
            ])
            ->add('commentaire', TextareaType::class, [
                'label' => 'Commentaire',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'rows' => 4,
                    'placeholder' => 'Entrer plus précision (facultatif)',
                ],
            ])
            ->add('envoyer', SubmitType::class, [
                'label' => 'Envoyer',
                'attr' => ['class' => 'btn btn-primary'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Demande:: class,
        ]);
    }
}

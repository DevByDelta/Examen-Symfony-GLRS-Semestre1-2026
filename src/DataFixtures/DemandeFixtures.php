<?php

namespace App\DataFixtures;

use App\Entity\Demande;
use App\Entity\Patient;
use App\Enum\Prestation;
use App\Enum\Specialite;
use App\Enum\StatutDemande;
use App\Enum\TypeDemande;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class DemandeFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $demandesData = [
            [
                'patient_index' => 0,
                'type' => TypeDemande::CONSULTATION,
                'specialite' => Specialite:: CARDIOLOGUE,
                'prestation' => null,
                'dateSouhaitee' => '+3 days',
                'commentaire' => 'Douleurs thoraciques récurrentes',
                'statut' => StatutDemande::EN_ATTENTE,
            ],
            [
                'patient_index' => 0,
                'type' => TypeDemande::PRESTATION,
                'specialite' => null,
                'prestation' => Prestation::ANALYSE,
                'dateSouhaitee' => '+1 week',
                'commentaire' => 'Bilan sanguin annuel',
                'statut' => StatutDemande:: VALIDEE,
            ],
            [
                'patient_index' => 1,
                'type' => TypeDemande::CONSULTATION,
                'specialite' => Specialite::OPHTALMOLOGUE,
                'prestation' => null,
                'dateSouhaitee' => '+5 days',
                'commentaire' => 'Contrôle de la vue',
                'statut' => StatutDemande::EN_ATTENTE,
            ],
            [
                'patient_index' => 2,
                'type' => TypeDemande::PRESTATION,
                'specialite' => null,
                'prestation' => Prestation::ECHOGRAPHIE,
                'dateSouhaitee' => '+2 weeks',
                'commentaire' => 'Échographie abdominale',
                'statut' => StatutDemande::EN_ATTENTE,
            ],
            [
                'patient_index' => 3,
                'type' => TypeDemande::CONSULTATION,
                'specialite' => Specialite:: GENERALISTE,
                'prestation' => null,
                'dateSouhaitee' => '+2 days',
                'commentaire' => 'Consultation de routine',
                'statut' => StatutDemande:: VALIDEE,
            ],
        ];

        foreach ($demandesData as $data) {
            /** @var Patient $patient */
            $patient = $this->getReference(
                PatientFixtures::PATIENT_REFERENCE .$data['patient_index'],
                Patient::class
            );

            $demande = new Demande();
            $demande->setPatient($patient);
            $demande->setType($data['type']);
            $demande->setSpecialite($data['specialite']);
            $demande->setPrestation($data['prestation']);
            $demande->setDateSouhaitee(new \DateTime($data['dateSouhaitee']));
            $demande->setCommentaire($data['commentaire']);
            $demande->setStatut($data['statut']);

            $manager->persist($demande);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            PatientFixtures::class,
        ];
    }
}

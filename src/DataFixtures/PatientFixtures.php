<?php

namespace App\DataFixtures;

use App\Entity\Patient;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class PatientFixtures extends Fixture
{
    public const PATIENT_REFERENCE = 'patient_';

    public function load(ObjectManager $manager): void
    {
        $patientsData = [
            [
                'nom' => 'Dupont',
                'prenom' => 'Jean',
                'adresse' => '12 rue de Paris, 75001 Paris',
                'login' => 'jdupont',
                'password' => 'password123',
            ],
            [
                'nom' => 'Martin',
                'prenom' => 'Marie',
                'adresse' => '45 avenue des Champs, 69001 Lyon',
                'login' => 'mmartin',
                'password' => 'password123',
            ],
            [
                'nom' => 'Bernard',
                'prenom' => 'Pierre',
                'adresse' => '8 boulevard Victor Hugo, 33000 Bordeaux',
                'login' => 'pbernard',
                'password' => 'password123',
            ],
            [
                'nom' => 'Durand',
                'prenom' => 'Sophie',
                'adresse' => '23 rue de la Liberté, 31000 Toulouse',
                'login' => 'sdurand',
                'password' => 'password123',
            ],
            [
                'nom' => 'Leroy',
                'prenom' => 'Lucas',
                'adresse' => '56 place de la République, 44000 Nantes',
                'login' => 'lleroy',
                'password' => 'password123',
            ],
        ];

        foreach ($patientsData as $index => $data) {
            $patient = new Patient();
            $patient->setNom($data['nom']);
            $patient->setPrenom($data['prenom']);
            $patient->setAdresse($data['adresse']);
            $patient->setLogin($data['login']);
            $patient->setPassword($data['password']);

            $manager->persist($patient);

            $this->addReference(self::PATIENT_REFERENCE .  $index, $patient);
        }

        $manager->flush();
    }
}

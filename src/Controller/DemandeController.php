<?php

namespace App\Controller;

use App\Entity\Demande;
use App\Enum\StatutDemande;
use App\Enum\TypeDemande;
use App\Form\DemandeType;
use App\Repository\DemandeRepository;
use App\Repository\PatientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/demande')]
class DemandeController extends AbstractController
{
    #[Route('', name: 'app_demande_index', methods: ['GET'])]
    public function index(DemandeRepository $demandeRepository): Response
    {
        return $this->render('demande/index.html.twig', [
            'demandes' => $demandeRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_demande_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        PatientRepository $patientRepository
    ): Response
    {
        // Récupérer le patient depuis le paramètre GET
        $patientId = $request->query->get('patient');

        if (!$patientId) {
            $this->addFlash('error', 'Aucun patient spécifié.');
            return $this->redirectToRoute('app_demande_index');
        }

        $patient = $patientRepository->find($patientId);

        if (!$patient) {
            $this->addFlash('error', 'Patient non trouvé.');
            return $this->redirectToRoute('app_demande_index');
        }

        $demande = new Demande();
        $demande->setPatient($patient); // Associer le patient automatiquement

        $form = $this->createForm(DemandeType::class, $demande);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Nettoyer les champs non pertinents selon le type
            if ($demande->getType() === TypeDemande::CONSULTATION) {
                $demande->setPrestation(null);
            } elseif ($demande->getType() === TypeDemande::PRESTATION) {
                $demande->setSpecialite(null);
            }

            $entityManager->persist($demande);
            $entityManager->flush();

            $this->addFlash('success', 'Demande de rendez-vous enregistrée avec succès ! ');
            return $this->redirectToRoute('app_demande_patient', ['id' => $patient->getId()]);
        }

        return $this->render('demande/new.html.twig', [
            'demande' => $demande,
            'form' => $form,
            'patient' => $patient,
        ]);
    }

    #[Route('/{id}', name: 'app_demande_show', methods: ['GET'])]
    public function show(Demande $demande): Response
    {
        return $this->render('demande/show.html.twig', [
            'demande' => $demande,
        ]);
    }

    #[Route('/{id}/valider', name: 'app_demande_valider', methods:  ['POST'])]
    public function valider(Demande $demande, EntityManagerInterface $entityManager): Response
    {
        $demande->setStatut(StatutDemande::VALIDEE);
        $entityManager->flush();

        $this->addFlash('success', 'Demande validée avec succès !');
        return $this->redirectToRoute('app_demande_index');
    }

    #[Route('/{id}/refuser', name: 'app_demande_refuser', methods:  ['POST'])]
    public function refuser(Demande $demande, EntityManagerInterface $entityManager): Response
    {
        $demande->setStatut(StatutDemande::REFUSEE);
        $entityManager->flush();

        $this->addFlash('success', 'Demande refusée.');
        return $this->redirectToRoute('app_demande_index');
    }

    #[Route('/patient/{id}', name: 'app_demande_patient', methods: ['GET'])]
    public function listByPatient(
        int $id,
        PatientRepository $patientRepository,
        DemandeRepository $demandeRepository
    ): Response
    {
        $patient = $patientRepository->find($id);

        if (!$patient) {
            throw $this->createNotFoundException('Patient non trouvé');
        }

        return $this->render('demande/patient.html.twig', [
            'patient' => $patient,
            'demandes' => $demandeRepository->findByPatient($patient),
        ]);
    }
}

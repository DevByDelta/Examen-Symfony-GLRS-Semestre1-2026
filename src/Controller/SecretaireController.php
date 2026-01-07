<?php

namespace App\Controller;

use App\Entity\Demande;
use App\Enum\StatutDemande;
use App\Repository\DemandeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/secretaire')]
class SecretaireController extends AbstractController
{
    #[Route('', name: 'app_secretaire_index', methods: ['GET'])]
    public function index(Request $request, DemandeRepository $demandeRepository): Response
    {
        // Récupérer le filtre de statut depuis l'URL (optionnel)
        $statutFilter = $request->query->get('statut');

        if ($statutFilter && $statutFilter !== 'tous') {
            // Convertir la chaîne en enum
            $statut = StatutDemande::tryFrom($statutFilter);
            if ($statut) {
                $demandes = $demandeRepository->findByStatut($statut);
            } else {
                $demandes = $demandeRepository->findAllOrderedByDate();
            }
        } else {
            $demandes = $demandeRepository->findAllOrderedByDate();
        }

        return $this->render('secretaire/index.html.twig', [
            'demandes' => $demandes,
            'statut_filter' => $statutFilter ??  'tous',
            'statuts' => StatutDemande::cases(),
        ]);
    }

    #[Route('/demande/{id}', name: 'app_secretaire_show', methods: ['GET'])]
    public function show(Demande $demande): Response
    {
        return $this->render('secretaire/show.html.twig', [
            'demande' => $demande,
        ]);
    }

    #[Route('/demande/{id}/valider', name: 'app_secretaire_valider', methods:  ['POST'])]
    public function valider(Demande $demande, EntityManagerInterface $entityManager): Response
    {
        $demande->setStatut(StatutDemande::VALIDEE);
        $entityManager->flush();

        $this->addFlash('success', 'La demande de ' .$demande->getPatient()->getNomComplet() .' a été validée avec succès ! ');
        return $this->redirectToRoute('app_secretaire_index');
    }

    #[Route('/demande/{id}/refuser', name: 'app_secretaire_refuser', methods: ['POST'])]
    public function refuser(Demande $demande, EntityManagerInterface $entityManager): Response
    {
        $demande->setStatut(StatutDemande::REFUSEE);
        $entityManager->flush();

        $this->addFlash('warning', 'La demande de ' .$demande->getPatient()->getNomComplet() .' a été refusée.');
        return $this->redirectToRoute('app_secretaire_index');
    }

    #[Route('/demande/{id}/annuler', name: 'app_secretaire_annuler', methods: ['POST'])]
    public function annuler(Demande $demande, EntityManagerInterface $entityManager): Response
    {
        $demande->setStatut(StatutDemande:: ANNULEE);
        $entityManager->flush();

        $this->addFlash('info', 'La demande de ' .$demande->getPatient()->getNomComplet() .' a été annulée.');
        return $this->redirectToRoute('app_secretaire_index');
    }
}

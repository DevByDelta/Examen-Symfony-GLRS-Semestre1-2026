<?php

namespace App\Repository;

use App\Entity\Demande;
use App\Entity\Patient;
use App\Enum\StatutDemande;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Demande>
 */
class DemandeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Demande::class);
    }

    public function save(Demande $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Demande $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Trouve toutes les demandes d'un patient
     */
    public function findByPatient(Patient $patient): array
    {
        return $this->createQueryBuilder('d')
            ->andWhere('. = :patient')
            ->setParameter('patient', $patient)
            ->orderBy('d.dateCreation', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve les demandes par statut
     */
    public function findByStatut(StatutDemande $statut): array
    {
        return $this->createQueryBuilder('d')
            ->andWhere('d.statut = :statut')
            ->setParameter('statut', $statut)
            ->orderBy('d.dateCreation', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve les demandes en attente (pour la secrétaire)
     */
    public function findDemandesEnAttente(): array
    {
        return $this->findByStatut(StatutDemande::EN_ATTENTE);
    }

    /**
     * Trouve toutes les demandes triées par date de création (plus récentes en premier)
     */
    public function findAllOrderedByDate(): array
    {
        return $this->createQueryBuilder('d')
            ->orderBy('d. dateCreation', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Compte les demandes par statut
     */
    public function countByStatut(StatutDemande $statut): int
    {
        return $this->createQueryBuilder('d')
            ->select('COUNT(d. id)')
            ->andWhere('d.statut = :statut')
            ->setParameter('statut', $statut)
            ->getQuery()
            ->getSingleScalarResult();
    }
}

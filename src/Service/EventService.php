<?php 
namespace App\Service;

use App\Entity\Evenement;
use App\Repository\EvenementRepository;
use Doctrine\ORM\EntityManagerInterface;

class EventService
{
    private $entityManager;
    private $repository;

    public function __construct(EntityManagerInterface $entityManager, EvenementRepository $repository)
    {
        $this->entityManager = $entityManager;
        $this->repository = $repository;
    }

    // Equivalent to add() and update()
    // In Doctrine, persist() + flush() handles both. 
    // If the ID is null, it INSERTS. If ID exists, it UPDATES.
    public function save(Evenement $evenement): void
    {
        $this->entityManager->persist($evenement);
        $this->entityManager->flush();
    }

    // Equivalent to deleteById()
    public function delete(int $id): void
    {
        $evenement = $this->repository->find($id);
        if ($evenement) {
            $this->entityManager->remove($evenement);
            $this->entityManager->flush();
        }
    }

    // Equivalent to getAll() -> gets non-archived (0)
    public function getAllActive(): array
    {
        return $this->repository->findBy(['isArchived' => 0]);
    }

    // Equivalent to getAllArchieved() -> gets archived (1)
    public function getAllArchived(): array
    {
        return $this->repository->findBy(['isArchived' => 1]);
    }

    // Equivalent to archiver() and desarchiver()
    public function updateArchiveStatus(int $id, bool $status): void
    {
        $evenement = $this->repository->find($id);
        if ($evenement) {
            $evenement->setIsArchived($status);
            $this->entityManager->flush(); 
        }
    }
}

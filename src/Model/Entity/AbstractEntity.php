<?php

namespace App\Entity;

/**
 * AbstractEntity : classe mere mutualisant les champs techniques
 * communs a toutes les futures entites du projet (Commande, Produit,
 * Utilisateur, ...) : id et date de creation.
 */
abstract class AbstractEntity
{
    protected int $id;
    protected \DateTime $dateCreation;

    public function __construct()
    {
        $this->dateCreation = new \DateTime();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getDateCreation(): \DateTime
    {
        return $this->dateCreation;
    }
}

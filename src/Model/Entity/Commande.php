<?php

namespace App\Entity;

/**
 * Commande : entite metier, se concentre uniquement sur ce qui
 * lui est propre (prix, reduction). Les champs techniques (id,
 * date de creation) sont herites d'AbstractEntity.
 */
class Commande extends AbstractEntity
{
    private float $prixFinal;
    private bool $reductionAppliquee;

    public function __construct(float $prixFinal, bool $reductionAppliquee = false)
    {
        parent::__construct();

        $this->prixFinal = $prixFinal;
        $this->reductionAppliquee = $reductionAppliquee;
    }

    public function getPrixFinal(): float
    {
        return $this->prixFinal;
    }

    public function setPrixFinal(float $prixFinal): void
    {
        $this->prixFinal = $prixFinal;
    }

    public function isReductionAppliquee(): bool
    {
        return $this->reductionAppliquee;
    }

    public function setReductionAppliquee(bool $reductionAppliquee): void
    {
        $this->reductionAppliquee = $reductionAppliquee;
    }
}

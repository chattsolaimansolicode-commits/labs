<?php

declare(strict_types=1);

abstract class Annonce
{
    public function __construct(
        protected string $titre,
        protected float $prix
    ) {
    }

    abstract public function typeAnnonce(): string;

    public function afficherResume(): string
    {
        return $this->typeAnnonce() . ' : ' . $this->titre . ' - ' . $this->prix . ' MAD';
    }
}

class Maison extends Annonce
{
    public function typeAnnonce(): string
    {
        return 'Maison';
    }
}

$annonce = new Maison('Maison avec jardin', 950000);
echo $annonce->afficherResume() . PHP_EOL;

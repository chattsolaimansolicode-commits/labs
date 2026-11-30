<?php

declare(strict_types=1);

interface Annonce
{
    public function afficherDescription(): string;
}

class Maison implements Annonce
{
    public function __construct(private string $titre, private int $nombreChambres)
    {
    }

    public function afficherDescription(): string
    {
        return 'Maison « ' . $this->titre . ' » : ' . $this->nombreChambres . ' chambres.';
    }
}

class Appartement implements Annonce
{
    public function __construct(private string $titre, private int $etage)
    {
    }

    public function afficherDescription(): string
    {
        return 'Appartement « ' . $this->titre . ' » : étage ' . $this->etage . '.';
    }
}

$annonces = [
    new Maison('Maison familiale', 4),
    new Appartement('Studio centre-ville', 3),
];

foreach ($annonces as $annonce) {
    echo $annonce->afficherDescription() . PHP_EOL;
}

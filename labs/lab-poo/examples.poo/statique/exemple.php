<?php

declare(strict_types=1);

class AnnonceImmobiliere
{
    private static int $nombreAnnonces = 0;

    public function __construct(private string $titre)
    {
        self::$nombreAnnonces++;
    }

    public static function nombreCree(): int
    {
        return self::$nombreAnnonces;
    }

    public function afficherTitre(): string
    {
        return $this->titre;
    }
}

new AnnonceImmobiliere('Maison avec jardin');
new AnnonceImmobiliere('Appartement lumineux');

echo 'Annonces créées : ' . AnnonceImmobiliere::nombreCree() . PHP_EOL;

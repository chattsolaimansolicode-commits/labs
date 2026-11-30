<?php

declare(strict_types=1);

class AnnonceImmobiliere
{
    public function __construct(
        private string $titre,
        private float $prix
    ) {
        $this->modifierPrix($prix);
    }

    public function modifierPrix(float $nouveauPrix): void
    {
        if ($nouveauPrix <= 0) {
            throw new InvalidArgumentException('Le prix doit être supérieur à zéro.');
        }

        $this->prix = $nouveauPrix;
    }

    public function afficherPrix(): string
    {
        return $this->titre . ' : ' . $this->prix . ' MAD';
    }
}

$annonce = new AnnonceImmobiliere('Appartement lumineux', 720000);
echo $annonce->afficherPrix() . PHP_EOL;

try {
    $annonce->modifierPrix(0);
} catch (InvalidArgumentException $exception) {
    echo 'Erreur : ' . $exception->getMessage() . PHP_EOL;
}

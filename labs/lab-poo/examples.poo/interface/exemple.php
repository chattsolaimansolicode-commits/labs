<?php

declare(strict_types=1);

interface Publiable
{
    public function publier(): string;
}

class AnnonceImmobiliere implements Publiable
{
    public function __construct(private string $titre)
    {
    }

    public function publier(): string
    {
        return 'Annonce publiée : ' . $this->titre;
    }
}

$annonce = new AnnonceImmobiliere('Appartement lumineux');
echo $annonce->publier() . PHP_EOL;

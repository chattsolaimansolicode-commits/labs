<?php

declare(strict_types=1);

class Utilisateur
{
    public function __construct(
        protected string $nom,
        protected string $email
    ) {
    }

    public function afficherIdentite(): string
    {
        return $this->nom . ' (' . $this->email . ')';
    }
}

class Agent extends Utilisateur
{
    public function __construct(string $nom, string $email, private string $telephone)
    {
        parent::__construct($nom, $email);
    }

    public function afficherContactAgent(): string
    {
        return $this->afficherIdentite() . ' - Tél. ' . $this->telephone;
    }
}

$agent = new Agent('Samira El Amrani', 'samira@example.test', '0600000000');
echo $agent->afficherContactAgent() . PHP_EOL;

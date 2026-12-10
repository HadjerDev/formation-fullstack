<?php

declare(strict_types=1);

require_once __DIR__ . '/Client.php';
require_once __DIR__ . '/PhotoSession.php';


class Booking
{
    private Client  $client;
    private PhotoSession  $session;
    public function __construct(Client $clientInj, PhotoSession $sessionInj)
    {
        $this->client = $clientInj;
        $this->session = $sessionInj;
    }

    public function getClient() : Client
    {
        return $this->client;
    }

    public function getSession() : PhotoSession
    {
        return $this->session;
    }

    public function getTotalPrice() : float
    {
        return $this->session->getPrice();
        
    }
}
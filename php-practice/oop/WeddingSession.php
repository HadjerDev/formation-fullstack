<?php 
require_once __DIR__ . '/PhotoSession.php';

class WeddingSession extends PhotoSession
{
    public function getPrice(): float
    {
        return 800;
    }

}
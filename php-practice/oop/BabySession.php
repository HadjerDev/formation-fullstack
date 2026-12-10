<?php 
require_once __DIR__ . '/PhotoSession.php';

class BabySession extends PhotoSession
{
     public  function getPrice(): float
    {
        return 275;
    }

     public function __construct(string $name, int $duration)
    {
        $this->name = $name;
        $this->duration = $duration;
    }
} 
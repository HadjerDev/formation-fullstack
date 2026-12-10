<?php 

declare(strict_types=1);

require_once __DIR__ . '/BabySession.php';
require_once __DIR__ . '/FamilySession.php';


$familySession = new FamilySession("Family", 40);
$babySession = new BabySession("Baby" , 90);

function displaySession(PhotoSession $session): void
{
    echo $session->getName() 
    . " - " 
    . $session->getDuration() 
    . " minutes - " 
    . $session->getPrice() 
    . " CAD" 
    . PHP_EOL;
    
}

displaySession($familySession);
displaySession($babySession);
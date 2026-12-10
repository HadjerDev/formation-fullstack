<?php 

declare(strict_types=1);

require_once __DIR__ . '/BabySession.php';
require_once __DIR__ . '/FamilySession.php';
require_once __DIR__ . '/WeddingSession.php';

$familySession = new FamilySession("Family", 40);
$babySession = new BabySession("Baby" , 90);
$wedding = new WeddingSession("Wedding", 240);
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

$sessions =[$familySession, $babySession, $wedding];

foreach ($sessions as $session)
{
   displaySession($session);
}
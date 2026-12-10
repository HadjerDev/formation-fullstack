<?php 

declare(strict_types=1);

require_once __DIR__ . '/Client.php';

$client = new Client(1,"Sarah", "sarah@example.com");
echo $client->getId() . PHP_EOL;
echo $client->getName() . PHP_EOL;
echo $client->getEmail() . PHP_EOL;

$client->setName("Emma");
$client->setEmail("emma@example.com");
echo $client->getId() . PHP_EOL;
echo $client->getName() . PHP_EOL;
echo $client->getEmail() . PHP_EOL;
try{
    $client->setName("   ");
}catch(InvalidArgumentException $e ){
    echo $e->getMessage() . PHP_EOL ;
}

try{
    $client->setEmail("emmablabla");
}catch(InvalidArgumentException $e ){
    echo $e->getMessage() . PHP_EOL ;
}


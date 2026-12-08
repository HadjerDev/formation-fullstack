<?php
declare(strict_types=1);
function displayClientId(int|string $clientId): string
{
return (string)$clientId;
}

echo 'the client Id is: '.displayClientId(125).PHP_EOL; 
echo 'the client Id is: '.displayClientId("CL-2026-125").PHP_EOL;
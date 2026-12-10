<?php 
require_once __DIR__ . '/PhotoSession.php';

class FamilySession extends PhotoSession
{
    public  function getPrice(): float
    {
        return 160;
    }

}
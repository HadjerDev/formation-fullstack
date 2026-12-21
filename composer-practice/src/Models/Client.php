<?php 


namespace PhotoStudio\Models;
class Client

{
    private string $name;
    private string $email;
    public function __construct(string $name, string $email)
    {
        $this->name = $name;
        $this->email = $email;
    }

    public function displayInfo(): void
    {
        echo 
        "Name: "
        . $this->name
        . PHP_EOL
        . "Email: "
        . $this->email
        . PHP_EOL ;
    }
}
<?php

declare(strict_types=1);

class Client
{
    private int $id;
    private string $name;
    private ?string $email = null;

    public function __construct(int $id, string $name, ?string $email=null)
    {
        $this->id = $id;
        $this->setName($name); 
        $this->setEmail($email);

    }
    public function getId(): int
    {
        return $this->id;
    }

    public function getName():string
    {
        return $this->name;
    } 

    public function getEmail() : ?string
    {
        return $this->email;
    }

    public function setName(string $name) : void
    {
        $name = trim($name);
        if($name === '')
            {
                throw new InvalidArgumentException(
                    'Client name cannot be empty!'
                    );
            }
            
        $this->name = $name;
            
    }

    public function setEmail(?string $email = null) : void
    {
       

        if($email !== null && filter_var($email, FILTER_VALIDATE_EMAIL) === false)
        
        {
            throw new InvalidArgumentException(
                'Invalid email address.'
            );

        }

        $this->email = $email;
    }
    
}   

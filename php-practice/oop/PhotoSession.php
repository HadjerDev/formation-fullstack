<?php 

abstract class PhotoSession
{
    protected string $name;
    protected int $duration;

    public function __construct(string $name, int $duration)
    {
        $this->name = $name;
        $this->duration = $duration;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDuration(): int
    {
        return $this->duration;
    }

    public abstract function getPrice(): float;
}
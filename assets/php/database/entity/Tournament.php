<?php

class Tournament{

    private int $id;
    private string $name;
    private string $date;
    private int $maxPlayers;
    private string $image;
    private string $description;

    public function __construct(
        int $id,
        string $name,
        string $date,
        int $maxPlayers, 
        string $image, 
        string $description
        ){

        $this->id = $id;
        $this->name = $name;
        $this->date = $date;
        $this->maxPlayers = $maxPlayers;
        $this->image = $image;
        $this->description = $description;
    }

    public function getId(): int{
        return $this->id;
    }

    public function getName(): string{
        return $this->name;
    }
    
    public function getDate(): string{
        return $this->date;
    }

    public function getMaxPlayers(): int{
        return $this->maxPlayers;
    }

    public function getImage(): string{
        return $this->image;
    }

    public function getDescription(): string{
        return $this->description;
    }
}
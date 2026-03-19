<?php

class House
{
    //Attributs
    private string $houseName;
    private float $width;
    private float $length;
    private int $nbrFloors;

    public function __construct(string $houseName, float $width, float $length, int $nbrFloors = 1) 
    {
        $this->houseName = $houseName;
        $this->width = $width;
        $this->length = $length;
        $this->nbrFloors = $nbrFloors;
    }

    //Getters et Setters
    public function getHouseName(): string {
        return $this->houseName;
    } 

    public function setHouseName(string $houseName): void {
        $this->houseName = $houseName;
    }

    public function getwidth(): float {
        return $this->width;
    } 

    public function setwidth(float $width): void {
        $this->width = $width;
    } 

    public function getLength(): float {
        return $this->length;
    }

    public function setLength(float $length): void {
        $this->length = $length;
    }
    public function getNbrFloors(): int {
        return $this->nbrFloors;
    }

    public function setNbrFloors(int $nbrFloors): void {
        $this->nbrFloors = $nbrFloors;
    }

    
    //Méthode 
    public function perimeter(): float {
        return ($this->length * 2 ) + ($this->width *2);
    }

    public function surface(): float {
        return $this->length * $this->width * $this->nbrFloors;
    }
}

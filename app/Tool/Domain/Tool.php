<?php

namespace App\Tool\Domain;

class Tool
{
    protected ?string $id;
    protected string $name;
    protected string $description;

    /**
     * Create a new class instance.
     */
    public function __construct(
        ?string $id = '0',
        string $name,
        string $description
    ) {
        if (strlen($name) < 5) {
            throw new \Exception('The name must be at least 5 characters long.');
        }

        if (strlen($description) > 100) {
            throw new \Exception('The description must not exceed 100 characters.');
        }

        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
    }

    function getId(): ?string
    {
        return $this->id;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
        ];
    }
}

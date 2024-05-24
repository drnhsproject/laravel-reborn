<?php

namespace App\Tool\DTO;

class ToolDTO
{
    private $id;
    private $name;
    private $description;

    /**
     * Create a new class instance.
     */
    public function __construct(
        string $id = null,
        string $name,
        string $description
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
    }

    public static function toDto($request)
    {
        return new self(
            $request->input('id'),
            $request->input('name'),
            $request->input('description')
        );
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }
}

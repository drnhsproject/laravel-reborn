<?php

namespace App\Tool;

use App\Tool\Domain\Tool as DomainTool;
use App\Tool\Tool;

class ToolRepositoryImpl implements ToolRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function add(DomainTool $tool)
    {
        $this->validateTool($tool);

        $toolArray = $tool->toArray();
        $save = Tool::create($toolArray);

        return $save;
    }

    public function edit(DomainTool $tool)
    {
        $toolArray = [
            'name' => $tool->getName(),
            'description' => $tool->getDescription()
        ];

        $id = $tool->getId();

        $update = Tool::where('id', '=', $id)
            ->update($toolArray);

        return $update;
    }

    public function getById(string $id)
    {
        $entry = Tool::findOrFail($id);
        return $entry;
    }

    private function validateTool(DomainTool $tool)
    {
        if (strlen($tool->getName()) < 5) {
            throw new \Exception('The name must be at least 5 characters long.');
        }

        if (strlen($tool->getDescription()) > 100) {
            throw new \Exception('The description must not exceed 100 characters.');
        }

        if (!preg_match('/^[a-zA-Z0-9\s]+$/', $tool->getName())) {
            throw new \Exception('The name can only contain alphanumeric characters and spaces.');
        }
    }
}

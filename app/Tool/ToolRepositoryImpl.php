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

    public function add(DomainTool $tool): Tool
    {
        $toolArray = $tool->toArray();

        $save = Tool::create($toolArray);

        return $save;
    }

    public function edit(DomainTool $tool, string $id): Tool
    {
        $entry = $this->getById($id);

        if (!$entry) {
            return response()->json([
                'message' => 'Not Found',
            ], 404);
        }

        $toolArray = $tool->toArray();

        $entry->update($toolArray);

        return $entry;
    }

    public function getById(string $id)
    {
        $entry = Tool::findOrFail($id);
        return $entry;
    }
}

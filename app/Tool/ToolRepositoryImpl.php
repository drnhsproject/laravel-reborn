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
        $toolArray = $tool->toArray();
        $save = Tool::create($toolArray);

        return $save;
    }

    public function edit(DomainTool $tool)
    {

        $toolArray = $tool->toArray();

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
}

<?php

namespace bc\Tool;

use bc\Tool\Domain\Tool as DomainTool;
use bc\Tool\Tool;
use Illuminate\Support\Facades\DB;

class ToolRepositoryImpl implements ToolRepositoryInterface
{
    public function add(DomainTool $tool): Tool
    {
        $toolArray = $tool->toArray();

        $save = Tool::create($toolArray);

        return $save;
    }

    public function edit(DomainTool $tool, string $id): Tool
    {
        $entry = Tool::find($id);

        if (!$entry) {
            return response()->json([
                'message' => 'Not Found',
            ], 404);
        }

        $entry->save($tool->toArray());
        return $entry;
    }

    public function getById(string $id)
    {
        return Tool::where('id', $id)->first();

        return $entry;
    }
}

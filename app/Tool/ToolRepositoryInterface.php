<?php

namespace App\Tool;

use App\Tool\Domain\Tool;

interface ToolRepositoryInterface
{
    public function add(Tool $tool);
    public function edit(Tool $tool);
    public function getById(string $id);
}

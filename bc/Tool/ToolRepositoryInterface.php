<?php

namespace Bc\Tool;

use Bc\Tool\Domain\Tool;

interface ToolRepositoryInterface
{
    public function add(Tool $tool);
    public function edit(Tool $tool, string $id);
    public function getById(string $id);
}

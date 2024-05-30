<?php

namespace App\Tool\Services;

use App\Tool\Tool;

class GetAll
{
    /**
     * Create a new class instance.
     */
    protected Tool $model;

    public function __construct(Tool $model)
    {
        $this->model = $model;
    }

    public function handle(): Tool
    {
        $query = $this->model
            ->orderByDesc('id')
            ->get();

        return $query;
    }
}

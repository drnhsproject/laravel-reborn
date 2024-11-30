<?php

namespace bc\Tool\Services;

use bc\Tool\Tool;
use Illuminate\Database\Eloquent\Collection;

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

    public function handle(): Collection
    {
        $query = $this->model
            ->orderByDesc('id')
            ->get();

        return $query;
    }
}

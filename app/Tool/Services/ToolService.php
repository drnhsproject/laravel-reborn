<?php

namespace App\Tool\Services;

use App\Tool\Domain\Tool;
use App\Tool\Tool as ToolTool;
use App\Tool\ToolRepositoryInterface;

class ToolService
{
    protected $repository;
    protected $model;

    /**
     * Create a new class instance.
     */
    public function __construct(
        ToolRepositoryInterface $repository,
        ToolTool $model,
    ) {
        $this->repository = $repository;
        $this->model = $model;
    }

    public function add(Tool $tool)
    {
        return $this->repository
            ->add($tool);
    }

    public function edit(Tool $tool)
    {
        return $this->repository
            ->edit($tool);
    }

    public function getById(string $id)
    {
        return $this->repository->getById($id);
    }

    public function getAll()
    {
        $query = $this->model
            ->orderByDesc('id')
            ->get();

        return $query;
    }

    public function softDelete(string $id)
    {
        $entry = $this->getById($id);

        if (!$entry) {
            return response()->json([
                'message' => 'Data not found'
            ], 404);
        }

        $entry->delete();

        return $entry;
    }
}

<?php

namespace App\Tool\Services;

use App\Tool\Domain\Tool;
use App\Tool\ToolRepositoryInterface;

class BuyCommand
{
    private string $name;
    private string $description;

    public function __construct(string $name, string $description)
    {
        $this->name = $name;
        $this->description = $description;
    }

    public function asTool(): Tool
    {
        //validasi khusus pembelian sesuai rule bisnis pembelian
        return new Tool(
            '0',
            $this->name,
            $this->description
        );
    }
}
class ToolService
{
    protected ToolRepositoryInterface $repository;

    /**
     * Create a new class instance.
     */
    public function __construct(
        ToolRepositoryInterface $repository,
    ) {
        $this->repository = $repository;
    }

    public function buy(BuyCommand $command)
    {
        $tool = $command->asTool();

        return $this->repository
            ->add($tool);
    }

    public function getById(string $id)
    {
        return $this->repository->getById($id);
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

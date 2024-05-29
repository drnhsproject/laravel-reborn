<?php

namespace App\Tool\Services;

use App\Tool\Domain\Tool;
use App\Tool\ToolRepositoryInterface;

class ChangeInfoCommand
{
    private string $id;
    private string $name;
    private string $description;

    public function __construct(
        string $id,
        string $name,
        string $description
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
    }

    public function asInfoTool()
    {
        //validasi khusus pembelian sesuai rule bisnis pembelian
        return new Tool(
            $this->id,
            $this->name,
            $this->description
        );
    }
}

class ChangeInfoTool
{
    /**
     * Create a new class instance.
     */
    private ToolRepositoryInterface $repository;

    public function __construct(ToolRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(ChangeInfoCommand $command)
    {
        $infoTool = $command->asInfoTool();

        return $this->repository
            ->edit($infoTool);
    }
}

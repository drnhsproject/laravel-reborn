<?php

namespace App\Tool\Services;

use App\Tool\Domain\Tool;
use App\Tool\DTO\ToolDTO;
use App\Tool\Tool as ToolModel;
use App\Tool\ToolRepositoryInterface;

class ChangeInfoCommand
{
    private ToolDTO $toolDto;

    public function __construct(
        ToolDTO $toolDTO
    ) {
        $this->toolDto = $toolDTO;
    }

    public function asInfoTool(): Tool
    {
        //validasi khusus pembelian sesuai rule bisnis pembelian
        return new Tool(
            $this->toolDto->getId(),
            $this->toolDto->getName(),
            $this->toolDto->getDescription()
        );
    }
}

class ChangeInfoTool
{
    /**
     * Create a new class instance.
     */
    private ToolRepositoryInterface $repository;
    private string $id;

    public function __construct(
        ToolRepositoryInterface $repository,
        string $id
    ) {
        $this->repository = $repository;
        $this->id = $id;
    }

    public function handle(ChangeInfoCommand $command): ToolModel
    {
        $infoTool = $command->asInfoTool();

        return $this->repository
            ->edit($infoTool, $this->id);
    }
}

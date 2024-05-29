<?php

namespace App\Tool;

use App\Http\Controllers\Controller;
use App\Tool\DTO\ToolDTO;
use App\Tool\Request\ToolValidationRequest;
use App\Tool\Services\BuyCommand;
use App\Tool\Services\ChangeInfoCommand as ServicesChangeInfoCommand;
use App\Tool\Services\ChangeInfoTool;
use App\Tool\Services\GetAll;
use App\Tool\Services\ToolService;
use App\Tool\Tool;
use Illuminate\Http\Request;

class ToolController extends Controller
{
    protected $toolService;
    protected Tool $model;
    protected ToolRepositoryInterface $toolRepositoryInterface;

    public function __construct(
        ToolService $toolService,
        Tool $model,
        ToolRepositoryInterface $toolRepositoryInterface
    ) {
        $this->toolService = $toolService;
        $this->model = $model;
        $this->toolRepositoryInterface = $toolRepositoryInterface;
    }

    public function index()
    {
        try {
            $entries = (new GetAll($this->model))->handle();
            $count = $entries->count();

            return response()->json([
                'message' => 'Data Tool Retrieved',
                'data' => $entries,
                'count' => $count
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $dataToDto = ToolDTO::toDto($request);
            $name = $dataToDto->getName();
            $desc = $dataToDto->getDescription();

            $entry = $this->toolService
                ->buy(new BuyCommand(
                    $name,
                    $desc
                ));

            return response()->json([
                'message' => 'Tool created successfully',
                'data' => $entry
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function show(string $id)
    {
        try {
            $entry = $this->toolService->getById($id);

            return response()->json([
                'message' => 'Data Retrieved',
                'data' => $entry,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function update(ToolValidationRequest $request, string $id)
    {
        try {
            $entry = $this->toolService->getById($id);

            if (!$entry) {
                return response()->json([
                    'message' => 'Not Found',
                ], 404);
            }

            $toDto = ToolDTO::toDto($request);

            $id = $toDto->getId();
            $name = $toDto->getName();
            $desc = $toDto->getDescription();

            (new ChangeInfoTool($this->toolRepositoryInterface))
                ->handle(new ServicesChangeInfoCommand($id, $name, $desc));

            return response()->json([
                'message' => 'Tool Updated',
            ], 200);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function softDelete(string $id)
    {
        try {
            $entry = $this->toolService->softDelete($id);

            if (!$entry) {
                return response()->json([
                    'message' => 'Data not found'
                ], 404);
            }

            return response()->json([
                'message' => 'Data Deleted'
            ], 200);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}

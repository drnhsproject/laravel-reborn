<?php

namespace App\Tool;

use App\Http\Controllers\Controller;
use App\Services\ApiResponse;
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
    protected ApiResponse $response;

    public function __construct(
        ToolService $toolService,
        Tool $model,
        ToolRepositoryInterface $toolRepositoryInterface,
        ApiResponse $response
    ) {
        $this->toolService = $toolService;
        $this->model = $model;
        $this->toolRepositoryInterface = $toolRepositoryInterface;
        $this->response = $response;
    }

    public function index()
    {
        try {
            $entries = (new GetAll($this->model))->handle();
            $count = $entries->count();

            return $this->response->success(
                'Data Tool Retrieved',
                200,
                $entries,
                $count,
            );
        } catch (\Exception $e) {
            return $this->response->error($e->getMessage());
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

            $count = is_countable($entry) ? $entry->count() : ($entry ? 1 : 0);

            return $this->response->success(
                'Data Tool Retrieved',
                201,
                $entry,
                $count
            );
        } catch (\Exception $e) {
            return $this->response->error($e->getMessage());
        }
    }

    public function show(string $id)
    {
        try {
            $entry = $this->toolService->getById($id);
            $count = is_countable($entry) ? $entry->count() : ($entry ? 1 : 0);

            return $this->response->success(
                'Data Tool Retrieved',
                200,
                $entry,
                $count
            );
        } catch (\Exception $e) {
            return $this->response->error($e->getMessage());
        }
    }

    public function update(ToolValidationRequest $request, string $id)
    {
        try {
            $toDto = ToolDTO::toDto($request);

            $entry = (new ChangeInfoTool($this->toolRepositoryInterface, $id))
                ->handle(new ServicesChangeInfoCommand($toDto));

            $count = is_countable($entry) ? $entry->count() : ($entry ? 1 : 0);

            return $this->response->success(
                'Data Tool Updated',
                200,
                $entry,
                $count
            );
        } catch (\Exception $e) {
            return $this->response->error($e->getMessage());
        }
    }

    public function softDelete(string $id)
    {
        try {
            $entry = $this->toolService->softDelete($id);

            $count = is_countable($entry) ? $entry->count() : ($entry ? 1 : 0);

            if (!$entry) {
                return response()->json([
                    'message' => 'Data not found'
                ], 404);
            }

            return $this->response->success(
                'Data Tool Deleted',
                200,
                $entry,
                $count
            );
        } catch (\Exception $e) {
            return $this->response->error($e->getMessage());
        }
    }
}

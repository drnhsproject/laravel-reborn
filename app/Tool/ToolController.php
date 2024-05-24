<?php

namespace App\Tool;

use App\Http\Controllers\Controller;
use App\Tool\Domain\Tool;
use App\Tool\DTO\ToolDTO;
use App\Tool\Request\ToolValidationRequest;
use App\Tool\Services\ToolService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ToolController extends Controller
{
    protected $toolService;

    public function __construct(ToolService $toolService)
    {
        $this->toolService = $toolService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $entries = $this->toolService->getAll();
            $count = $entries->count();

            return response()->json([
                'message' => 'Tool created successfully',
                'data' => $entries,
                'count' => $count
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $dataToDto = ToolDTO::toDto($request);
            $tool = new Tool(
                null,
                $dataToDto->getName(),
                $dataToDto->getDescription()
            );

            $entry = $this->toolService
                ->add($tool);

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

    /**
     * Display the specified resource.
     */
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

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        dd('edit');
    }

    /**
     * Update the specified resource in storage.
     */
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
            $tool = new Tool(
                $id,
                $toDto->getName(),
                $toDto->getDescription()
            );

            $this->toolService
                ->edit($tool);

            return response()->json([
                'message' => 'Tool Updated',
            ], 200);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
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

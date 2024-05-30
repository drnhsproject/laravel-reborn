<?php

namespace App\Services;

class ApiResponse
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function success(
        $message = 'Operation Successful',
        $code = 200,
        $data = null,
        $count = 0,
    ) {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'count' => $count,
        ], $code);
    }

    public function error($message = 'Operation Failed', $code = 500)
    {
        return response()->json([
            'error' => true,
            'message' => $message,
        ], $code);
    }
}

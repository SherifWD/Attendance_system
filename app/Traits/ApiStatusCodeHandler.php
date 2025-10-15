<?php 

namespace App\Traits ;


trait ApiStatusCodeHandler
{
    protected function success($message, $data = [], $status = 200)
    {
        return response([
            'status' => 'success',
            'data' => $data,
            'message' => $message,
        ], $status);
    }

    protected function failure($message, $status = 422)
    {
        return response([
            'status' => 'error',
            'message' => $message,
        ], $status);
    }
}

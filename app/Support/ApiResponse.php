<?php

namespace App\Support;

class ApiResponse
{
    /**
     * Return a success response
     *
     * @param mixed $data
     * @param string $message
     * @param int $code
     * @return \Illuminate\Http\JsonResponse
     */
    public static function success($data = null, $message = 'Request successful', $code = 200, $recordTotal = null)
    {
        if ($recordTotal === null) {
            if (is_array($data) && isset($data['items'], $data['next_cursor'])) {
                // If it's our custom paginated array structure, the total items in this page
                $recordTotal = count($data['items']);
            } else {
                $recordTotal = $data instanceof \Illuminate\Support\Collection ? $data->count() : (is_countable($data) ? count($data) : 0);
            }
        }

        return response()->json([
            'success'       => true,
            'message'       => $message,
            'recordTotal'   => $recordTotal,
            'data'          => $data
        ], $code);
    }

    /**
     * Return an error response
     *
     * @param int $code
     * @param string $message
     * @param string|null $description
     * @return \Illuminate\Http\JsonResponse
     */
    public static function error($code, $message, $description = null)
    {
        return response()->json([
            'success' => false,
            'error' => [
                'code' => $code,
                'message' => $message,
                'description' => $description
            ]
        ], $code);
    }

    /**
     * Return a not found response
     *
     * @param string $resource
     * @return \Illuminate\Http\JsonResponse
     */
    public static function notFound($message)
    {
        return self::error(404, $message);
    }

    /**
     * Return a validation error response
     *
     * @param array $errors
     * @return \Illuminate\Http\JsonResponse
     */
    public static function validationError($errors)
    {
        return response()->json([
            'success' => false,
            'error' => [
                'code' => 422,
                'message' => 'Validation error',
                'errors' => $errors
            ]
        ], 422);
    }

    /**
     * Return an unauthorized response
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public static function unauthorized($message)
    {
        return self::error(401, 'Unauthorized', $message);
    }

    /**
     * Return a forbidden response
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public static function forbidden()
    {
        return self::error(403, 'Forbidden', 'You do not have the required permissions.');
    }

    /**
     * Return a server error response
     *
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function serverError($message = 'Something went wrong')
    {
        return self::error(500, 'Server Error', $message);
    }
}

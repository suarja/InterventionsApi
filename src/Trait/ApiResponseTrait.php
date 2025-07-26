<?php

namespace App\Trait;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

trait ApiResponseTrait
{
    /**
     * Create a successful API response with standardized format
     *
     * @param mixed $data The data to include in the response
     * @param array $meta Additional metadata to include
     * @param int $status HTTP status code
     * @return JsonResponse
     */
    protected function apiSuccess(
        mixed $data = null, 
        array $meta = [], 
        int $status = Response::HTTP_OK
    ): JsonResponse {
        $response = [
            'data' => $data,
            'meta' => array_merge([
                'success' => true,
                'timestamp' => (new \DateTime())->format(\DateTime::ATOM)
            ], $meta)
        ];

        return new JsonResponse($response, $status);
    }

    /**
     * Create a successful API response with Symfony serialization context
     *
     * @param mixed $data The data to serialize and include in the response
     * @param array $meta Additional metadata to include
     * @param array $context Serialization context (e.g., groups, attributes)
     * @param int $status HTTP status code
     * @return JsonResponse
     */
    protected function apiSuccessWithSerialization(
        mixed $data = null, 
        array $meta = [], 
        array $context = [], 
        int $status = Response::HTTP_OK
    ): JsonResponse {
        $responseData = [
            'data' => $data,
            'meta' => array_merge([
                'success' => true,
                'timestamp' => (new \DateTime())->format(\DateTime::ATOM)
            ], $meta)
        ];

        // Use Symfony's json() method which handles serialization context
        return $this->json($responseData, $status, [], $context);
    }

    /**
     * Create an error API response with standardized format
     *
     * @param string $code Error code for client identification
     * @param string $message Human-readable error message
     * @param array $details Additional error details or validation errors
     * @param int $status HTTP status code
     * @return JsonResponse
     */
    protected function apiError(
        string $code, 
        string $message, 
        array $details = [], 
        int $status = Response::HTTP_BAD_REQUEST
    ): JsonResponse {
        $response = [
            'data' => null,
            'meta' => [
                'success' => false,
                'timestamp' => (new \DateTime())->format(\DateTime::ATOM)
            ],
            'error' => [
                'code' => $code,
                'message' => $message,
                'details' => $details
            ]
        ];

        return new JsonResponse($response, $status);
    }
}

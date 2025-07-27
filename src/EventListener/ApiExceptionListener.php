<?php

namespace App\EventListener;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;

class ApiExceptionListener
{
    public function onKernelException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();
        $request = $event->getRequest();

        // Only handle API routes
        if (!str_starts_with($request->getPathInfo(), '/api')) {
            return;
        }

        $response = $this->createErrorResponse($exception);
        $event->setResponse($response);
    }

    private function createErrorResponse(\Throwable $exception): JsonResponse
    {
        $data = [
            'data' => null,
            'meta' => [
                'success' => false,
                'timestamp' => (new \DateTime())->format(\DateTime::ATOM),
            ],
            'error' => [
                'code' => $this->getErrorCode($exception),
                'message' => $this->getErrorMessage($exception),
                'details' => [],
            ],
        ];

        $statusCode = $this->getStatusCode($exception);

        return new JsonResponse($data, $statusCode, [
            'X-API-Documentation' => '/api/docs',
        ]);
    }

    private function getErrorCode(\Throwable $exception): string
    {
        return match (true) {
            $exception instanceof BadCredentialsException => 'AUTHENTICATION_FAILED',
            $exception instanceof AuthenticationException => 'AUTHENTICATION_FAILED',
            $exception instanceof AccessDeniedException => 'ACCESS_DENIED',
            $exception instanceof NotFoundHttpException => 'NOT_FOUND',
            $exception instanceof AccessDeniedHttpException => 'FORBIDDEN',
            $exception instanceof HttpException => 'BAD_REQUEST',
            default => 'INTERNAL_ERROR',
        };
    }

    private function getErrorMessage(\Throwable $exception): string
    {
        return match (true) {
            $exception instanceof BadCredentialsException => 'Authentication required. Provide a valid Authorization header with Bearer token',
            $exception instanceof AuthenticationException => 'Authentication required. Provide a valid Authorization header with Bearer token',
            $exception instanceof AccessDeniedException => 'Access denied. Check your API token permissions',
            $exception instanceof NotFoundHttpException => 'Resource not found',
            $exception instanceof AccessDeniedHttpException => 'Access denied',
            $exception instanceof HttpException => $exception->getMessage(),
            default => 'An unexpected error occurred',
        };
    }

    private function getStatusCode(\Throwable $exception): int
    {
        return match (true) {
            $exception instanceof BadCredentialsException => 401,
            $exception instanceof AuthenticationException => 401,
            $exception instanceof AccessDeniedException => 403,
            $exception instanceof HttpException => $exception->getStatusCode(),
            default => 500,
        };
    }
}

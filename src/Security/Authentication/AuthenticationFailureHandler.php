<?php

namespace App\Security\Authentication;

use App\Trait\ApiResponseTrait;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Http\Authentication\AuthenticationFailureHandlerInterface;

class AuthenticationFailureHandler implements AuthenticationFailureHandlerInterface
{
    use ApiResponseTrait;

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): Response
    {
        return $this->apiError(
            'AUTHENTICATION_FAILURE',
            $exception->getMessage(),
            [
                'hint' => 'Contact support to obtain a api access token',
            ],
            Response::HTTP_UNAUTHORIZED
        );
    }
}

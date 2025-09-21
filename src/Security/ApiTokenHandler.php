<?php

namespace App\Security;

use App\Repository\UserRepository;
use App\Service\JWTService;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Http\AccessToken\AccessTokenHandlerInterface;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;

readonly class ApiTokenHandler implements AccessTokenHandlerInterface
{
    public function __construct(
        private UserRepository $userRepository,
        private JWTService $jwtService,
    ) {
    }

    public function getUserBadgeFrom(string $accessToken): UserBadge
    {
        $isValid = $this->jwtService->verifyJWS($this->jwtService->unserializeJWT($accessToken));
        if (!$isValid) {
            throw new BadCredentialsException('Token invalid');
        }

        $jws = $this->jwtService->unserializeJWT($accessToken);
        if ($this->jwtService->JWSExpires($jws) < new \DateTime()) {
            throw new BadCredentialsException('Token expired');
        }

        $payload = json_decode($jws->getPayload(), true);
        $user = $this->userRepository->findOneBy(['email' => $payload['sub']]);
        if (!$user) {
            throw new BadCredentialsException('User not found');
        }

        return new UserBadge($user->getUserIdentifier());
    }
}

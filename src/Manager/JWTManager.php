<?php

namespace App\Manager;

use App\Entity\RefreshToken;
use App\Entity\User;
use App\Service\JWTService;

final class JWTManager
{
    public function generateTokens(
        JWTService $jwtService,
        User $user,
    ) {
        $jws = $this->jwtService->generateJWS($user);
        $rt = $this->jwtService->createRT($user);

        $this->entityManager->persist($rt);
        $this->entityManager->flush();

        return [
            'token' => $this->jwtService->serializeJWS($jws),
            'token_expires' => $this->jwtService->JWSExpires($jws)->format('U'),
            'refresh_token' => $rt->getToken(),
            'refresh_expires' => $rt->getExpires()->format('U'),
        ];
    }

    public function refreshTokens(
        JWTService $jwtService,
        string $refreshToken,
    ) {
        $oldRt = $this->entityManager->getRepository(RefreshToken::class)->findOneBy(['token' => $refreshToken]);

        if (!$oldRt) {
            throw new \RuntimeException('non-existent token');
        }

        if ($oldRt->isExpired()) {
            throw new \RuntimeException('expired token');
        }

        $user = $oldRt->getUser();
        if (!$user) {
            throw new \RuntimeException('user not found');
        }

        // Invalidate old refresh token
        $this->entityManager->remove($oldRt);

        return $this->generateTokens($jwtService, $user);
    }
}

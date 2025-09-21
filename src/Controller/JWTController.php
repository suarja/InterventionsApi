<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\RefreshTokenRepository;
use App\Service\JWTService;
use Doctrine\ORM\EntityManagerInterface;
use Jose\Component\Core\JWKSet;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
class JWTController extends AbstractController
{
    public function __construct(
        private readonly JWTService $jwtService,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    #[Route('/.well-known/jwks.json', name: 'jwt_jwks', methods: ['GET'])]
    public function jwks(JWKSet $userSigPubKeySet)
    {
        return $this->json($userSigPubKeySet);
    }

    #[Route('/request/{id}', name: 'jwt_request', methods: ['GET'])]
    public function request(User $user)
    {
        // Unhandled error if user has already a RT ?
        $jws = $this->jwtService->generateJWS($user);
        $rt = $this->jwtService->createRT($user);

        $this->entityManager->persist($rt);
        $this->entityManager->flush();

        return $this->json([
            'token' => $this->jwtService->serializeJWS($jws),
            'token_expires' => $this->jwtService->JWSExpires($jws)->format('U'),
            'refresh_token' => $rt->getToken(),
            'refresh_expires' => $rt->getExpires()->format('U'),
        ]);
    }

    #[Route('/refresh', name: 'jwt_refresh', methods: ['POST'])]
    public function refresh(Request $request, RefreshTokenRepository $repo)
    {
        try {
            $body = json_decode($request->getContent(), true);
            $token = $body['refresh_token'];
        } catch (\Throwable $th) {
            return new Response('Bad request', 400);
        }

        $oldRt = $this->entityManager->getRepository('App\Entity\RefreshToken')->findOneBy(['token' => $token]);

        if (!$oldRt) {
            return new Response('non-existent token', 404);
        }

        if ($oldRt->getExpires() < new \DateTime('now')) {
            return new Response('Token expired', 400);
        }

        $user = $oldRt->getUser();

        $jws = $this->jwtService->generateJWS($user);
        $newRt = $this->jwtService->createRT($user);

        $oldRt->setExpires($newRt->getExpires())->setToken($newRt->getToken());
        $user->setRefreshToken($oldRt);

        $this->entityManager->persist($oldRt);
        $this->entityManager->flush();

        return $this->json([
            'token' => $this->jwtService->serializeJWS($jws),
            'token_expires' => $this->jwtService->JWSExpires($jws)->format('U'),
            'refresh_token' => $newRt->getToken(),
            'refresh_expires' => $newRt->getExpires()->format('U'),
        ]);
    }
}

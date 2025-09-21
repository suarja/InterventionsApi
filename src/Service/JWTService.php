<?php

namespace App\Service;

use App\Entity\RefreshToken;
use App\Entity\User;
use Jose\Component\Core\JWK;
use Jose\Component\Core\JWKSet;
use Jose\Component\Signature\JWS;
use Jose\Component\Signature\JWSBuilder;
use Jose\Component\Signature\JWSVerifier;
use Jose\Component\Signature\Serializer\CompactSerializer;

class JWTService
{
    private const ALG = 'ES256';
    private readonly JWSBuilder $builder;
    private readonly JWSVerifier $verifier;
    private readonly CompactSerializer $serializer;

    public function __construct(
        private readonly JWK $userSigPrivKey,
        private readonly JWKSet $userSigPubKeySet,
        JWSBuilder $builderJwsBuilder,
        JWSVerifier $verifierJwsVerifier,
    ) {
        $this->builder = $builderJwsBuilder;
        $this->verifier = $verifierJwsVerifier;
        $this->serializer = new CompactSerializer();
    }

    public function generateJWS(User $user): JWS
    {
        $claims = [
            'sub' => $user->getEmail(),
            'data' => [
                // This array is where you can store some signed information about the user
                'email' => $user->getEmail(),
            ],
            'iat' => time(),
            'exp' => time() + 3600, // This decides the JWT TTL,
        ];

        $jws = $this->builder->create()
            ->withPayload(json_encode($claims))
            ->addSignature($this->userSigPrivKey, [
                'alg' => self::ALG,
                'kid' => $this->userSigPrivKey->get('kid'),
            ])
            ->build();

        return $jws;
    }

    public function createRT(User $user)
    {
        $token = bin2hex(random_bytes(64));

        $rt = (new RefreshToken())
            ->setUser($user)
            ->setToken($token)
            ->setExpires((new \DateTime())->modify('+30 days')) // This decides the RT TTL
            ->setIssued(new \DateTime());

        return $rt;
    }

    public function generateJWT(User $user): string
    {
        $jws = $this->generateJWS($user);

        return $this->serializeJWS($jws);
    }

    public function verifyJWS(JWS $jws): bool
    {
        $valid = $this->verifier->verifyWithKeySet($jws, $this->userSigPubKeySet, 0);

        return $valid;
    }

    public function JWSExpires(JWS $jws): \DateTime
    {
        $payload = json_decode($jws->getPayload(), true);

        return date_create_from_format('U', $payload['exp']);
    }

    public function serializeJWS(JWS $jws): string
    {
        return $this->serializer->serialize($jws);
    }

    public function unserializeJWT(string $JWT): JWS
    {
        return $this->serializer->unserialize($JWT);
    }
}

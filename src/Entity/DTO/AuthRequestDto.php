<?php

namespace App\Entity\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class AuthRequestDto
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Email]
        public readonly string $email,

        #[Assert\NotBlank]
        #[Assert\PasswordStrength]
        public readonly string $password,
    ) {
    }
}

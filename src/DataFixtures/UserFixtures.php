<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        // Create test user
        $user = new User();
        $user->setEmail('api@example.com');
        $user->setRoles(['ROLE_USER']);

        // Hash password
        $hashedPassword = $this->passwordHasher->hashPassword(
            $user,
            'test123'
        );
        $user->setPassword($hashedPassword);

        // Generate API token
        $user->generateApiToken();

        $manager->persist($user);
        $manager->flush();

        // Output token for testing
        echo "\nAPI User created:\n";
        echo "Email: api@example.com\n";
        echo "Password: test123\n";
        echo 'API Token: '.$user->getApiToken()."\n\n";
    }
}

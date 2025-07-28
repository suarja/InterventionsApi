<?php

namespace App\Command;

use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:user:generate-token',
    description: 'Generate a new API token for an existing user',
)]
class GenerateUserTokenCommand extends Command
{
    public function __construct(
        private UserRepository $userRepository,
        private EntityManagerInterface $entityManager,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('email', InputArgument::REQUIRED, 'User email address')
            ->setHelp('This command generates a new API token for an existing user.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $email = $input->getArgument('email');

        $user = $this->userRepository->findOneBy(['email' => $email]);

        if (!$user) {
            $io->error(sprintf('User with email "%s" not found. Did you run "php bin/console doctrine:fixtures:load" to create test users? (default email: api@example.com). Also you can add an user to the database using adminer (http://localhost:8000/adminer.php)', $email));
            $io->note('Run "php bin/console doctrine:fixtures:load" to create test users.');

            return Command::FAILURE;
        }

        // Generate new token
        $user->generateApiToken();
        $this->entityManager->flush();

        $io->success('New API token generated successfully!');
        $io->table(
            ['Email', 'API Token'],
            [[$user->getEmail(), $user->getApiToken()]]
        );

        $io->section('Usage example:');
        $io->text(sprintf(
            'curl -H "Authorization: Bearer %s" http://localhost:8000/api/interventions',
            $user->getApiToken()
        ));

        return Command::SUCCESS;
    }
}

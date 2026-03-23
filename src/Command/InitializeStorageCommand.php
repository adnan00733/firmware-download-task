<?php

namespace App\Command;

use App\Service\SoftwareVersionRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\HttpKernel\KernelInterface;

#[AsCommand(name: 'app:storage:init', description: 'Initializes the writable software versions data file.')]
class InitializeStorageCommand extends Command
{
    public function __construct(
        private readonly SoftwareVersionRepository $repository,
        private readonly KernelInterface $kernel,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->repository->initializeStorage();

        $sessionDir = $this->kernel->getProjectDir() . '/var/sessions/' . $this->kernel->getEnvironment();
        if (!is_dir($sessionDir)) {
            mkdir($sessionDir, 0777, true);
        }

        $output->writeln('Storage initialized at var/data/softwareversions.json');

        return Command::SUCCESS;
    }
}

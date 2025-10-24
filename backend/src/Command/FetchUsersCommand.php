<?php

namespace App\Command;

use App\Service\ApiService;
use App\Service\EtlService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:fetch-users',
    description: 'Fetch users data from API and process ETL',
)]
class FetchUsersCommand extends Command
{
    private $apiService;
    private $etlService;

    public function __construct(ApiService $apiService, EtlService $etlService)
    {
        parent::__construct();
        $this->apiService = $apiService;
        $this->etlService = $etlService;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        try {
            $io->info('Fetching users from API...');
            $data = $this->apiService->fetchUsers();
            
            $io->info('Processing ETL...');
            $processHeader = $this->etlService->processData($data);
            
            $status = $processHeader->isUploadedToSftp() ? 'uploaded to SFTP' : 'pending SFTP upload';
            
            $io->success(sprintf(
                'Process completed successfully. Files created: %s, %s, %s (%s)',
                $processHeader->getRawDataFile(),
                $processHeader->getEtlFile(),
                $processHeader->getSummaryFile(),
                $status
            ));

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $io->error($e->getMessage());
            return Command::FAILURE;
        }
    }
}
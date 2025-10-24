<?php

namespace App\Service;

use App\Entity\ProcessHeader;
use App\Entity\User;
use App\Entity\UserSummary;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class EtlService
{
    private $entityManager;
    private $params;
    private $projectDir;
    private $sftpService;

    public function __construct(
        EntityManagerInterface $entityManager,
        ParameterBagInterface $params,
        string $projectDir,
        SftpService $sftpService
    ) {
        $this->entityManager = $entityManager;
        $this->params = $params;
        $this->projectDir = $projectDir;
        $this->sftpService = $sftpService;
    }

    public function processData(array $data): ProcessHeader
    {
        $date = new \DateTimeImmutable();
        $dateStr = $date->format('Ymd');
        
        // Crear directorio de datos si no existe
        $dataDir = $this->projectDir . '/var/etl';
        if (!file_exists($dataDir)) {
            mkdir($dataDir, 0777, true);
        }

        // Guardar archivo JSON raw
        $rawDataFile = sprintf('data_%s.json', $dateStr);
        $rawDataPath = $dataDir . '/' . $rawDataFile;
        file_put_contents($rawDataPath, json_encode($data, JSON_PRETTY_PRINT));

        // Crear ProcessHeader
        $processHeader = new ProcessHeader();
        $processHeader->setRawDataFile($rawDataFile);
        $processHeader->setProcessDate($date);
        $this->entityManager->persist($processHeader);

        // Procesar usuarios
        $users = $data['users'] ?? [];
        $this->processUsers($users, $processHeader);

        // Crear archivo ETL
        $etlFile = sprintf('etl_%s.csv', $dateStr);
        $etlPath = $dataDir . '/' . $etlFile;
        $this->createEtlFile($users, $etlPath);
        $processHeader->setEtlFile($etlFile);

        // Crear archivo Summary
        $summaryFile = sprintf('summary_%s.csv', $dateStr);
        $summaryPath = $dataDir . '/' . $summaryFile;
        $this->createSummaryFile($users, $summaryPath);
        $processHeader->setSummaryFile($summaryFile);

        // Crear resumen en base de datos
        $this->createUserSummary($users, $processHeader);

        // Intentar subir archivos al SFTP
        try {
            $dateStr = $processHeader->getProcessDate()->format('Ymd');
            $files = [
                $dataDir . '/' . $processHeader->getRawDataFile() => sprintf('/etl/%s/data_%s.json', $dateStr, $dateStr),
                $dataDir . '/' . $processHeader->getEtlFile() => sprintf('/etl/%s/etl_%s.csv', $dateStr, $dateStr),
                $dataDir . '/' . $processHeader->getSummaryFile() => sprintf('/etl/%s/summary_%s.csv', $dateStr, $dateStr)
            ];
            
            $uploadResults = $this->sftpService->uploadFiles($files);
            $allSuccessful = true;
            
            foreach ($uploadResults as $result) {
                if (!$result['success']) {
                    $allSuccessful = false;
                    break;
                }
            }
            
            $processHeader->setUploadedToSftp($allSuccessful);
        } catch (\Exception $e) {
            // Loguear el error pero continuar con el proceso
            $processHeader->setUploadedToSftp(false);
        }

        $this->entityManager->flush();

        return $processHeader;
    }

    private function processUsers(array $users, ProcessHeader $processHeader): void
    {
        foreach ($users as $userData) {
            $user = new User();
            $user->setFirstName($userData['firstName'])
                ->setLastName($userData['lastName'])
                ->setMaidenName($userData['maidenName'] ?? null)
                ->setAge($userData['age'])
                ->setGender($userData['gender'])
                ->setEmail($userData['email'])
                ->setPhone($userData['phone'])
                ->setUsername($userData['username'])
                ->setBirthDate($userData['birthDate'])
                ->setBloodGroup($userData['bloodGroup'])
                ->setHeight($userData['height'])
                ->setWeight($userData['weight'])
                ->setEyeColor($userData['eyeColor'])
                ->setHair($userData['hair'])
                ->setAddress($userData['address']['address'])
                ->setCity($userData['address']['city'])
                ->setState($userData['address']['state'])
                ->setCoordinates($userData['address']['coordinates'])
                ->setUniversity($userData['university'])
                ->setCompany($userData['company'])
                ->setEin($userData['ein'])
                ->setSsn($userData['ssn'])
                ->setRole($userData['role'])
                ->setProcessHeader($processHeader);

            $this->entityManager->persist($user);
        }
    }

    private function createEtlFile(array $users, string $filePath): void
    {
        $handle = fopen($filePath, 'w');

        // Escribir encabezados
        fputcsv($handle, [
            'ID', 'First Name', 'Last Name', 'Email', 'Gender', 'Age',
            'Blood Group', 'Height', 'Weight', 'University', 'Company Name',
            'Role', 'Address', 'City', 'State'
        ]);

        // Escribir datos
        foreach ($users as $user) {
            fputcsv($handle, [
                $user['id'],
                $user['firstName'],
                $user['lastName'],
                $user['email'],
                $user['gender'],
                $user['age'],
                $user['bloodGroup'],
                $user['height'],
                $user['weight'],
                $user['university'],
                $user['company']['name'],
                $user['role'],
                $user['address']['address'],
                $user['address']['city'],
                $user['address']['state']
            ]);
        }

        fclose($handle);
    }

    private function createSummaryFile(array $users, string $filePath): void
    {
        $summary = $this->calculateSummary($users);
        
        $handle = fopen($filePath, 'w');

        // Escribir estadísticas generales
        fputcsv($handle, ['Metric', 'Value']);
        fputcsv($handle, ['Total Users', $summary['totalUsers']]);
        fputcsv($handle, ['Male Users', $summary['totalMale']]);
        fputcsv($handle, ['Female Users', $summary['totalFemale']]);
        fputcsv($handle, ['Average Age', number_format($summary['averageAge'], 2)]);
        fputcsv($handle, ['Average Height', number_format($summary['averageHeight'], 2)]);
        fputcsv($handle, ['Average Weight', number_format($summary['averageWeight'], 2)]);

        // Línea en blanco
        fputcsv($handle, []);

        // Distribución por grupo sanguíneo
        fputcsv($handle, ['Blood Group Distribution']);
        fputcsv($handle, ['Blood Group', 'Count']);
        foreach ($summary['bloodGroupDistribution'] as $group => $count) {
            fputcsv($handle, [$group, $count]);
        }

        // Línea en blanco
        fputcsv($handle, []);

        // Top 10 universidades
        fputcsv($handle, ['Top 10 Universities']);
        fputcsv($handle, ['University', 'Count']);
        arsort($summary['universityDistribution']);
        $top10Universities = array_slice($summary['universityDistribution'], 0, 10, true);
        foreach ($top10Universities as $university => $count) {
            fputcsv($handle, [$university, $count]);
        }

        fclose($handle);
    }

    private function calculateSummary(array $users): array
    {
        $totalUsers = count($users);
        $totalMale = 0;
        $totalFemale = 0;
        $totalAge = 0;
        $totalHeight = 0;
        $totalWeight = 0;
        $bloodGroups = [];
        $universities = [];

        foreach ($users as $user) {
            // Género
            if ($user['gender'] === 'male') {
                $totalMale++;
            } else {
                $totalFemale++;
            }

            // Acumuladores
            $totalAge += $user['age'];
            $totalHeight += $user['height'];
            $totalWeight += $user['weight'];

            // Grupo sanguíneo
            $bloodGroups[$user['bloodGroup']] = ($bloodGroups[$user['bloodGroup']] ?? 0) + 1;

            // Universidad
            $universities[$user['university']] = ($universities[$user['university']] ?? 0) + 1;
        }

        return [
            'totalUsers' => $totalUsers,
            'totalMale' => $totalMale,
            'totalFemale' => $totalFemale,
            'averageAge' => $totalUsers > 0 ? $totalAge / $totalUsers : 0,
            'averageHeight' => $totalUsers > 0 ? $totalHeight / $totalUsers : 0,
            'averageWeight' => $totalUsers > 0 ? $totalWeight / $totalUsers : 0,
            'bloodGroupDistribution' => $bloodGroups,
            'universityDistribution' => $universities
        ];
    }

    private function createUserSummary(array $users, ProcessHeader $processHeader): void
    {
        $summary = $this->calculateSummary($users);

        $userSummary = new UserSummary();
        $userSummary->setTotalUsers($summary['totalUsers'])
            ->setTotalMale($summary['totalMale'])
            ->setTotalFemale($summary['totalFemale'])
            ->setAverageAge($summary['averageAge'])
            ->setAverageHeight($summary['averageHeight'])
            ->setAverageWeight($summary['averageWeight'])
            ->setBloodGroupDistribution($summary['bloodGroupDistribution'])
            ->setUniversityDistribution($summary['universityDistribution'])
            ->setProcessHeader($processHeader);

        $this->entityManager->persist($userSummary);
    }
}
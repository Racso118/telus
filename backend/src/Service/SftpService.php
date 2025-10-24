<?php

namespace App\Service;

use phpseclib3\Net\SFTP;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class SftpService
{
    private $params;
    private $projectDir;
    private $sftp;

    public function __construct(
        ParameterBagInterface $params,
        string $projectDir
    ) {
        $this->params = $params;
        $this->projectDir = $projectDir;
    }

    private function connect(): void
    {
        if (!$this->sftp) {
            $this->sftp = new SFTP($this->params->get('sftp.host'), $this->params->get('sftp.port', 22));
            
            // Intentar autenticación con contraseña primero
            if ($this->params->has('sftp.password')) {
                $result = $this->sftp->login(
                    $this->params->get('sftp.username'),
                    $this->params->get('sftp.password')
                );
            } 
            // Si no hay contraseña o la autenticación falla, intentar con clave privada
            elseif ($this->params->has('sftp.private_key_path')) {
                $key = file_get_contents($this->params->get('sftp.private_key_path'));
                $result = $this->sftp->login(
                    $this->params->get('sftp.username'),
                    $key
                );
            } else {
                throw new \RuntimeException('No se proporcionaron credenciales SFTP válidas');
            }

            if (!$result) {
                throw new \RuntimeException('No se pudo conectar al servidor SFTP');
            }
        }
    }

    public function uploadFile(string $localPath, string $remotePath): bool
    {
        try {
            $this->connect();
            
            if (!file_exists($localPath)) {
                throw new \RuntimeException("El archivo local no existe: {$localPath}");
            }

            // Crear directorio remoto si no existe
            $remoteDir = dirname($remotePath);
            if (!$this->sftp->is_dir($remoteDir)) {
                $this->sftp->mkdir($remoteDir, -1, true);
            }

            // Subir archivo
            if (!$this->sftp->put($remotePath, $localPath, SFTP::SOURCE_LOCAL_FILE)) {
                throw new \RuntimeException("Error al subir el archivo: {$localPath}");
            }

            return true;
        } catch (\Exception $e) {
            throw new \RuntimeException('Error en la transferencia SFTP: ' . $e->getMessage());
        }
    }

    public function uploadFiles(array $files): array
    {
        $results = [];
        foreach ($files as $localPath => $remotePath) {
            try {
                $success = $this->uploadFile($localPath, $remotePath);
                $results[$localPath] = [
                    'success' => $success,
                    'error' => null
                ];
            } catch (\Exception $e) {
                $results[$localPath] = [
                    'success' => false,
                    'error' => $e->getMessage()
                ];
            }
        }
        return $results;
    }

    public function disconnect(): void
    {
        if ($this->sftp) {
            $this->sftp = null;
        }
    }
}
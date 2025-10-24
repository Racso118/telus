<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Doctrine\DBAL\Connection;

class ChartController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function home(): Response
    {
        return $this->redirectToRoute('app_charts');
    }

    #[Route('/charts', name: 'app_charts')]
    public function index(): Response
    {
        return $this->render('charts/index.html.twig');
    }

    #[Route('/api/chart-data', name: 'app_chart_data')]
    public function getChartData(Connection $connection): JsonResponse
    {
        // Obtener datos de usuarios por edad
        // Datos de ejemplo para la gráfica de edad
        $usersByAge = [
            ['age_group' => '0-19', 'count' => 15],
            ['age_group' => '20-29', 'count' => 45],
            ['age_group' => '30-39', 'count' => 30],
            ['age_group' => '40-49', 'count' => 20],
            ['age_group' => '50+', 'count' => 10]
        ];

        // Obtener datos de usuarios por género
        // Datos de ejemplo para la gráfica de género
        $usersByGender = [
            ['gender' => 'Masculino', 'count' => 60],
            ['gender' => 'Femenino', 'count' => 40]
        ];

        return new JsonResponse([
            'usersByAge' => $usersByAge,
            'usersByGender' => $usersByGender
        ]);
    }
}
<?php

namespace App\Controller\Course;

use App\Service\Geography\CapitalsDataProvider;
use App\Service\Geography\FlagsDataProvider;
use App\Service\Geography\MapDataProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/courses/geography')]
class GeographyController extends AbstractController
{
    #[Route('', name: 'app_course_geography')]
    public function index(): Response
    {
        return $this->render('course/geography/index.html.twig');
    }

    #[Route('/capitals', name: 'app_course_geography_capitals')]
    public function capitals(CapitalsDataProvider $provider): Response
    {
        $questions = $provider->generateQuestions(10, 'country_to_capital');

        return $this->render('course/geography/capitals.html.twig', [
            'questions' => $questions,
        ]);
    }

    #[Route('/flags', name: 'app_course_geography_flags')]
    public function flags(FlagsDataProvider $provider): Response
    {
        $questions = $provider->generateQuestions(10);

        return $this->render('course/geography/flags.html.twig', [
            'questions' => $questions,
        ]);
    }

    #[Route('/map', name: 'app_course_geography_map')]
    public function map(MapDataProvider $provider): Response
    {
        $questions = $provider->generateQuestions(10);

        return $this->render('course/geography/map.html.twig', [
            'questions' => $questions,
        ]);
    }

    #[Route('/api/questions/{type}', name: 'app_course_geography_api', methods: ['GET'])]
    public function apiQuestions(
        string $type,
        CapitalsDataProvider $capitalsProvider,
        FlagsDataProvider $flagsProvider,
        MapDataProvider $mapProvider,
    ): JsonResponse {
        $questions = match ($type) {
            'capitals' => $capitalsProvider->generateQuestions(10),
            'flags' => $flagsProvider->generateQuestions(10),
            'map' => $mapProvider->generateQuestions(10),
            default => throw $this->createNotFoundException(),
        };

        return $this->json($questions);
    }
}

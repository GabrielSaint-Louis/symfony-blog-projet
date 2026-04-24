<?php

namespace App\Controller\Course;

use App\Entity\CourseProgress;
use App\Repository\CourseProgressRepository;
use App\Service\Japanese\HiraganaDataProvider;
use App\Service\Japanese\JapaneseCurriculumProvider;
use App\Service\Japanese\KatakanaDataProvider;
use App\Service\Japanese\NumbersDataProvider;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/courses/japanese')]
class JapaneseController extends AbstractController
{
    #[Route('', name: 'app_course_japanese')]
    public function index(
        JapaneseCurriculumProvider $curriculum,
        CourseProgressRepository $progressRepo,
    ): Response {
        $completedSlugs = [];
        if ($this->getUser()) {
            $completedSlugs = $progressRepo->findCompletedSlugs($this->getUser());
        }

        $modules = $curriculum->getAllModules();
        $totalLessons = $curriculum->getLessonCount();
        $completedCount = count($completedSlugs);

        return $this->render('course/japanese/index.html.twig', [
            'modules' => $modules,
            'completedSlugs' => $completedSlugs,
            'totalLessons' => $totalLessons,
            'completedCount' => $completedCount,
            'progressPercent' => $totalLessons > 0 ? round(($completedCount / $totalLessons) * 100) : 0,
        ]);
    }

    #[Route('/lesson/{slug}', name: 'app_course_japanese_lesson')]
    public function lesson(
        string $slug,
        JapaneseCurriculumProvider $curriculum,
        CourseProgressRepository $progressRepo,
    ): Response {
        $lesson = $curriculum->getLesson($slug);
        if (!$lesson) {
            throw $this->createNotFoundException('Lecon introuvable.');
        }

        $isCompleted = false;
        $progress = null;
        if ($this->getUser()) {
            $progress = $progressRepo->findByUserAndSlug($this->getUser(), $slug);
            $isCompleted = $progress !== null;
        }

        $nextLesson = $curriculum->getNextLesson($slug);
        $prevLesson = $curriculum->getPreviousLesson($slug);

        return $this->render('course/japanese/lesson.html.twig', [
            'lesson' => $lesson,
            'isCompleted' => $isCompleted,
            'progress' => $progress,
            'nextLesson' => $nextLesson,
            'prevLesson' => $prevLesson,
        ]);
    }

    #[Route('/lesson/{slug}/complete', name: 'app_course_japanese_complete', methods: ['POST'])]
    public function complete(
        string $slug,
        Request $request,
        JapaneseCurriculumProvider $curriculum,
        CourseProgressRepository $progressRepo,
        EntityManagerInterface $em,
    ): JsonResponse {
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Vous devez etre connecte.'], 401);
        }

        $lesson = $curriculum->getLesson($slug);
        if (!$lesson) {
            return $this->json(['error' => 'Lecon introuvable.'], 404);
        }

        $existing = $progressRepo->findByUserAndSlug($user, $slug);
        if ($existing) {
            return $this->json(['success' => true, 'alreadyCompleted' => true]);
        }

        $data = json_decode($request->getContent(), true);
        $score = isset($data['score']) ? (int) $data['score'] : null;

        $progress = new CourseProgress();
        $progress->setUser($user);
        $progress->setLessonSlug($slug);
        $progress->setScore($score);

        $em->persist($progress);
        $em->flush();

        $completedSlugs = $progressRepo->findCompletedSlugs($user);
        $totalLessons = $curriculum->getLessonCount();

        return $this->json([
            'success' => true,
            'completedCount' => count($completedSlugs),
            'totalLessons' => $totalLessons,
            'progressPercent' => round((count($completedSlugs) / $totalLessons) * 100),
        ]);
    }

    #[Route('/flashcards', name: 'app_course_japanese_flashcards')]
    public function flashcards(HiraganaDataProvider $hiragana, KatakanaDataProvider $katakana): Response
    {
        return $this->render('course/japanese/flashcards.html.twig', [
            'hiragana' => $hiragana->getAll(),
            'katakana' => $katakana->getAll(),
        ]);
    }

    #[Route('/numbers', name: 'app_course_japanese_numbers')]
    public function numbers(NumbersDataProvider $provider): Response
    {
        return $this->render('course/japanese/numbers.html.twig', [
            'numbers' => $provider->getAll(),
        ]);
    }

    #[Route('/drawing', name: 'app_course_japanese_drawing')]
    public function drawing(HiraganaDataProvider $hiragana, KatakanaDataProvider $katakana): Response
    {
        return $this->render('course/japanese/drawing.html.twig', [
            'hiragana' => $hiragana->getAll(),
            'katakana' => $katakana->getAll(),
        ]);
    }

    #[Route('/api/kana/{set}', name: 'app_course_japanese_api_kana', methods: ['GET'])]
    public function apiKana(string $set, HiraganaDataProvider $hiragana, KatakanaDataProvider $katakana): JsonResponse
    {
        $data = match ($set) {
            'hiragana' => $hiragana->getAll(),
            'katakana' => $katakana->getAll(),
            default => throw $this->createNotFoundException(),
        };

        return $this->json($data);
    }
}

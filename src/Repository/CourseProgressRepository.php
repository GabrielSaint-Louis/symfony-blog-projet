<?php

namespace App\Repository;

use App\Entity\CourseProgress;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CourseProgress>
 */
class CourseProgressRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CourseProgress::class);
    }

    /**
     * @return string[] Array of completed lesson slugs for a user
     */
    public function findCompletedSlugs(User $user): array
    {
        return array_column(
            $this->createQueryBuilder('cp')
                ->select('cp.lessonSlug')
                ->where('cp.user = :user')
                ->setParameter('user', $user)
                ->getQuery()
                ->getScalarResult(),
            'lessonSlug'
        );
    }

    public function findByUserAndSlug(User $user, string $slug): ?CourseProgress
    {
        return $this->findOneBy(['user' => $user, 'lessonSlug' => $slug]);
    }
}

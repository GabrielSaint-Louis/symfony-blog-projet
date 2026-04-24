<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class GameController extends AbstractController
{
    #[Route('/game/terminal', name: 'app_game_terminal')]
    public function terminal(): Response
    {
        return $this->render('game/terminal.html.twig');
    }
}

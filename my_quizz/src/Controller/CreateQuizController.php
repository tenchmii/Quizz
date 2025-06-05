<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CreateQuizController extends AbstractController
{
    #[Route('/create/quiz', name: 'app_create_quiz')]
    public function index(): Response
    {
        return $this->render('create_quiz/index.html.twig', [
            'controller_name' => 'CreateQuizController',
        ]);
    }
}

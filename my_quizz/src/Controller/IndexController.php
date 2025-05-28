<?php

namespace App\Controller;


use App\Repository\CategorieRepository;
use App\Repository\QuestionRepository;
use App\Repository\ReponseRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


 class IndexController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(CategorieRepository $categorieRepository): Response
    {
        $categories = $categorieRepository->findAll();
        return $this->render('index.html.twig', [
            'controller_name' => 'IndexController',
            'categories' => $categories,
        ]);
    }
    #[Route('/quiz/{id}', name: 'quiz')]
    public function showQuiz($id, 
        CategorieRepository $categorieRepository,
        QuestionRepository $questionRepository,
        ReponseRepository $reponseRepository ): Response {
        $category = $categorieRepository->find($id);
        if (!$category) {
            throw $this->createNotFoundException('The category does not exist');
        }
        $questions = $questionRepository->findBy(['categorie' => $category]);
        if (!$questions) {
            throw $this->createNotFoundException('No questions found for this category');
        }
        $reponse = $reponseRepository->findBy(['question' => $questions]);
        if (!$reponse) {
            throw $this->createNotFoundException('No responses found for these questions');
        }
        return $this->render('quiz.html.twig', [
            'category' => $category,
            'questions' => $questions,
            'reponses' => $reponse,
        ]);
        }
}
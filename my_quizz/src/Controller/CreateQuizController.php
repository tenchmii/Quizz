<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use App\Repository\CategorieRepository;
use App\Entity\Categorie;


final class CreateQuizController extends AbstractController
{
    #[Route('/create/quiz', name: 'quiz_create')]
public function createQuiz(Request $request, EntityManagerInterface $entityManager): Response
{
    if ($request->isMethod('POST')) {
        $name = $request->request->get('quiz_name');
        $planned = (int)$request->request->get('planned_questions');

        $quiz = new Categorie(); 
        $quiz->setName($name);
        $quiz->setNumberQuestion($planned);
        $entityManager->persist($quiz);
        $entityManager->flush();

        return $this->redirectToRoute('quiz_add_question', [
            'id' => $quiz->getId()
        ]);
    }

    return $this->render('create_quiz/index.html.twig');
}


#[Route('/create/quiz/{id}/add-question', name: 'quiz_add_question')]
public function createQuestions(int $id, CategorieRepository $categorieRepository): Response
{
    $quiz = $categorieRepository->find($id);

    if (!$quiz) {
        throw $this->createNotFoundException("Quiz introuvable.");
    }


    return $this->render('create_quiz/add_question.html.twig', [
        'quiz' => $quiz
    ]);
}

}

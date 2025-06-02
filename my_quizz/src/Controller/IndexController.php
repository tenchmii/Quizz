<?php

namespace App\Controller;


use App\Repository\CategorieRepository;
use App\Repository\QuestionRepository;
use App\Repository\ReponseRepository;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\VarDumper\VarDumper;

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
    // #[Route('/quiz/{id}', name: 'quiz')]
    // public function showQuiz($id, 
    //     CategorieRepository $categorieRepository,
    //     QuestionRepository $questionRepository,
    //     ReponseRepository $reponseRepository ): Response {
    //     $category = $categorieRepository->find($id);
    //     if (!$category) {
    //         throw $this->createNotFoundException('The category does not exist');
    //     }
    //     $questions = $questionRepository->findBy(['categorie' => $category]);
    //     if (!$questions) {
    //         throw $this->createNotFoundException('No questions found for this category');
    //     }
    //     $reponse = $reponseRepository->findBy(['question' => $questions]);
    //     if (!$reponse) {
    //         throw $this->createNotFoundException('No responses found for these questions');
    //     }
    //     return $this->render('quiz.html.twig', [
    //         'category' => $category,
    //         'questions' => $questions,
    //         'reponses' => $reponse,
    //     ]);
    //     }

#[Route('/quiz/{category}/{numero}', name: 'quiz_question')]
public function show(
    CategorieRepository $categorieRepository,
    QuestionRepository $questionRepository,
    ReponseRepository $reponseRepository,
    Request $request,
    EntityManagerInterface $entityManager,
    int $category,
    int $numero
): Response {
    $session = $request->getSession();

    $categoryEntity = $categorieRepository->find($category);

    if (!$categoryEntity) {
        throw $this->createNotFoundException('Catégorie non trouvée.');
    }

    $questions = $questionRepository->findBy(['categorie' => $categoryEntity]);

    if (!isset($questions[$numero - 1])) {
        // derniere question
        $answers = $session->get('quiz_answers', []);
        $score = 0;

        foreach ($answers as $reponseId) {
            $reponse = $reponseRepository->find($reponseId);
            if ($reponse && $reponse->isReponseExpected()) {
                $score++;
            }
            // var_dump($score);
        }

        // Update user statistics if a user is logged in
        $currentUser = $this->getUser();
        if ($currentUser instanceof User) {
            $currentUser->setTotalQuizzes($currentUser->getTotalQuizzes() + 1);
            $currentUser->setTotalPoints($currentUser->getTotalPoints() + $score);
            $currentUser->setTotalTimeSpent($currentUser->getTotalTimeSpent() + 5);
        
            $entityManager->persist($currentUser);
            $entityManager->flush();
        }


        $session->remove('quiz_answers');
        return $this->render('quizz/end.html.twig', [
            'score' => $score,
            'total' => count($questions),
        ]);
        
    }

    $question = $questions[$numero - 1];

    if ($request->isMethod('POST')) {
        $selectedAnswer = $request->request->get('answer');
        $answers = $session->get('quiz_answers', []);
        $answers[$question->getId()] = $selectedAnswer;
        $session->set('quiz_answers', $answers);

        return $this->redirectToRoute('quiz_question', [
            'category' => $category,
            'numero' => $numero + 1,
        ]);
    }

    return $this->render('quizz/question.html.twig', [
        'question' => $question,
        'numero' => $numero,
        'category' => $categoryEntity,
        'total' => count($questions),
    ]);
}

}
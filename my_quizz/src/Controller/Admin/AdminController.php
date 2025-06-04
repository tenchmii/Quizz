<?php

namespace App\Controller\Admin;

use App\Repository\UserRepository;
use App\Repository\CategorieRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin', name: 'admin_')]
class AdminController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        return $this->render('admin/index.html.twig', ['hide_navbar' => true]);
    }

    #[Route('/users', name: 'users')]
    public function listUsers(UserRepository $userRepository): Response
    {
        $users = $userRepository->findAll();

        return $this->render('admin/users.html.twig', [
            'users' => $users,
            'hide_navbar' => true
        ]);
    }

    #[Route('/stats', name: 'stats')]
    public function statsUsers(UserRepository $userRepository): Response
    {
        $users = $userRepository->findAll();

        return $this->render('admin/stats.html.twig', [
            'users' => $users,
            'hide_navbar' => true
        ]);
    }

    #[Route('/quizz', name: 'quizz')]
    public function listQUizz(CategorieRepository $categorieRepository): Response
    {
        $categories = $categorieRepository->findAll();
        return $this->render('admin/quizz.html.twig', [
            'controller_name' => 'IndexController',
            'categories' => $categories,
            'hide_navbar' => true
        ]);
    }
}
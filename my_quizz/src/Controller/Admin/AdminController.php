<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Repository\UserRepository;
use App\Repository\CategorieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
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
            // dd($users),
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

    #[Route('/users/{id}/toggle', name: 'toggle', methods: ['POST'])]
    public function toggleAdminRole(User $user, EntityManagerInterface $em, Request $request): Response
    {
        $isAdmin = $request->request->get('is_admin');

        if ($isAdmin !== null) 
        {
            if (in_array('ROLE_ADMIN', $user->getRoles())) 
            {
                $user->setRoles(['ROLE_USER']);
            } 
            else 
            {
                $user->setRoles(['ROLE_USER', 'ROLE_ADMIN']);
            }

            $em->persist($user);
            $em->flush();
        }

        return $this->redirectToRoute('admin_users');
    }

    #[Route('/users/{id}/verify', name: 'verified_toggle', methods: ['POST'])]
    public function toggleIsVerified(User $user, EntityManagerInterface $em, Request $request): Response
    {
        // $isVerified = $request->request->get('is_verified');

        // if ($isVerified !== null) 
        // {
            if ($user->isVerified() == false)
            {
                $user->setIsVerified(true);
            } 
            else 
            {
                $user->setIsVerified(false);
            }

            $em->persist($user);
            $em->flush();
        // }

        return $this->redirectToRoute('admin_users');
    }

    #[Route('/users/{id}/delete', name: 'delete', methods: ['POST'])]
    public function suppressionProfil(EntityManagerInterface $em, User $user): Response
    {
        // $userToDelete = $this->getUser();
        // $this->container->get('security.token_storage')->setToken(null);

        $em->remove($user);
        $em->flush();

        return $this->redirectToRoute('admin_users');
    }
}
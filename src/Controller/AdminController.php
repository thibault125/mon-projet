<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\UserRepository;
use App\Repository\ArticleRepository;
use Doctrine\ORM\EntityManagerInterface;

#[Route('/admin')]
class AdminController extends AbstractController
{
    #[Route('/dashboard', name: 'app_admin_dashboard')]
    public function dashboard(UserRepository $userRepo, ArticleRepository $articleRepo): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        
        return $this->render('admin/dashboard.html.twig', [
            'users' => $userRepo->findAll(),
            'articles' => $articleRepo->findAll(),
        ]);
    }
    
    #[Route('/users/{id}/role', name: 'app_admin_toggle_role')]
    public function toggleRole(User $user, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        
        $roles = $user->getRoles();
        if (in_array('ROLE_ADMIN', $roles)) {
            $user->setRoles(['ROLE_USER']);
            $this->addFlash('info', 'Admin retiré');
        } else {
            $user->setRoles(['ROLE_ADMIN']);
            $this->addFlash('success', 'Admin ajouté');
        }
        
        $em->flush();
        
        return $this->redirectToRoute('app_admin_dashboard');
    }
}
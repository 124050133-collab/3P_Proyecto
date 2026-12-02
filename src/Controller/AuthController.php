<?php

namespace App\Controller;

use App\Service\Data\AcademicDataService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AuthController extends AbstractController
{
    #[Route('/switch-teacher/{id}', name: 'app_switch_teacher', methods: ['GET', 'POST'])]
    public function switchTeacher(int $id, AcademicDataService $dataService, Request $request): RedirectResponse
    {
        $dataService->setCurrentTeacherId($id);
        $this->addFlash('success', 'Sesión docente actualizada correctamente.');
        $referer = $request->headers->get('referer');
        return $this->redirect($referer ?: $this->generateUrl('app_dashboard'));
    }
}

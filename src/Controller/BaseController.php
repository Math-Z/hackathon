<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BaseController extends AbstractController
{
    #[Route('/base', name: 'app_base')]
    public function Base(): Response
    {
        return $this->render('base/base.html.twig', [
            'controller_name' => 'BaseController',
        ]);
    }
}

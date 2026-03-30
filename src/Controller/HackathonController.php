<?php

namespace App\Controller;

use App\Service\ApiClient;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HackathonController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(ApiClient $api): Response
    {
        try {
            // We call the API. Since WebApp is 8001 and API is 8000, this should work.
            $list = $api->get('/api/hackathons', withAuth: true);

            // Your Insomnia JSON showed the data is in "member"
            $hackathons = $list['member'] ?? $list['hydra:member'] ?? [];

        } catch (\Throwable $e) {
            $hackathons = [];
            $this->addFlash('error', 'Erreur API : ' . $e->getMessage());
        }

        return $this->render('hackathon/hackathon.html.twig', [
            'hackathons' => $hackathons,
        ]);
    }
}

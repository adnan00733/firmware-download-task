<?php

namespace App\Controller;

use App\Form\SoftwareLookupType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DownloadController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    #[Route('/carplay/software-download', name: 'app_software_download', methods: ['GET'])]
    public function __invoke(): Response
    {
        $form = $this->createForm(SoftwareLookupType::class, [
            'version' => '',
            'mcuVersion' => '',
            'hwVersion' => '',
        ]);

        return $this->render('download/index.html.twig', [
            'lookupForm' => $form->createView(),
        ]);
    }
}

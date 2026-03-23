<?php

namespace App\Controller\Api;

use App\Service\FirmwareMatcher;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class SoftwareVersionController
{
    public function __construct(private readonly FirmwareMatcher $matcher)
    {
    }

    #[Route('/api2/carplay/software/version', name: 'api_software_version', methods: ['POST'])]
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->request->all();

        if ($data === []) {
            $decoded = json_decode($request->getContent(), true);
            if (is_array($decoded)) {
                $data = $decoded;
            }
        }

        return new JsonResponse(
            $this->matcher->match($data['version'] ?? null, $data['hwVersion'] ?? null),
            200
        );
    }
}

<?php

namespace App\Controller\Admin;

use App\Form\SoftwareVersionType;
use App\Model\SoftwareVersion;
use App\Service\SoftwareVersionRepository;
use RuntimeException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/software-versions')]
class SoftwareVersionController extends AbstractController
{
    public function __construct(private readonly SoftwareVersionRepository $repository)
    {
    }

    #[Route('', name: 'admin_software_versions_index', methods: ['GET'])]
    public function index(): Response
    {
        $items = $this->repository->findAll();

        usort($items, static function (SoftwareVersion $left, SoftwareVersion $right): int {
            return [$left->name, $left->systemVersionAlt, $left->position]
                <=> [$right->name, $right->systemVersionAlt, $right->position];
        });

        return $this->render('admin/software_versions/index.html.twig', [
            'items' => $items,
        ]);
    }

    #[Route('/new', name: 'admin_software_versions_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        return $this->upsert($request, new SoftwareVersion(), 'Create firmware entry');
    }

    #[Route('/{id}/edit', name: 'admin_software_versions_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, string $id): Response
    {
        $item = $this->repository->find($id);
        if (!$item) {
            throw $this->createNotFoundException();
        }

        return $this->upsert($request, $item, 'Edit firmware entry');
    }

    #[Route('/{id}/delete', name: 'admin_software_versions_delete', methods: ['POST'])]
    public function delete(Request $request, string $id): RedirectResponse
    {
        if ($this->isCsrfTokenValid('delete_' . $id, (string) $request->request->get('_token'))) {
            $this->repository->delete($id);
            $this->addFlash('success', 'Firmware entry deleted.');
        }

        return $this->redirectToRoute('admin_software_versions_index');
    }

    private function upsert(Request $request, SoftwareVersion $item, string $title): Response
    {
        $form = $this->createForm(SoftwareVersionType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($item->systemVersionAlt === '' && $item->systemVersion !== '') {
                $item->systemVersionAlt = ltrim($item->systemVersion, 'vV');
            }

            try {
                $this->repository->save($item);
                $this->addFlash('success', 'Firmware entry saved.');

                return $this->redirectToRoute('admin_software_versions_index');
            } catch (RuntimeException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->render('admin/software_versions/form.html.twig', [
            'form' => $form->createView(),
            'item' => $item,
            'title' => $title,
        ]);
    }
}

<?php

declare(strict_types=1);

namespace App\Controller;

use App\Twig\View\SomethingView;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TableController extends AbstractController
{
    #[Route('/')]
    public function index(): Response
    {
        $somethingView = new SomethingView(
            'test',
            'test2'
        );

        return $this->render('index.html.twig',  [
            'somethingView' => $somethingView,
        ]);
    }
}

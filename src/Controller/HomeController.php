<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


class HomeController extends AbstractController
// Why extend AbstractController? To get ready-made Symfony tools (render, redirect, etc.)
{
    #[Route('/', name: 'home_page')]
    public function index(): Response
    {
        $content = $this->renderView('home/index.html.twig');
        return new Response($content);   

        // This does BOTH:
        // render Twig
        // return Response automatically   
        // return $this->render('home/index.html.twig');
    }
}
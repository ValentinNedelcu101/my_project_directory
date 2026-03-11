<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class IndexDarkController extends AbstractController
{
     #[Route(path:'/index-dark', name:'app_index-dark')]
    public function index_dark():Response
    {
        return $this->render('index-dark/index-dark.html.twig');
    }
    #[Route(path:'index-dark/blog-dark',name:"app_blog-dark")]
    public function blog_dark():Response
    {
        return $this->render(view:'index-dark/blog-dark.html.twig');
    }
    #[Route(path:'index-dark/portfolio-dark', name: 'app_portfolio-dark')]
    public function portfolio_dark():Response
    {
        return $this->render(view:'index-dark/portfolio-dark.html.twig');
    }
}

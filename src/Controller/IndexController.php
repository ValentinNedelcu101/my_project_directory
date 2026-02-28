<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class IndexController extends AbstractController
{

    #[Route('/index', name: 'app_index')]
    public function index(): Response
    {
        return $this->render('index/index.html.twig', [
            'controller_name' => 'IndexController',
        ]);
    }

    #[Route(path:'/index-dark', name:'app_index-dark')]
    public function index_dark():Response
    {
        return $this->render('index/index-dark.html.twig');
    }
    #[Route(path:'/blog-dark',name:"app_blog-dark")]
    public function blog_dark():Response
    {
        return $this->render(view:'index/blog-dark.html.twig');
    }
    #[Route(path:'/blog-light',name:"app_blog-light")]
    public function blog_light():Response
    {
        return $this->render(view:'index/blog-light.html.twig');
    }
    #[Route(path:'/portfolio-dark', name: 'app_portfolio-dark')]
    public function portfolio_dark():Response
    {
        return $this->render(view:'index/portfolio-dark.html.twig');
    }
    #[Route(path:'/portfolio-light', name: 'app_portfolio-light')]
    public function portfolio_light():Response
    {
        return $this->render(view:'index/portfolio-light.html.twig');
    }
}

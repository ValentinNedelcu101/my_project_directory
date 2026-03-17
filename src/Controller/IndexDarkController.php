<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class IndexDarkController extends AbstractController
{
     #[Route(path:'/home-dark', name:'app_home-dark')]
    public function index_dark():Response
    {
        return $this->render('index-dark/home-dark.html.twig');
    }

    #[Route(path:'home-dark/about-dark', name: 'app_about-dark')]
    public function about_dark():Response
    {
        return $this->render(view:'index-dark/about-dark.html.twig');
    }

    #[Route(path:'home-dark/contact-dark', name: 'app_contact-dark')]
    public function contact_dark():Response
    {
        return $this->render(view:'index-dark/contact-dark.html.twig');
    }

    #[Route(path:'home-dark/service-dark', name: 'app_service-dark')]
    public function service_dark():Response
    {
        return $this->render(view:'index-dark/service-dark.html.twig');
    }

    #[Route(path:'home-dark/testimonial-dark', name: 'app_testimonial-dark')]
    public function testimonial_dark():Response
    {
        return $this->render(view:'index-dark/testimonial-dark.html.twig');
    }

    #[Route(path:'home-dark/blog-dark',name:"app_blog-dark")]
    public function blog_dark():Response
    {
        return $this->render(view:'index-dark/blog-dark.html.twig');
    }

    #[Route(path:'home-dark/portfolio-dark', name: 'app_portfolio-dark')]
    public function portfolio_dark():Response
    {
        return $this->render(view:'index-dark/portfolio-dark.html.twig');
    }

}

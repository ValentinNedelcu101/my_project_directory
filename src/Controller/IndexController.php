<?php

namespace App\Controller;

use App\Entity\About;
use App\Repository\AboutRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class IndexController extends AbstractController
{

    #[Route('/index', name: 'app_index')]
    public function index(EntityManagerInterface $manager): Response
    {
       // $valuesDB = $manager->getRepository(AboutRepository)->findAll();

        $values = [
        "firstName" => "Valentin",
        "lastName" => "Nedelcu"
        ];


        return $this->render('index/index-html.twig', [
            'controller_name' => 'IndexController',
        ]);
    }


    #[Route(path: '/index/about', name: 'app_about-light')]
    public function index_about(): Response
    {
        return $this->render(view:'index/about-light.html.twig');
    }



    #[Route(path:'index/blog',name:"app_blog-light")]
    public function blog_light():Response
    {
        return $this->render(view:'index/blog-light.html.twig');
    }

    #[Route(path:'index/blog/details', name:"app_blog-details-light")]
    public function blog_details():Response
    {
        return $this->render(view:'index/blog-details-light.html.twig');
    }
    
    #[Route(path:'index/portfolio', name: 'app_portfolio-light')]
    public function portfolio_light():Response
    {
        return $this->render(view:'index/portfolio-light.html.twig');
    }

    #[Route(path:"index/service", name: "app_service-light")]
    public function service_light(): Response{
        return $this->render(view:'index/service-light.html.twig');
    }

    #[Route(path:"index/contact", name: "app_contact-light")]
    public function contact_light(): Response{
        return $this->render(view:'index/contact-light.html.twig');
    }
}

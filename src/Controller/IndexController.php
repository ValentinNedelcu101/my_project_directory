<?php

namespace App\Controller;

use App\Entity\About;
use App\Entity\Company;
use App\Repository\AboutRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class IndexController extends AbstractController
{

    #[Route('/home', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('index/home-html.twig');
    }


    #[Route(path: '/home/about', name: 'app_about-light')]
    public function index_about(EntityManagerInterface $entityManager): Response
    {
        $companyName = $entityManager->getRepository(Company::class)->find(1)->getCompanyName();
        return $this->render('index/about-light.html.twig', [
            'companyName'=> $companyName 
            ]);
    }



    #[Route(path:'home/blog',name:"app_blog-light")]
    public function blog_light():Response
    {
        return $this->render(view:'index/blog-light.html.twig');
    }

    #[Route(path:'home/blog/details', name:"app_blog-details-light")]
    public function blog_details():Response
    {
        return $this->render(view:'index/blog-details-light.html.twig');
    }
    
    #[Route(path:'home/portfolio', name: 'app_portfolio-light')]
    public function portfolio_light():Response
    {
        return $this->render(view:'index/portfolio-light.html.twig');
    }

    #[Route(path:"home/service", name: "app_service-light")]
    public function service_light(): Response{
        return $this->render(view:'index/service-light.html.twig');
    }

    #[Route(path:"home/contact", name: "app_contact-light")]
    public function contact_light(): Response{
        return $this->render(view:'index/contact-light.html.twig');
    }
}

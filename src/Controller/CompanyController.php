<?php

namespace App\Controller;

use App\Entity\Experience;
use App\Repository\CompanyRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Company;

final class CompanyController extends AbstractController
{
    #[Route('/company/index', name: 'app_company')]
    public function index(): Response
    {
        return $this->render('company/index.html.twig', [
            'controller_name' => 'CompanyController',
        ]);
    }

    #[Route('/company/add', name:'app_add_company')]
    public function addCompanyName(Request $request, EntityManagerInterface $entityManager):Response
    {
        $companyName = $request->request->get('name');
        if(isset($companyName)){
            
            $company = new Company();
            $company->setCompanyName($companyName);
            $entityManager->persist($company);
            $entityManager->flush();
        }
        
        // dd($request->request->all());
        return $this->render('company/add.html.twig');

    }
    #[Route('/company/exp', name:'app_exp_company')]
    public function addExperience(Request $request, EntityManagerInterface $entityManager, CompanyRepository $companyRepository):Response
    {
        $data = $request->request->all();
        if(!empty($data)){
            $dateB = \DateTime::createFromFormat('d/m/Y', $data['dateBegin']);
            $dateE = \DateTime::createFromFormat('d/m/Y', $data['dateEnd']);
            $company = $companyRepository->find($data['company_id']);
            $xp = new Experience();
            $xp->setDateDebut($dateB);
            $xp->setDateFin($dateE);
            $xp->setCompany($company);

            $entityManager->persist($xp);
            $entityManager->flush();
        }
        
        
        
        // dd($request->request->all());
        return $this->render('company/experience.html.twig');

    }
}

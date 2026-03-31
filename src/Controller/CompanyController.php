<?php

namespace App\Controller;

use App\Entity\Experience;
use App\Form\CompanyType;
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
        // if(isset($companyName)){
            
        //     $company->setCompanyName($companyName);
        //     $entityManager->persist($company);
        //     $entityManager->flush();
        // }
        
            $company = new Company();
            $form = $this->createForm(CompanyType::class, $company);
            $form->handleRequest($request);
            if($form->isSubmitted() && $form->isValid()){
                $company=$form->getData();
                $entityManager->persist($company);
                $entityManager->flush();

                $this->addFlash('success', "Company added successfully");
            }

        // dd($request->request->all());
        return $this->render('company/add.html.twig',[
            'form' => $form,
        ]);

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

    #[Route('/company/create', name:'app_create_company')]
    public function createCompany(Request $request, EntityManagerInterface $entityManager, CompanyRepository $companyRepository):Response
    {
        $data = $request->request->all();
        if(!empty($data)){
            $dateB = \DateTime::createFromFormat('d/m/Y', $data['dateBegin']);
            $dateE = \DateTime::createFromFormat('d/m/Y', $data['dateEnd']);
            $xp = new Experience();
            $xp->setDateDebut($dateB);
            $xp->setDateFin($dateE);
            $company = new Company();
            $company->setCompanyName($data['name']);
            $company->addExperience($xp);

            $entityManager->persist($xp);
            $entityManager->persist($company);
            $entityManager->flush();
        }
        
        
        
        // dd($request->request->all());
        return $this->render('company/create.html.twig');

    }
}

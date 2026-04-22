<?php

namespace App\Controller;

use App\Entity\Product;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ProductRepository;
use PhpParser\Node\Expr\FuncCall;
use App\Form\ProductType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;

final class ProductController extends AbstractController
{
    #[Route('/product', name: 'product_page')]
    public function index(ProductRepository $repo): Response
    {

        $products = $repo->findAll();
        return $this->render('product/index.html.twig', [
            'products' => $products,
        ]);
    }

    #[Route('/product/{id<\d+>}', name: 'show_product')]
    public function show(Product $product): Response
    {
        
        return $this->render('product/show.html.twig', [
            'product' => $product
        ]);
    }
    // #[Route('/product/{id<\d+>}')]
    // public function show($id, ProductRepository $repo): Response
    // {
        

    //     $product = $repo->findOneBy(['id' => $id]); ou $repo->findOneBy(['size' => $size]);
    //     $product = $repo->find($id);
    //     if($product === null) {
    //         throw $this->createNotFoundException("Product not found ");
    //     }
    //     return $this->render('product/show.html.twig', [
    //         'product' => $product
    //     ]);
    // }

    #[Route('product/new', name: 'new_product')]
    public function new(Request $request, EntityManagerInterface $manager): Response
    {
        $product = new Product();
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            $manager->persist($product);
            $manager->flush();
            return $this->redirectToRoute('show_product', [
                'id' => $product->getId()
            ]);
        }

        return $this->render('product/new.html.twig',[
            'form'=>$form
        ]);
    }

}

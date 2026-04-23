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

    #[Route('/product/{id<\d+>}', name: 'product_show')]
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
        $form = $this->createForm(ProductType::class, $product,);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()) {
            $manager->persist($product);
            $manager->flush();
            $this->addFlash(
                'notice',
                'Product added successfully!'
            );
            return $this->redirectToRoute('product_show', [
                'id' => $product->getId()
            ]);
        }

        return $this->render('product/new.html.twig',[
            'form'=>$form
        ]);
    }

    #[Route('/product/{id<\d+>}/edit', name: 'product_edit')]
    public function edit(Product $product, Request $request, EntityManagerInterface $manager): Response
    {
        $form = $this->createForm(ProductType::class, $product, ['is_edit' => true]);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()) {
            $manager->flush();
            $this->addFlash(
                'notice',
                'Product updated successfully!'
            );
            return $this->redirectToRoute('product_show', [
                'id' => $product->getId()
            ]);
        }
        return $this->render('product/edit.html.twig',[
            'form'=>$form
        ]);
    }

    #[Route('product/{id<\d+>}/delete', name: 'product_delete')]
    public function delete(Product $product, Request $request, EntityManagerInterface $manager): Response
    {
        if($request->isMethod('POST')){
            $manager->remove($product);
            $manager->flush();
            $this->addFlash(
                'notice',
                'Product deleted successfully!'
            );
            return $this->redirectToRoute('product_page');
            // return $this->redirectToRoute('home_page');
        }
        
        return $this->render('product/delete.html.twig', ['id' => $product->getId(), 'product' => $product]);
    }

}

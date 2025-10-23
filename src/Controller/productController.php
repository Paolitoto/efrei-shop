<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


class productController extends AbstractController
{

    #[Route('/product/{id}', name: 'product')]
    public function RenderSingleProduct($id, ProductRepository $productRepository): Response
    {
        $product = $productRepository->find($id);


        return $this->render('product.html.twig',
            [
            'product' => $product
        ]);

    }


    #[Route('/products', name: 'products')]
    public function RenderAllProducts(ProductRepository $productRepository): Response
    {

        $products = $productRepository->findAll();
        return $this->render('listProduct.html.twig',[
            'products' => $products,
        ]);
    }


    #[Route('/createProduct', name: 'createProduct')]
    public function  CreateProduct(Request $request, EntityManagerInterface $entityManager,): Response
    {
        $product = null;

        if ($request->isMethod('POST')) {
            $title = $request->request->get('title');
            $description = $request->request->get('description');
            $price = $request->request->get('price');
            $promo_price = $request->request->get('promo_price');
            // Si vide, on met 0, sinon on convertit en float
            $promo_price = $promo_price === '' ? 0 : (float)$promo_price;
            $image = $request->request->get('image');

            $product = new Product();

            $product->setTitle($title);
            $product->setDescription($description);
            $product->setPrice($price);
            $product->setPromoPrice($promo_price);
            $product->setImage($image);

            $entityManager->persist($product);
            $entityManager->flush();
        }
        return $this->render('createProduct.html.twig',[
            'product' => $product
        ]);
    }

    #[Route('/updateProduct/{id}', name: 'updateProduct')]
    public function UpdateProduct(Request $request,$id, EntityManagerInterface $entityManager,ProductRepository $productRepository): Response
    {
        $oldProduct = $productRepository->find($id);

        if ($request->isMethod('POST')) {
            $title = $request->request->get('title');
            $description = $request->request->get('description');
            $price = $request->request->get('price');
            $promo_price = $request->request->get('promo_price');
            $image = $request->request->get('image');

            $product = $entityManager->getRepository(Product::class)->find($id);
            $product->setTitle($title);
            $product->setDescription($description);
            $product->setPrice($price);
            $product->setPromoPrice($promo_price);
            $product->setImage($image);

            $entityManager->persist($product);
            $entityManager->flush();
        }
        return $this->render('updateProduct.html.twig',[
            'product' => $oldProduct
        ]);
    }

    #[Route('/deleteProduct/{id}', name: 'deleteProduct')]
    public function DeleteProduct($id, EntityManagerInterface $entityManager,ProductRepository $productRepository): Response
    {
        $product = $productRepository->find($id);

        $entityManager->remove($product);
        $entityManager->flush();

        return $this->redirectToRoute('products');

    }


    #[Route('/add-to-cart', name: 'addToCart')]
    public function addToCart(Request $request, ProductRepository $productRepository): Response
    {
        $message = null;

        if ($request->isMethod('POST')) {
            $name = $request->request->get('name');
            $surname = $request->request->get('surname');
            $email = $request->request->get('email');
            $productId = $request->request->get('product');

            // Validation simple
            if (!$name || !$email || !$productId) {
                $message = "Veuillez remplir tous les champs obligatoires.";
            } elseif (strlen($email) <= 5) {
                $message = "L'email doit contenir plus de 5 caractères.";
            } else {
                $message = "Votre produit a bien été ajouté au panier !";
            }
        }

        $products = $productRepository->findAll();

        return $this->render('addToCart.html.twig', [
            'products' => $products,
            'message' => $message
        ]);
    }

    #[Route('/contact', name: 'contact')]
    public function contact(Request $request): Response
    {
        $message = null;

        if ($request->isMethod('POST')) {
            $name = $request->request->get('name');
            $surname = $request->request->get('surname');
            $email = $request->request->get('email');
            $subject = $request->request->get('subject');
            $content = $request->request->get('content');

            // Validation simple
            if (!$name || !$email || !$subject || !$content) {
                $message = "Veuillez remplir tous les champs obligatoires.";
            } else {
                $message = "Notre équipe a bien reçu le message, elle reviendra vers vous.";
            }
        }

        return $this->render('contact.html.twig', [
            'message' => $message
        ]);
    }


}

<?php
namespace App\Controller;

use App\Entity\Product;
use App\Form\ProductType;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class ProductController extends AbstractController
{
    // ======================
    // Llistat públic amb paginació
    // ======================
    #[Route('/product', name: 'app_product_index', methods: ['GET'])]
    public function index(ProductRepository $repo, Request $request): Response
    {
        $page = $request->query->getInt('page', 1); // pàgina actual
        $limit = 6; // productes per pàgina
        $offset = ($page - 1) * $limit;

        // Productes paginats
        $products = $repo->findBy([], ['createdAt' => 'DESC'], $limit, $offset);

        // Comptar total de productes
        $total = $repo->count([]);
        $totalPages = ceil($total / $limit);

        return $this->render('product/index.html.twig', [
            'products' => $products,
            'currentPage' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    // ======================
    // Llistat dels productes de l'usuari autenticat amb paginació
    // ======================
    #[Route('/product/my/products', name: 'app_my_products', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function myProducts(ProductRepository $repo, Request $request): Response
    {
        $page = $request->query->getInt('page', 1);
        $limit = 6;
        $offset = ($page - 1) * $limit;

        $user = $this->getUser();

        $products = $repo->findBy(['owner' => $user], ['createdAt' => 'DESC'], $limit, $offset);
        $total = $repo->count(['owner' => $user]);
        $totalPages = ceil($total / $limit);

        return $this->render('product/index.html.twig', [
            'products' => $products,
            'title' => 'Els meus productes',
            'show_actions' => true,
            'show_new_button' => true,
            'currentPage' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    // ======================
    // Crear un nou producte
    // ======================
    #[Route('/product/new', name: 'app_product_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $product = new Product();
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $product->setOwner($this->getUser());
            $product->setCreatedAt(new \DateTime());
            if (!$product->getImage()) {
                $product->setImage('https://loremflickr.com/400/300/product?lock=' . rand(1,1000));
            }
            $em->persist($product);
            $em->flush();

            $this->addFlash('success', 'Producte creat correctament!');
            return $this->redirectToRoute('app_product_show', ['id' => $product->getId()]);
        }

        return $this->render('product/new.html.twig', ['form' => $form]);
    }

    // ======================
    // Detall d'un producte
    // ======================
    #[Route('/product/{id}', name: 'app_product_show', methods: ['GET'])]
    public function show(Product $product): Response
    {
        return $this->render('product/show.html.twig', ['product' => $product]);
    }

    // ======================
    // Editar un producte (només si ets propietari)
    // ======================
    #[Route('/product/{id}/edit', name: 'app_product_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function edit(Request $request, Product $product, EntityManagerInterface $em): Response
    {
        if ($product->getOwner() !== $this->getUser()) {
            throw $this->createAccessDeniedException('No pots editar aquest producte.');
        }

        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Producte actualitzat!');
            return $this->redirectToRoute('app_product_show', ['id' => $product->getId()]);
        }

        return $this->render('product/edit.html.twig', ['form' => $form, 'product' => $product]);
    }

    // ======================
    // Esborrar producte (només si ets propietari i token CSRF vàlid)
    // ======================
    #[Route('/product/{id}/delete', name: 'app_product_delete', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function delete(Request $request, Product $product, EntityManagerInterface $em): Response
    {
        if ($product->getOwner() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($this->isCsrfTokenValid('delete' . $product->getId(), $request->request->get('_token'))) {
            $em->remove($product);
            $em->flush();
            $this->addFlash('success', 'Producte esborrat!');
        }

        return $this->redirectToRoute('app_product_index');
    }
}
<?php
namespace App\Controller;

use App\Entity\Author;
use App\Repository\AuthorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Form\AuthorType;
use Symfony\Component\HttpFoundation\Request;

class AuthorController extends AbstractController
{
    #[Route('/author', name: 'app_author')]
    public function index(AuthorRepository $repository): Response
    {
        $authors = $repository->findAll();
        
        return $this->render('author/index.html.twig', [
            'authors' => $authors,
        ]);
    }

#[Route('/author/add-static', name: 'author_add_static')]
public function addStatic(EntityManagerInterface $em): Response
{
    $author = new Author();
    $author->setUsername('Molière');
    $author->setEmail('moliere@email.com');
    
    $em->persist($author);
    $em->flush();
    
    return $this->redirectToRoute('app_author');
}
#[Route('/author/add', name: 'author_add')]
public function add(Request $request, EntityManagerInterface $em): Response
{
    $author = new Author();
    $form = $this->createForm(AuthorType::class, $author);
    
    $form->handleRequest($request);
    
    if ($form->isSubmitted() && $form->isValid()) {
        $em->persist($author);
        $em->flush();
        
        return $this->redirectToRoute('app_author');
    }
    
    return $this->render('author/add.html.twig', [
        'form' => $form->createView(),
    ]);
}
#[Route('/author/edit/{id}', name: 'author_edit')]
public function edit(int $id, Request $request, AuthorRepository $repository, EntityManagerInterface $em): Response
{
    $author = $repository->find($id);
    
    if (!$author) {
        throw $this->createNotFoundException('Auteur non trouvé');
    }
    
    $form = $this->createForm(AuthorType::class, $author);
    $form->handleRequest($request);
    
    if ($form->isSubmitted() && $form->isValid()) {
        $em->flush();
        return $this->redirectToRoute('app_author');
    }
    
    return $this->render('author/edit.html.twig', [
        'form' => $form->createView(),
        'author' => $author,
    ]);
}

#[Route('/author/delete/{id}', name: 'author_delete')]
public function delete(int $id, AuthorRepository $repository, EntityManagerInterface $em): Response
{
    $author = $repository->find($id);
    
    if (!$author) {
        throw $this->createNotFoundException('Auteur non trouvé');
    }
    
    $em->remove($author);
    $em->flush();
    
    return $this->redirectToRoute('app_author');
}
}
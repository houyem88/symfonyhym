<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AuthorController extends AbstractController
{
    #[Route('/author', name: 'app_author')]
    public function index(): Response
    {
        return $this->render('author/index.html.twig', [
            'controller_name' => 'AuthorController',
        ]);
    }
    #[Route(path:'/authorname/{name}',name:'showauthor')]
    public function ShowAuthor($name) {
        return $this->render('author/show.html.twig',['nom'=>$name]);



    }
    #[Route('/afficher',name:'afficher')]
    public function Afficher() {
        return new Response('Hello');
    }
    
        #[Route('/authors', name: 'author_list')]
        public function listAuthors(): Response
        {
            $authors = [
                [
                    'id' => 1,
                    'picture' => '1.jpg',
                    'username' => 'Victor Hugo',
                    'email' => 'victor.hugo@gmail.com',
                    'nb_books' => 100,
                ],
                [
                    'id' => 2,
                    'picture' => '7.webp',
                    'username' => 'William Shakespeare',
                    'email' => 'william.shakespeare@gmail.com',
                    'nb_books' => 200,
                ],
                [
                    'id' => 3,
                    'picture' => 'wp8108494.jpg',
                    'username' => 'Taha Hussein',
                    'email' => 'taha.hussein@gmail.com',
                    'nb_books' => 300,
                ],
            ];
    
            return $this->render('author/list.html.twig', [
                'authors' => $authors,
            ]);
        }
    }



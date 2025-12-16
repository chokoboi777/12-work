<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class MovieController extends AbstractController
{
    private array $movies = [
        ['id' => 1, 'title' => 'Inception', 'year' => 2010, 'description' => 'Фильм о подсознании и мечтах.'],
        ['id' => 2, 'title' => 'Star Wars', 'year' => 1980, 'description' => 'Фильм о планетах,космосе,звездых войнах.'],
        ['id' => 3, 'title' => 'Interstellar', 'year' => 2014, 'description' => 'Космическая эпопея о путешествии сквозь червоточины.'],
        ['id' => 4, 'title' => 'The Fast and the Furious', 'year' => 2000, 'description' => 'Фильм о машинах,смесь гонок и боевиков.'],
    ];

    #[Route('/movies', name: 'movies_index')]
    public function index(): Response
    {
        return $this->render('movies/index.html.twig', [
            'movies' => $this->movies,
        ]);
    }

    #[Route('/movies/random', name: 'movies_random')]
    public function random(): Response
    {
        $randomMovie = $this->movies[array_rand($this->movies)];

        return $this->render('movies/random.html.twig', [
            'movie' => $randomMovie,
        ]);
    }

    #[Route('/movies/{id}', name: 'movies_show')]
    public function show(int $id): Response
    {
        $movie = null;
        foreach ($this->movies as $m) {
            if ($m['id'] === $id) {
                $movie = $m;
                break;
            }
        }

        if (!$movie) {
            throw $this->createNotFoundException('Фильм не найден');
        }

        return $this->render('movies/show.html.twig', [
            'movie' => $movie,
        ]);
    }
}

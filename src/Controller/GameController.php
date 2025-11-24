<?php

namespace App\Controller;

use App\Entity\Score;
use App\Repository\QuestionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;

class GameController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(Request $request, SessionInterface $session): Response
    {
        // Se enviou o formulário com o nome
        if ($request->isMethod('POST')) {
            $name = $request->request->get('player_name');
            if ($name) {
                $session->set('player_name', $name);
                $session->set('level', 1);
                $session->set('prize', 0);
                return $this->redirectToRoute('app_play');
            }
        }

        return $this->render('game/index.html.twig');
    }

    #[Route('/jogar', name: 'app_play')]
    public function play(SessionInterface $session, QuestionRepository $repo): Response
    {
        $level = $session->get('level', 1);
        $questions = $repo->findBy(['prizeLevel' => $level]);

        // Vitória total
        if (!$questions || $level > 4) {
            return $this->redirectToRoute('app_save_score', ['status' => 'win']);
        }

        $question = $questions[array_rand($questions)];

        return $this->render('game/play.html.twig', [
            'q' => $question,
            'prize' => $session->get('prize'),
            'player_name' => $session->get('player_name')
        ]);
    }

    // Rota AJAX: O Javascript chama essa rota para validar sem recarregar a página
    #[Route('/api/check/{id}', name: 'app_api_check', methods: ['POST'])]
    public function checkApi(Request $request, SessionInterface $session, QuestionRepository $repo, int $id): JsonResponse
    {
        $payload = json_decode($request->getContent(), true);
        $answer = (int) ($payload['option'] ?? -1);
        
        $question = $repo->find($id);
        $isCorrect = $question->getCorrectIndex() === $answer;

        if ($isCorrect) {
            $prize = $session->get('prize');
            $newPrize = ($prize == 0) ? 1000 : $prize * 10; // Regra do Milhão
            $session->set('prize', $newPrize);
            $session->set('level', $session->get('level') + 1);
        } else {
            // Se errou, perde tudo (regra padrão) ou ganha pouco. Vamos zerar para simplificar.
            $session->set('prize', 0); 
        }

        return new JsonResponse([
            'correct' => $isCorrect,
            'correctIndex' => $question->getCorrectIndex()
        ]);
    }

    #[Route('/desistir', name: 'app_give_up')]
    public function giveUp(SessionInterface $session): Response
    {
        // Perde metade
        $currentPrize = $session->get('prize', 0);
        $session->set('prize', $currentPrize / 2);
        
        return $this->redirectToRoute('app_save_score', ['status' => 'giveup']);
    }

    #[Route('/salvar-placar/{status}', name: 'app_save_score')]
    public function saveScore(string $status, SessionInterface $session, EntityManagerInterface $em): Response
    {
        $score = new Score();
        $score->setPlayerName($session->get('player_name', 'Anônimo'));
        $score->setPrize($session->get('prize', 0));
        $score->setPlayedAt(new \DateTimeImmutable());

        $em->persist($score);
        $em->flush();

        // Renderiza a tela final correta
        if ($status === 'win') return $this->render('game/win.html.twig', ['prize' => $score->getPrize()]);
        if ($status === 'giveup') return $this->render('game/giveup.html.twig', ['prize' => $score->getPrize()]);
        
        return $this->render('game/game_over.html.twig');
    }

    #[Route('/placar', name: 'app_leaderboard')]
    public function leaderboard(EntityManagerInterface $em): Response
    {
        // Busca os top 10 maiores prêmios
        $scores = $em->getRepository(Score::class)->findBy([], ['prize' => 'DESC'], 10);
        
        return $this->render('game/leaderboard.html.twig', [
            'scores' => $scores
        ]);
    }
}
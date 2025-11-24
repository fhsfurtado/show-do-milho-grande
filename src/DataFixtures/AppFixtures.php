<?php

namespace App\DataFixtures;

use App\Entity\Question;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $data = [
            // Nível 1 - Fácil
            ['q' => 'Qual destes pratos é feito à base de milho?', 'opt' => ['Sushi', 'Pamonha', 'Feijoada', 'Acarajé'], 'correct' => 1, 'level' => 1],
            ['q' => 'O milho é originário de qual continente?', 'opt' => ['Europa', 'Ásia', 'América', 'Oceania'], 'correct' => 2, 'level' => 1],
            ['q' => 'Segundo a lenda, o que acontece se você disser "Bloody Mary" três vezes no espelho?', 'opt' => ['Aparece um fantasma', 'Você ganha dinheiro', 'Começa a chover', 'O espelho quebra'], 'correct' => 0, 'level' => 1],
            ['q' => 'Qual é a cor da caixa-preta dos aviões?', 'opt' => ['Preta', 'Laranja', 'Branca', 'Vermelha'], 'correct' => 1, 'level' => 1],
            ['q' => 'Quem é a namorada do Mickey Mouse?', 'opt' => ['Margarida', 'Minnie', 'Clarabela', 'Cinderela'], 'correct' => 1, 'level' => 1],
            ['q' => 'Quantos dias tem um ano bissexto?', 'opt' => ['364', '365', '366', '368'], 'correct' => 2, 'level' => 1],
            ['q' => 'Qual destas é uma fruta cítrica?', 'opt' => ['Banana', 'Maçã', 'Limão', 'Abacate'], 'correct' => 2, 'level' => 1],
            ['q' => 'Em que país ficam as famosas pirâmides de Gizé?', 'opt' => ['México', 'Egito', 'Peru', 'Índia'], 'correct' => 1, 'level' => 1],
            ['q' => 'Qual é o coletivo de lobos?', 'opt' => ['Matilha', 'Alcateia', 'Cardume', 'Rebanho'], 'correct' => 1, 'level' => 1],
            
            // Nível 2 - Médio
            ['q' => 'Qual país é o maior produtor mundial de milho?', 'opt' => ['Brasil', 'China', 'EUA', 'Argentina'], 'correct' => 2, 'level' => 2],
            ['q' => 'Como se chama a boneca de milho do Sítio do Picapau Amarelo?', 'opt' => ['Emília', 'Narizinho', 'Visconde', 'Cuca'], 'correct' => 0, 'level' => 2],
            ['q' => 'Qual é o menor país do mundo?', 'opt' => ['Mônaco', 'Vaticano', 'Malta', 'San Marino'], 'correct' => 1, 'level' => 2],
            ['q' => 'Quem pintou a "Mona Lisa"?', 'opt' => ['Michelangelo', 'Van Gogh', 'Leonardo da Vinci', 'Pablo Picasso'], 'correct' => 2, 'level' => 2],
            ['q' => 'Quantos lados tem um hexágono?', 'opt' => ['5', '6', '7', '8'], 'correct' => 1, 'level' => 2],
            ['q' => 'Qual personagem folclórico brasileiro tem os pés virados para trás?', 'opt' => ['Saci-Pererê', 'Curupira', 'Boitatá', 'Mula sem cabeça'], 'correct' => 1, 'level' => 2],
            ['q' => 'Na tabela periódica, qual é o símbolo do Ouro?', 'opt' => ['Ou', 'Go', 'Au', 'Ag'], 'correct' => 2, 'level' => 2], // Au vem de Aurum
            ['q' => 'Qual a capital da Austrália?', 'opt' => ['Sydney', 'Melbourne', 'Canberra', 'Perth'], 'correct' => 2, 'level' => 2], // A pegadinha clássica
            ['q' => 'Quem escreveu "Dom Casmurro"?', 'opt' => ['Jorge Amado', 'Machado de Assis', 'José de Alencar', 'Clarice Lispector'], 'correct' => 1, 'level' => 2],

            // Nível 3 - Difícil
            ['q' => 'Qual o nome científico do milho?', 'opt' => ['Zea mays', 'Oryza sativa', 'Triticum', 'Phaseolus vulgaris'], 'correct' => 0, 'level' => 3],
            ['q' => 'O que significa a palavra indígena "Ubirajara"?', 'opt' => ['Senhor da Lança', 'Senhor do Milho', 'Guerreiro Forte', 'Pajé Sabio'], 'correct' => 0, 'level' => 3],
            ['q' => 'Em que ano ocorreu a Proclamação da República no Brasil?', 'opt' => ['1822', '1888', '1889', '1900'], 'correct' => 2, 'level' => 3],
            ['q' => 'Qual é o nome do menor osso do corpo humano?', 'opt' => ['Fêmur', 'Estribo', 'Martelo', 'Bigorna'], 'correct' => 1, 'level' => 3],
            ['q' => 'Qual destas NÃO é uma das 7 maravilhas do mundo moderno?', 'opt' => ['Cristo Redentor', 'Coliseu', 'Torre Eiffel', 'Machu Picchu'], 'correct' => 2, 'level' => 3],
            ['q' => 'O que estuda a "Vexilologia"?', 'opt' => ['Selos', 'Bandeiras', 'Moedas', 'Insetos'], 'correct' => 1, 'level' => 3],
            ['q' => 'Qual país venceu a primeira Copa do Mundo de Futebol, em 1930?', 'opt' => ['Brasil', 'Itália', 'Uruguai', 'Alemanha'], 'correct' => 2, 'level' => 3],
            ['q' => 'Quem foi a primeira mulher a ganhar um Prêmio Nobel?', 'opt' => ['Madre Teresa', 'Marie Curie', 'Rosa Parks', 'Princesa Diana'], 'correct' => 1, 'level' => 3],
            ['q' => 'Em "O Senhor dos Anéis", quantos anéis de poder foram dados aos Anões?', 'opt' => ['Três', 'Sete', 'Nove', 'Um'], 'correct' => 1, 'level' => 3],

            // Nível 4 - Show do Milho
            ['q' => 'Quantos grãos tem, em média, uma espiga de milho?', 'opt' => ['200', '400', '800', '1200'], 'correct' => 2, 'level' => 4],
            ['q' => 'Qual é o nome da fobia de quem tem medo do número 13?', 'opt' => ['Agorafobia', 'Triscaidecafobia', 'Claustrofobia', 'Bolsonarismo'], 'correct' => 1, 'level' => 4],
            ['q' => 'Na mitologia grega, quem cortou a cabeça da Medusa?', 'opt' => ['Hércules', 'Teseu', 'Perseu', 'Aquiles'], 'correct' => 2, 'level' => 4],
            ['q' => 'Qual destes presidentes americanos foi o único a renunciar ao cargo?', 'opt' => ['John F. Kennedy', 'Richard Nixon', 'Bill Clinton', 'Abraham Lincoln'], 'correct' => 1, 'level' => 4],
            ['q' => 'Onde fica localizado o Monte Kilimanjaro?', 'opt' => ['Quênia', 'Tanzânia', 'África do Sul', 'Etiópia'], 'correct' => 1, 'level' => 4],
            ['q' => 'Quantas teclas tem um piano clássico padrão?', 'opt' => ['66', '78', '88', '92'], 'correct' => 2, 'level' => 4],
            ['q' => 'Qual era o nome de batismo de Aleijadinho?', 'opt' => ['Antônio Francisco Lisboa', 'Manuel da Costa Ataíde', 'José Joaquim da Silva', 'Francisco Xavier'], 'correct' => 0, 'level' => 4],
            ['q' => 'Em que cidade foi assinado o tratado que pôs fim à Primeira Guerra Mundial?', 'opt' => ['Berlim', 'Londres', 'Versalhes', 'Genebra'], 'correct' => 2, 'level' => 4],
        ];

        foreach ($data as $item) {
            $q = new Question();
            $q->setStatement($item['q']);
            $q->setOptions($item['opt']);
            $q->setCorrectIndex($item['correct']);
            $q->setPrizeLevel($item['level']);
            $manager->persist($q);
        }

        $manager->flush();
    }
}
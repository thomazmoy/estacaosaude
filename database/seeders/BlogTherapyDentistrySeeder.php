<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PublishStatus;
use App\Models\BlogPost;
use App\Models\Dentistry;
use App\Models\Page;
use App\Models\Therapy;
use Illuminate\Database\Seeder;

class BlogTherapyDentistrySeeder extends Seeder
{
    public function run(): void
    {
        // 1. Páginas institucionais de Terapias e Odontologia
        Page::firstOrCreate(
            ['slug' => 'terapias'],
            [
                'title' => 'Terapias Especializadas',
                'content' => 'Tratamentos especializados em fisioterapia, psicologia, fonoaudiologia, nutrição e terapia ocupacional para sua recuperação integral.',
                'meta_title' => 'Terapias Especializadas | Clínica Base',
                'meta_description' => 'Conheça nossos atendimentos em Fisioterapia, Psicologia, Nutrição e Fonoaudiologia. Agendamento facilitado e equipe qualificada.',
                'status' => PublishStatus::Published,
                'published_at' => now(),
            ]
        );

        Page::firstOrCreate(
            ['slug' => 'odontologia'],
            [
                'title' => 'Odontologia',
                'content' => 'Cuidado completo com seu sorriso: profilaxia, restaurações estéticas, clareamento, ortodontia e implantes dentários com tecnologia avançada.',
                'meta_title' => 'Odontologia | Clínica Base',
                'meta_description' => 'Dentistas experientes em clínica geral, ortodontia e estética dental. Cuidado preventivo e reabilitação oral com condições acessíveis.',
                'status' => PublishStatus::Published,
                'published_at' => now(),
            ]
        );

        // 2. Terapias Iniciais
        $therapies = [
            [
                'title' => 'Fisioterapia Motora e Traumato-Ortopédica',
                'specialty' => 'Fisioterapia',
                'slug' => 'terapia/fisioterapia-motora',
                'summary' => 'Reabilitação de lesões articulares, dores na coluna, pós-operatório e recuperação da mobilidade funcional.',
                'content' => '<h3><strong>Recupere sua mobilidade e viva sem dor</strong></h3><p>A Fisioterapia Motora e Traumato-Ortopédica da Clínica Base é voltada para a avaliação e tratamento de disfunções musculoesqueléticas, dores articulares e limitação de movimentos.</p><h3><strong>Indicações comuns</strong></h3><ul><li>Dores crônicas na coluna vertebral (lombalgias e cervicalgias)</li><li>Tendinites, bursites e fascite plantar</li><li>Pós-operatório de ligamentos, próteses e fraturas</li><li>Reabilitação de lesões esportivas e ocupacionais</li></ul><h3><strong>Metodologia do atendimento</strong></h3><p>Cada sessão é individualizada, combinando cinesioterapia, eletroterapia, terapia manual e exercícios funcionais com acompanhamento constante do fisioterapeuta.</p>',
                'original_price' => 120.00,
                'price' => 85.00,
                'order' => 1,
            ],
            [
                'title' => 'Psicologia Clínica e Terapia Cognitivo-Comportamental',
                'specialty' => 'Psicologia',
                'slug' => 'terapia/psicologia-clinica',
                'summary' => 'Acolhimento para ansiedade, estresse, depressão, burnout e desenvolvimento de inteligência emocional.',
                'content' => '<h3><strong>Cuidado acolhedor para sua saúde mental</strong></h3><p>A psicoterapia oferece um espaço seguro, ético e sigiloso para que você compreenda suas emoções, pensamentos e padrões de comportamento.</p><h3><strong>Como a terapia pode ajudar você?</strong></h3><ul><li>Manejo da ansiedade, crises de pânico e fobias</li><li>Acompanhamento de episódios depressivos e esgotamento profissional</li><li>Fortalecimento da autoestima e regulação emocional</li><li>Orientação em momentos de transição de vida e luto</li></ul><p>Atendimento focado em técnicas práticas e fundamentadas na TCC (Terapia Cognitivo-Comportamental).</p>',
                'original_price' => 150.00,
                'price' => 110.00,
                'order' => 2,
            ],
            [
                'title' => 'Nutrição Clínica e Comportamental',
                'specialty' => 'Nutrição',
                'slug' => 'terapia/nutricao-clinica',
                'summary' => 'Planos alimentares personalizados para emagrecimento saudável, controle de diabetes, colesterol e hipertrofia.',
                'content' => '<h3><strong>Alimentação inteligente que transforma sua saúde</strong></h3><p>A consulta nutricional na Clínica Base vai muito além de dietas restritivas. Nosso objetivo é construir uma relação saudável e sustentável com a comida, respeitando sua rotina e preferências.</p><h3><strong>O que inclui o atendimento:</strong></h3><ol><li>Avaliação de composição corporal e bioimpedância</li><li>Análise de exames laboratoriais e histórico alimentar</li><li>Elaboração de cardápio individualizado e flexível</li><li>Suporte contínuo para alcance de metas de saúde e bem-estar</li></ol>',
                'original_price' => 140.00,
                'price' => 95.00,
                'order' => 3,
            ],
            [
                'title' => 'Fonoaudiologia Infantil e Adulto',
                'specialty' => 'Fonoaudiologia',
                'slug' => 'terapia/fonoaudiologia',
                'summary' => 'Diagnóstico e tratamento de alterações da fala, linguagem, voz, deglutição e processamento auditivo.',
                'content' => '<h3><strong>Comunicação e qualidade vocal ao seu alcance</strong></h3><p>A Fonoaudiologia atua na prevenção, avaliação e terapia dos distúrbios da comunicação humana em todas as faixas etárias.</p><h3><strong>Principais áreas de atuação:</strong></h3><ul><li>Atraso no desenvolvimento da fala e linguagem em crianças</li><li>Gagueira, trocas fonéticas e dificuldades de articulação</li><li>Disfonias e reabilitação vocal para profissionais da voz</li><li>Alterações de deglutição (disfagia) e respiração oral</li></ul>',
                'original_price' => 130.00,
                'price' => 90.00,
                'order' => 4,
            ],
        ];

        foreach ($therapies as $t) {
            Therapy::firstOrCreate(
                ['slug' => $t['slug']],
                array_merge($t, [
                    'status' => PublishStatus::Published,
                    'published_at' => now(),
                ])
            );
        }

        // 3. Odontologia Inicial
        $dentistries = [
            [
                'title' => 'Limpeza Dental e Profilaxia com Aplicação de Flúor',
                'specialty' => 'Clínica Geral',
                'slug' => 'odontologia/limpeza-dental-profilaxia',
                'summary' => 'Remoção de tártaro, placa bacteriana e manchas superficiais com acabamento polido e proteção de flúor.',
                'content' => '<h3><strong>Prevenção essencial para dentes e gengivas saudáveis</strong></h3><p>A profilaxia profissional é a base para evitar gengivite, cáries e mau hálito. Realizada com ultrassom moderno para remoção rápida e indolor de cálculos dentários.</p><h3><strong>Passo a passo da profilaxia:</strong></h3><ol><li>Inspeção clínica e diagnóstico de cáries iniciais</li><li>Raspagem ultrassônica do tártaro acumulado</li><li>Jato de bicarbonato e polimento coronário</li><li>Aplicação tópica de flúor concentrado para remineralização</li></ol>',
                'original_price' => 160.00,
                'price' => 99.00,
                'order' => 1,
            ],
            [
                'title' => 'Clareamento Dental a Laser / Consultório',
                'specialty' => 'Estética Dental',
                'slug' => 'odontologia/clareamento-dental',
                'summary' => 'Resultados visíveis na primeira sessão: dentes mais brancos com gel clareador de alta tecnologia e segurança.',
                'content' => '<h3><strong>Conquiste um sorriso radiante e confiante</strong></h3><p>O clareamento dental em consultório é indicado para quem busca rapidez e segurança na remoção de pigmentações profundas do esmalte dentário.</p><h3><strong>Vantagens do procedimento:</strong></h3><ul><li>Até 4 tons mais claros na primeira aplicação</li><li>Proteção gengival avançada com barreira de isolamento</li><li>Supervisão odontológica direta para controle de sensibilidade</li><li>Procedimento rápido realizado em cerca de 60 minutos</li></ul>',
                'original_price' => 500.00,
                'price' => 349.00,
                'order' => 2,
            ],
            [
                'title' => 'Avaliação e Tratamento Ortodôntico (Aparelhos)',
                'specialty' => 'Ortodontia',
                'slug' => 'odontologia/ortodontia',
                'summary' => 'Correção do alinhamento dentário e mordida com aparelhos fixos metálicos, estéticos ou alinhadores invisíveis.',
                'content' => '<h3><strong>Harmonia e função para o seu sorriso</strong></h3><p>A ortodontia corrige apinhamentos, mordidas cruzadas e dentes tortos, facilitando a mastigação e prevenindo desgastes precoces.</p><h3><strong>Opções de aparelhos disponíveis:</strong></h3><ul><li>Aparelhos fixos convencionais e autoligados</li><li>Aparelhos fixos estéticos (porcelana ou safira)</li><li>Alinhadores ortodônticos transparentes</li><li>Contenções ortodônticas personalizadas pós-tratamento</li></ul>',
                'original_price' => 150.00,
                'price' => 79.00,
                'order' => 3,
            ],
            [
                'title' => 'Restauração Estética em Resina Composta',
                'specialty' => 'Dentística Restauradora',
                'slug' => 'odontologia/restauracao-estetica',
                'summary' => 'Eliminação de cáries e reconstrução anatômica do dente com resinas que mimetizam a cor natural do dente.',
                'content' => '<h3><strong>Dentes restaurados com imperceptibilidade visual</strong></h3><p>Substitua restaurações antigas e trate cavidades com materiais odontológicos biocompatíveis de altíssima durabilidade e aderência.</p>',
                'original_price' => 140.00,
                'price' => 95.00,
                'order' => 4,
            ],
        ];

        foreach ($dentistries as $d) {
            Dentistry::firstOrCreate(
                ['slug' => $d['slug']],
                array_merge($d, [
                    'status' => PublishStatus::Published,
                    'published_at' => now(),
                ])
            );
        }

        // 4. Artigos Iniciais do Blog
        $posts = [
            [
                'title' => 'Check-up Cardiológico: quando fazer e quais exames são essenciais?',
                'slug' => 'blog/quando-fazer-check-up-cardiologico',
                'category' => 'Cardiologia & Prevenção',
                'author_name' => 'Dra. Carolina Mendes',
                'summary' => 'Descubra os principais sinais silenciosos do coração e a idade recomendada para iniciar o acompanhamento preventivo.',
                'content' => '<h2>Por que o coração exige atenção antes dos primeiros sintomas?</h2><p>As doenças cardiovasculares continuam sendo a principal causa de mortalidade no Brasil e no mundo. O grande perigo é que problemas como hipertensão e acúmulo de placas ateroscleróticas costumam se desenvolver silenciosamente por anos sem causar nenhuma dor aparente.</p><h3>Quem deve fazer o check-up preventivo?</h3><ul><li>Homens a partir dos 35 anos e mulheres a partir dos 40 anos</li><li>Pessoas com histórico familiar de infarto precoce, AVC ou morte súbita</li><li>Portadores de diabetes, colesterol elevado ou sobrepeso</li><li>Praticantes de atividades físicas de alta intensidade</li></ul><h3>Os exames fundamentais na consulta:</h3><p>O cardiologista inicia com anamnese aprofundada e aferição da pressão arterial, complementando com Eletrocardiograma de repouso (ECG), exames de sangue laboratoriais e, se indicado, Ecocardiograma com Doppler ou Teste Ergométrico.</p><p>Não deixe para depois: consulte seu cardiologista regularmente.</p>',
                'order' => 1,
            ],
            [
                'title' => 'Alimentação anti-inflamatória: o que comer para aumentar sua imunidade',
                'slug' => 'blog/alimentacao-anti-inflamatoria-imunidade',
                'category' => 'Nutrição & Bem-Estar',
                'author_name' => 'Equipe Clínica Base',
                'summary' => 'Como escolhas simples no prato ajudam a combater a inflamação celular, aumentar a disposição e proteger o organismo.',
                'content' => '<h2>O poder dos alimentos naturais no combate à inflamação</h2><p>A inflamação crônica de baixo grau é a raiz de problemas como fadiga crônica, obesidade, dores articulares e alterações metabólicas. Adotar alimentos frescos e nutritivos é o primeiro remédio para restaurar o equilíbrio do seu corpo.</p><h3>Alimentos campeões em nutrientes:</h3><ul><li><strong>Frutas vermelhas e cítricas:</strong> ricas em antioxidantes e vitamina C.</li><li><strong>Peixes de águas profundas:</strong> fontes de ômega-3 protetor cardiovascular.</li><li><strong>Azeite de oliva extravirgem e castanhas:</strong> gorduras saudáveis que nutrem as membranas celulares.</li><li><strong>Temperos naturais:</strong> cúrcuma com pimenta-do-reino, gengibre, alho e alecrim.</li></ul><p>Consulte nosso time de nutricionistas para desenhar um plano feito sob medida para seu metabolismo.</p>',
                'order' => 2,
            ],
            [
                'title' => 'Como a fisioterapia previne lesões no trabalho e melhora sua postura',
                'slug' => 'blog/fisioterapia-previne-lesoes-trabalho',
                'category' => 'Fisioterapia & Saúde',
                'author_name' => 'Dr. Lucas Almeida',
                'summary' => 'Dicas ergonômicas e exercícios diários para quem passa muitas horas sentado ou em movimentos repetitivos.',
                'content' => '<h2>Dores nas costas no fim do dia de trabalho não são normais</h2><p>A rotina moderna, com horas contínuas em frente a computadores e telas de celular, tem provocado um aumento alarmante de queixas de dores cervicais, lombares e contraturas musculares.</p><h3>Cuidados indispensáveis na rotina:</h3><ol><li>Mantenha os pés totalmente apoiados no chão e os joelhos a 90 graus</li><li>A tela do monitor deve estar alinhada à altura dos seus olhos</li><li>Faça pausas de 3 a 5 minutos a cada hora para alongamento e hidratação</li><li>Fortaleça a musculatura do core com acompanhamento fisioterapêutico</li></ol>',
                'order' => 3,
            ],
        ];

        foreach ($posts as $p) {
            BlogPost::firstOrCreate(
                ['slug' => $p['slug']],
                array_merge($p, [
                    'status' => PublishStatus::Published,
                    'published_at' => now(),
                ])
            );
        }
    }
}

<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PublishStatus;
use App\Models\Redirect;
use App\Models\Therapy;
use Illuminate\Database\Seeder;

class TherapiesSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Redirecionamentos 301 de URLs legadas para as novas terapias
        $redirects = [
            'terapia/fisioterapia-motora' => 'terapia/sessao-de-fisioterapia',
            'terapia/psicologia-clinica' => 'terapia/sessao-de-psicoterapia',
            'terapia/fonoaudiologia' => 'terapia/sessao-de-fonoaudiologia',
            'terapia/nutricao-clinica' => 'terapias',
        ];

        foreach ($redirects as $from => $to) {
            Redirect::updateOrCreate(
                ['from_path' => $from],
                ['to_path' => $to, 'status_code' => 301]
            );
        }

        $therapies = [
            [
                'title' => 'Sessão de Fisioterapia',
                'specialty' => 'Fisioterapia',
                'slug' => 'terapia/sessao-de-fisioterapia',
                'summary' => 'Reabilitação motora, alívio de dores na coluna e articulações, recuperação pós-cirúrgica e melhora da mobilidade com fisioterapeutas dedicados.',
                'proposito' => 'restaurar sua capacidade de movimento, aliviar dores musculares e articulares agudas ou crônicas e devolver sua total independência física',
                'indicacoes' => [
                    'Dores na coluna lombar, cervical, dor ciática ou hérnia de disco',
                    'Reabilitação física após cirurgias ortopédicas (próteses de quadril, joelho ou reconstrução de ligamentos)',
                    'Lesões musculares, tendinites, bursites, entorses e traumas esportivos',
                    'Dificuldade para caminhar, perda de equilíbrio ou fraqueza muscular em idosos',
                    'Correção postural, alívio de tensões de trabalho (LER/DORT) e artrose articular',
                ],
                'beneficios' => [
                    '<strong>Alívio rápido de dores:</strong> técnicas manuais e eletroterapia para redução do quadro inflamatório.',
                    '<strong>Ganho de flexibilidade e força muscular:</strong> exercícios terapêuticos direcionados.',
                    '<strong>Prevenção de novas lesões:</strong> fortalecimento do core e reeducação biomecânica.',
                    '<strong>Recuperação funcional completa:</strong> retorno seguro às atividades físicas e rotina de trabalho.',
                ],
                'original_price' => 130.00,
                'price' => 95.00,
                'meta_title' => 'Sessão de Fisioterapia | Reabilitação e Alívio de Dores | Estação Saúde',
                'meta_description' => 'Agende sua Sessão de Fisioterapia na Estação Saúde: tratamento para dores na coluna, lesões musculares e reabilitação com preço acessível. Marque hoje!',
                'order' => 1,
            ],
            [
                'title' => 'Sessão de Psicoterapia',
                'specialty' => 'Psicologia',
                'slug' => 'terapia/sessao-de-psicoterapia',
                'summary' => 'Acolhimento emocional humanizado e sigiloso para ansiedade, depressão, estresse, autoconhecimento e equilíbrio da saúde mental.',
                'proposito' => 'oferecer um espaço seguro, acolhedor e livre de julgamentos para você compreender seus sentimentos, elaborar conflitos e desenvolver estratégias saudáveis para lidar com os desafios da vida',
                'indicacoes' => [
                    'Crises de ansiedade, angústia frequente, pensamentos acelerados ou sensação de aperto no peito',
                    'Tristeza profunda persistente, desânimo, falta de motivação ou sintomas depressivos',
                    'Sobrecarga emocional, esgotamento profissional (Burnout) e estresse crônico',
                    'Dificuldades nos relacionamentos afetivos, familiares ou no ambiente de trabalho',
                    'Superação de luto, separações, traumas passados e fases de transição na vida',
                    'Busca por autoconhecimento, inteligência emocional e fortalecimento da autoestima',
                ],
                'beneficios' => [
                    '<strong>Equilíbrio emocional e alívio da ansiedade:</strong> ferramentas práticas de enfrentamento.',
                    '<strong>Ressignificação de padrões de pensamento:</strong> superação de crenças limitantes e medos.',
                    '<strong>Fortalecimento da autoestima:</strong> maior clareza sobre suas potencialidades e limites.',
                    '<strong>Melhora nas relações interpessoais:</strong> comunicação assertiva e inteligência emocional.',
                ],
                'original_price' => 160.00,
                'price' => 119.00,
                'meta_title' => 'Sessão de Psicoterapia | Acolhimento e Saúde Mental | Estação Saúde',
                'meta_description' => 'Cuide do seu bem-estar emocional com a Sessão de Psicoterapia na Estação Saúde. Atendimento humanizado e sem julgamentos para ansiedade e estresse. Agende!',
                'order' => 2,
            ],
            [
                'title' => 'Sessão de Fonoaudiologia',
                'specialty' => 'Fonoaudiologia',
                'slug' => 'terapia/sessao-de-fonoaudiologia',
                'summary' => 'Desenvolvimento da fala, linguagem, dicção, motricidade orofacial, deglutição e cuidados com a voz para crianças, jovens e adultos.',
                'proposito' => 'estimular e aprimorar as funções da fala, comunicação humana, mastigação, respiração e deglutição em todas as etapas da vida',
                'indicacoes' => [
                    'Atraso na fala em crianças pequenas ou troca e omissão frequente de letras nas palavras',
                    'Dificuldades na leitura, escrita, alfabetização ou gagueira infantil e adulta',
                    'Rouquidão constante, cansaço vocal ao falar ou dores na garganta em profissionais da voz (professores, cantores e atendentes)',
                    'Dificuldade para engolir alimentos sólidos ou líquidos (disfagia), com engasgos frequentes',
                    'Respiração bucal, hábito de chupar o dedo ou uso prolongado de chupeta com alteração na arcada',
                    'Reabilitação da fala e deglutição após Acidente Vascular Cerebral (AVC) ou cirurgias',
                ],
                'beneficios' => [
                    '<strong>Comunicação clara e fluente:</strong> segurança e espontaneidade para falar em público e na escola.',
                    '<strong>Deglutição segura e sem engasgos:</strong> fortalecimento dos músculos orofaciais.',
                    '<strong>Saúde e longevidade vocal:</strong> técnicas de respiração e impostação para prevenir lesões nas cordas vocais.',
                    '<strong>Melhora no aprendizado escolar:</strong> superação de trocas fonéticas na escrita.',
                ],
                'original_price' => 140.00,
                'price' => 99.00,
                'meta_title' => 'Sessão de Fonoaudiologia | Fala, Linguagem e Voz | Estação Saúde',
                'meta_description' => 'Desenvolva a fala e a comunicação com a Sessão de Fonoaudiologia na Estação Saúde para crianças e adultos. Fonoaudiólogos experientes com valor acessível. Marque já!',
                'order' => 3,
            ],
            [
                'title' => 'Sessão de Terapia Ocupacional',
                'specialty' => 'Terapia Ocupacional',
                'slug' => 'terapia/sessao-de-terapia-ocupacional',
                'summary' => 'Estímulo à autonomia nas atividades do dia a dia, integração sensorial, desenvolvimento motor e adaptação para crianças, adultos e idosos.',
                'proposito' => 'capacitar o indivíduo a realizar com independência e eficácia suas atividades da vida diária, promovendo inclusão, desenvolvimento sensorial e qualidade de vida',
                'indicacoes' => [
                    'Crianças com dificuldades de coordenação motora fina (segurar o lápis, cortar, abotoar)',
                    'Transtorno do Espectro Autista (TEA) e disfunções de integração sensorial (incômodo com texturas, barulhos ou busca excessiva por movimento)',
                    'Transtorno de Déficit de Atenção e Hiperatividade (TDAH) e dificuldades no planejamento de tarefas',
                    'Recuperação da independência em adultos e idosos após AVC, traumatismos ou demências',
                    'Adaptação de rotinas e confecção de recursos de tecnologia assistiva para autonomia em casa',
                ],
                'beneficios' => [
                    '<strong>Independência nas tarefas diárias:</strong> autonomia para se alimentar, vestir e cuidar de si.',
                    '<strong>Regulação e integração sensorial:</strong> melhora no foco, na calma e no processamento de estímulos do ambiente.',
                    '<strong>Coordenação motora aprimorada:</strong> destreza para escrita, brincadeiras e atividades práticas.',
                    '<strong>Autonomia social e escolar:</strong> maior facilidade de adaptação em grupo e na sala de aula.',
                ],
                'original_price' => 150.00,
                'price' => 110.00,
                'meta_title' => 'Sessão de Terapia Ocupacional | Autonomia e Integração | Estação Saúde',
                'meta_description' => 'Ganhe independência e qualidade de vida com a Sessão de Terapia Ocupacional na Estação Saúde: estímulo sensorial e motor para todas as idades. Agende seu horário!',
                'order' => 4,
            ],
            [
                'title' => 'Avaliação Neuropsicológica',
                'specialty' => 'Neuropsicologia',
                'slug' => 'terapia/avaliacao-neuropsicologica',
                'summary' => 'Investigação aprofundada de funções cognitivas, memória, atenção, raciocínio e comportamento para diagnóstico de TDAH, autismo, demências e aprendizagem.',
                'proposito' => 'mapear minuciosamente o funcionamento cerebral por meio de baterias de testes padronizados, identificando potenciais preservados e déficits cognitivos para diagnósticos médicos precisos',
                'indicacoes' => [
                    'Investigação diagnóstica de TDAH (Desatenção e Hiperatividade) em crianças, adolescentes ou adultos',
                    'Suspeita de Transtorno do Espectro Autista (TEA) ou Transtornos de Aprendizagem (Dislexia, Discalculia)',
                    'Queixas frequentes de perda de memória, confusão mental ou esquecimentos em idosos (suspeita de Alzheimer ou Demências)',
                    'Queda inexplicável no rendimento escolar de crianças ou na produtividade de adultos no trabalho',
                    'Avaliação cognitiva pós-traumatismo craniano (TCE), sequelas de AVC ou cirurgias neurológicas',
                    'Laudo técnico exigido por neurologistas, psiquiatras ou escolas para direcionamento terapêutico',
                ],
                'beneficios' => [
                    '<strong>Diagnóstico neurocognitivo de alta precisão:</strong> relatório clínico completo e detalhado.',
                    '<strong>Direcionamento terapêutico certeiro:</strong> orientações específicas para médicos, terapeutas e educadores.',
                    '<strong>Mapeamento de pontos fortes e fracos:</strong> identificação de habilidades cognitivas para potencializar o rendimento.',
                    '<strong>Tranquilidade para a família:</strong> compreensão real do funcionamento cerebral e planejamento de intervenções.',
                ],
                'original_price' => 450.00,
                'price' => 340.00,
                'meta_title' => 'Avaliação Neuropsicológica | Memória, TDAH e Cognição | Estação Saúde',
                'meta_description' => 'Avaliação Neuropsicológica completa na Estação Saúde: diagnóstico preciso de funções cognitivas, TDAH, memória e laudo detalhado. Agende agora!',
                'order' => 5,
            ],
        ];

        // Se houver terapias antigas além destas, removemos com segurança
        $validSlugs = collect($therapies)->pluck('slug')->toArray();
        Therapy::whereNotIn('slug', $validSlugs)->delete();

        foreach ($therapies as $data) {
            $title = $data['title'];
            $specialty = $data['specialty'];
            $slug = $data['slug'];
            $summary = $data['summary'];
            $proposito = $data['proposito'];
            $indicacoes = $data['indicacoes'];
            $beneficios = $data['beneficios'];
            $originalPrice = $data['original_price'];
            $price = $data['price'];
            $metaTitle = $data['meta_title'];
            $metaDescription = $data['meta_description'];
            $order = $data['order'];

            $indicacoesHtml = '';
            foreach ($indicacoes as $indicacao) {
                $indicacoesHtml .= "<li><p>{$indicacao}.</p></li>";
            }

            $beneficiosHtml = '';
            foreach ($beneficios as $beneficio) {
                $beneficiosHtml .= "<li><p>{$beneficio}</p></li>";
            }

            $content = <<<HTML
<h3><strong>{$title}: acolhimento especializado, evolução contínua e qualidade de vida</strong></h3>
<p>Procurando atendimento profissional com a <strong>{$title}</strong>, com terapeutas dedicados, ambiente seguro e preço que cabe no seu orçamento? Na <strong>Estação Saúde</strong>, você encontra profissionais capacitados para oferecer um acompanhamento individualizado, focado na sua reabilitação, autonomia e bem-estar integral.</p>
<p>A <strong>{$title}</strong> é fundamental para {$proposito}. Seja para recuperação de movimentos, superação de dificuldades emocionais, desenvolvimento da comunicação ou estímulo cognitivo, iniciar sua <strong>{$title}</strong> com regularidade proporciona transformações reais e duradouras na sua rotina.</p>

<h3><strong>Quando você deve agendar a {$title}?</strong></h3>
<p>A indicação para iniciar a <strong>{$title}</strong> surge frequentemente diante dos seguintes sinais, sintomas ou recomendações médicas:</p>
<ul>
    {$indicacoesHtml}
</ul>

<h3><strong>Como funciona o atendimento na {$title} na Estação Saúde?</strong></h3>
<p>Na <strong>Estação Saúde</strong>, cada atendimento de <strong>{$title}</strong> é planejado de acordo com as necessidades específicas de cada paciente, seguindo etapas estruturadas:</p>
<ol>
    <li><p><strong>Acolhimento e avaliação inicial:</strong> momento de escuta atenta sobre suas queixas, histórico clínico e definição conjunta dos principais objetivos terapêuticos na <strong>{$title}</strong>.</p></li>
    <li><p><strong>Plano de intervenção personalizado:</strong> elaboração de estratégias, exercícios práticos e técnicas terapêuticas comprovadas cientificamente para o seu caso.</p></li>
    <li><p><strong>Desenvolvimento e acompanhamento contínuo:</strong> sessões estruturadas em consultório privativo com monitoramento constante de cada avanço alcançado.</p></li>
    <li><p><strong>Orientações para o dia a dia e suporte à família:</strong> recomendações práticas para reforçar em casa os ganhos obtidos durante a <strong>{$title}</strong>.</p></li>
</ol>

<h3><strong>Principais benefícios e resultados da {$title}</strong></h3>
<p>O compromisso e a frequência na <strong>{$title}</strong> trazem benefícios expressivos para a saúde física, emocional e social, tais como:</p>
<ul>
    {$beneficiosHtml}
</ul>

<h3><strong>Por que fazer sua {$title} na Estação Saúde?</strong></h3>
<p>Cuidar da sua evolução ou do desenvolvimento de quem você ama exige confiança e dedicação. Na <strong>Estação Saúde</strong>, sua <strong>{$title}</strong> conta com salas climatizadas e preparadas para o atendimento privativo, pontualidade nas sessões, profissionais atenciosos e facilidade de pagamento no cartão de crédito, débito ou Pix. Além disso, clientes do Cartão de Benefícios aproveitam valores ainda mais reduzidos em todas as sessões terapêuticas.</p>
<p>Dê o primeiro passo para uma vida mais leve, saudável e com mais autonomia. <strong>Agende agora mesmo sua {$title} pelo site ou converse com nossos atendentes pelo WhatsApp!</strong></p>
HTML;

            $therapy = Therapy::where('title', $title)
                ->orWhere('slug', $slug)
                ->first();

            if (! $therapy) {
                $therapy = new Therapy;
            }

            $therapy->fill([
                'title' => $title,
                'specialty' => $specialty,
                'slug' => $slug,
                'summary' => $summary,
                'content' => $content,
                'original_price' => $originalPrice,
                'price' => $price,
                'meta_title' => $metaTitle,
                'meta_description' => $metaDescription,
                'noindex' => false,
                'status' => PublishStatus::Published,
                'published_at' => $therapy->published_at ?? now(),
                'order' => $order,
            ]);

            $therapy->save();
        }
    }
}

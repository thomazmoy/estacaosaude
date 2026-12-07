<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PublishStatus;
use App\Models\Combo;
use App\Models\ComboItem;
use App\Models\Redirect;
use Illuminate\Database\Seeder;

class CombosSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Redirecionamento 301 do combo legado para o novo Combo Cardiologia
        Redirect::updateOrCreate(
            ['from_path' => 'combo/check-up-cardiovascular'],
            ['to_path' => 'combo/combo-cardiologia', 'status_code' => 301]
        );

        $combos = [
            [
                'title' => 'Combo Clínico Geral',
                'slug' => 'combo/combo-clinico-geral',
                'summary' => 'Check-up geral preventivo com Consulta com Clínico Geral + Hemograma Completo, Glicemia, Perfil Lipídico, Urina (EAS) e Eletrocardiograma (ECG).',
                'proposito' => 'fornecer uma avaliação clínica abrangente do organismo, permitindo identificar precocemente alterações metabólicas, inflamatórias, cardíacas e infecciosas',
                'indicacoes' => [
                    'Adultos e jovens que buscam realizar o check-up preventivo anual completo',
                    'Sensação frequente de cansaço, indisposição, tontura, fraqueza ou dores no corpo sem causa aparente',
                    'Pessoas que desejam monitorar parâmetros de glicose, colesterol e saúde do coração',
                    'Necessidade de avaliação clínica geral antes de iniciar atividades físicas na academia',
                    'Pacientes que precisam de triagem médica assertiva e encaminhamentos direcionados',
                ],
                'itens' => [
                    ['type' => 'consultation', 'title' => 'Consulta com Clínico Geral'],
                    ['type' => 'exam', 'title' => 'Eletrocardiograma de Repouso (ECG)'],
                    ['type' => 'exam', 'title' => 'Hemograma Completo com Plaquetas'],
                    ['type' => 'exam', 'title' => 'Glicemia de Jejum'],
                    ['type' => 'exam', 'title' => 'Perfil Lipídico (Colesterol Total, HDL, LDL e Triglicerídeos)'],
                    ['type' => 'exam', 'title' => 'Exame de Urina Tipo 1 (EAS)'],
                ],
                'original_price' => 295.00,
                'price' => 219.00,
                'meta_title' => 'Combo Clínico Geral | Check-up Preventivo Completo | Estação Saúde',
                'meta_description' => 'Faça seu check-up com o Combo Clínico Geral na Estação Saúde: consulta médica + exames laboratoriais e ECG com desconto imperdível. Agende seu pacote!',
                'order' => 1,
            ],
            [
                'title' => 'Combo Cardiologia',
                'slug' => 'combo/combo-cardiologia',
                'summary' => 'Cuidado cardiológico integrado com Consulta com Cardiologista + Ecocardiograma com Doppler, Eletrocardiograma (ECG) e Painel Lipídico.',
                'proposito' => 'proteger e avaliar a saúde do coração em múltiplos ângulos — atividade elétrica, estrutura muscular anatômica e taxas de colesterol circulante',
                'indicacoes' => [
                    'Pessoas com pressão alta, histórico de infarto na família ou colesterol elevado',
                    'Episódios de dor no peito, palpitações, batimentos acelerados ou falta de ar aos esforços',
                    'Avaliação pré-operatória e check-up de risco cirúrgico cardiovascular',
                    'Praticantes de esportes de alta intensidade que necessitam de liberação médica segura',
                    'Pacientes acima de 40 anos para prevenção de AVC e doenças coronarianas',
                ],
                'itens' => [
                    ['type' => 'consultation', 'title' => 'Consulta com Médico Cardiologista'],
                    ['type' => 'exam', 'title' => 'Ecocardiograma Transtorácico com Doppler'],
                    ['type' => 'exam', 'title' => 'Eletrocardiograma de Repouso (ECG)'],
                    ['type' => 'exam', 'title' => 'Colesterol Total, Frações (HDL/LDL) e Triglicerídeos'],
                    ['type' => 'exam', 'title' => 'Glicemia de Jejum'],
                ],
                'original_price' => 440.00,
                'price' => 330.00,
                'meta_title' => 'Combo Cardiologia | Check-up do Coração e Ecocardiograma | Estação Saúde',
                'meta_description' => 'Proteja seu coração com o Combo Cardiologia na Estação Saúde: consulta cardiológica + Ecocardiograma com Doppler e ECG com desconto exclusivo. Agende já!',
                'order' => 2,
            ],
            [
                'title' => 'Combo Ginecologia',
                'slug' => 'combo/combo-ginecologia',
                'summary' => 'Check-up da saúde da mulher com Consulta com Ginecologista + Exame Preventivo Papanicolau, Ultrassonografia Transvaginal e Exame Clínico das Mamas.',
                'proposito' => 'assegurar o cuidado preventivo íntimo integral da mulher, prevenindo o câncer de colo do útero e diagnosticando cistos, miomas e alterações hormonais',
                'indicacoes' => [
                    'Mulheres em todas as idades para o check-up preventivo ginecológico anual',
                    'Irregularidades menstruais, cólicas intensas ou suspeita de endometriose e ovários policísticos',
                    'Presença de corrimentos genitais recorrentes, dores pélvicas ou incômodos íntimos',
                    'Mulheres na fase do climatério ou menopausa que necessitam de acompanhamento',
                    'Planejamento reprodutivo, contracepção e rastreamento precoce do HPV',
                ],
                'itens' => [
                    ['type' => 'consultation', 'title' => 'Consulta com Médica Ginecologista'],
                    ['type' => 'exam', 'title' => 'Exame Preventivo Papanicolau (Citopatológico do Colo)'],
                    ['type' => 'exam', 'title' => 'Ultrassonografia Transvaginal ou Pélvica'],
                    ['type' => 'exam', 'title' => 'Exame Clínico e Palpação Preventiva das Mamas'],
                ],
                'original_price' => 370.00,
                'price' => 279.00,
                'meta_title' => 'Combo Ginecologia | Saúde da Mulher, Preventivo e Ultrassom | Estação Saúde',
                'meta_description' => 'Check-up íntimo completo com o Combo Ginecologia na Estação Saúde: consulta ginecológica + Papanicolau e ultrassonografia em ambiente acolhedor. Agende hoje!',
                'order' => 3,
            ],
            [
                'title' => 'Combo Gastro',
                'slug' => 'combo/combo-gastro',
                'summary' => 'Diagnóstico e alívio de queimação, refluxo e dores digestivas com Consulta com Gastroenterologista + Endoscopia Digestiva e Ultrassonografia de Abdome.',
                'proposito' => 'investigar com extrema precisão sintomas do tubo digestivo, identificando gastrites, úlceras, refluxo gastroesofágico, H. pylori e esteatose hepática',
                'indicacoes' => [
                    'Sensação constante de azia, queimação no peito, acidez ou refluxo ácido na garganta',
                    'Dores abdominais frequentes, estufamento após as refeições ou má digestão',
                    'Suspeita de gastrite, úlceras pépticas ou infecção pela bactéria H. pylori',
                    'Diarreia crônica, intestino desregulado ou suspeita de intolerâncias alimentares',
                    'Avaliação de esteatose hepática (gordura no fígado) e cálculos na vesícula biliar',
                ],
                'itens' => [
                    ['type' => 'consultation', 'title' => 'Consulta com Médico Gastroenterologista'],
                    ['type' => 'exam', 'title' => 'Endoscopia Digestiva Alta com Sedação Leve'],
                    ['type' => 'exam', 'title' => 'Teste Rápido de Urease (Pesquisa de H. pylori)'],
                    ['type' => 'exam', 'title' => 'Ultrassonografia de Abdome Total'],
                    ['type' => 'exam', 'title' => 'Painel de Enzimas do Fígado (TGO e TGP)'],
                ],
                'original_price' => 680.00,
                'price' => 499.00,
                'meta_title' => 'Combo Gastro | Refluxo, Gastrite e Endoscopia | Estação Saúde',
                'meta_description' => 'Recupere seu bem-estar com o Combo Gastro na Estação Saúde: consulta com gastroenterologista + endoscopia e ultrassom de abdome com valor acessível. Agende!',
                'order' => 4,
            ],
            [
                'title' => 'Combo Urologia',
                'slug' => 'combo/combo-urologia',
                'summary' => 'Check-up urológico completo e prevenção da próstata com Consulta com Urologista + Exame de PSA Total/Livre, Ultrassonografia e Exame de Urina.',
                'proposito' => 'oferecer um rastreamento completo e preventivo da saúde prostática, renal e do aparelho urinário masculino com discrição e respeito',
                'indicacoes' => [
                    'Homens a partir dos 45 anos para check-up preventivo anual da próstata',
                    'Dificuldade para urinar, jato urinário fraco, gotejamento ou acordar várias vezes à noite para urinar',
                    'Dores nas costas ou cólicas renais com suspeita de cálculo nos rins',
                    'Presença de ardência miccional, sangue na urina ou desconforto pélvico',
                    'Avaliação da saúde reprodutiva e hormonal masculina',
                ],
                'itens' => [
                    ['type' => 'consultation', 'title' => 'Consulta com Médico Urologista'],
                    ['type' => 'exam', 'title' => 'Exame de Sangue PSA Total e PSA Livre'],
                    ['type' => 'exam', 'title' => 'Ultrassonografia das Vias Urinárias e Próstata'],
                    ['type' => 'exam', 'title' => 'Sumário de Urina (EAS / Tipo 1)'],
                    ['type' => 'exam', 'title' => 'Avaliação Clínica Preventiva da Próstata'],
                ],
                'original_price' => 410.00,
                'price' => 299.00,
                'meta_title' => 'Combo Urologia | Saúde do Homem, Próstata e PSA | Estação Saúde',
                'meta_description' => 'Prevenção masculina sem tabus com o Combo Urologia na Estação Saúde: consulta com urologista + PSA e ultrassom das vias urinárias com preço especial. Agende!',
                'order' => 5,
            ],
            [
                'title' => 'Combo Reumato',
                'slug' => 'combo/combo-reumato',
                'summary' => 'Investigação aprofundada de dores articulares e musculares com Consulta com Reumatologista + Marcadores Inflamatórios, Ácido Úrico e Raio-X.',
                'proposito' => 'identificar a causa exata de dores crônicas nas juntas, coluna e músculos, diagnosticando artrites, artroses, fibromialgia e gota com rapidez',
                'indicacoes' => [
                    'Dores articulares persistentes nos joelhos, mãos, punhos, ombros ou coluna',
                    'Rigidez nas juntas ao acordar pela manhã que demora para aliviar',
                    'Inchaço, calor ou vermelhidão nas articulações dos dedos',
                    'Dores musculares difusas no corpo associadas a cansaço intenso e insônia',
                    'Dor súbita e aguda no dedão do pé ou tornozelo (suspeita de ácido úrico alto/gota)',
                ],
                'itens' => [
                    ['type' => 'consultation', 'title' => 'Consulta com Médico Reumatologista'],
                    ['type' => 'exam', 'title' => 'Marcadores Inflamatórios (Proteína C Reativa - PCR e VHS)'],
                    ['type' => 'exam', 'title' => 'Dosagem de Ácido Úrico e Fator Reumatoide (FR)'],
                    ['type' => 'exam', 'title' => 'Radiografia (Raio-X) Digital da Articulação Afetada'],
                    ['type' => 'exam', 'title' => 'Hemograma Completo com Plaquetas'],
                ],
                'original_price' => 420.00,
                'price' => 310.00,
                'meta_title' => 'Combo Reumato | Alívio de Dores nas Articulações e Artrite | Estação Saúde',
                'meta_description' => 'Descubra a causa das dores no corpo com o Combo Reumato na Estação Saúde: consulta reumatológica + exames laboratoriais inflamatórios e Raio-X. Marque agora!',
                'order' => 6,
            ],
            [
                'title' => 'Combo Diabetes',
                'slug' => 'combo/combo-diabetes',
                'summary' => 'Monitoramento e controle rigoroso da glicose com Consulta Médica + Hemoglobina Glicada, Curva Glicêmica, Perfil Lipídico, Função Renal e ECG.',
                'proposito' => 'avaliar o controle glicêmico a médio prazo e rastrear possíveis repercussões do diabetes nos rins, coração, circulação e metabolismo',
                'indicacoes' => [
                    'Pacientes diagnosticados com diabetes tipo 1 ou tipo 2 para monitoramento periódico',
                    'Pessoas com pré-diabetes ou com histórico de diabetes na família direta',
                    'Sintomas de sede excessiva, urina em grande quantidade, fome constante ou perda de peso',
                    'Excesso de peso corporal e circunferência abdominal aumentada',
                    'Avaliação preventiva para evitar complicações renais, oculares e cardiovasculares',
                ],
                'itens' => [
                    ['type' => 'consultation', 'title' => 'Consulta Médica Especializada (Endocrinologista ou Clínico)'],
                    ['type' => 'exam', 'title' => 'Hemoglobina Glicada (HbA1c)'],
                    ['type' => 'exam', 'title' => 'Glicemia de Jejum'],
                    ['type' => 'exam', 'title' => 'Creatinina Sérica e Microalbuminúria (Avaliação Renal)'],
                    ['type' => 'exam', 'title' => 'Perfil Lipídico Completo (Colesterol e Triglicerídeos)'],
                    ['type' => 'exam', 'title' => 'Eletrocardiograma de Repouso (ECG)'],
                ],
                'original_price' => 390.00,
                'price' => 289.00,
                'meta_title' => 'Combo Diabetes | Controle de Glicose e Hemoglobina Glicada | Estação Saúde',
                'meta_description' => 'Controle seu diabetes com o Combo Diabetes na Estação Saúde: consulta médica + hemoglobina glicada, função renal e ECG com desconto especial. Agende já!',
                'order' => 7,
            ],
            [
                'title' => 'Combo Hipertensão',
                'slug' => 'combo/combo-hipertensao',
                'summary' => 'Rastreio e proteção cardiovascular para pressão alta com Consulta Cardiológica + Eletrocardiograma (ECG), MAPA 24 Horas e Exames Renais.',
                'proposito' => 'investigar oscilações de pressão arterial ao longo do dia e da noite, garantindo a proteção dos rins, cérebro e coração contra os danos da pressão alta',
                'indicacoes' => [
                    'Pessoas com medições de pressão arterial elevadas no dia a dia ou em consultas',
                    'Pacientes em uso de remédios anti-hipertensivos para ajuste e conferência da dosagem',
                    'Sensação de dores de cabeça na nuca, tontura, zumbido no ouvido ou vista embaçada',
                    'Suspeita de hipertensão do "jaleco branco" ou hipertensão noturna oculta',
                    'Histórico familiar precoce de AVC (derrame) ou infarto agudo do miocárdio',
                ],
                'itens' => [
                    ['type' => 'consultation', 'title' => 'Consulta com Médico Cardiologista'],
                    ['type' => 'exam', 'title' => 'Monitorização Ambulatorial da Pressão Arterial (MAPA 24 Horas)'],
                    ['type' => 'exam', 'title' => 'Eletrocardiograma de Repouso (ECG)'],
                    ['type' => 'exam', 'title' => 'Creatinina, Ureia e Eletrólitos (Sódio e Potássio)'],
                    ['type' => 'exam', 'title' => 'Exame de Urina Tipo 1 (EAS)'],
                ],
                'original_price' => 440.00,
                'price' => 320.00,
                'meta_title' => 'Combo Hipertensão | Controle da Pressão Alta e MAPA 24h | Estação Saúde',
                'meta_description' => 'Estabilize sua pressão com o Combo Hipertensão na Estação Saúde: consulta com cardiologista + MAPA 24 horas, ECG e exames renais com economia. Agende online!',
                'order' => 8,
            ],
        ];

        // Se houver combos antigos além destes, removemos com segurança
        $validSlugs = collect($combos)->pluck('slug')->toArray();
        $oldCombos = Combo::whereNotIn('slug', $validSlugs)->get();
        foreach ($oldCombos as $oldCombo) {
            $oldCombo->items()->delete();
            $oldCombo->delete();
        }

        foreach ($combos as $data) {
            $title = $data['title'];
            $slug = $data['slug'];
            $summary = $data['summary'];
            $proposito = $data['proposito'];
            $indicacoes = $data['indicacoes'];
            $itens = $data['itens'];
            $originalPrice = $data['original_price'];
            $price = $data['price'];
            $metaTitle = $data['meta_title'];
            $metaDescription = $data['meta_description'];
            $order = $data['order'];

            $indicacoesHtml = '';
            foreach ($indicacoes as $indicacao) {
                $indicacoesHtml .= "<li><p>{$indicacao}.</p></li>";
            }

            $itensHtml = '';
            foreach ($itens as $item) {
                $itensHtml .= "<li><p><strong>{$item['title']}:</strong> avaliação especializada inclusa no pacote promocional.</p></li>";
            }

            $content = <<<HTML
<h3><strong>{$title}: cuidado integrado, diagnóstico seguro e máxima economia para sua saúde</strong></h3>
<p>Procurando realizar um check-up preventivo completo com o <strong>{$title}</strong>, com médicos especialistas, exames modernos e economia de verdade? Na <strong>Estação Saúde</strong>, você reúne em um único pacote tudo o que precisa para avaliar sua saúde de forma integrada, economizando tempo e dinheiro em comparação com a realização de consultas e exames avulsos.</p>
<p>O <strong>{$title}</strong> foi cuidadosamente planejado por médicos para {$proposito}. Ao optar por este pacote preventivo, você tem a certeza de um diagnóstico coordenado, onde o médico analisa os exames realizados na própria clínica, garantindo uma conduta clínica muito mais rápida, humana e assertiva.</p>

<h3><strong>Para quem é indicado o {$title}?</strong></h3>
<p>O pacote <strong>{$title}</strong> é altamente recomendado nas seguintes situações e necessidades de saúde:</p>
<ul>
    {$indicacoesHtml}
</ul>

<h3><strong>Quais procedimentos estão inclusos no {$title}?</strong></h3>
<p>Contratando o <strong>{$title}</strong> na Estação Saúde, você garante a realização completa dos seguintes procedimentos integrados:</p>
<ol>
    {$itensHtml}
</ol>

<h3><strong>Vantagens e benefícios exclusivos ao escolher o {$title}</strong></h3>
<p>Fazer seu check-up através do <strong>{$title}</strong> oferece vantagens únicas para o seu dia a dia e para o seu bolso:</p>
<ul>
    <li><p><strong>Economia comprovada:</strong> valor do pacote significativamente inferior à soma dos procedimentos realizados individualmente.</p></li>
    <li><p><strong>Centralização e comodidade:</strong> realize sua consulta e seus exames no mesmo local, sem deslocamentos desnecessários pela cidade.</p></li>
    <li><p><strong>Agilidade no retorno médico:</strong> laudos emitidos com rapidez para que seu retorno com o médico aconteça sem atrasos.</p></li>
    <li><p><strong>Visão médica integrada:</strong> o especialista analisa seus exames em conjunto com seu histórico de saúde, aumentando a precisão do diagnóstico.</p></li>
</ul>

<h3><strong>Por que contratar o {$title} na Estação Saúde?</strong></h3>
<p>Na <strong>Estação Saúde</strong>, seu <strong>{$title}</strong> conta com infraestrutura completa, consultórios climatizados, equipamentos de alta precisão e uma equipe que acolhe você com respeito e pontualidade. Facilitamos o pagamento no cartão de crédito, débito ou Pix, e se você possui o nosso Cartão de Benefícios, garante descontos adicionais exclusivos.</p>
<p>Prevenir é sempre o melhor caminho para viver com tranquilidade. <strong>Garanta agora mesmo seu {$title} pelo site ou fale diretamente com nossos atendentes pelo WhatsApp!</strong></p>
HTML;

            $combo = Combo::where('title', $title)
                ->orWhere('slug', $slug)
                ->first();

            if (! $combo) {
                $combo = new Combo;
            }

            $combo->fill([
                'title' => $title,
                'slug' => $slug,
                'summary' => $summary,
                'content' => $content,
                'original_price' => $originalPrice,
                'price' => $price,
                'meta_title' => $metaTitle,
                'meta_description' => $metaDescription,
                'noindex' => false,
                'status' => PublishStatus::Published,
                'published_at' => $combo->published_at ?? now(),
                'order' => $order,
            ]);

            $combo->save();

            // Sincroniza os itens do combo na tabela combo_items
            $combo->items()->delete();
            foreach ($itens as $itemIndex => $itemData) {
                ComboItem::create([
                    'combo_id' => $combo->id,
                    'item_type' => $itemData['type'],
                    'custom_title' => $itemData['title'],
                    'order' => $itemIndex + 1,
                ]);
            }
        }
    }
}

<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PublishStatus;
use App\Models\Dentistry;
use App\Models\Redirect;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class DentistriesSeeder extends Seeder
{
    public function run(): void
    {
        $clinicName = SiteSetting::first()?->clinic_name ?? 'Clínica Base';

        // 1. Redirecionamentos 301 de URLs legadas / antigas para preservar SEO
        $redirects = [
            'odontologia/limpeza-dental-profilaxia' => 'odontologia/limpeza-dental',
            'odontologia/ortodontia' => 'odontologia/aparelhos-ortodonticos',
            'odontologia/restauracao-estetica' => 'odontologia',
        ];

        foreach ($redirects as $from => $to) {
            Redirect::updateOrCreate(
                ['from_path' => $from],
                ['to_path' => $to, 'status_code' => 301]
            );
        }

        // 2. Os 8 Procedimentos Odontológicos Oficiais
        $dentistries = [
            [
                'title' => 'Clareamento Dental',
                'specialty' => 'Estética Dental',
                'slug' => 'odontologia/clareamento-dental',
                'summary' => 'Conquiste um sorriso radiante e dentes visivelmente mais brancos com procedimento seguro, supervisionado por dentistas e com resultados desde a primeira sessão.',
                'proposito' => 'remover pigmentações profundas do esmalte dentário, restaurar a cor natural dos dentes e devolver a você a segurança de sorrir abertamente',
                'sintomas' => [
                    'Dentes amarelados ou escurecidos pela ação do tempo, idade ou fatores genéticos',
                    'Manchas causadas pelo consumo frequente de café, chá, vinho tinto, refrigerantes escuros ou fumo',
                    'Insatisfação com a tonalidade do sorriso em fotos, vídeos e no convívio social ou profissional',
                    'Desejo de clarear o sorriso para ocasiões especiais como casamentos, formaturas ou entrevistas de emprego',
                    'Sensação de sorriso opaco ou manchado após a remoção de aparelho ortodôntico',
                ],
                'condicoes' => [
                    '<strong>Escurecimento dental intrínseco e extrínseco:</strong> remoção eficaz de manchas superficiais e pigmentos alojados na estrutura da dentina.',
                    '<strong>Segurança do esmalte e proteção gengival:</strong> uso de géis clareadores regulamentados aplicados com barreira protetora para evitar irritações.',
                    '<strong>Controle rigoroso de sensibilidade:</strong> protocolos modernos com aplicação de agentes dessensibilizantes antes e após a sessão.',
                    '<strong>Harmonia estética imediata:</strong> clareamento homogêneo que valoriza a simetria, o contorno e a anatomia dos dentes.',
                ],
                'exames' => [
                    'Avaliação clínica e profilaxia prévia para remoção completa de placa bacteriana e tártaro',
                    'Mapeamento da tonalidade inicial com escala de cor computadorizada para comparação do resultado final',
                    'Radiografia periapical digital (se houver suspeita de restaurações infiltradas ou cáries ativas)',
                ],
                'original_price' => 650.00,
                'price' => 420.00,
                'meta_title' => "Clareamento Dental Seguro e Eficaz | Sorriso Branco | {$clinicName}",
                'meta_description' => "Faça Clareamento Dental na {$clinicName}. Procedimento seguro, supervisionado por dentistas, sem dor e com resultado rápido. Agende sua avaliação!",
                'order' => 1,
            ],
            [
                'title' => 'Facetas e Lentes de Contato Dental',
                'specialty' => 'Odontologia Estética & Reabilitação',
                'slug' => 'odontologia/facetas-e-lentes-de-contato-dental',
                'summary' => 'Transformação estética sob medida em resina ou porcelana para corrigir cor, formato, espaçamentos e imperfeições dos dentes com máxima naturalidade.',
                'proposito' => 'corrigir desarmonias estéticas, desgastes e imperfeições no formato dos dentes, proporcionando um sorriso alinhado, harmônico e duradouro',
                'sintomas' => [
                    'Dentes desgastados por atrito, bruxismo, apertamento noturno ou envelhecimento natural',
                    'Espaçamentos indesejados entre os dentes (diastemas) que afetam a estética do sorriso',
                    'Dentes com pequenas fraturas, bordas lascadas ou formato irregular e desproporcional',
                    'Manchas profundas, fluorose ou dentes escurecidos que não respondem ao clareamento convencional',
                    'Desejo de alcançar um sorriso simétrico, alinhado e com visual renovado e harmônico',
                ],
                'condicoes' => [
                    '<strong>Correção de diastemas e desproporções:</strong> fechamento preciso de espaçamentos e harmonização completa do arco do sorriso.',
                    '<strong>Restauração de dentes desgastados ou lascados:</strong> recobrimento cerâmico ou em resina que devolve a forma original e a integridade dental.',
                    '<strong>Estabilidade e resistência de cor permanente:</strong> materiais cerâmicos de padrão internacional que não sofrem alteração de cor com alimentos pigmentados.',
                    '<strong>Planejamento estético personalizado:</strong> análise das proporções faciais e simulação prévia para previsibilidade total do resultado.',
                ],
                'exames' => [
                    'Fotografias odontológicas de alta resolução e análise estética do perfil facial',
                    'Escaneamento intraoral ou moldagem de alta precisão para estudo anatômico',
                    'Radiografias periapicais e panorâmica para certificação de dentes e periodonto saudáveis',
                ],
                'original_price' => 1800.00,
                'price' => 1250.00,
                'meta_title' => "Facetas e Lentes de Contato Dental | Sorriso Perfeito | {$clinicName}",
                'meta_description' => "Corrija formato, cor e diastemas com Facetas e Lentes de Contato Dental na {$clinicName}. Durabilidade, naturalidade e tecnologia digital. Avalie já!",
                'order' => 2,
            ],
            [
                'title' => 'Implantes Dentários',
                'specialty' => 'Implantodontia',
                'slug' => 'odontologia/implantes-dentarios',
                'summary' => 'Recupere dentes perdidos com fixação em titânio de alta biocompatibilidade e coroas sob medida, restabelecendo a mastigação completa e a segurança ao sorrir.',
                'proposito' => 'repor as raízes dentárias perdidas, integrando-se ao osso de forma firme para suportar próteses fixas que funcionam e se parecem com dentes naturais',
                'sintomas' => [
                    'Perda de um ou múltiplos dentes provocada por cáries extensas, traumas, fraturas ou doença periodontal',
                    'Dificuldade para mastigar alimentos firmes como carnes, legumes crus, grãos e frutas',
                    'Insegurança ou vergonha ao sorrir, falar em público ou participar de reuniões e eventos sociais',
                    'Desconforto, mobilidade, dor ou insegurança com o uso de pontes móveis ou dentaduras convencionais',
                    'Inclinação ou movimentação indesejada dos dentes vizinhos decorrente do espaço vazio deixado pela ausência',
                ],
                'condicoes' => [
                    '<strong>Reabilitação unitária, parcial ou total:</strong> reposição de dentes isolados ou arcadas completas sem necessidade de desgastar dentes sadios adjacentes.',
                    '<strong>Preservação do osso alveolar e suporte facial:</strong> o implante estimula o osso maxilar e mandibular, evitando a reabsorção óssea e o envelhecimento precoce da face.',
                    '<strong>Recuperação plena da força mastigatória:</strong> devolução de até 100% da eficiência de mastigação, permitindo comer com prazer e sem restrições.',
                    '<strong>Biocompatibilidade e osseointegração consagrada:</strong> pinos de titânio de grau cirúrgico altamente aceitos pelo organismo com taxa de sucesso superior a 98%.',
                ],
                'exames' => [
                    'Tomografia computadorizada cone beam para medição milimétrica da altura e espessura óssea',
                    'Radiografia panorâmica digital para avaliação das estruturas ósseas e seios maxilares',
                    'Exames laboratoriais pré-operatórios de rotina (hemograma completo, glicemia e coagulograma)',
                ],
                'original_price' => 2400.00,
                'price' => 1790.00,
                'meta_title' => "Implantes Dentários com Alta Tecnologia | Reabilitação Oral | {$clinicName}",
                'meta_description' => "Recupere dentes fixos com Implantes Dentários na {$clinicName}. Mastigação firme, estética natural e planos facilitados. Agende sua avaliação!",
                'order' => 3,
            ],
            [
                'title' => 'Aparelhos Ortodônticos',
                'specialty' => 'Ortodontia',
                'slug' => 'odontologia/aparelhos-ortodonticos',
                'summary' => 'Alinhamento dentário funcional e estético com aparelhos fixos metálicos, autoligados, estéticos em porcelana/safira ou alinhadores invisíveis.',
                'proposito' => 'corrigir o alinhamento dos dentes e as bases ósseas, restabelecendo o encaixe correto da mordida, facilitando a higiene e promovendo a estética do sorriso',
                'sintomas' => [
                    'Dentes apinhados, encavalados, tortos ou com rotação no arco dentário',
                    'Mordida cruzada, mordida aberta, sobremordida profunda ou dentes que não se tocam ao mastigar',
                    'Dores frequentes na musculatura da face, na mandíbula ou na articulação têmpora-mandibular (ATM)',
                    'Dificuldade para passar o fio dental e higienizar áreas com dentes sobrepostos',
                    'Desgaste prematuro e irregular das pontas dos dentes causado por contatos oclusais incorretos',
                ],
                'condicoes' => [
                    '<strong>Correção de apinhamentos e maloclusões:</strong> posicionamento anatômico milimétrico dos dentes para distribuição correta das forças de mastigação.',
                    '<strong>Prevenção de problemas periodontais e cáries:</strong> dentes alinhados acumulam menos placa bacteriana e facilitam a higienização diária.',
                    '<strong>Alívio de sobrecargas articulares e dores de cabeça:</strong> correção da mordida que elimina tensões musculares crônicas na face e pescoço.',
                    '<strong>Opções modernas adaptadas à sua rotina:</strong> desde brackets estéticos imperceptíveis até alinhadores transparentes removíveis confortáveis.',
                ],
                'exames' => [
                    'Documentação ortodôntica completa (telerradiografia lateral com traçado cefalométrico e radiografia panorâmica)',
                    'Fotografias intraorais e extraorais padronizadas para análise da harmonia facial',
                    'Modelos de estudo e escaneamento digital das arcadas superior e inferior',
                ],
                'original_price' => 180.00,
                'price' => 89.00,
                'meta_title' => "Aparelhos Ortodônticos e Alinhadores | Alinhamento do Sorriso | {$clinicName}",
                'meta_description' => "Dentes alinhados e mordida correta com Aparelhos Ortodônticos na {$clinicName}. Opções fixas, estéticas e alinhadores invisíveis. Agende sua consulta!",
                'order' => 4,
            ],
            [
                'title' => 'Tratamento de Canal',
                'specialty' => 'Endodontia',
                'slug' => 'odontologia/tratamento-de-canal',
                'summary' => 'Elimine dores agudas e infecções profundas preservando a raiz e a estrutura natural do dente com anestesia confortável e tecnologia rotatória moderna.',
                'proposito' => 'remover a polpa dentária inflamada ou infectada, desinfetar os canais radiculares e selá-los hermeticamente, salvando o dente da extração',
                'sintomas' => [
                    'Dor de dente aguda, espontânea, pulsátil ou latejante que piora ao deitar ou durante a noite',
                    'Sensibilidade dolorosa intensa e persistente ao ingerir alimentos ou bebidas quentes ou muito geladas',
                    'Dor forte ao mastigar, tocar ou pressionar um dente específico',
                    'Inchaço na gengiva, sensação de pressão óssea ou presença de fístula (pequena bolha de pus)',
                    'Escurecimento progressivo de um dente após batida, trauma esportivo ou acidente',
                ],
                'condicoes' => [
                    '<strong>Infecções periapicais e abcessos agudos:</strong> eliminação imediata das bactérias para impedir que a infecção avance para o osso ou corrente sanguínea.',
                    '<strong>Alívio rápido e definitivo da dor:</strong> neutralização do foco inflamatório com anestesia local confortável já no primeiro atendimento.',
                    '<strong>Preservação permanente do dente natural:</strong> manutenção da raiz sadia integrada ao osso, evitando extrações precoces e reabilitações protéticas caras.',
                    '<strong>Instrumentação rotatória e localizador apical digital:</strong> instrumentos mecanizados que realizam o tratamento de forma muito mais rápida, precisa e silenciosa.',
                ],
                'exames' => [
                    'Radiografias periapicais digitais em diferentes angulações para estudo da anatomia e curvatura dos canais',
                    'Testes de sensibilidade térmica e percussão vertical/horizontal para diagnóstico de vitalidade pulpar',
                    'Inspeção com ampliação e iluminação clínica para localização de canais extras ou atrésicos',
                ],
                'original_price' => 850.00,
                'price' => 580.00,
                'meta_title' => "Tratamento de Canal Seguro e Sem Dor | Endodontia | {$clinicName}",
                'meta_description' => "Livre-se da dor de dente com Tratamento de Canal na {$clinicName}. Equipamentos rotatórios modernos para procedimento ágil e confortável. Agende!",
                'order' => 5,
            ],
            [
                'title' => 'Extração Dentária',
                'specialty' => 'Cirurgia Bucomaxilofacial & Clínica Geral',
                'slug' => 'odontologia/extracao-dentaria',
                'summary' => 'Procedimento cirúrgico seguro e minimamente invasivo para remoção de dentes comprometidos, restos radiculares ou dentes do siso inclusos e impactados.',
                'proposito' => 'remover de forma planejada e sem dor dentes que não possuem possibilidade de restauração ou dentes do siso que estão prejudicando a arcada',
                'sintomas' => [
                    'Dores, inchaço recorrente ou dificuldade para abrir a boca provocada pela erupção dos dentes do siso',
                    'Dentes com destruição coronária profunda por cárie que não permitem mais reconstrução protética',
                    'Fraturas radiculares verticais ou horizontais decorrentes de traumas ou mastigação de objetos duros',
                    'Dentes do siso inclusos ou semi-inclusos empurrando dentes vizinhos e acumulando restos alimentares',
                    'Necessidade de remoção planejada para abertura de espaço em tratamentos ortodônticos complexos',
                ],
                'condicoes' => [
                    '<strong>Remoção cirúrgica de terceiros molares (siso):</strong> técnica cirúrgica atraumática que preserva tecidos vizinhos e minimiza o inchaço pós-operatório.',
                    '<strong>Eliminação de focos infecciosos crônicos:</strong> remoção definitiva de raízes residuais que geram abcessos bacterianos e mau hálito persistente.',
                    '<strong>Preservação da tábua óssea alveolar:</strong> cuidado cirúrgico rigoroso para manter o volume ósseo apto para receber futuros implantes dentários.',
                    '<strong>Anestesia eficaz e protocolo pós-operatório assistido:</strong> prescrição preventiva de anti-inflamatórios e analgésicos para recuperação serena.',
                ],
                'exames' => [
                    'Radiografia panorâmica digital para avaliação da relação das raízes com o nervo alveolar inferior e seio maxilar',
                    'Radiografia periapical detalhada para inspeção da curvatura das raízes e septo inter-radicular',
                    'Avaliação clínica geral e controle prévio de sinais vitais para total segurança cirúrgica',
                ],
                'original_price' => 280.00,
                'price' => 180.00,
                'meta_title' => "Extração Dentária e Siso Segura | Cirurgia Oral | {$clinicName}",
                'meta_description' => "Remoção segura de dentes danificados e dentes do siso com Extração Dentária na {$clinicName}. Anestesia eficaz e recuperação orientada. Agende agora!",
                'order' => 6,
            ],
            [
                'title' => 'Limpeza Dental',
                'specialty' => 'Prevenção & Profilaxia',
                'slug' => 'odontologia/limpeza-dental',
                'summary' => 'Profilaxia profissional completa com remoção de tártaro por ultrassom moderno, jato de bicarbonato, polimento coronário e aplicação tópica de flúor.',
                'proposito' => 'eliminar cálculos salivares (tártaro), biofilme bacteriano e pigmentações externas, mantendo gengivas sadias e dentes protegidos contra cáries',
                'sintomas' => [
                    'Sangramento na gengiva durante a escovação ou ao utilizar o fio dental',
                    'Gengivas avermelhadas, inchadas, doloridas ou com sensação de sensibilidade ao toque',
                    'Mau hálito persistente (halitose) que não desaparece mesmo após a higienização caseira',
                    'Presença de placas duras e amareladas acumuladas na base dos dentes (tártaro dental)',
                    'Mais de 6 meses desde a última visita preventiva ou profilaxia com um cirurgião-dentista',
                ],
                'condicoes' => [
                    '<strong>Prevenção e controle da gengivite e periodontite:</strong> interrupção imediata da inflamação gengival que provoca perda óssea e retração da gengiva.',
                    '<strong>Remoção ultrassônica segura sem desgaste do esmalte:</strong> vibrações indolores que fragmentam o tártaro sem agredir a estrutura do dente.',
                    '<strong>Jato de bicarbonato e polimento coronário:</strong> eliminação de manchas externas de café e fumo, deixando a superfície lisa e brilhante.',
                    '<strong>Remineralização preventiva com flúor de alta potência:</strong> reforço mineral da camada de esmalte contra ataques ácidos bacterianos.',
                ],
                'exames' => [
                    'Exame clínico completo com sonda milimetrada para avaliação da profundidade do sulco gengival',
                    'Detecção precoce de lesões de cárie incipientes e dentes desgastados por atrito',
                    'Instrução e orientação personalizada sobre técnicas ideais de escovação e uso do fio dental',
                ],
                'original_price' => 180.00,
                'price' => 110.00,
                'meta_title' => "Limpeza Dental e Profilaxia Completa | Prevenção | {$clinicName}",
                'meta_description' => "Previna cáries, gengivite e mau hálito com Limpeza Dental profissional na {$clinicName}. Remoção de tártaro por ultrassom e polimento. Agende online!",
                'order' => 7,
            ],
            [
                'title' => 'Prótese Dentária',
                'specialty' => 'Prótese Dentária & Reabilitação Oral',
                'slug' => 'odontologia/protese-dentaria',
                'summary' => 'Reabilitação protética personalizada fixa ou removível para devolver a força mastigatória, a dicção natural e a segurança de sorrir com harmonia.',
                'proposito' => 'repor um ou múltiplos dentes ausentes com próteses planejadas sob medida, garantindo conforto, firmeza mastigatória e aparência natural',
                'sintomas' => [
                    'Ausência de vários dentes na mesma arcada ou perda total dos dentes superiores ou inferiores',
                    'Dificuldade para mastigar e triturar alimentos, gerando restrições na dieta e problemas digestivos',
                    'Alterações na fala, dicção prejudicada ou sensação de face envelhecida por perda de sustentação labial',
                    'Próteses móveis antigas que machucam a gengiva, encontram-se frouxas, desgastadas ou desbotadas',
                    'Insegurança ao sorrir, conversar ou mastigar em público pelo receio de deslocamento da prótese',
                ],
                'condicoes' => [
                    '<strong>Variedade de soluções adaptadas a cada paciente:</strong> próteses totais (dentaduras), próteses parciais removíveis (com grampos estéticos), próteses fixas e sobre implantes.',
                    '<strong>Recuperação da dimensão vertical e contorno facial:</strong> rejuvenescimento harmonioso do terço inferior do rosto ao devolver a altura correta da mordida.',
                    '<strong>Conforto anatômico e fixação segura:</strong> confecção com resinas e ligas nobres biocompatíveis que respeitam a mucosa gengival e evitam ferimentos.',
                    '<strong>Estética fiel e personalizada:</strong> escolha criteriosa de formato, tamanho e cor dos dentes artificiais para uma aparência idêntica aos dentes naturais.',
                ],
                'exames' => [
                    'Radiografia panorâmica digital para avaliação completa da anatomia do rebordo ósseo e estruturas de suporte',
                    'Moldagens anatômicas e funcionais de alta precisão para assentamento perfeito da prótese',
                    'Etapas de registro de mordida em cera e prova prévia dos dentes antes da finalização definitiva',
                ],
                'original_price' => 1950.00,
                'price' => 1390.00,
                'meta_title' => "Prótese Dentária Fixa e Removível | Reabilitação Oral | {$clinicName}",
                'meta_description' => "Recupere o prazer de mastigar e sorrir com Prótese Dentária sob medida na {$clinicName}. Conforto, estabilidade e acabamento natural. Marque sua avaliação!",
                'order' => 8,
            ],
        ];

        // 3. Montagem do HTML no padrão idêntico a Consultas Médicas e persistência
        foreach ($dentistries as $data) {
            $title = $data['title'];
            $specialty = $data['specialty'];
            $slug = $data['slug'];
            $summary = $data['summary'];
            $proposito = $data['proposito'];
            $sintomas = $data['sintomas'];
            $condicoes = $data['condicoes'];
            $exames = $data['exames'];
            $originalPrice = $data['original_price'];
            $price = $data['price'];
            $metaTitle = $data['meta_title'];
            $metaDescription = $data['meta_description'];
            $order = $data['order'];

            $sintomasHtml = '';
            foreach ($sintomas as $sintoma) {
                $sintomasHtml .= "<li><p>{$sintoma}.</p></li>";
            }

            $condicoesHtml = '';
            foreach ($condicoes as $condicao) {
                $condicoesHtml .= "<li><p>{$condicao}</p></li>";
            }

            $examesHtml = '';
            foreach ($exames as $exame) {
                $examesHtml .= "<li><p>{$exame}.</p></li>";
            }

            $content = <<<HTML
<h3><strong>{$title}: cuidado especializado, prevenção e transformação do seu sorriso</strong></h3>
<p>Procurando atendimento para <strong>{$title}</strong> de confiança, com atendimento humanizado e preço que cabe no seu bolso? Na <strong>{$clinicName}</strong>, você encontra dentistas qualificados e estrutura moderna para cuidar da sua saúde bucal com respeito, agilidade, conforto e sem longas esperas.</p>
<p>O procedimento de <strong>{$title}</strong> é essencial para {$proposito}. Seja para um check-up preventivo, alívio de incômodos, recuperação mastigatória ou transformação da estética do sorriso, realizar o <strong>{$title}</strong> no momento certo previne complicações graves e devolve sua qualidade de vida e autoconfiança.</p>

<h3><strong>Quando você deve agendar o {$title}?</strong></h3>
<p>É recomendado procurar o <strong>{$title}</strong> sempre que notar algum dos seguintes sintomas, sinais ou necessidades:</p>
<ul>
    {$sintomasHtml}
</ul>

<h3><strong>Como funciona o atendimento de {$title} na {$clinicName}?</strong></h3>
<p>Durante o procedimento de <strong>{$title}</strong>, nosso compromisso é oferecer uma abordagem integrada e acolhedora, estruturada nas seguintes etapas:</p>
<ol>
    <li><p><strong>Avaliação clínica e histórico odontológico:</strong> conversa detalhada sobre suas queixas, histórico de saúde bucal, expectativas estéticas e funcionais para o <strong>{$title}</strong>.</p></li>
    <li><p><strong>Exame intraoral minucioso:</strong> inspeção detalhada de dentes e gengivas com instrumentos específicos e tecnologia diagnóstica antes de iniciar o <strong>{$title}</strong>.</p></li>
    <li><p><strong>Exames complementares (se necessário):</strong> solicitação de radiografias digitais ou escaneamentos pertinentes para confirmação e precisão do <strong>{$title}</strong> sem perda de tempo.</p></li>
    <li><p><strong>Execução confortável e plano personalizado:</strong> realização do <strong>{$title}</strong> com técnicas anestésicas modernas, materiais de alta qualidade e orientações preventivas de manutenção.</p></li>
</ol>

<h3><strong>Principais condições tratadas pelo {$title}</strong></h3>
<p>A realização do <strong>{$title}</strong> é indispensável para o tratamento, recuperação e prevenção de diversas condições odontológicas, entre elas:</p>
<ul>
    {$condicoesHtml}
</ul>

<h3><strong>Exames comumente associados ao {$title}</strong></h3>
<p>Para um planejamento ainda mais seguro do seu <strong>{$title}</strong>, o dentista pode solicitar exames e procedimentos que você também pode realizar com comodidade em nossa clínica:</p>
<ul>
    {$examesHtml}
</ul>

<h3><strong>Por que agendar seu {$title} na {$clinicName}?</strong></h3>
<p>Cuidar do seu sorriso não precisa ser difícil nem caro. Na <strong>{$clinicName}</strong>, seu atendimento para <strong>{$title}</strong> conta com dentistas experientes, consultórios climatizados, pontualidade no atendimento e facilidade de pagamento no cartão, débito ou Pix. Além disso, se você possui o nosso Cartão de Benefícios, garante descontos exclusivos em consultas e procedimentos odontológicos.</p>
<p>Não adie o cuidado com você e com o seu sorriso. <strong>Agende agora mesmo seu {$title} pelo site ou fale com nossa equipe pelo WhatsApp!</strong></p>
HTML;

            // Busca por título ou slug
            $dentistry = Dentistry::where('title', $title)
                ->orWhere('slug', $slug)
                ->first();

            if (! $dentistry) {
                // Tenta mapear pelos títulos/slugs legados conhecidos
                $legacyMap = [
                    'Limpeza Dental' => 'Limpeza Dental e Profilaxia com Aplicação de Flúor',
                    'Clareamento Dental' => 'Clareamento Dental a Laser / Consultório',
                    'Aparelhos Ortodônticos' => 'Avaliação e Tratamento Ortodôntico (Aparelhos)',
                ];

                if (isset($legacyMap[$title])) {
                    $dentistry = Dentistry::where('title', $legacyMap[$title])->first();
                }
            }

            if (! $dentistry) {
                $dentistry = new Dentistry;
            }

            $dentistry->fill([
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
                'published_at' => $dentistry->published_at ?? now(),
                'order' => $order,
            ]);

            $dentistry->save();
        }

        // Remove registros legados que não fazem parte dos 8 oficiais (ex: Restauração Estética)
        $officialSlugs = collect($dentistries)->pluck('slug')->all();
        Dentistry::whereNotIn('slug', $officialSlugs)->delete();
    }
}

<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PublishStatus;
use App\Models\Exam;
use Illuminate\Database\Seeder;

class ExamsSeeder extends Seeder
{
    public function run(): void
    {
        $exams = [
            [
                'title' => 'Exames Laboratoriais',
                'slug' => 'exames/exames-laboratoriais',
                'summary' => 'Coleta de sangue, urina e fezes com laudos ágeis e controle rigoroso de qualidade. Check-up completo para monitorar sua saúde.',
                'proposito' => 'a análise bioquímica, hematológica e imunológica do seu organismo, permitindo identificar precocemente alterações metabólicas, inflamatórias e infecciosas',
                'indicacoes' => [
                    'Avaliação de rotina e check-up preventivo anual para todas as faixas etárias',
                    'Suspeita de anemia, fadiga constante, tontura, fraqueza ou palidez',
                    'Acompanhamento e controle dos níveis de colesterol, triglicerídeos e glicose no sangue',
                    'Investigação de sintomas urinários como ardência, dor lombar ou urina turva',
                    'Monitoramento periódico da função renal e do fígado',
                    'Avaliação pré-operatória mandatória para procedimentos cirúrgicos',
                ],
                'condicoes' => [
                    '<strong>Diabetes mellitus e pré-diabetes:</strong> monitoramento da glicemia de jejum e hemoglobina glicada.',
                    '<strong>Dislipidemias:</strong> controle de colesterol total, frações LDL/HDL e triglicerídeos.',
                    '<strong>Anemias e distúrbios de coagulação:</strong> avaliação da série vermelha e plaquetas no hemograma.',
                    '<strong>Infecções bacterianas ou virais:</strong> alterações nos leucócitos e marcadores de PCR/VHS.',
                    '<strong>Insuficiência renal e hepatites:</strong> dosagem de creatinina, ureia, TGO e TGP.',
                ],
                'preparation' => "• A maioria dos exames de sangue requer jejum de 8 a 12 horas (água mineral é permitida em quantidade moderada).\n• Evite a ingestão de bebidas alcoólicas e alimentos muito gordurosos nas 72 horas que antecedem a coleta.\n• A coleta de urina deve ser preferencialmente da primeira micção da manhã (jato médio), após higiene íntima prévia.\n• Informe previamente à nossa equipe de enfermagem todos os medicamentos de uso contínuo.",
                'original_price' => 50.00,
                'price' => 35.00,
                'meta_title' => 'Exames Laboratoriais em Belém e Ananindeua | Laudo Rápido | Estação Saúde',
                'meta_description' => 'Faça seus Exames Laboratoriais na Estação Saúde: sangue, urina e fezes com laudos digitais rápidos, ambiente confortável e preço popular. Agende já!',
                'order' => 1,
            ],
            [
                'title' => 'Ultrassonografia',
                'slug' => 'exames/ultrassonografia',
                'summary' => 'Exame de imagem não invasivo e indolor que avalia órgãos internos, tecidos, vasos e articulações em tempo real e sem radiação.',
                'proposito' => 'visualizar com clareza anatômica órgãos do abdome, tireoide, mamas, rins e estruturas pélvicas por meio de ondas de som totalmente inofensivas',
                'indicacoes' => [
                    'Dores abdominais persistentes, cólicas, queimação ou sensação de estufamento',
                    'Investigação de pedras na vesícula (cálculos biliares) ou pedras nos rins (litíase renal)',
                    'Acompanhamento ginecológico de rotina (útero, ovários, endometriose e miomas)',
                    'Palpação de nódulos no pescoço na região da tireoide ou nas mamas',
                    'Acompanhamento pré-natal detalhado e crescimento do bebê em todas as fases da gestação',
                    'Avaliação de tendinites, bursites e dores articulares (ombros, joelhos e punhos)',
                ],
                'condicoes' => [
                    '<strong>Cálculos na vesícula e nos rins:</strong> visualização milimétrica de pedras e grau de obstrução.',
                    '<strong>Gordura no fígado (esteatose hepática):</strong> classificação do grau de infiltração gordurosa.',
                    '<strong>Cistos e nódulos:</strong> diferenciação imediata entre lesões sólidas e líquidas em tireoide e mama.',
                    '<strong>Miomas e cistos ovarianos:</strong> diagnóstico anatômico para conduta ginecológica.',
                    '<strong>Alterações urinárias:</strong> retenção de urina na bexiga e aumento prostático.',
                ],
                'preparation' => "• Para USG de Abdome Total: jejum absoluto de 6 a 8 horas de alimentos sólidos e ingestão de 4 a 6 copos de água 1 hora antes (não urinar até a realização do exame).\n• Para USG Pélvica ou Vias Urinárias: bexiga confortavelmente cheia (beber cerca de 1 litro de água 1 hora antes).\n• Para USG Transvaginal: esvaziar completamente a bexiga minutos antes do exame.\n• Traga exames ultrassonográficos anteriores para estudo comparativo evolutivo.",
                'original_price' => 160.00,
                'price' => 130.00,
                'meta_title' => 'Ultrassonografia Geral e Especializada | Laudo Rápido | Estação Saúde',
                'meta_description' => 'Realize sua Ultrassonografia na Estação Saúde com equipamentos modernos, médicos especialistas e laudo entregue com agilidade. Agende seu horário!',
                'order' => 2,
            ],
            [
                'title' => 'Radiografia (Raio-X)',
                'slug' => 'exames/radiografia-raio-x',
                'summary' => 'Imagem radiológica digital de alta resolução para avaliação de ossos, tórax, articulações, coluna e detecção de fraturas ou infecções.',
                'proposito' => 'fornecer imagens digitais instantâneas e detalhadas da densidade óssea e tecidos pulmonares, identificando lesões, fraturas e pneumonias com baixíssima dose de radiação',
                'indicacoes' => [
                    'Quedas, batidas, torções ou traumas esportivos com suspeita de fratura ou luxação',
                    'Dores nas costas, lombalgia crônica, desvios na coluna (escoliose, cifose e bico de papagaio)',
                    'Tosse persistente, dor torácica ao respirar ou febre com suspeita de pneumonia',
                    'Dores articulares crônicas no joelho, quadril, ombro ou tornozelo (desgaste e artrose)',
                    'Avaliação pré-operatória e check-up pulmonar para admissão de trabalho',
                    'Investigação de dores ósseas localizadas ou deformidades congênitas',
                ],
                'condicoes' => [
                    '<strong>Fraturas e fissuras ósseas:</strong> localização exata do traço de fratura para imobilização.',
                    '<strong>Pneumonias e infecções respiratórias:</strong> visualização de infiltrados e consolidações no pulmão.',
                    '<strong>Artrose e osteófitos:</strong> redução do espaço entre as articulações e desgaste da cartilagem.',
                    '<strong>Desvios posturais:</strong> medição do ângulo de Cobb em escolioses e lordoses.',
                    '<strong>Cardiomegalia:</strong> estimativa do aumento do índice cardiotorácico.',
                ],
                'preparation' => "• Não é necessário jejum para a realização da maioria das radiografias convencionais.\n• Compareça com roupas leves, sem botões de metal, zíperes ou broches na região a ser radiografada.\n• Será solicitado retirar brincos, correntes, colares e piercings antes de entrar na sala de radiologia.\n• ATENÇÃO: Mulheres com suspeita ou confirmação de gravidez devem comunicar imediatamente o profissional técnico.",
                'original_price' => 90.00,
                'price' => 70.00,
                'meta_title' => 'Radiografia (Raio-X) Digital | Diagnóstico Rápido | Estação Saúde',
                'meta_description' => 'Radiografia (Raio-X) digital para ossos, tórax e articulações na Estação Saúde. Imagens nítidas e laudos rápidos com preços acessíveis. Marque agora!',
                'order' => 3,
            ],
            [
                'title' => 'Tomografia Computadorizada',
                'slug' => 'exames/tomografia-computadorizada',
                'summary' => 'Cortes tomográficos em múltiplos planos e 3D para avaliação precisa de crânio, tórax, abdome, vasos e estruturas complexas.',
                'proposito' => 'produzir imagens em cortes anatômicos de alta definição tridimensional, permitindo aos médicos visualizar lesões internas milimétricas invisíveis em exames convencionais',
                'indicacoes' => [
                    'Traumatismos cranianos, dores de cabeça súbitas e intensas ou suspeita de AVC',
                    'Avaliação aprofundada de nódulos pulmonares, infecções respiratórias graves e embolia',
                    'Dores abdominais agudas com suspeita de apendicite, diverticulite ou pancreatite',
                    'Estadiamento e acompanhamento detalhado de tumores e nódulos corporais',
                    'Planejamento pré-operatório de cirurgias ortopédicas ou abdominais complexas',
                    'Sinusites crônicas e desvios de septo com indicação cirúrgica',
                ],
                'condicoes' => [
                    '<strong>Acidente Vascular Cerebral (AVC):</strong> diferenciação imediata entre isquêmico e hemorrágico.',
                    '<strong>Apendicite e diverticulite aguda:</strong> inflamações com risco de perfuração intestinal.',
                    '<strong>Nódulos pulmonares e lesões broncopulmonares:</strong> caracterização de forma e contornos.',
                    '<strong>Fraturas complexas e calcificações:</strong> reconstrução 3D de ossos da face e coluna.',
                    '<strong>Litíase renal complicada:</strong> localização de cálculos nos ureteres.',
                ],
                'preparation' => "• Jejum absoluto de 4 a 6 horas caso o exame necessite de contraste iodado endovenoso.\n• Manter boa hidratação ingerindo água nas horas que antecedem o preparo.\n• Informar previamente histórico de alergias, insuficiência renal ou asma grave.\n• Usuários de medicação antidiabética com metformina devem solicitar orientações sobre suspensão temporária.",
                'original_price' => 350.00,
                'price' => 290.00,
                'meta_title' => 'Tomografia Computadorizada em Belém | Alta Definição | Estação Saúde',
                'meta_description' => 'Tomografia Computadorizada de alta precisão na Estação Saúde. Diagnóstico seguro para crânio, tórax e abdome com laudo especializado. Agende online!',
                'order' => 4,
            ],
            [
                'title' => 'Eletrocardiograma (ECG)',
                'slug' => 'exames/eletrocardiograma',
                'summary' => 'Registro rápido e indolor da atividade elétrica cardíaca, identificando arritmias, isquemia miocárdica e alterações de ritmo.',
                'proposito' => 'captar e registrar em traçado gráfico a corrente elétrica que comanda as contrações do músculo cardíaco, revelando a saúde do ritmo do coração',
                'indicacoes' => [
                    'Palpitações no peito, sensação de batimentos acelerados ou coração "pulando"',
                    'Dor no peito, aperto, queimação retroesternal ou falta de ar aos esforços',
                    'Tonturas repentinas, sensação de desmaio ou vertigens sem causa evidente',
                    'Avaliação cardiológica pré-operatória mandatória para qualquer cirurgia com anestesia',
                    'Atestado de aptidão física para início de academia e treinos esportivos',
                    'Controle de rotina para pacientes com hipertensão, diabetes ou histórico de infarto',
                ],
                'condicoes' => [
                    '<strong>Arritmias cardíacas:</strong> identificação de extrassístoles, taquicardias e fibrilação atrial.',
                    '<strong>Infarto agudo do miocárdio e isquemias:</strong> sinais eletrocardiográficos de sofrimento muscular.',
                    '<strong>Bloqueios de ramo e atrioventriculares:</strong> atraso na condução dos impulsos nervosos do coração.',
                    '<strong>Sobrecarga ventricular:</strong> hipertrofia do coração decorrente de pressão alta crônica.',
                    '<strong>Efeito de medicamentos cardíacos:</strong> controle de intoxicações por digitálicos e antiarrítmicos.',
                ],
                'preparation' => "• Não é necessário jejum.\n• Evite fumar e consumir café, chá preto, energéticos ou refrigerantes nas 2 horas anteriores ao teste.\n• No dia do exame, não utilize cremes, loções ou óleos corporais na região do peito e punhos para permitir a aderência dos eletrodos.\n• Use roupas confortáveis, de preferência camisa aberta ou com botões na frente.",
                'original_price' => 70.00,
                'price' => 55.00,
                'meta_title' => 'Eletrocardiograma (ECG) com Laudo Rápido | Estação Saúde',
                'meta_description' => 'Faça seu Eletrocardiograma (ECG) na Estação Saúde. Exame rápido, indolor e laudo assinado por cardiologista para seu check-up. Agende hoje!',
                'order' => 5,
            ],
            [
                'title' => 'Ecocardiograma',
                'slug' => 'exames/ecocardiograma',
                'summary' => 'Ultrassonografia com Doppler que visualiza as câmaras, válvulas, fluxo sanguíneo e força de bombeamento do músculo cardíaco.',
                'proposito' => 'analisar em tempo real e em detalhes o movimento das quatro câmaras do coração, a eficiência do bombeamento de sangue e o funcionamento das válvulas cardíacas',
                'indicacoes' => [
                    'Sopro cardíaco auscultado pelo médico em consulta clínica de rotina',
                    'Cansaço aos mínimos esforços, falta de ar ao deitar ou inchaço nas pernas',
                    'Hipertensão arterial de longa data para avaliar sobrecarga no músculo do coração',
                    'Histórico prévio de infarto, cirurgia cardíaca ou colocação de stent',
                    'Investigação de dores no peito de origem indeterminada',
                    'Acompanhamento de doenças nas válvulas (estenose ou insuficiência valvar)',
                ],
                'condicoes' => [
                    '<strong>Insuficiência cardíaca:</strong> cálculo da fração de ejeção do ventrículo esquerdo.',
                    '<strong>Valvopatias cardíacas:</strong> refluxo ou estreitamento das válvulas mitral e aórtica.',
                    '<strong>Hipertrofia miocárdica:</strong> espessamento das paredes musculares por pressão alta.',
                    '<strong>Derrame pericárdico:</strong> acúmulo anormal de líquido na membrana que envolve o coração.',
                    '<strong>Cardiopatias congênitas:</strong> defeitos estruturais e comunicações interatriais/ventriculares.',
                ],
                'preparation' => "• Não é necessário jejum nem suspensão de remédios usuais da pressão ou do coração.\n• Vista roupas de duas peças (blusa solta e calça/saia) para facilitar o exame.\n• Não passe hidratantes corporais no tórax no dia do exame.\n• Traga exames cardiológicos prévios (ECG, ecocardiogramas antigos) para comparação evolutiva.",
                'original_price' => 220.00,
                'price' => 180.00,
                'meta_title' => 'Ecocardiograma com Doppler | Avaliação Cardíaca | Estação Saúde',
                'meta_description' => 'Ecocardiograma com Doppler na Estação Saúde. Avaliação anatômica e funcional do coração com cardiologistas experientes. Marque seu exame com desconto!',
                'order' => 6,
            ],
            [
                'title' => 'Endoscopia Digestiva Alta',
                'slug' => 'exames/endoscopia-digestiva-alta',
                'summary' => 'Exame visual sob sedação leve que examina esôfago, estômago e duodeno, diagnosticando gastrites, úlceras, refluxo e H. pylori.',
                'proposito' => 'inspecionar diretamente a mucosa do tubo digestivo superior com microcâmera de alta definição, colhendo biópsias sem dor para diagnóstico preciso',
                'indicacoes' => [
                    'Azia constante, queimação no peito ou sensação de líquido ácido voltando para a garganta',
                    'Dores de estômago crônicas, cólicas após as refeições ou digestão difícil',
                    'Dificuldade ou dor para engolir alimentos (disfagia)',
                    'Náuseas frequentes, vômitos ou perda de peso sem explicação aparente',
                    'Histórico familiar de câncer de estômago ou esôfago',
                    'Investigação de anemia por perda oculta de sangue pelo trato digestivo',
                ],
                'condicoes' => [
                    '<strong>Gastrite e duodenite:</strong> inflamações agudas e crônicas da parede gástrica.',
                    '<strong>Úlceras pépticas:</strong> feridas na mucosa com risco de sangramento.',
                    '<strong>Infecção por Helicobacter pylori:</strong> teste de urease rápido durante o exame.',
                    '<strong>Doença do refluxo gastroesofágico:</strong> esofagite erosiva e esôfago de Barrett.',
                    '<strong>Hérnia de hiato:</strong> deslocamento anatômico da junção esofagogástrica.',
                ],
                'preparation' => "• Jejum absoluto (inclusive de água) de 8 horas antes do horário marcado.\n• Na véspera, faça um jantar leve até as 22h, evitando carnes vermelhas, frituras e bebidas alcoólicas.\n• É OBRIGATÓRIO comparecer com um acompanhante maior de 18 anos e lúcido.\n• O paciente não poderá dirigir ou trabalhar nas horas seguintes devido ao efeito do sedativo leve.",
                'original_price' => 320.00,
                'price' => 260.00,
                'meta_title' => 'Endoscopia Digestiva Alta com Sedação | Estação Saúde',
                'meta_description' => 'Endoscopia Digestiva Alta segura e confortável na Estação Saúde. Diagnóstico preciso de gastrite, refluxo e H. pylori sob sedação suave. Agende já!',
                'order' => 7,
            ],
            [
                'title' => 'Colonoscopia',
                'slug' => 'exames/colonoscopia',
                'summary' => 'Exame preventivo sob sedação para inspecionar todo o intestino grosso, com biópsia e remoção de pólipos para prevenção do câncer colorretal.',
                'proposito' => 'rastrear precocemente lesões pré-malignas no intestino grosso (cólon e reto), retirando pólipos na hora antes que possam evoluir para doenças graves',
                'indicacoes' => [
                    'Rastreamento preventivo a partir dos 45 anos para toda a população adulta',
                    'Sangramento vivo nas fezes, fezes escuras ou presença de muco frequente',
                    'Alteração súbita e duradoura no ritmo intestinal (diarreia ou constipação persistente)',
                    'Histórico familiar de pólipos intestinais ou câncer colorretal',
                    'Dores abdominais em cólica associadas à perda de peso involuntária',
                    'Acompanhamento de doenças inflamatórias intestinais (Doença de Crohn e Retocolite Ulcerativa)',
                ],
                'condicoes' => [
                    '<strong>Pólipos intestinais (adenomas):</strong> lesões precursoras removidas com segurança durante o exame.',
                    '<strong>Câncer colorretal:</strong> diagnóstico inicial com alta taxa de cura quando detectado a tempo.',
                    '<strong>Doença diverticular (divertículos):</strong> bolsas na parede intestinal com risco de inflamação.',
                    '<strong>Retocolite ulcerativa e Crohn:</strong> extensão e severidade da inflamação da mucosa.',
                    '<strong>Doença vascular e angiodisplasias:</strong> causas de sangramentos digestivos baixos.',
                ],
                'preparation' => "• Dieta especial sem resíduos nos 2 dias anteriores (líquidos claros, caldos coados, água de coco e gelatina clara).\n• Tomar medicação laxativa preparatória prescrita pela clínica para limpeza rigorosa do intestino.\n• Jejum absoluto nas 8 horas que antecedem o exame.\n• Presença obrigatória de acompanhante adulto durante todo o período de permanência na clínica.",
                'original_price' => 650.00,
                'price' => 540.00,
                'meta_title' => 'Colonoscopia com Sedação e Biópsia | Prevenção | Estação Saúde',
                'meta_description' => 'Exame de Colonoscopia na Estação Saúde: ambiente hospitalar de ponta, sedação segura e prevenção de câncer de intestino. Agende com facilidade!',
                'order' => 8,
            ],
            [
                'title' => 'Mamografia',
                'slug' => 'exames/mamografia',
                'summary' => 'Mamografia digital de alta definição para rastreamento precoce do câncer de mama e detecção de microcalcificações imperceptíveis ao toque.',
                'proposito' => 'detectar alterações mínimas no tecido mamário com anos de antecedência antes que se tornem nódulos palpáveis, sendo o principal exame salvador de vidas na saúde da mulher',
                'indicacoes' => [
                    'Rastreamento preventivo anual para mulheres a partir dos 40 anos de idade',
                    'Nódulo, endurecimento ou espessamento palpado nas mamas ou axilas',
                    'Presença de secreção sanguinolenta ou transparente no mamilo (saída espontânea)',
                    'Alterações na pele da mama (repuxamento, vermelhidão ou aspecto de casca de laranja)',
                    'Histórico familiar de câncer de mama ou ovário em parentes de primeiro grau',
                    'Acompanhamento de microcalcificações ou assimetrias identificadas em exames anteriores',
                ],
                'condicoes' => [
                    '<strong>Câncer de mama em estágio precoce:</strong> detecção milimétrica com mais de 95% de chance de cura.',
                    '<strong>Microcalcificações agrupadas:</strong> sinais de alerta de lesões in situ.',
                    '<strong>Nódulos e assimetrias focais:</strong> caracterização morfológica para biópsia.',
                    '<strong>Distorções da arquitetura mamária:</strong> alterações sutis do parênquima.',
                    '<strong>Cistos e fibroadenomas:</strong> acompanhamento em conjunto com ultrassonografia.',
                ],
                'preparation' => "• NÃO use desodorante, talco, cremes, perfumes ou pomadas nas axilas e mamas no dia do exame (podem simular microcalcificações na imagem).\n• Vista roupa de duas peças (blusa e calça/saia) para maior facilidade.\n• Agende de preferência na semana logo após a menstruação, quando as mamas estão menos sensíveis.\n• Apresente mamografias anteriores para comparação evolutiva.",
                'original_price' => 150.00,
                'price' => 120.00,
                'meta_title' => 'Mamografia Digital Preventiva | Saúde da Mulher | Estação Saúde',
                'meta_description' => 'Mamografia Digital na Estação Saúde com tecnologia de baixa dose de radiação e alta definição para prevenção do câncer de mama. Agende sua mamografia!',
                'order' => 9,
            ],
            [
                'title' => 'Densitometria Óssea',
                'slug' => 'exames/densitometria-ossea',
                'summary' => 'Medição da densidade mineral dos ossos (fêmur e coluna) para diagnóstico precoce de osteopenia e osteoporose e risco de fraturas.',
                'proposito' => 'quantificar de maneira rápida e segura a massa de cálcio presente nos ossos, diagnosticando a perda de massa óssea antes da ocorrência de fraturas graves',
                'indicacoes' => [
                    'Mulheres na menopausa e pós-menopausa para avaliação da perda estrogênica',
                    'Homens com mais de 60 anos de idade ou com histórico de fratura por fragilidade',
                    'Pacientes em uso contínuo de corticoides, anticonvulsivantes ou hormônios tireoidianos',
                    'Pessoas com diagnóstico de osteopenia em exames prévios',
                    'Histórico familiar de osteoporose ou fratura de colo de fêmur em pais',
                    'Monitoramento da eficácia de tratamentos com suplementos de cálcio e bifosfonatos',
                ],
                'condicoes' => [
                    '<strong>Osteopenia:</strong> perda inicial da massa óssea, momento ideal para reversão e tratamento preventivo.',
                    '<strong>Osteoporose:</strong> fragilidade óssea severa com risco elevado de fraturas de quadril e coluna.',
                    '<strong>Risco de fratura osteoporótica:</strong> cálculo preciso de índice T-score e Z-score.',
                    '<strong>Fraturas vertebrais por compressão:</strong> avaliação da densidade lombar.',
                ],
                'preparation' => "• Não tome comprimidos ou suplementos de cálcio nas 24 horas anteriores ao exame.\n• Não ter realizado exames com contraste iodado ou bário nos 7 dias que antecedem a densitometria.\n• Use roupas confortáveis sem botões de metal, zíperes, broches ou fivelas de cinto na região da coluna e quadril.\n• Não é necessário jejum de alimentos.",
                'original_price' => 160.00,
                'price' => 130.00,
                'meta_title' => 'Densitometria Óssea | Osteoporose e Fêmur | Estação Saúde',
                'meta_description' => 'Densitometria Óssea rápida e precisa na Estação Saúde. Detecte osteopenia e previna fraturas com equipamento de última geração. Marque seu horário!',
                'order' => 10,
            ],
            [
                'title' => 'Holter',
                'slug' => 'exames/holter',
                'summary' => 'Monitoramento contínuo do ritmo cardíaco por 24 horas através de gravador portátil, flagrando arritmias esporádicas e síncopes.',
                'proposito' => 'gravar e registrar cada batimento do coração ao longo de 24 horas contínuas de rotina, identificando falhas de ritmo que não aparecem no eletrocardiograma comum',
                'indicacoes' => [
                    'Palpitações passageiras, pontadas ou sensação de batimentos cardíacos descompassados',
                    'Desmaios súbitos (síncope) ou tonturas recorrentes sem causa neurológica',
                    'Avaliação da eficácia de medicamentos antiarrítmicos em uso',
                    'Monitoramento do funcionamento adequado de marcapassos implantados',
                    'Investigação de isquemia silenciosa durante o sono ou atividades cotidianas',
                    'Check-up em pacientes após infarto ou com miocardiopatias',
                ],
                'condicoes' => [
                    '<strong>Extrassístoles ventriculares e supraventriculares:</strong> quantificação precisa em 24h.',
                    '<strong>Fibrilação atrial paroxística:</strong> detecção de crises curtas de arritmia durante o sono.',
                    '<strong>Pausas sinusais e bradicardias:</strong> quedas acentuadas da frequência cardíaca.',
                    '<strong>Taquicardias sustentadas e não sustentadas:</strong> episódios perigosos de aceleração.',
                    '<strong>Isquemia miocárdica silenciosa:</strong> infradesnivelamento de segmento ST.',
                ],
                'preparation' => "• Tome banho completo antes de colocar o aparelho (o gravador e os fios não podem ser molhados durante as 24 horas de teste).\n• Não passe cremes ou óleos hidratantes no peito no dia da instalação.\n• Vista camisa folgada de botões na frente e leve um cinto para prender a bolsinha do aparelho.\n• Mantenha suas atividades normais de trabalho e lazer, preenchendo o diário de sintomas conforme orientado.",
                'original_price' => 180.00,
                'price' => 149.00,
                'meta_title' => 'Exame Holter 24 Horas | Monitoramento Cardíaco | Estação Saúde',
                'meta_description' => 'Holter 24 Horas digital na Estação Saúde para investigação de arritmias, palpitações e tonturas. Aparelhos compactos e confortáveis. Agende já!',
                'order' => 11,
            ],
            [
                'title' => 'MAPA',
                'slug' => 'exames/mapa',
                'summary' => 'Monitorização Ambulatorial da Pressão Arterial durante 24 horas, identificando hipertensão oculta e avaliando a eficácia dos anti-hipertensivos.',
                'proposito' => 'medir a pressão arterial automaticamente dia e noite em intervalos regulares, traçando o mapa fiel do comportamento pressórico durante o trabalho, descanso e sono',
                'indicacoes' => [
                    'Suspeita de hipertensão do "jaleco branco" (pressão alta apenas no consultório médico)',
                    'Investigação de hipertensão mascarada (pressão normal no consultório, mas alta na rotina)',
                    'Avaliação da eficácia e adequação das doses de remédios anti-hipertensivos',
                    'Quedas bruscas de pressão (hipotensão) ao levantar que provocam tonturas',
                    'Verificação do descenso noturno (comportamento natural da pressão durante o sono)',
                    'Pressão de difícil controle e hipertensão resistente',
                ],
                'condicoes' => [
                    '<strong>Hipertensão arterial sistêmica confirmada:</strong> diagnóstico padrão-ouro sem dúvidas.',
                    '<strong>Ausência de descenso noturno:</strong> fator de risco aumentado para infarto e AVC.',
                    '<strong>Picos hipertensivos isolados:</strong> momentos do dia associados a estresse ou esforço.',
                    '<strong>Hipotensão postural e episódios de síncope:</strong> quedas de pressão maléficas.',
                ],
                'preparation' => "• Tome banho antes de ir à clínica para colocação da braçadeira e do monitor (não pode molhar o aparelho nas 24 horas seguintes).\n• Vista camisa de manga folgada para acomodar a braçadeira confortavelmente no braço.\n• Mantenha o uso dos seus medicamentos da forma indicada pelo seu médico assistente.\n• Mantenha sua rotina habitual e preencha com atenção o diário de horários de sono, refeições e remédios.",
                'original_price' => 180.00,
                'price' => 149.00,
                'meta_title' => 'Exame MAPA 24 Horas | Pressão Arterial Ambulatorial | Estação Saúde',
                'meta_description' => 'Exame MAPA 24 Horas na Estação Saúde para diagnóstico preciso de hipertensão do jaleco branco e controle pressórico. Agende seu horário com desconto!',
                'order' => 12,
            ],
            [
                'title' => 'Teste Ergométrico',
                'slug' => 'exames/teste-ergometrico',
                'summary' => 'Teste de esforço físico monitorado em esteira rolante com ECG contínuo para avaliar condicionamento físico, isquemia e resposta cardiovascular.',
                'proposito' => 'submeter o coração a esforço físico gradual controlado, revelando como o sistema circulatório e a pressão respondem sob exigência metabólica máxima',
                'indicacoes' => [
                    'Check-up para início de treinos em academias, esportes e corridas de rua',
                    'Dores ou desconforto no peito desencadeados por esforço físico que aliviam no repouso',
                    'Avaliação pré-operatória de risco cirúrgico cardiovascular',
                    'Investigação de arritmias cardíacas que surgem apenas durante o exercício',
                    'Avaliação da capacidade funcional e tolerância ao esforço físico em cardiopatas',
                    'Acompanhamento pós-angioplastia ou cirurgia de ponte de safena',
                ],
                'condicoes' => [
                    '<strong>Isquemia miocárdica induzida por esforço:</strong> obstruções coronárias parciais.',
                    '<strong>Comportamento anormal da pressão no esforço:</strong> resposta hipertensiva exagerada.',
                    '<strong>Arritmias de esforço:</strong> taquicardias e extrassístoles disparadas pelo exercício.',
                    '<strong>Incompetência cronotrópica:</strong> incapacidade do coração de elevar a frequência adequadamente.',
                ],
                'preparation' => "• Faça uma refeição leve até 2 horas antes (não realize o teste em jejum total nem após refeições pesadas).\n• Não tome café, chá preto, refrigerantes com cafeína ou energéticos nas 12 horas prévias ao teste.\n• Vista roupas esportivas leves (bermuda/agasalho confortável) e calce tênis com meia.\n• Mulheres devem usar top esportivo firme ou sutiã sem aros de metal.",
                'original_price' => 190.00,
                'price' => 159.00,
                'meta_title' => 'Teste Ergométrico (Teste de Esforço) | Check-up | Estação Saúde',
                'meta_description' => 'Teste Ergométrico em esteira com acompanhamento de cardiologista na Estação Saúde. Avaliação de esforço e aptidão física para esportes e cirurgias. Agende!',
                'order' => 13,
            ],
            [
                'title' => 'Ressonância Magnética',
                'slug' => 'exames/ressonancia-magnetica',
                'summary' => 'Exame de alta tecnologia que utiliza campo magnético para gerar imagens tridimensionais detalhadas do cérebro, coluna, ligamentos e órgãos internos.',
                'proposito' => 'obter imagens médicas com contraste tecidual supremo através de ondas de rádio e campo magnético puro, sem qualquer emissão de radiação ionizante',
                'indicacoes' => [
                    'Dores de cabeça persistentes, crises convulsivas ou alterações na visão e fala',
                    'Hérnias de disco, ciatalgia (dor ciática), dormência e dores lombares na coluna',
                    'Lesões esportivas de meniscos, ligamentos cruzados (joelho) e manguito rotador (ombro)',
                    'Investigação de lesões em órgãos abdominais, pelve e fígado',
                    'Diagnóstico e monitoramento de esclerose múltipla e doenças desmielinizantes',
                    'Avaliação detalhada de massas e tumores com alta diferenciação de tecidos moles',
                ],
                'condicoes' => [
                    '<strong>Hérnias de disco e estenose do canal medular:</strong> compressão exata de raízes nervosas.',
                    '<strong>Rupturas ligamentares e meniscais:</strong> detalhamento cirúrgico articular.',
                    '<strong>Acidentes vasculares encefálicos (AVC isquêmico):</strong> detecção em fase hiperaguda.',
                    '<strong>Tumores do sistema nervoso e musculoesquelético:</strong> limites e invasão tecidual.',
                    '<strong>Lesões inflamatórias do encéfalo:</strong> placas de esclerose e infecções.',
                ],
                'preparation' => "• Jejum de 4 horas caso o exame seja solicitado com uso de contraste paramagnético (gadolínio).\n• É terminantemente proibido entrar com objetos metálicos (jóias, relógio, piercings, cartões com tarja, grampos).\n• Comunique se possui marcapasso, implantes cocleares, clipes de aneurisma ou fragmentos metálicos nos olhos.\n• Traga exames anteriores do segmento anatômico para estudo comparativo.",
                'original_price' => 650.00,
                'price' => 520.00,
                'meta_title' => 'Ressonância Magnética de Alta Resolução | Estação Saúde',
                'meta_description' => 'Ressonância Magnética na Estação Saúde: precisão milimétrica para cérebro, coluna e articulações com laudos de radiologistas especialistas. Marque online!',
                'order' => 14,
            ],
            [
                'title' => 'Audiometria',
                'slug' => 'exames/audiometria',
                'summary' => 'Avaliação fonoaudiológica tonal e vocal em cabine acústica para mensurar a capacidade auditiva e identificar perdas leves, moderadas ou severas.',
                'proposito' => 'determinar com exatidão o menor nível de som que você consegue ouvir em diferentes frequências e sua capacidade de compreender claramente as palavras faladas',
                'indicacoes' => [
                    'Dificuldade para ouvir conversas em locais com ruído ou necessidade de aumentar o volume da TV',
                    'Sensação frequente de ouvido tampado ou zumbido no ouvido (tinido)',
                    'Exames admissionais e demissionais de saúde ocupacional para empresas',
                    'Atraso no desenvolvimento da fala ou dificuldade escolar em crianças',
                    'Trabalhadores expostos diariamente a ambientes com ruídos intensos de máquinas',
                    'Sensação de tontura acompanhada de alteração da audição',
                ],
                'condicoes' => [
                    '<strong>Perda auditiva neurossensorial:</strong> desgaste das células ciliadas da cóclea por idade ou ruído.',
                    '<strong>Perda auditiva de condução:</strong> problemas no tímpano ou ossículos do ouvido médio.',
                    '<strong>Presbiacusia:</strong> diminuição natural da audição com o avançar da idade.',
                    '<strong>Zumbido no ouvido:</strong> identificação do grau de associação com perda auditiva.',
                    '<strong>PAIR (Perda Auditiva Induzida por Ruído):</strong> lesão provocada por exposição laboral.',
                ],
                'preparation' => "• Faça repouso auditivo de no mínimo 14 horas antes do exame (evite fones de ouvido em volume alto e ambientes com música alta).\n• Não é necessário jejum.\n• Informe ao fonoaudiólogo se esteve gripado ou com dor de ouvido nos dias que antecederam o teste.\n• Caso haja rolha de cera no canal auditivo, pode ser necessária limpeza prévia por médico.",
                'original_price' => 100.00,
                'price' => 80.00,
                'meta_title' => 'Exame de Audiometria Tonal e Vocal | Saúde Auditiva | Estação Saúde',
                'meta_description' => 'Exame de Audiometria na Estação Saúde para crianças e adultos. Avaliação fonoaudiológica completa em cabine acústica para fono e medicina ocupacional. Agende!',
                'order' => 15,
            ],
            [
                'title' => 'Eletroneuromiografia',
                'slug' => 'exames/eletroneuromiografia',
                'summary' => 'Estudo da condução elétrica dos nervos e músculos para diagnosticar túnel do carpo, radiculopatias na coluna, polineuropatias e fraqueza muscular.',
                'proposito' => 'avaliar as respostas elétricas das fibras nervosas e musculares dos membros superiores e inferiores, localizando o ponto exato de compressões ou lesões nervosas',
                'indicacoes' => [
                    'Formigamento, queimação, agulhadas ou dormência nas mãos, dedos ou pés',
                    'Dor no punho que piora à noite (suspeita de Síndrome do Túnel do Carpo)',
                    'Fraqueza muscular progressiva nos braços ou pernas com perda de força',
                    'Dores ciáticas na coluna que irradiam pela perna até o pé com perda de sensibilidade',
                    'Dormências periféricas em pacientes com diabetes de longa data',
                    'Sequelas motoras após traumas, acidentes ou cirurgias',
                ],
                'condicoes' => [
                    '<strong>Síndrome do Túnel do Carpo:</strong> compressão do nervo mediano no punho.',
                    '<strong>Radiculopatias cervicais e lombares:</strong> compressão de nervos espinhais por hérnia de disco.',
                    '<strong>Polineuropatia diabética:</strong> lesão de nervos periféricos decorrente de hiperglicemia.',
                    '<strong>Paralisia facial periférica:</strong> avaliação do grau de lesão do nervo facial.',
                    '<strong>Miopatias e distrofias musculares:</strong> alterações na integridade das fibras musculares.',
                ],
                'preparation' => "• Tome banho com água morna antes do exame e NÃO passe nenhum creme, óleo ou hidratante nos braços e pernas.\n• Vista roupas folgadas e confortáveis (bermuda solta para pernas, ou regata/blusa solta para braços).\n• Mantenha as mãos e os pés bem aquecidos no trajeto até a clínica (o frio reduz a velocidade de condução).\n• Não é necessário jejum alimentar.",
                'original_price' => 400.00,
                'price' => 340.00,
                'meta_title' => 'Eletroneuromiografia de Braços e Pernas | Nervos e Músculos | Estação Saúde',
                'meta_description' => 'Eletroneuromiografia na Estação Saúde para formigamento, túnel do carpo e dores na coluna. Avaliação neurofisiológica precisa e laudo especializado. Agende!',
                'order' => 16,
            ],
            [
                'title' => 'Papanicolau',
                'slug' => 'exames/papanicolau',
                'summary' => 'Exame preventivo citopatológico do colo uterino fundamental para detectar lesões pré-cancerosas provocadas pelo HPV e infecções ginecológicas.',
                'proposito' => 'colher amostras de células da superfície e do canal do colo do útero para análise microscópica, prevenindo o câncer cervical com diagnóstico extremamente precoce',
                'indicacoes' => [
                    'Rastreamento preventivo anual para todas as mulheres que já iniciaram a vida sexual',
                    'Presença de corrimentos genitais persistentes com coceira, odor ou ardência',
                    'Sangramento vaginal durante ou após relações sexuais',
                    'Dores pélvicas ou desconforto recorrente na região íntima',
                    'Monitoramento periódico de lesões induzidas pelo vírus HPV',
                    'Check-up ginecológico preventivo regular de rotina',
                ],
                'condicoes' => [
                    '<strong>Lesões precursoras de câncer de colo do útero:</strong> NIC I, NIC II e NIC III.',
                    '<strong>Infecção pelo papilomavírus humano (HPV):</strong> sinais citopáticos celulares.',
                    '<strong>Candidíase vaginal e vaginose bacteriana:</strong> identificação microbiológica precisa.',
                    '<strong>Tricomoníase:</strong> protozoário causador de infecções sintomáticas.',
                    '<strong>Cervicites inflamatórias:</strong> processos inflamatórios do colo uterino.',
                ],
                'preparation' => "• Não mantenha relações sexuais (mesmo com preservativo) nas 48 horas anteriores à coleta.\n• O exame não pode ser realizado no período menstrual (aguardar de 3 a 5 dias após o término do fluxo).\n• Não utilize duchas vaginais, cremes, pomadas íntimas ou medicamentos vaginais nos 3 dias que antecedem o teste.\n• Realize apenas a higiene íntima externa habitual com água e sabonete neutro no dia do exame.",
                'original_price' => 80.00,
                'price' => 60.00,
                'meta_title' => 'Exame Preventivo Papanicolau | Saúde da Mulher | Estação Saúde',
                'meta_description' => 'Papanicolau (preventivo ginecológico) na Estação Saúde com coleta suave, ambiente privativo e laudo seguro contra o HPV e câncer de colo. Agende agora!',
                'order' => 17,
            ],
            [
                'title' => 'Espirometria',
                'slug' => 'exames/espirometria',
                'summary' => 'Prova de função pulmonar que mede a capacidade de ar nos pulmões e a velocidade do sopro, essencial para diagnóstico de asma e DPOC.',
                'proposito' => 'medir os volumes de ar inspirados e expirados com força máxima através de bocal descartável, aferindo a saúde das vias aéreas pulmonares',
                'indicacoes' => [
                    'Falta de ar crônica aos esforços, chiado no peito ou sensação de peito apertado',
                    'Tosse seca ou com secreção que persiste por mais de 3 semanas',
                    'Diagnóstico e acompanhamento do controle da asma e bronquite crônica',
                    'Avaliação pulmonar de fumantes e ex-fumantes com risco de DPOC (Enfisema)',
                    'Exames médicos admissionais e periódicos para trabalhadores expostos a poeiras e gases',
                    'Avaliação pré-operatória de risco cirúrgico para cirurgias torácicas e abdominais',
                ],
                'condicoes' => [
                    '<strong>Asma brônquica:</strong> padrão obstrutivo reversível com resposta ao broncodilatador.',
                    '<strong>Doença Pulmonar Obstrutiva Crônica (DPOC):</strong> obstrução fixa provocada pelo tabagismo.',
                    '<strong>Fibrose pulmonar:</strong> distúrbios ventilatórios restritivos com redução de volume.',
                    '<strong>Sequelas pós-infecciosas:</strong> avaliação de sequelas pós-pneumonia e pós-covid.',
                ],
                'preparation' => "• Evite refeições pesadas nas 2 horas que antecedem a espirometria.\n• Não tome café, chá preto, refrigerantes de cola ou bebidas alcoólicas nas 6 horas prévias ao teste.\n• Não fume nas 4 horas anteriores ao exame.\n• Não realize exercícios físicos extenuantes 2 horas antes.\n• Caso faça uso de 'bombinhas' broncodilatadoras, consulte nossa equipe sobre o período de pausa necessário para cada medicamento.",
                'original_price' => 180.00,
                'price' => 140.00,
                'meta_title' => 'Exame de Espirometria (Prova de Função Pulmonar) | Estação Saúde',
                'meta_description' => 'Espirometria com e sem broncodilatador na Estação Saúde para asma, bronquite e falta de ar. Meça sua saúde pulmonar com precisão. Agende seu horário!',
                'order' => 18,
            ],
        ];

        foreach ($exams as $data) {
            $title = $data['title'];
            $slug = $data['slug'];
            $summary = $data['summary'];
            $proposito = $data['proposito'];
            $indicacoes = $data['indicacoes'];
            $condicoes = $data['condicoes'];
            $preparation = $data['preparation'];
            $originalPrice = $data['original_price'];
            $price = $data['price'];
            $metaTitle = $data['meta_title'];
            $metaDescription = $data['meta_description'];
            $order = $data['order'];

            $indicacoesHtml = '';
            foreach ($indicacoes as $indicacao) {
                $indicacoesHtml .= "<li><p>{$indicacao}.</p></li>";
            }

            $condicoesHtml = '';
            foreach ($condicoes as $condicao) {
                $condicoesHtml .= "<li><p>{$condicao}</p></li>";
            }

            $content = <<<HTML
<h3><strong>{$title}: tecnologia de ponta, laudos rápidos e máxima precisão diagnóstica</strong></h3>
<p>Precisa realizar o exame de <strong>{$title}</strong> com agilidade, laudo confiável e preço que cabe no seu bolso? Na <strong>Estação Saúde</strong>, você conta com equipamentos modernos, ambiente confortável e uma equipe de especialistas focada no seu bem-estar e na exatidão dos seus resultados diagnósticos.</p>
<p>O <strong>{$title}</strong> é um exame essencial para {$proposito}. Seja para um check-up preventivo, esclarecimento de sintomas agudos ou acompanhamento de tratamentos médicos em andamento, realizar seu <strong>{$title}</strong> com pontualidade e excelência técnica é o primeiro passo para um tratamento certeiro e sua total tranquilidade.</p>

<h3><strong>Quando é indicado realizar o {$title}?</strong></h3>
<p>O exame de <strong>{$title}</strong> é habitualmente solicitado por médicos diante dos seguintes sintomas, suspeitas clínicas ou rotinas preventivas:</p>
<ul>
    {$indicacoesHtml}
</ul>

<h3><strong>Como funciona o procedimento de {$title} na Estação Saúde?</strong></h3>
<p>Na <strong>Estação Saúde</strong>, o procedimento de <strong>{$title}</strong> foi estruturado para garantir seu conforto absoluto e a máxima fidelidade nos parâmetros e imagens coletados:</p>
<ol>
    <li><p><strong>Acolhimento e conferência de preparo:</strong> recepção atenciosa com conferência do cumprimento das instruções prévias necessárias para o <strong>{$title}</strong>.</p></li>
    <li><p><strong>Execução confortável e orientada:</strong> posicionamento adequado e execução segura por profissionais capacitados, utilizando equipamentos calibrados de alta tecnologia.</p></li>
    <li><p><strong>Duração ágil e sem estresse:</strong> procedimento otimizado para que você passe o mínimo de tempo na clínica com o máximo de segurança técnica.</p></li>
    <li><p><strong>Laudo especializado e entrega ágil:</strong> resultado interpretado e assinado por médicos especialistas, disponível online ou na recepção da clínica.</p></li>
</ol>

<h3><strong>O que o {$title} detecta no seu organismo?</strong></h3>
<p>Com sensibilidade clínica apurada, o <strong>{$title}</strong> possibilita identificar com clareza diversas alterações em estágio inicial, tais como:</p>
<ul>
    {$condicoesHtml}
</ul>

<h3><strong>Por que fazer seu exame de {$title} na Estação Saúde?</strong></h3>
<p>Cuidar da sua saúde e obter um diagnóstico seguro deve ser uma experiência tranquila e acessível. Na <strong>Estação Saúde</strong>, seu exame de <strong>{$title}</strong> reúne tecnologia avançada, laudos digitais de alta confiabilidade, ambiente climatizado e valores justos com facilidade de pagamento no cartão, débito ou Pix. E se você possui o nosso Cartão de Benefícios, usufrui de descontos ainda maiores em todos os seus exames e consultas médicas.</p>
<p>Não deixe seu diagnóstico para depois. <strong>Agende agora mesmo seu exame de {$title} pelo site ou tire todas as suas dúvidas com nossa equipe pelo WhatsApp!</strong></p>
HTML;

            // Busca por título ou slug para atualizar se já existir, ou criar novo
            $exam = Exam::where('title', $title)
                ->orWhere('slug', $slug)
                ->first();

            if (! $exam) {
                // Tenta mapear nomes semelhantes pré-existentes
                $aliasMap = [
                    'Ultrassonografia' => 'Ultrassonografia de Abdome Total',
                ];

                if (isset($aliasMap[$title])) {
                    $exam = Exam::where('title', $aliasMap[$title])->first();
                }
            }

            if (! $exam) {
                $exam = new Exam;
            }

            $exam->fill([
                'title' => $title,
                'slug' => $slug,
                'summary' => $summary,
                'content' => $content,
                'preparation' => $preparation,
                'original_price' => $originalPrice,
                'price' => $price,
                'meta_title' => $metaTitle,
                'meta_description' => $metaDescription,
                'noindex' => false,
                'status' => PublishStatus::Published,
                'published_at' => $exam->published_at ?? now(),
                'order' => $order,
            ]);

            $exam->save();
        }
    }
}

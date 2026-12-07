<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PublishStatus;
use App\Models\Consultation;
use App\Models\MedicalSpecialty;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ConsultationsSeeder extends Seeder
{
    public function run(): void
    {
        $consultations = [
            [
                'title' => 'Clínico Geral',
                'specialty' => 'Clínico Geral',
                'slug' => 'consulta/clinico-geral',
                'summary' => 'Avaliação médica completa, check-up de rotina, diagnóstico ágil de sintomas e encaminhamento especializado com atendimento humanizado.',
                'proposito' => 'o diagnóstico precoce, tratamento de enfermidades comuns e coordenação geral do cuidado preventivo de toda a família',
                'sintomas' => [
                    'Cansaço crônico, indisposição ou desânimo sem causa aparente',
                    'Dores de cabeça frequentes, febre recorrente ou dores no corpo',
                    'Alterações na pressão arterial, tonturas ou palpitações leves',
                    'Problemas respiratórios leves como tosse persistente, gripes e resfriados',
                    'Desconfortos digestivos frequentes, azia, queimação ou alterações intestinais',
                    'Necessidade de check-up geral, avaliação pré-operatória ou atestados de aptidão física',
                ],
                'condicoes' => [
                    '<strong>Hipertensão arterial e diabetes:</strong> diagnóstico inicial, controle e monitoramento periódico de parâmetros laboratoriais.',
                    '<strong>Infecções comuns:</strong> tratamento de amigdalites, sinusites, infecções urinárias e respiratórias.',
                    '<strong>Anemias e carências nutricionais:</strong> investigação de deficiências de ferro, vitamina B12 e outros micronutrientes.',
                    '<strong>Dores crônicas e fadiga:</strong> identificação de causas subjacentes e manejo de quadros inflamatórios.',
                    '<strong>Prevenção em saúde:</strong> orientação sobre estilo de vida, alimentação saudável e controle de peso.',
                ],
                'exames' => [
                    'Hemograma completo e perfil lipídico (colesterol total e frações)',
                    'Glicemia de jejum e hemoglobina glicada',
                    'Eletrocardiograma (ECG) para triagem cardiovascular',
                    'EAS (urina tipo 1) e parasitológico de fezes',
                ],
                'original_price' => 160.00,
                'price' => 139.00,
                'meta_title' => 'Consulta com Clínico Geral | Check-up e Diagnóstico | Estação Saúde',
                'meta_description' => 'Agende consulta com Clínico Geral na Estação Saúde. Check-up preventivo, exames e atendimento médico humanizado com valor acessível. Marque hoje!',
                'order' => 1,
            ],
            [
                'title' => 'Oftalmologista',
                'specialty' => 'Oftalmologia',
                'slug' => 'consulta/oftalmologista',
                'summary' => 'Exame de vista completo, receita de óculos, aferição de pressão intraocular e diagnóstico precoce de catarata, glaucoma e doenças oculares.',
                'proposito' => 'preservar a nitidez da sua visão, diagnosticar erros de refração e prevenir doenças graves que podem comprometer a visão de forma silenciosa',
                'sintomas' => [
                    'Visão embaçada, borrada ou dificuldade para focar objetos de perto ou de longe',
                    'Dores de cabeça após leitura, uso prolongado de telas ou final do dia',
                    'Sensação de areia nos olhos, queimação, ressecamento ou lacrimejamento constante',
                    'Olhos vermelhos frequentes, sensibilidade excessiva à luz (fotofobia) ou coceira',
                    'Percepção de pontos escuros móveis ("moscas volantes") ou flashes de luz',
                    'Necessidade de atualizar o grau dos óculos ou lentes de contato',
                ],
                'condicoes' => [
                    '<strong>Erros refrativos:</strong> miopia, hipermetropia, astigmatismo e presbiopia ("vista cansada").',
                    '<strong>Glaucoma:</strong> aumento da pressão intraocular que danifica o nervo óptico de forma silenciosa.',
                    '<strong>Catarata:</strong> opacificação do cristalino que causa perda progressiva da nitidez visual.',
                    '<strong>Síndrome do olho seco e conjuntivites:</strong> inflamações e infecções da superfície ocular.',
                    '<strong>Retinopatia diabética e hipertensiva:</strong> alterações nos vasos da retina decorrentes de doenças crônicas.',
                ],
                'exames' => [
                    'Exame de refração computadorizado para prescrição de óculos',
                    'Tonometria (medição precisa da pressão intraocular)',
                    'Biomicroscopia em lâmpada de fenda (inspeção das estruturas oculares)',
                    'Mapeamento de retina e fundo de olho',
                ],
                'original_price' => 180.00,
                'price' => 159.00,
                'meta_title' => 'Consulta com Oftalmologista | Exame de Vista e Óculos | Estação Saúde',
                'meta_description' => 'Consulta com Oftalmologista na Estação Saúde: exame de vista completo, receita de óculos e prevenção ocular com médicos experientes. Agende seu horário!',
                'order' => 2,
            ],
            [
                'title' => 'Traumatologista e Ortopedista',
                'specialty' => 'Ortopedia e Traumatologia',
                'slug' => 'consulta/traumatologista-e-ortopedista',
                'summary' => 'Especialista em dores na coluna, joelhos, ombros, lesões por impacto, entorses, fraturas e reabilitação musculoesquelética completa.',
                'proposito' => 'recuperar seus movimentos, aliviar dores nas articulações e tratar lesões dos ossos, tendões, ligamentos e músculos',
                'sintomas' => [
                    'Dores lombares, na cervical ou ao longo de toda a coluna vertebral',
                    'Dor, inchaço, estalos ou sensação de instabilidade nos joelhos, ombros e tornozelos',
                    'Traumas, quedas, entorses, pancadas ou suspeita de fraturas ósseas',
                    'Dificuldade para caminhar, subir escadas ou carregar peso no dia a dia',
                    'Sensação de formigamento, queimação ou dormência que irradia para pernas ou braços',
                    'Dores repetitivas causadas por esforço físico no trabalho ou na prática esportiva',
                ],
                'condicoes' => [
                    '<strong>Hérnia de disco e lombalgia:</strong> compressão nervosa e dores intensas na região das costas.',
                    '<strong>Artrose e desgaste articular:</strong> degeneração da cartilagem nos joelhos, quadris e mãos.',
                    '<strong>Tendinites e bursites:</strong> inflamações agudas e crônicas nos ombros, cotovelos e punhos.',
                    '<strong>Lesões de menisco e ligamentos:</strong> traumas comuns causados por esforço esportivo ou torções.',
                    '<strong>Fraturas e luxações:</strong> imobilização, consolidação e reabilitação funcional pós-trauma.',
                ],
                'exames' => [
                    'Radiografia digital (Raio-X) de ossos e articulações',
                    'Ultrassonografia do sistema musculoesquelético',
                    'Ressonância magnética e tomografia computadorizada (quando indicada)',
                ],
                'original_price' => 190.00,
                'price' => 169.00,
                'meta_title' => 'Consulta com Traumatologista e Ortopedista | Coluna e Articulações | Estação Saúde',
                'meta_description' => 'Consulta com Traumatologista e Ortopedista para dor na coluna, joelhos, lesões e articulações. Diagnóstico preciso e tratamento na Estação Saúde. Agende!',
                'order' => 3,
            ],
            [
                'title' => 'Ginecologista',
                'specialty' => 'Ginecologia',
                'slug' => 'consulta/ginecologista',
                'summary' => 'Cuidados essenciais com a saúde íntima feminina, exame preventivo (Papanicolau), anticoncepção, alívio de sintomas menstruais e menopausa.',
                'proposito' => 'zelar pelo bem-estar íntimo da mulher em todas as fases da vida, prevenindo doenças e promovendo saúde reprodutiva com total acolhimento',
                'sintomas' => [
                    'Irregularidades no ciclo menstrual, menstruação ausente ou fluxo excessivo',
                    'Cólicas menstruais intensas que prejudicam a rotina de trabalho ou estudos',
                    'Corrimentos com odor alterado, coceira, ardor ou desconforto vaginal',
                    'Dores durante a relação íntima ou sangramentos fora do período menstrual',
                    'Dúvidas sobre escolha do método anticoncepcional ideal (DIU, pílula, injetável)',
                    'Ondas de calor, alterações de humor e secura vaginal na fase do climatério/menopausa',
                ],
                'condicoes' => [
                    '<strong>Prevenção do câncer de colo de útero:</strong> rastreio precoce pelo exame preventivo (PCCU).',
                    '<strong>Síndrome dos Ovários Policísticos (SOP):</strong> desequilíbrio hormonal com acne e irregularidade menstrual.',
                    '<strong>Miomas uterinos e endometriose:</strong> condições que provocam sangramentos e dores pélvicas.',
                    '<strong>Candidíase e infecções ginecológicas:</strong> diagnóstico microbiológico e tratamento definitivo.',
                    '<strong>Terapia de reposição hormonal:</strong> manejo seguro dos sintomas do climatério.',
                ],
                'exames' => [
                    'Exame preventivo Papanicolau (citopatológico)',
                    'Ultrassonografia transvaginal e pélvica',
                    'Mamografia digital e ultrassonografia das mamas',
                    'Painel hormonal feminino no sangue',
                ],
                'original_price' => 180.00,
                'price' => 159.00,
                'meta_title' => 'Consulta com Ginecologista | Exame Preventivo e Saúde da Mulher | Estação Saúde',
                'meta_description' => 'Agende consulta com Ginecologista na Estação Saúde. Atendimento acolhedor, preventivo Papanicolau e anticoncepção com valores acessíveis. Marque agora!',
                'order' => 4,
            ],
            [
                'title' => 'Ginecologista e Obstetra',
                'specialty' => 'Ginecologia e Obstetrícia',
                'slug' => 'consulta/ginecologista-e-obstetra',
                'summary' => 'Acompanhamento pré-natal detalhado, exames obstétricos, planejamento reprodutivo e cuidado contínuo para a mãe e o bebê com máxima segurança.',
                'proposito' => 'guiar a gestação com segurança máxima, assegurar o desenvolvimento saudável do feto e apoiar a mãe em cada transformação do corpo',
                'sintomas' => [
                    'Teste de gravidez positivo (farmácia ou Beta HCG) necessitando de início imediato do pré-natal',
                    'Enjoos intensos, vômitos persistentes ou perda de peso nas primeiras semanas de gravidez',
                    'Dores no baixo ventre, sangramento vaginal ou perda de líquidos durante a gestação',
                    'Inchaço súbito nas pernas, mãos ou rosto, acompanhado de pressão alta',
                    'Planejamento pré-concepcional para casais que desejam engravidar com segurança',
                    'Acompanhamento do puerpério e cuidados pós-parto',
                ],
                'condicoes' => [
                    '<strong>Pré-natal de risco habitual e alto risco:</strong> acompanhamento integral do início ao parto.',
                    '<strong>Diabetes gestacional e pré-eclâmpsia:</strong> controle rigoroso para proteção materno-fetal.',
                    '<strong>Anemias e infecções na gestação:</strong> diagnóstico precoce de toxoplasmose, rubéola e ITU.',
                    '<strong>Avaliação do crescimento fetal:</strong> acompanhamento contínuo da biometria e placenta.',
                ],
                'exames' => [
                    'Ultrassonografia obstétrica e morfológica fetal',
                    'Exames laboratoriais do painel pré-natal completo (tipagem, sorologias, glicemia)',
                    'Cardiotocografia e ecografia com Doppler',
                ],
                'original_price' => 190.00,
                'price' => 169.00,
                'meta_title' => 'Consulta com Ginecologista e Obstetra | Pré-Natal Seguro | Estação Saúde',
                'meta_description' => 'Consulta com Ginecologista e Obstetra para pré-natal completo e saúde materno-infantil. Acolhimento e exames dedicados na Estação Saúde. Agende já!',
                'order' => 5,
            ],
            [
                'title' => 'Urologista',
                'specialty' => 'Urologia',
                'slug' => 'consulta/urologista',
                'summary' => 'Prevenção e saúde da próstata, tratamento de cálculo renal (pedra nos rins), infecções urinárias e cuidados com o aparelho genital masculino.',
                'proposito' => 'preservar a saúde do trato urinário de homens e mulheres e cuidar da saúde reprodutiva e prostática masculina com total sigilo',
                'sintomas' => [
                    'Dificuldade para urinar, jato urinário fraco, gotejamento ou sensação de bexiga cheia',
                    'Necessidade frequente de levantar à noite para urinar (noctúria)',
                    'Dor lombar aguda em cólica (dor forte nas costas que irradia para a virilha)',
                    'Presença de sangue na urina (urina avermelhada ou amarronzada)',
                    'Ardência ou dor ao urinar recorrente',
                    'Homens acima de 45 anos para check-up preventivo anual da próstata',
                ],
                'condicoes' => [
                    '<strong>Hiperplasia prostática benigna (HPB):</strong> aumento benigno da próstata que obstrui a micção.',
                    '<strong>Câncer de próstata:</strong> detecção precoce pelo exame físico e PSA com alta taxa de cura.',
                    '<strong>Litíase urinária (cálculo renal):</strong> manejo de pedras nos rins e vias urinárias.',
                    '<strong>Disfunção erétil e ejaculação precoce:</strong> avaliação clínica, hormonal e conduta assertiva.',
                    '<strong>Infecções urinárias e prostatites:</strong> combate eficaz a quadros infecciosos e inflamatórios.',
                ],
                'exames' => [
                    'Exame de PSA (antígeno prostático específico) total e livre',
                    'Ultrassonografia das vias urinárias e próstata',
                    'Sumário de urina (EAS) e urocultura com antibiograma',
                ],
                'original_price' => 190.00,
                'price' => 169.00,
                'meta_title' => 'Consulta com Urologista | Próstata, Rins e Saúde do Homem | Estação Saúde',
                'meta_description' => 'Agende consulta com Urologista na Estação Saúde. Exame de próstata, cálculo renal e saúde masculina com sigilo e respeito. Marque seu horário online!',
                'order' => 6,
            ],
            [
                'title' => 'Cardiologista',
                'specialty' => 'Cardiologia',
                'slug' => 'consulta/cardiologista',
                'summary' => 'Prevenção de infarto e AVC, controle de pressão alta, arritmias, colesterol elevado, avaliação pré-operatória e check-up cardiológico.',
                'proposito' => 'proteger o funcionamento do seu coração e vasos sanguíneos, prevenindo eventos graves como infarto agudo do miocárdio e acidente vascular cerebral',
                'sintomas' => [
                    'Dor, peso, aperto ou queimação no peito, que pode irradiar para braços ou pescoço',
                    'Falta de ar com facilidade ao subir escadas, caminhar ou ao deitar',
                    'Palpitações, batimentos cardíacos acelerados ou sensação de falhas no peito',
                    'Tonturas repentinas, desmaios (síncope) ou sensação de vertigem súbita',
                    'Inchaço nas pernas, tornozelos e pés ao final do dia',
                    'Histórico familiar de infarto precoce, pressão alta descontrolada ou colesterol alto',
                ],
                'condicoes' => [
                    '<strong>Hipertensão arterial sistêmica:</strong> tratamento personalizado para manter a pressão estável.',
                    '<strong>Doença arterial coronariana:</strong> prevenção do entupimento das artérias coronárias.',
                    '<strong>Arritmias cardíacas:</strong> investigação de taquicardias e ritmos irregulares.',
                    '<strong>Insuficiência cardíaca:</strong> fortalecimento do músculo cardíaco e controle de sintomas.',
                    '<strong>Dislipidemias:</strong> controle de colesterol LDL e triglicerídeos elevados.',
                ],
                'exames' => [
                    'Eletrocardiograma de repouso (ECG)',
                    'Ecocardiograma transtorácico com Doppler',
                    'Teste ergométrico (teste de esforço em esteira)',
                    'MAPA de pressão arterial e Holter 24 horas',
                ],
                'original_price' => 180.00,
                'price' => 159.00,
                'meta_title' => 'Consulta com Cardiologista | Saúde do Coração e Pressão | Estação Saúde',
                'meta_description' => 'Consulta com Cardiologista na Estação Saúde. Controle da pressão alta, prevenção de infarto e exames do coração com preços que cabem no bolso. Agende já!',
                'order' => 7,
            ],
            [
                'title' => 'Gastroenterologista',
                'specialty' => 'Gastroenterologia',
                'slug' => 'consulta/gastroenterologista',
                'summary' => 'Tratamento de gastrite, refluxo gastroesofágico, azia, dores de estômago, gordura no fígado, prisão de ventre e saúde digestiva.',
                'proposito' => 'restabelecer o equilíbrio do seu aparelho digestivo, aliviando dores gástricas e tratando distúrbios do estômago, esôfago, fígado e intestino',
                'sintomas' => [
                    'Azia, queimação no estômago, sensação de acidez subindo pela garganta ou refluxo',
                    'Dores abdominais frequentes, cólicas estomacais ou sensação de estufamento após comer',
                    'Náuseas frequentes, vômitos, má digestão ou sensação de saciedade precoce',
                    'Intestino desregulado: diarreia crônica ou constipação (prisão de ventre) severa',
                    'Presença de muco ou sangue nas fezes, ou fezes escuras',
                    'Gordura no fígado (esteatose hepática) detectada em ultrassom',
                ],
                'condicoes' => [
                    '<strong>Doença do refluxo gastroesofágico (DRGE):</strong> proteção do esôfago contra a acidez.',
                    '<strong>Gastrites e úlceras pépticas:</strong> erradicação da bactéria H. pylori e cicatrização da mucosa.',
                    '<strong>Síndrome do intestino irritável (SII):</strong> alívio de cólicas, gases e diarreias funcionais.',
                    '<strong>Esteatose hepática:</strong> manejo clínico da gordura no fígado para prevenir cirrose.',
                    '<strong>Intolerâncias e alergias alimentares:</strong> investigação de sensibilidade à lactose e glúten.',
                ],
                'exames' => [
                    'Endoscopia digestiva alta e colonoscopia',
                    'Ultrassonografia de abdome total',
                    'Exames laboratoriais de função hepática (TGO, TGP, Gama GT e Bilirrubinas)',
                ],
                'original_price' => 190.00,
                'price' => 169.00,
                'meta_title' => 'Consulta com Gastroenterologista | Refluxo e Gastrite | Estação Saúde',
                'meta_description' => 'Sofrendo com refluxo, azia ou dores de estômago? Agende sua consulta com Gastroenterologista na Estação Saúde e recupere seu bem-estar digestivo!',
                'order' => 8,
            ],
            [
                'title' => 'Otorrinolaringologista',
                'specialty' => 'Otorrinolaringologia',
                'slug' => 'consulta/otorrinolaringologista',
                'summary' => 'Especialista em ouvidos, nariz e garganta: tratamento de rinite, sinusite, zumbido, labirintite, rouquidão, perda auditiva e amigdalites.',
                'proposito' => 'cuidar da sua audição, respiração e cordas vocais, garantindo noites de sono tranquilas e alívio de crises respiratórias e tonturas',
                'sintomas' => [
                    'Entupimento nasal constante, coriza, espirros em salva ou secreção amarelada',
                    'Dor de cabeça na testa ou maçãs do rosto com sensação de pressão facial',
                    'Dor de garganta frequente, pus nas amígdalas ou dificuldade para engolir',
                    'Sensação de ouvido entupido, zumbido constante ou diminuição da audição',
                    'Tonturas rotatórias, vertigens, sensação de que o ambiente está girando ou labirintite',
                    'Ronco alto, pausas respiratórias no sono (apneia) ou rouquidão que dura mais de duas semanas',
                ],
                'condicoes' => [
                    '<strong>Rinite alérgica e sinusite crônica:</strong> desobstrução das vias aéreas e prevenção de crises.',
                    '<strong>Otites e acúmulo de cerume:</strong> limpeza auricular e tratamento de infecções do ouvido.',
                    '<strong>Labirintopatias (labirintite e VPPB):</strong> reabilitação vestibular e controle da vertigem.',
                    '<strong>Amigdalites e adenoides aumentadas:</strong> manejo clínico e indicação cirúrgica precisa.',
                    '<strong>Disfonias e lesões vocais:</strong> diagnóstico de pólipos e nódulos nas cordas vocais.',
                ],
                'exames' => [
                    'Nasofibrolaringoscopia (exame em vídeo das fossas nasais e cordas vocais)',
                    'Audiometria tonal e vocal para avaliação da audição',
                    'Impedanciometria (timpanometria)',
                ],
                'original_price' => 190.00,
                'price' => 169.00,
                'meta_title' => 'Consulta com Otorrinolaringologista | Ouvido, Nariz e Garganta | Estação Saúde',
                'meta_description' => 'Consulta com Otorrinolaringologista na Estação Saúde. Tratamento de rinite, sinusite, zumbido e labirintite com especialistas dedicados. Marque sua consulta!',
                'order' => 9,
            ],
            [
                'title' => 'Reumatologista',
                'specialty' => 'Reumatologia',
                'slug' => 'consulta/reumatologista',
                'summary' => 'Diagnóstico e tratamento de artrite, artrose, fibromialgia, lúpus, gota, bursites e dores inflamatórias crônicas nas articulações.',
                'proposito' => 'aliviar dores crônicas incapacitantes, controlar inflamações do sistema locomotor e conter o avanço de doenças autoimunes',
                'sintomas' => [
                    'Dores nas articulações (juntas) das mãos, punhos, joelhos ou pés que duram semanas',
                    'Rigidez nas articulações ao acordar pela manhã que demora para passar',
                    'Inchaço, calor, vermelhidão ou deformidade nas juntas dos dedos',
                    'Dores musculares difusas por todo o corpo acompanhadas de fadiga intensa (fibromialgia)',
                    'Dor súbita e excruciante no dedão do pé ou tornozelo (suspeita de gota/ácido úrico)',
                    'Manchas na pele em formato de asa de borboleta no rosto sensíveis ao sol',
                ],
                'condicoes' => [
                    '<strong>Artrite reumatoide:</strong> doença autoimune inflamatória que desgasta as articulações.',
                    '<strong>Osteoartrite (artrose):</strong> desgaste progressivo da cartilagem articular.',
                    '<strong>Fibromialgia:</strong> síndrome de dor crônica generalizada com distúrbios do sono.',
                    '<strong>Lúpus eritematoso sistêmico (LES):</strong> doença autoimune com acometimento multissistêmico.',
                    '<strong>Gota e hiperuricemia:</strong> deposição de cristais de ácido úrico nas juntas.',
                ],
                'exames' => [
                    'Fator reumatoide, FAN (fator antinúcleo) e VHS / PCR (marcadores inflamatórios)',
                    'Dosagem de ácido úrico no sangue',
                    'Radiografia articular e ultrassom articular com Doppler',
                ],
                'original_price' => 190.00,
                'price' => 169.00,
                'meta_title' => 'Consulta com Reumatologista | Artrite, Artrose e Fibromialgia | Estação Saúde',
                'meta_description' => 'Dores no corpo e articulações que não passam? Agende sua consulta com Reumatologista na Estação Saúde. Alívio de dores crônicas e acolhimento.',
                'order' => 10,
            ],
            [
                'title' => 'Endocrinologista',
                'specialty' => 'Endocrinologia',
                'slug' => 'consulta/endocrinologista',
                'summary' => 'Controle de diabetes, hipotireoidismo, hipertireoidismo, metabolismo, emagrecimento saudável, menopausa e equilíbrio hormonal.',
                'proposito' => 'equilibrar a produção de hormônios do seu organismo, regulando o metabolismo, controlando a glicose e promovendo um peso saudável',
                'sintomas' => [
                    'Dificuldade excessiva para perder peso ou ganho de peso súbito sem mudança de dieta',
                    'Sede excessiva, urinar em grande quantidade e fome frequente (sintomas de diabetes)',
                    'Cansaço extremo, lentidão, sonolência diurna, pele seca e queda de cabelo (hipotireoidismo)',
                    'Agitação, perda de peso rápida, suor excessivo, tremor nas mãos e taquicardia (hipertireoidismo)',
                    'Nódulos palpáveis no pescoço na região da tireoide',
                    'Alterações hormonais na menopausa, puberdade precoce ou baixa estatura em jovens',
                ],
                'condicoes' => [
                    '<strong>Diabetes mellitus (Tipos 1, 2 e gestacional):</strong> prevenção de danos a olhos, rins e artérias.',
                    '<strong>Distúrbios da tireoide (Hashimoto e Graves):</strong> regulação precisa dos níveis de TSH e T4 livre.',
                    '<strong>Obesidade e sobrepeso:</strong> tratamento clínico e medicamentoso seguro com base em evidências.',
                    '<strong>Osteoporose:</strong> fortalecimento da massa óssea e prevenção de fraturas na maturidade.',
                    '<strong>Síndrome metabólica e colesterol:</strong> controle dos fatores de risco associados à gordura abdominal.',
                ],
                'exames' => [
                    'Perfil tireoidiano completo (TSH, T4 Livre, Anti-TPO)',
                    'Curva glicêmica, glicemia e hemoglobina glicada',
                    'Ultrassonografia da tireoide com Doppler',
                    'Densitometria óssea e dosagem de vitamina D',
                ],
                'original_price' => 190.00,
                'price' => 169.00,
                'meta_title' => 'Consulta com Endocrinologista | Diabetes, Tireoide e Metabolismo | Estação Saúde',
                'meta_description' => 'Consulta com Endocrinologista na Estação Saúde: controle de diabetes, tireoide, perda de peso e metabolismo com médicos especialistas. Agende agora!',
                'order' => 11,
            ],
            [
                'title' => 'Dermatologista',
                'specialty' => 'Dermatologia',
                'slug' => 'consulta/dermatologista',
                'summary' => 'Avaliação de manchas e pintas na pele, tratamento de acne, queda de cabelo, alergias cutâneas, unhas fracas e prevenção do câncer de pele.',
                'proposito' => 'proteger o maior órgão do seu corpo — a pele —, tratando desde incômodos estéticos e alérgicos até a prevenção precoce de lesões malignas',
                'sintomas' => [
                    'Pintas novas ou que mudaram de cor, tamanho, bordas ou sangraram recentemente',
                    'Acne persistente, espinhas inflamadas, cravos ou cicatrizes no rosto e costas',
                    'Queda de cabelo intensa (falhas no couro cabeludo ou afinamento dos fios)',
                    'Manchas escuras (melasma), manchas brancas ou descamações avermelhadas',
                    'Unhas frágeis, que descamam, engrossam ou mudam de coloração (micoses)',
                    'Coceira intensa na pele, urticárias, dermatites de contato ou psoríase',
                ],
                'condicoes' => [
                    '<strong>Prevenção do câncer de pele (Melanoma e Carcinomas):</strong> mapeamento e biópsias de pintas.',
                    '<strong>Acne e rosácea:</strong> tratamentos tópicos e sistêmicos de alta eficácia.',
                    '<strong>Alopecias e eflúvio telógeno:</strong> diagnóstico e terapias capilares contra a calvície.',
                    '<strong>Dermatite atópica e psoríase:</strong> controle de crises e reabilitação da barreira cutânea.',
                    '<strong>Micoses e verrugas:</strong> eliminação de infecções fúngicas e virais de pele e unhas.',
                ],
                'exames' => [
                    'Dermatoscopia óptica digital de lesões e nevos pigmentados',
                    'Biópsia de pele com análise anatomopatológica (quando indicada)',
                    'Micológico direto e cultura de raspado de unhas e pele',
                ],
                'original_price' => 180.00,
                'price' => 159.00,
                'meta_title' => 'Consulta com Dermatologista | Pele, Cabelos, Unhas e Pintas | Estação Saúde',
                'meta_description' => 'Cuide da saúde da sua pele com o Dermatologista na Estação Saúde. Tratamento de acne, queda de cabelo e check-up de pintas com preço justo. Marque online!',
                'order' => 12,
            ],
            [
                'title' => 'Neurologista',
                'specialty' => 'Neurologia',
                'slug' => 'consulta/neurologista',
                'summary' => 'Investigação de dores de cabeça intensas, enxaqueca, convulsões, tremores, perda de memória, dormências, tonturas e distúrbios do sono.',
                'proposito' => 'cuidar do seu sistema nervoso central e periférico, investigando dores de cabeça persistentes, alterações de memória e funções motoras',
                'sintomas' => [
                    'Dores de cabeça fortes, frequentes ou latejantes, com enjoo e aversão à luz (enxaqueca)',
                    'Esquecimentos frequentes no cotidiano que interferem nas atividades diárias',
                    'Tremores nas mãos ou pernas, lentidão de movimentos ou rigidez muscular',
                    'Crises convulsivas, desmaios com perda de consciência ou "apagões" temporários',
                    'Formigamentos constantes, dormências ou fraqueza muscular em braços ou pernas',
                    'Insônia severa, sonolência excessiva durante o dia ou sono agitado',
                ],
                'condicoes' => [
                    '<strong>Cefaleias e enxaquecas crônicas:</strong> tratamentos preventivos para diminuir a frequência das crises.',
                    '<strong>Doença de Alzheimer e outras demências:</strong> diagnóstico precoce para preservação da autonomia.',
                    '<strong>Doença de Parkinson:</strong> manejo motor e farmacológico para qualidade de vida.',
                    '<strong>Epilepsia:</strong> controle de crises convulsivas com medicações adequadas.',
                    '<strong>Neuropatias periféricas:</strong> alívio de queimações e dores neurais em diabéticos e idosos.',
                ],
                'exames' => [
                    'Eletroencefalograma digital (EEG)',
                    'Ressonância magnética e tomografia de crânio',
                    'Eletroneuromiografia de membros superiores e inferiores',
                ],
                'original_price' => 190.00,
                'price' => 169.00,
                'meta_title' => 'Consulta com Neurologista | Enxaqueca, Memória e Tremores | Estação Saúde',
                'meta_description' => 'Consulta com Neurologista na Estação Saúde para enxaqueca, dormências e avaliação neurológica cuidadosa. Agende seu horário com médicos experientes!',
                'order' => 13,
            ],
            [
                'title' => 'Pediatra',
                'specialty' => 'Pediatria',
                'slug' => 'consulta/pediatra',
                'summary' => 'Puericultura e acompanhamento do crescimento infantil, vacinação, introdução alimentar, prevenção de doenças e acolhimento dos pequenos.',
                'proposito' => 'acompanhar de perto cada salto de desenvolvimento do seu filho, desde os primeiros dias de vida até a adolescência, com carinho e precisão médica',
                'sintomas' => [
                    'Consultas de rotina para medir peso, altura, perímetro cefálico e marcos de desenvolvimento',
                    'Febre súbita, tosse, chiado no peito ou dificuldade para respirar nos pequenos',
                    'Vômitos, diarreia, cólicas severas no bebê ou suspeita de desidratação',
                    'Dificuldades na amamentação, ganho insuficiente de peso ou dúvidas sobre introdução alimentar',
                    'Manchas avermelhadas na pele da criança, brotoejas ou reações alérgicas',
                    'Orientações sobre o calendário vacinal infantil e atualização de doses',
                ],
                'condicoes' => [
                    '<strong>Puericultura completa:</strong> monitoramento preventivo periódico do crescimento saudável.',
                    '<strong>Infecções respiratórias da infância:</strong> bronquiolite, asma infantil, resfriados e pneumonias.',
                    '<strong>Distúrbios gastrointestinais:</strong> refluxo fisiológico, alergia à proteína do leite (APLV) e cólicas.',
                    '<strong>Alergias e dermatites infantis:</strong> dermatite de fraldas, atópica e rinite infantil.',
                    '<strong>Acompanhamento escolar e comportamental:</strong> triagem de sono e hábitos saudáveis.',
                ],
                'exames' => [
                    'Hemograma completo e dosagem de ferro/ferritina',
                    'EAS e parasitológico de fezes infantil',
                    'Raio-X de tórax pediátrico (quando clinicamente justificado)',
                ],
                'original_price' => 180.00,
                'price' => 159.00,
                'meta_title' => 'Consulta com Pediatra | Desenvolvimento e Saúde Infantil | Estação Saúde',
                'meta_description' => 'Atendimento pediátrico carinhoso e completo na Estação Saúde. Acompanhe o crescimento do seu filho com médicos dedicados e ambiente acolhedor. Agende!',
                'order' => 14,
            ],
            [
                'title' => 'Psiquiatra',
                'specialty' => 'Psiquiatria',
                'slug' => 'consulta/psiquiatra',
                'summary' => 'Acolhimento médico humanizado e sigiloso para ansiedade, depressão, síndrome do pânico, insônia, burnout e equilíbrio da saúde mental.',
                'proposito' => 'resgatar seu bem-estar emocional e estabilidade psíquica por meio de escuta humanizada, diagnóstico sem preconceitos e planos de tratamento assertivos',
                'sintomas' => [
                    'Ansiedade constante, aperto no peito, sensação de catástrofe iminente ou crises de pânico',
                    'Tristeza profunda que não passa, desânimo, choro fácil ou perda de prazer nas atividades diárias',
                    'Insônia persistente, dificuldade para desligar a mente à noite ou sono não restaurador',
                    'Esgotamento físico e mental ligado ao trabalho (Síndrome de Burnout)',
                    'Oscilações repentinas e intensas de humor que prejudicam os relacionamentos',
                    'Dificuldade extrema de concentração, procrastinação crônica ou pensamentos acelerados',
                ],
                'condicoes' => [
                    '<strong>Transtornos de ansiedade:</strong> TAG, fobia social e transtorno do pânico.',
                    '<strong>Transtornos depressivos:</strong> episódios depressivos leves, moderados e graves.',
                    '<strong>Transtorno bipolar:</strong> estabilização de fases maníacas e depressivas.',
                    '<strong>Transtorno de Déficit de Atenção e Hiperatividade (TDAH):</strong> diagnóstico em adultos e jovens.',
                    '<strong>Transtorno Obsessivo-Compulsivo (TOC) e estresse pós-traumático:</strong> controle de obsessões.',
                ],
                'exames' => [
                    'Avaliação clínica e psicométrica detalhada no consultório',
                    'Exames laboratoriais para descartar causas metabólicas (tireoide, vitamina B12, cortisol)',
                ],
                'original_price' => 190.00,
                'price' => 169.00,
                'meta_title' => 'Consulta com Psiquiatra | Saúde Mental, Ansiedade e Depressão | Estação Saúde',
                'meta_description' => 'Priorize sua saúde mental. Agende consulta com Psiquiatra na Estação Saúde com total sigilo, acolhimento humanizado e planos de tratamento assertivos. Marque já!',
                'order' => 15,
            ],
        ];

        foreach ($consultations as $data) {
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

            // Garante que a especialidade médica exista
            MedicalSpecialty::firstOrCreate(
                ['name' => $specialty],
                ['slug' => Str::slug($specialty)]
            );

            // Monta o padrão estruturado do campo Descrição Detalhada focado em SEO e Conversão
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
<h3><strong>Consulta com {$title}: cuidado especializado, prevenção e diagnóstico preciso</strong></h3>
<p>Procurando atendimento com <strong>{$title}</strong> de confiança, com atendimento humanizado e preço que cabe no seu bolso? Na <strong>Estação Saúde</strong>, você encontra médicos qualificados e estrutura moderna para cuidar da sua saúde com respeito, agilidade e sem longas esperas.</p>
<p>O <strong>{$title}</strong> é essencial para {$proposito}. Seja para um check-up de rotina, investigação de sintomas persistentes ou acompanhamento preventivo, consultar um <strong>{$title}</strong> no momento certo previne complicações graves e devolve sua qualidade de vida.</p>

<h3><strong>Quando você deve agendar uma consulta com {$title}?</strong></h3>
<p>É recomendado procurar a consulta com <strong>{$title}</strong> sempre que notar algum dos seguintes sintomas ou necessidades:</p>
<ul>
    {$sintomasHtml}
</ul>

<h3><strong>Como funciona o atendimento com o {$title} na Estação Saúde?</strong></h3>
<p>Durante a consulta com <strong>{$title}</strong>, nosso compromisso é oferecer uma abordagem integrada e acolhedora, estruturada nas seguintes etapas:</p>
<ol>
    <li><p><strong>Avaliação clínica e histórico de saúde:</strong> conversa detalhada sobre seus sintomas, histórico pessoal e familiar, hábitos e medicamentos em uso.</p></li>
    <li><p><strong>Exame físico minucioso:</strong> realização de procedimentos clínicos específicos da área de atuação do <strong>{$title}</strong> para avaliação direta.</p></li>
    <li><p><strong>Exames complementares (se necessário):</strong> solicitação de exames laboratoriais ou de imagem pertinentes para confirmação diagnóstica sem perda de tempo.</p></li>
    <li><p><strong>Prescrição e plano terapêutico personalizado:</strong> orientação sobre tratamentos, medicamentos, medidas de estilo de vida e agendamento de retorno.</p></li>
</ol>

<h3><strong>Principais condições tratadas pelo {$title}</strong></h3>
<p>O acompanhamento regular com o <strong>{$title}</strong> é indispensável para o tratamento e prevenção de diversas condições clínicas, entre elas:</p>
<ul>
    {$condicoesHtml}
</ul>

<h3><strong>Exames comumente associados à consulta de {$title}</strong></h3>
<p>Para um diagnóstico ainda mais seguro, o <strong>{$title}</strong> pode solicitar exames que você também pode realizar com comodidade em nossa clínica:</p>
<ul>
    {$examesHtml}
</ul>

<h3><strong>Por que agendar sua consulta com {$title} na Estação Saúde?</strong></h3>
<p>Cuidar da saúde não precisa ser difícil nem caro. Na <strong>Estação Saúde</strong>, sua consulta com <strong>{$title}</strong> conta com médicos experientes, consultórios climatizados, pontualidade no atendimento e facilidade de pagamento no cartão, débito ou Pix. Além disso, se você possui o nosso Cartão de Benefícios, garante descontos exclusivos em consultas e exames.</p>
<p>Não adie o cuidado com você e com quem você ama. <strong>Agende agora mesmo sua consulta com {$title} pelo site ou fale com nossa equipe pelo WhatsApp!</strong></p>
HTML;

            // Busca por título ou slug para atualizar se já existir, ou criar novo
            $consultation = Consultation::where('title', $title)
                ->orWhere('slug', $slug)
                ->first();

            if (! $consultation) {
                // Tenta mapear pelos títulos antigos conhecidos
                $aliasMap = [
                    'Traumatologista e Ortopedista' => 'Ortopedia e Traumatologia',
                    'Dermatologista' => 'Dermatologia',
                    'Ginecologista e Obstetra' => 'Ginecologia e Obstetrícia',
                    'Pediatra' => 'Pediatria',
                ];

                if (isset($aliasMap[$title])) {
                    $consultation = Consultation::where('title', $aliasMap[$title])->first();
                }
            }

            if (! $consultation) {
                $consultation = new Consultation;
            }

            $consultation->fill([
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
                'published_at' => $consultation->published_at ?? now(),
                'order' => $order,
            ]);

            $consultation->save();
        }
    }
}

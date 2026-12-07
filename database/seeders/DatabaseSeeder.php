<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PublishStatus;
use App\Enums\UserRole;
use App\Models\Banner;
use App\Models\BenefitCardPlan;
use App\Models\Combo;
use App\Models\Consultation;
use App\Models\Convenio;
use App\Models\Exam;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Professional;
use App\Models\ScheduleRule;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Usuário Administrador padrão
        $admin = User::firstOrCreate(
            ['email' => 'admin@clinicabase.com.br'],
            [
                'name' => 'Administrador Clínica Base',
                'password' => Hash::make('admin123'),
                'role' => UserRole::Admin,
                'email_verified_at' => now(),
            ]
        );

        // 2. Configurações Globais da Clínica
        SiteSetting::firstOrCreate(
            ['id' => 1],
            [
                'clinic_name' => 'Clínica Base',
                'clinic_slogan' => 'Cuidado médico de excelência, tecnologia e respeito à sua saúde.',
                'phone' => '(11) 3456-7890',
                'whatsapp' => '(11) 98765-4321',
                'email' => 'contato@clinicabase.com.br',
                'address_street' => 'Avenida Paulista',
                'address_number' => '1000',
                'address_neighborhood' => 'Bela Vista',
                'address_city' => 'São Paulo',
                'address_state' => 'SP',
                'address_zipcode' => '01310-100',
                'opening_hours' => "Segunda a Sexta: 07h às 19h\nSábados: 07h às 13h",
                'maps_url' => 'https://maps.google.com/?q=Avenida+Paulista+1000',
                'instagram_url' => 'https://instagram.com/clinicabase',
                'facebook_url' => 'https://facebook.com/clinicabase',
                'linkedin_url' => 'https://linkedin.com/company/clinicabase',
                'primary_color' => '#0284c7',
                'secondary_color' => '#0f172a',
                'turnstile_enabled' => false,
            ]
        );

        // 3. 10 Páginas Institucionais Base
        $pages = [
            [
                'title' => 'Início',
                'slug' => 'home',
                'content' => 'Bem-vindo à Clínica Base. Atendimento humanizado e infraestrutura completa para você e sua família.',
                'meta_title' => 'Clínica Base | Saúde Integrada e Exames de Alta Precisão',
                'meta_description' => 'Consultas médicas em diversas especialidades, exames laboratoriais e diagnósticos por imagem.',
            ],
            [
                'title' => 'Sobre Nós',
                'slug' => 'sobre',
                'content' => 'A Clínica Estação Saúde nasceu com a missão de transformar o acesso à saúde no Pará, oferecendo medicina humanizada, diagnósticos precisos e atendimento acolhedor sem filas ou mensalidades abusivas. Com infraestrutura moderna, corpo clínico multidisciplinar e tecnologia diagnóstica avançada, proporcionamos cuidado integral para toda a família em nossas unidades e também por telemedicina.',
                'image_path' => 'banners/RZ5eRhtaNvmk9gReIbfOJMLHUwukPhqTRlWxXqVn.webp',
                'gallery' => [
                    'banners/RZ5eRhtaNvmk9gReIbfOJMLHUwukPhqTRlWxXqVn.webp',
                    'banners/dF9eJgHfhlOMpW45o178hhTLnNDBR2IrN8EQsP3T.webp',
                    'banners/TrrF7tN8QrseDMrZgJxL7z4Ka9sMaXPidl7ks9P4.webp',
                    'banners/N2XaKhM3U0LXIS3tJbOnVDRHwuYZbbvkMsYaKJdY.webp',
                    'banners/avvJ8TF3V76z5R1iBMMV2E4KI4l5KCVFAJTm6vqF.webp',
                    'banners/NwJgfKRIWACsiwduRPg6bZxDdbYewt1mxE6RM3BB.webp',
                ],
                'meta_title' => 'Sobre a Clínica Estação Saúde | Nossa História, Estrutura e Missão',
                'meta_description' => 'Conheça a história, a equipe e os valores que tornam a Estação Saúde referência em cuidado médico integral.',
            ],
            [
                'title' => 'Consultas Médicas',
                'slug' => 'consultas',
                'content' => 'Oferecemos atendimento médico presencial em mais de 20 especialidades, com agendamento rápido e profissionais dedicados.',
                'meta_title' => 'Especialidades Médicas e Consultas | Clínica Base',
                'meta_description' => 'Consulte nossa lista de especialidades médicas disponíveis para agendamento presencial e telemedicina.',
            ],
            [
                'title' => 'Exames Médicos',
                'slug' => 'exames',
                'content' => 'Parque tecnológico próprio com exames de análises clínicas, ultrassonografia, cardiologia e imagem com laudos rápidos.',
                'meta_title' => 'Exames Médicos e Laboratoriais | Clínica Base',
                'meta_description' => 'Confira os exames disponíveis, preparos necessários e prazos para entrega de laudos na Clínica Base.',
            ],
            [
                'title' => 'Combos Promocionais',
                'slug' => 'combos',
                'content' => 'Pacotes preventivos inteligentes pensados para cada fase da sua vida com valores acessíveis e praticidade.',
                'meta_title' => 'Combos Promocionais e Check-ups | Clínica Base',
                'meta_description' => 'Pacotes completos de consultas e exames para prevenção da saúde feminina, masculina e infantil.',
            ],
            [
                'title' => 'Agendamento Online',
                'slug' => 'agendamento-online',
                'content' => 'Escolha o profissional, o serviço e o melhor horário em tempo real, sem filas de espera.',
                'meta_title' => 'Agende sua Consulta ou Exame Online | Clínica Base',
                'meta_description' => 'Sistema de agendamento online em tempo real. Escolha data, hora e confirme sua consulta em segundos.',
            ],
            [
                'title' => 'Equipe Médica',
                'slug' => 'equipe',
                'content' => 'Nossa equipe médica é formada por especialistas titulados, dedicados ao cuidado atento e individualizado.',
                'meta_title' => 'Equipe Médica e Especialistas | Clínica Base',
                'meta_description' => 'Conheça os médicos e especialistas da Clínica Base: currículo, registro profissional e áreas de atuação.',
            ],
            [
                'title' => 'Blog da Saúde',
                'slug' => 'blog',
                'content' => 'Artigos informativos, dicas de prevenção e novidades sobre bem-estar preparados por nossa equipe médica.',
                'meta_title' => 'Blog da Saúde | Clínica Base',
                'meta_description' => 'Dicas de saúde, prevenção de doenças e informações médicas confiáveis preparadas por especialistas.',
            ],
            [
                'title' => 'Cartão de Benefícios',
                'slug' => 'cartao-de-beneficios',
                'content' => 'Descontos exclusivos em consultas, exames e procedimentos para você e sua família, sem carência.',
                'meta_title' => 'Cartão de Benefícios da Saúde | Clínica Base',
                'meta_description' => 'Acesse descontos diferenciados em saúde sem mensalidades abusivas e sem carência com nosso Cartão de Benefícios.',
            ],
            [
                'title' => 'Contato e Localização',
                'slug' => 'contato',
                'content' => 'Fale conosco pelo telefone, WhatsApp ou envie uma mensagem através do formulário abaixo.',
                'meta_title' => 'Fale Conosco e Como Chegar | Clínica Base',
                'meta_description' => 'Canais de atendimento, WhatsApp oficial, endereço e mapa para chegar à Clínica Base.',
            ],
        ];

        foreach ($pages as $p) {
            Page::firstOrCreate(
                ['slug' => $p['slug']],
                array_merge($p, [
                    'status' => PublishStatus::Published,
                    'published_at' => now(),
                ])
            );
        }

        // 4. Consultas Médicas Iniciais
        $consultations = [
            [
                'title' => 'Cardiologia',
                'specialty' => 'Cardiologia',
                'slug' => 'consultas/cardiologia',
                'summary' => 'Prevenção, diagnóstico e acompanhamento de doenças do coração e circulação.',
                'price' => 180.00,
                'order' => 1,
            ],
            [
                'title' => 'Dermatologia',
                'specialty' => 'Dermatologia',
                'slug' => 'consultas/dermatologia',
                'summary' => 'Diagnóstico e tratamento de afecções da pele, cabelos e unhas.',
                'price' => 190.00,
                'order' => 2,
            ],
            [
                'title' => 'Ginecologia e Obstetrícia',
                'specialty' => 'Ginecologia',
                'slug' => 'consultas/ginecologia',
                'summary' => 'Saúde da mulher em todas as fases, exames preventivos e pré-natal.',
                'price' => 180.00,
                'order' => 3,
            ],
            [
                'title' => 'Ortopedia e Traumatologia',
                'specialty' => 'Ortopedia',
                'slug' => 'consultas/ortopedia',
                'summary' => 'Cuidados para coluna, articulações, lesões musculares e fraturas.',
                'price' => 180.00,
                'order' => 4,
            ],
            [
                'title' => 'Pediatria',
                'specialty' => 'Pediatria',
                'slug' => 'consultas/pediatria',
                'summary' => 'Acompanhamento do desenvolvimento infantil do nascimento à adolescência.',
                'price' => 170.00,
                'order' => 5,
            ],
        ];

        $createdConsultations = [];
        foreach ($consultations as $c) {
            $createdConsultations[$c['title']] = Consultation::firstOrCreate(
                ['slug' => $c['slug']],
                array_merge($c, [
                    'status' => PublishStatus::Published,
                    'published_at' => now(),
                ])
            );
        }

        // 5. Exames Diagnósticos Iniciais
        $exams = [
            [
                'title' => 'Hemograma Completo',
                'slug' => 'exames/hemograma-completo',
                'summary' => 'Avaliação detalhada das células sanguíneas (glóbulos vermelhos, brancos e plaquetas).',
                'preparation' => 'Jejum recomendado de 4 horas.',
                'price' => 35.00,
                'order' => 1,
            ],
            [
                'title' => 'Eletrocardiograma (ECG)',
                'slug' => 'exames/eletrocardiograma',
                'summary' => 'Registro da atividade elétrica do coração para detecção de arritmias e isquemias.',
                'preparation' => 'Evitar cremes no tórax antes do exame. Não requer jejum.',
                'price' => 60.00,
                'order' => 2,
            ],
            [
                'title' => 'Ultrassonografia de Abdome Total',
                'slug' => 'exames/ultrassonografia-abdome-total',
                'summary' => 'Avaliação de fígado, vesícula biliar, rins, baço e estruturas abdominais.',
                'preparation' => 'Jejum de 8 horas e bexiga confortavelmente cheia.',
                'price' => 150.00,
                'order' => 3,
            ],
        ];

        $createdExams = [];
        foreach ($exams as $e) {
            $createdExams[$e['title']] = Exam::firstOrCreate(
                ['slug' => $e['slug']],
                array_merge($e, [
                    'status' => PublishStatus::Published,
                    'published_at' => now(),
                ])
            );
        }

        // 6. Combos e Check-ups
        $combo = Combo::firstOrCreate(
            ['slug' => 'combos/check-up-cardiovascular'],
            [
                'title' => 'Check-up Cardiovascular Completo',
                'summary' => 'Consulta cardiológica com Eletrocardiograma e Hemograma Completo com desconto especial.',
                'price' => 240.00,
                'original_price' => 275.00,
                'status' => PublishStatus::Published,
                'published_at' => now(),
            ]
        );

        if ($combo->items()->count() === 0) {
            $combo->items()->createMany([
                ['item_type' => 'consultation', 'item_id' => $createdConsultations['Cardiologia']->id, 'order' => 1],
                ['item_type' => 'exam', 'item_id' => $createdExams['Eletrocardiograma (ECG)']->id, 'order' => 2],
                ['item_type' => 'exam', 'item_id' => $createdExams['Hemograma Completo']->id, 'order' => 3],
            ]);
        }

        // 7. Equipe Médica
        $medico1 = TeamMember::firstOrCreate(
            ['slug' => 'equipe/dra-carolina-mendes'],
            [
                'name' => 'Dra. Carolina Mendes',
                'role_title' => 'Cardiologista',
                'registration_number' => 'CRM/SP 142.890 - RQE 45.120',
                'bio' => 'Especialista em cardiologia preventiva e ecocardiografia com mais de 12 anos de experiência clínica.',
                'is_active' => true,
                'order' => 1,
            ]
        );

        $medico2 = TeamMember::firstOrCreate(
            ['slug' => 'equipe/dr-lucas-almeida'],
            [
                'name' => 'Dr. Lucas Almeida',
                'role_title' => 'Dermatologista',
                'registration_number' => 'CRM/SP 156.321 - RQE 51.980',
                'bio' => 'Foco em diagnóstico precoce de lesões de pele e dermatologia clínica avançada.',
                'is_active' => true,
                'order' => 2,
            ]
        );

        // 8. Vinculação de Profissionais à Agenda e Regras
        $prof1 = Professional::firstOrCreate(
            ['team_member_id' => $medico1->id],
            [
                'slot_minutes' => 30,
                'buffer_minutes' => 0,
                'min_notice_hours' => 2,
                'max_days_ahead' => 60,
                'accepts_online' => true,
                'is_active' => true,
            ]
        );

        // Vincula a consulta de cardiologia ao profissional 1
        $prof1->bookables()->firstOrCreate([
            'bookable_type' => 'consultation',
            'bookable_id' => $createdConsultations['Cardiologia']->id,
        ]);

        // Regras semanais para o Dr. Carolina (Segunda a Sexta das 08h às 12h e 14h às 18h)
        if ($prof1->scheduleRules()->count() === 0) {
            for ($day = 1; $day <= 5; $day++) {
                ScheduleRule::create([
                    'professional_id' => $prof1->id,
                    'weekday' => $day,
                    'start_time' => '08:00:00',
                    'end_time' => '12:00:00',
                    'is_active' => true,
                ]);
                ScheduleRule::create([
                    'professional_id' => $prof1->id,
                    'weekday' => $day,
                    'start_time' => '14:00:00',
                    'end_time' => '18:00:00',
                    'is_active' => true,
                ]);
            }
        }

        // 9. Planos do Cartão de Benefícios
        BenefitCardPlan::firstOrCreate(
            ['slug' => 'cartao-de-beneficios/plano-individual'],
            [
                'title' => 'Plano Individual',
                'summary' => 'Acesso a descontos de até 50% em consultas e exames na rede própria.',
                'monthly_price' => 29.90,
                'benefits_list' => [
                    'Até 50% de desconto em consultas',
                    'Até 40% de desconto em exames laboratoriais',
                    'Sem limite de utilização',
                    'Sem período de carência',
                    'Central de agendamento prioritária',
                ],
                'status' => PublishStatus::Published,
                'order' => 1,
            ]
        );

        BenefitCardPlan::firstOrCreate(
            ['slug' => 'cartao-de-beneficios/plano-familiar'],
            [
                'title' => 'Plano Familiar',
                'summary' => 'Cuidado integral para você e até 3 dependentes sem taxa de adesão.',
                'monthly_price' => 69.90,
                'benefits_list' => [
                    'Titular + 3 dependentes diretos',
                    'Descontos especiais em todas as especialidades',
                    'Descontos em ultrassom e exames de imagem',
                    'Sem carência para início do uso',
                    'Canal direto no WhatsApp para marcações',
                ],
                'status' => PublishStatus::Published,
                'order' => 2,
            ]
        );

        // 10. Banners e Depoimentos
        Banner::firstOrCreate(
            ['title' => 'Cuidado completo para a sua saúde com agilidade e respeito'],
            [
                'subtitle' => 'Mais de 20 especialidades e exames diagnósticos com agendamento online imediato.',
                'image_desktop' => 'banners/banner-hero-default.webp',
                'button_text' => 'Agendar Consulta',
                'button_link' => '/agendamento-online',
                'order' => 1,
                'status' => PublishStatus::Published,
            ]
        );

        $testimonialsData = [
            [
                'author_name' => 'Mariana Silveira',
                'author_subtitle' => 'Paciente há 2 anos • Icoaraci',
                'author_photo' => 'testimonials/0aeARoI0ZazJecB0egGIoO0F9xfJYVXljgxaXwQn.webp',
                'content' => 'O atendimento na Estação Saúde sempre supera as expectativas. Desde a recepção até a consulta com o cardiologista, fui acolhida com muito carinho e pontualidade. Uma clínica completa!',
                'rating' => 5,
                'order' => 1,
                'status' => PublishStatus::Published,
            ],
            [
                'author_name' => 'Carlos Eduardo Mendes',
                'author_subtitle' => 'Consulta Online • Belém',
                'author_photo' => null,
                'content' => 'Utilizei a telemedicina da Estação Saúde para uma consulta de retorno e fiquei impressionado com a facilidade e qualidade da videochamada. Receita digital aceita na farmácia sem problemas.',
                'rating' => 5,
                'order' => 2,
                'status' => PublishStatus::Published,
            ],
            [
                'author_name' => 'Renata Vasconcelos',
                'author_subtitle' => 'Titular do Cartão Estação Saúde • Ananindeua',
                'author_photo' => null,
                'content' => 'Com o Cartão Estação Saúde consigo cuidar da saúde dos meus pais e dos meus filhos com descontos excelentes em consultas e exames laboratoriais. Vale muito a pena!',
                'rating' => 5,
                'order' => 3,
                'status' => PublishStatus::Published,
            ],
            [
                'author_name' => 'João Pedro Alcântara',
                'author_subtitle' => 'Check-up Preventivo • Unidade Matriz',
                'author_photo' => null,
                'content' => 'Realizei meu combo de check-up na unidade matriz da Estação Saúde. Coleta rápida de exames, ultrassom no mesmo dia e resultados liberados com agilidade. Recomendo demais!',
                'rating' => 5,
                'order' => 4,
                'status' => PublishStatus::Published,
            ],
            [
                'author_name' => 'Luciana Ferreira Gomes',
                'author_subtitle' => 'Tratamento Odontológico • Belém',
                'author_photo' => null,
                'content' => 'Ambiente moderno, higienização impecável e profissionais muito dedicados. Meu tratamento odontológico na Estação Saúde foi tranquilo, confortável e com resultado excelente.',
                'rating' => 5,
                'order' => 5,
                'status' => PublishStatus::Published,
            ],
        ];

        foreach ($testimonialsData as $tData) {
            Testimonial::firstOrCreate(
                ['author_name' => $tData['author_name']],
                $tData
            );
        }

        Convenio::firstOrCreate(
            ['name' => 'Unimed'],
            [
                'logo_path' => null,
                'website_url' => 'https://www.unimed.coop.br',
                'order' => 1,
                'is_active' => true,
            ]
        );

        Convenio::firstOrCreate(
            ['name' => 'Bradesco Saúde'],
            [
                'logo_path' => null,
                'website_url' => 'https://www.bradescoseguros.com.br',
                'order' => 2,
                'is_active' => true,
            ]
        );

        // 11. Menus de Navegação
        $headerMenu = Menu::firstOrCreate(
            ['location' => 'header'],
            ['title' => 'Menu Principal Superior']
        );

        if ($headerMenu->items()->count() === 0) {
            // Grupo Dropdown: Institucional
            $institucionalGroup = MenuItem::create([
                'menu_id' => $headerMenu->id,
                'parent_id' => null,
                'is_group' => true,
                'is_active' => true,
                'system_key' => 'institucional',
                'label' => 'Institucional',
                'url' => null,
                'order' => 1,
            ]);

            // Itens dentro de Institucional
            $institucionalItems = [
                ['label' => 'Início', 'url' => '/', 'system_key' => 'inicio', 'order' => 1],
                ['label' => 'Sobre Nós', 'url' => '/sobre', 'system_key' => 'sobre', 'order' => 2],
                ['label' => 'Equipe Médica', 'url' => '/equipe', 'system_key' => 'equipe', 'order' => 3],
                ['label' => 'Blog da Saúde', 'url' => '/blog', 'system_key' => 'blog', 'order' => 4],
                ['label' => 'Contato', 'url' => '/contato', 'system_key' => 'contato', 'order' => 5],
            ];

            foreach ($institucionalItems as $item) {
                MenuItem::create([
                    'menu_id' => $headerMenu->id,
                    'parent_id' => $institucionalGroup->id,
                    'is_group' => false,
                    'is_active' => true,
                    'system_key' => $item['system_key'],
                    'label' => $item['label'],
                    'url' => $item['url'],
                    'order' => $item['order'],
                ]);
            }

            // Itens de primeiro nível da barra principal
            $mainBarItems = [
                ['label' => 'Consultas', 'url' => '/consultas', 'system_key' => 'consultas', 'order' => 2],
                ['label' => 'Exames', 'url' => '/exames', 'system_key' => 'exames', 'order' => 3],
                ['label' => 'Terapias', 'url' => '/terapias', 'system_key' => 'terapias', 'order' => 4],
                ['label' => 'Odontologia', 'url' => '/odontologia', 'system_key' => 'odontologia', 'order' => 5],
                ['label' => 'Combos', 'url' => '/combos', 'system_key' => 'combos', 'order' => 6],
                ['label' => 'Unidades', 'url' => '/contato#nossas-unidades', 'system_key' => 'unidades', 'order' => 7],
                ['label' => 'Cartão de Benefícios', 'url' => '/cartao-de-beneficios', 'system_key' => 'cartao', 'order' => 8],
            ];

            foreach ($mainBarItems as $item) {
                MenuItem::create([
                    'menu_id' => $headerMenu->id,
                    'parent_id' => null,
                    'is_group' => false,
                    'is_active' => true,
                    'system_key' => $item['system_key'],
                    'label' => $item['label'],
                    'url' => $item['url'],
                    'order' => $item['order'],
                ]);
            }
        }

        $footerMenu = Menu::firstOrCreate(
            ['location' => 'footer'],
            ['title' => 'Menu do Rodapé']
        );

        if ($footerMenu->items()->count() === 0) {
            $footerItems = [
                ['label' => 'Início', 'url' => '/', 'order' => 1],
                ['label' => 'Sobre Nós', 'url' => '/sobre', 'order' => 2],
                ['label' => 'Especialidades', 'url' => '/consultas', 'order' => 3],
                ['label' => 'Exames', 'url' => '/exames', 'order' => 4],
                ['label' => 'Agendamento Online', 'url' => '/agendamento-online', 'order' => 5],
                ['label' => 'Cartão de Benefícios', 'url' => '/cartao-de-beneficios', 'order' => 6],
                ['label' => 'Fale Conosco', 'url' => '/contato', 'order' => 7],
            ];
            foreach ($footerItems as $fItem) {
                MenuItem::create([
                    'menu_id' => $footerMenu->id,
                    'label' => $fItem['label'],
                    'url' => $fItem['url'],
                    'order' => $fItem['order'],
                ]);
            }
        }
        // 12. Cadastros Financeiros (Plano de Contas, Formas de Pagamento, Caixas e Centros de Custo)
        $this->call(FinancialCadastresSeeder::class);
    }
}

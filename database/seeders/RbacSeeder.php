<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Support\FinancePermissions;
use App\Support\ReportPermissions;
use Illuminate\Database\Seeder;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Cadastra todas as permissões detalhadas do sistema
        $permissions = [
            // ==========================================
            // 1. Agenda & Atendimentos
            // ==========================================
            [
                'name' => 'Visualizar Agendamentos',
                'slug' => 'appointments.view',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite visualizar a lista e os detalhes das consultas e pré-agendamentos.',
            ],
            [
                'name' => 'Criar Agendamento',
                'slug' => 'appointments.create',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite cadastrar novos agendamentos e pré-agendamentos na recepção.',
            ],
            [
                'name' => 'Editar Agendamento',
                'slug' => 'appointments.edit',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite alterar status, horários, profissional e observações.',
            ],
            [
                'name' => 'Excluir Agendamento',
                'slug' => 'appointments.delete',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite cancelar e excluir agendamentos do sistema.',
            ],

            [
                'name' => 'Visualizar Clientes / Pacientes',
                'slug' => 'clients.view',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite visualizar a lista e as fichas de cadastro dos clientes/pacientes.',
            ],
            [
                'name' => 'Cadastrar Cliente / Paciente',
                'slug' => 'clients.create',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite cadastrar novos clientes e pacientes na clínica.',
            ],
            [
                'name' => 'Editar Cliente / Paciente',
                'slug' => 'clients.edit',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite alterar dados cadastrais, contato, endereço e ficha de saúde do cliente.',
            ],
            [
                'name' => 'Excluir Cliente / Paciente',
                'slug' => 'clients.delete',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite remover o cadastro do cliente/paciente.',
            ],

            [
                'name' => 'Visualizar Profissionais da Agenda',
                'slug' => 'professionals.view',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite consultar profissionais de saúde e suas regras de atendimento.',
            ],
            [
                'name' => 'Criar Profissional da Agenda',
                'slug' => 'professionals.create',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite vincular novos médicos e formatos de atendimento à agenda.',
            ],
            [
                'name' => 'Editar Profissional da Agenda',
                'slug' => 'professionals.edit',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite alterar horários, formatos de atendimento e antecedência.',
            ],
            [
                'name' => 'Excluir Profissional da Agenda',
                'slug' => 'professionals.delete',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite remover vínculos de profissionais da agenda.',
            ],

            [
                'name' => 'Visualizar Bloqueios e Exceções',
                'slug' => 'schedule.view',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite consultar bloqueios, feriados e ausências médicas da agenda.',
            ],
            [
                'name' => 'Criar Bloqueio de Agenda',
                'slug' => 'schedule.create',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite cadastrar novas exceções e bloqueios de horários.',
            ],
            [
                'name' => 'Editar Bloqueio de Agenda',
                'slug' => 'schedule.edit',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite alterar datas e motivos de bloqueios cadastrados.',
            ],
            [
                'name' => 'Excluir Bloqueio de Agenda',
                'slug' => 'schedule.delete',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite remover bloqueios e liberar a grade de atendimento.',
            ],

            // ==========================================
            // 2. Equipe Médica & Corpo Clínico
            // ==========================================
            [
                'name' => 'Visualizar Membros da Equipe',
                'slug' => 'team.view',
                'module' => 'Equipe Médica',
                'description' => 'Permite consultar o cadastro do corpo clínico e colaboradores.',
            ],
            [
                'name' => 'Cadastrar Membro da Equipe',
                'slug' => 'team.create',
                'module' => 'Equipe Médica',
                'description' => 'Permite cadastrar novos médicos, especialistas e registros CRM/CRO.',
            ],
            [
                'name' => 'Editar Membro da Equipe',
                'slug' => 'team.edit',
                'module' => 'Equipe Médica',
                'description' => 'Permite atualizar biografias, especialidades, fotos e dados profissionais.',
            ],
            [
                'name' => 'Excluir Membro da Equipe',
                'slug' => 'team.delete',
                'module' => 'Equipe Médica',
                'description' => 'Permite remover colaboradores e médicos da equipe.',
            ],

            // ==========================================
            // 3. Serviços & Procedimentos
            // ==========================================
            [
                'name' => 'Visualizar Consultas',
                'slug' => 'consultations.view',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite visualizar o catálogo de consultas e especialidades.',
            ],
            [
                'name' => 'Cadastrar Consulta',
                'slug' => 'consultations.create',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite criar novas especialidades de consultas médicas.',
            ],
            [
                'name' => 'Editar Consulta',
                'slug' => 'consultations.edit',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite editar descrições, preços e dados da consulta.',
            ],
            [
                'name' => 'Excluir Consulta',
                'slug' => 'consultations.delete',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite remover consultas do catálogo.',
            ],

            [
                'name' => 'Visualizar Exames',
                'slug' => 'exams.view',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite visualizar exames laboratoriais e de imagem.',
            ],
            [
                'name' => 'Cadastrar Exame',
                'slug' => 'exams.create',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite cadastrar novos tipos de exames no catálogo.',
            ],
            [
                'name' => 'Editar Exame',
                'slug' => 'exams.edit',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite alterar orientações de preparo, preços e descrições de exames.',
            ],
            [
                'name' => 'Excluir Exame',
                'slug' => 'exams.delete',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite remover exames do catálogo.',
            ],

            [
                'name' => 'Visualizar Combos e Check-ups',
                'slug' => 'combos.view',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite visualizar pacotes e combos preventivos.',
            ],
            [
                'name' => 'Cadastrar Combo',
                'slug' => 'combos.create',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite criar novos combos de saúde com desconto.',
            ],
            [
                'name' => 'Editar Combo',
                'slug' => 'combos.edit',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite editar os procedimentos inclusos e preços promocionais do combo.',
            ],
            [
                'name' => 'Excluir Combo',
                'slug' => 'combos.delete',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite remover combos de saúde.',
            ],

            [
                'name' => 'Visualizar Terapias',
                'slug' => 'therapies.view',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite visualizar sessões e especialidades terapêuticas.',
            ],
            [
                'name' => 'Cadastrar Terapia',
                'slug' => 'therapies.create',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite cadastrar novas terapias (fisioterapia, psicologia, fonoaudiologia, etc.).',
            ],
            [
                'name' => 'Editar Terapia',
                'slug' => 'therapies.edit',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite editar informações e valores das terapias.',
            ],
            [
                'name' => 'Excluir Terapia',
                'slug' => 'therapies.delete',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite remover terapias do sistema.',
            ],

            [
                'name' => 'Visualizar Odontologia',
                'slug' => 'dentistry.view',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite visualizar procedimentos odontológicos cadastrados.',
            ],
            [
                'name' => 'Cadastrar Odontologia',
                'slug' => 'dentistry.create',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite adicionar novos tratamentos odontológicos.',
            ],
            [
                'name' => 'Editar Odontologia',
                'slug' => 'dentistry.edit',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite alterar procedimentos e orientações odontológicas.',
            ],
            [
                'name' => 'Excluir Odontologia',
                'slug' => 'dentistry.delete',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite excluir procedimentos odontológicos.',
            ],

            // ==========================================
            // 4. Conteúdo Institucional & Blog
            // ==========================================
            [
                'name' => 'Visualizar Páginas Institucionais',
                'slug' => 'pages.view',
                'module' => 'Conteúdo Institucional',
                'description' => 'Permite consultar o conteúdo das 10 páginas institucionais.',
            ],
            [
                'name' => 'Editar Páginas Institucionais',
                'slug' => 'pages.edit',
                'module' => 'Conteúdo Institucional',
                'description' => 'Permite editar textos, títulos e metadados SEO das páginas.',
            ],

            [
                'name' => 'Visualizar Páginas Legais / LGPD',
                'slug' => 'legal_pages.view',
                'module' => 'Conteúdo Institucional',
                'description' => 'Permite consultar termos de uso e políticas de privacidade.',
            ],
            [
                'name' => 'Cadastrar Página Legal',
                'slug' => 'legal_pages.create',
                'module' => 'Conteúdo Institucional',
                'description' => 'Permite criar novas páginas de termos legais.',
            ],
            [
                'name' => 'Editar Página Legal',
                'slug' => 'legal_pages.edit',
                'module' => 'Conteúdo Institucional',
                'description' => 'Permite alterar políticas de privacidade, termos e cookies.',
            ],
            [
                'name' => 'Excluir Página Legal',
                'slug' => 'legal_pages.delete',
                'module' => 'Conteúdo Institucional',
                'description' => 'Permite excluir páginas de termos legais.',
            ],

            [
                'name' => 'Visualizar Artigos do Blog',
                'slug' => 'blog.view',
                'module' => 'Conteúdo Institucional',
                'description' => 'Permite ler e listar publicações do blog.',
            ],
            [
                'name' => 'Criar Artigo no Blog',
                'slug' => 'blog.create',
                'module' => 'Conteúdo Institucional',
                'description' => 'Permite redigir e cadastrar novas matérias e posts.',
            ],
            [
                'name' => 'Editar Artigo no Blog',
                'slug' => 'blog.edit',
                'module' => 'Conteúdo Institucional',
                'description' => 'Permite editar conteúdo, imagens e SEO de artigos do blog.',
            ],
            [
                'name' => 'Excluir Artigo no Blog',
                'slug' => 'blog.delete',
                'module' => 'Conteúdo Institucional',
                'description' => 'Permite excluir postagens do blog.',
            ],

            // ==========================================
            // 5. Marketing & Mídia
            // ==========================================
            [
                'name' => 'Visualizar Banners',
                'slug' => 'banners.view',
                'module' => 'Marketing & Mídia',
                'description' => 'Permite consultar os banners promocionais da página inicial.',
            ],
            [
                'name' => 'Cadastrar Banner',
                'slug' => 'banners.create',
                'module' => 'Marketing & Mídia',
                'description' => 'Permite enviar novos banners e configurar links de destino.',
            ],
            [
                'name' => 'Editar Banner',
                'slug' => 'banners.edit',
                'module' => 'Marketing & Mídia',
                'description' => 'Permite alterar ordem, imagens e textos de banners.',
            ],
            [
                'name' => 'Excluir Banner',
                'slug' => 'banners.delete',
                'module' => 'Marketing & Mídia',
                'description' => 'Permite remover banners do site.',
            ],

            [
                'name' => 'Visualizar Depoimentos',
                'slug' => 'testimonials.view',
                'module' => 'Marketing & Mídia',
                'description' => 'Permite ler avaliações e depoimentos de pacientes.',
            ],
            [
                'name' => 'Cadastrar Depoimento',
                'slug' => 'testimonials.create',
                'module' => 'Marketing & Mídia',
                'description' => 'Permite cadastrar depoimentos no sistema.',
            ],
            [
                'name' => 'Editar Depoimento',
                'slug' => 'testimonials.edit',
                'module' => 'Marketing & Mídia',
                'description' => 'Permite moderar, aprovar e editar textos de depoimentos.',
            ],
            [
                'name' => 'Excluir Depoimento',
                'slug' => 'testimonials.delete',
                'module' => 'Marketing & Mídia',
                'description' => 'Permite excluir depoimentos de pacientes.',
            ],

            [
                'name' => 'Visualizar Convênios',
                'slug' => 'convenios.view',
                'module' => 'Marketing & Mídia',
                'description' => 'Permite consultar os convênios cadastrados.',
            ],
            [
                'name' => 'Cadastrar Convênio',
                'slug' => 'convenios.create',
                'module' => 'Marketing & Mídia',
                'description' => 'Permite cadastrar novos convênios.',
            ],
            [
                'name' => 'Editar Convênio',
                'slug' => 'convenios.edit',
                'module' => 'Marketing & Mídia',
                'description' => 'Permite atualizar dados e logos de convênios.',
            ],
            [
                'name' => 'Excluir Convênio',
                'slug' => 'convenios.delete',
                'module' => 'Marketing & Mídia',
                'description' => 'Permite remover convênios.',
            ],

            [
                'name' => 'Visualizar Menus de Navegação',
                'slug' => 'menus.view',
                'module' => 'Marketing & Mídia',
                'description' => 'Permite consultar a estrutura dos menus do site.',
            ],
            [
                'name' => 'Editar Menus de Navegação',
                'slug' => 'menus.edit',
                'module' => 'Marketing & Mídia',
                'description' => 'Permite reorganizar links do cabeçalho e rodapé.',
            ],

            // ==========================================
            // 6. Comercial & Leads
            // ==========================================
            [
                'name' => 'Visualizar Planos do Cartão',
                'slug' => 'benefits.view',
                'module' => 'Comercial & Leads',
                'description' => 'Permite consultar os planos e valores do cartão de benefícios.',
            ],
            [
                'name' => 'Cadastrar Plano do Cartão',
                'slug' => 'benefits.create',
                'module' => 'Comercial & Leads',
                'description' => 'Permite criar novas opções de planos do clube.',
            ],
            [
                'name' => 'Editar Plano do Cartão',
                'slug' => 'benefits.edit',
                'module' => 'Comercial & Leads',
                'description' => 'Permite alterar preços, descontos e vantagens dos planos.',
            ],
            [
                'name' => 'Excluir Plano do Cartão',
                'slug' => 'benefits.delete',
                'module' => 'Comercial & Leads',
                'description' => 'Permite remover planos do cartão de benefícios.',
            ],

            [
                'name' => 'Visualizar Leads do Cartão',
                'slug' => 'leads.view',
                'module' => 'Comercial & Leads',
                'description' => 'Permite consultar contatos e interessados no cartão de benefícios.',
            ],
            [
                'name' => 'Editar Lead do Cartão',
                'slug' => 'leads.edit',
                'module' => 'Comercial & Leads',
                'description' => 'Permite atualizar status de contato e anotações do lead.',
            ],
            [
                'name' => 'Excluir Lead do Cartão',
                'slug' => 'leads.delete',
                'module' => 'Comercial & Leads',
                'description' => 'Permite remover registros de leads da base.',
            ],

            [
                'name' => 'Visualizar Mensagens de Contato',
                'slug' => 'contact_messages.view',
                'module' => 'Comercial & Leads',
                'description' => 'Permite ler as mensagens enviadas através do site.',
            ],
            [
                'name' => 'Editar Mensagem de Contato',
                'slug' => 'contact_messages.edit',
                'module' => 'Comercial & Leads',
                'description' => 'Permite marcar como lida ou adicionar anotações internas.',
            ],
            [
                'name' => 'Excluir Mensagem de Contato',
                'slug' => 'contact_messages.delete',
                'module' => 'Comercial & Leads',
                'description' => 'Permite excluir mensagens de contato.',
            ],

            // ==========================================
            // 7. Configurações & Acessos
            // ==========================================
            [
                'name' => 'Visualizar Usuários',
                'slug' => 'users.view',
                'module' => 'Configurações & Acessos',
                'description' => 'Permite consultar a listagem de usuários do sistema.',
            ],
            [
                'name' => 'Cadastrar Novo Usuário',
                'slug' => 'users.create',
                'module' => 'Configurações & Acessos',
                'description' => 'Permite criar contas de operadores e funcionários.',
            ],
            [
                'name' => 'Editar Usuário',
                'slug' => 'users.edit',
                'module' => 'Configurações & Acessos',
                'description' => 'Permite alterar dados, perfil de acesso e senha de usuários.',
            ],
            [
                'name' => 'Excluir Usuário',
                'slug' => 'users.delete',
                'module' => 'Configurações & Acessos',
                'description' => 'Permite desativar ou excluir usuários do sistema.',
            ],

            [
                'name' => 'Visualizar Configurações da Clínica',
                'slug' => 'site_settings.view',
                'module' => 'Configurações & Acessos',
                'description' => 'Permite consultar endereço, contatos e configurações gerais.',
            ],
            [
                'name' => 'Editar Configurações da Clínica',
                'slug' => 'site_settings.edit',
                'module' => 'Configurações & Acessos',
                'description' => 'Permite alterar telefone, WhatsApp, chaves de segurança e personalizações visuais.',
            ],

            [
                'name' => 'Visualizar Clientes / Pacientes',
                'slug' => 'clients.view',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite visualizar a lista e as fichas de cadastro dos clientes/pacientes.',
            ],
            [
                'name' => 'Cadastrar Cliente / Paciente',
                'slug' => 'clients.create',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite cadastrar novos clientes e pacientes na clínica.',
            ],
            [
                'name' => 'Editar Cliente / Paciente',
                'slug' => 'clients.edit',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite alterar dados cadastrais, contato, endereço e ficha de saúde do cliente.',
            ],
            [
                'name' => 'Excluir Cliente / Paciente',
                'slug' => 'clients.delete',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite remover o cadastro do cliente/paciente.',
            ],

            [
                'name' => 'Visualizar Especialidades Médicas',
                'slug' => 'medical_specialties.view',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite visualizar o catálogo de especialidades médicas da clínica.',
            ],
            [
                'name' => 'Cadastrar Especialidade Médica',
                'slug' => 'medical_specialties.create',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite cadastrar novas especialidades médicas no catálogo.',
            ],
            [
                'name' => 'Editar Especialidade Médica',
                'slug' => 'medical_specialties.edit',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite alterar o nome, slug e configurações da especialidade.',
            ],
            [
                'name' => 'Excluir Especialidade Médica',
                'slug' => 'medical_specialties.delete',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite remover uma especialidade médica do catálogo.',
            ],

            [
                'name' => 'Visualizar Unidades da Clínica',
                'slug' => 'units.view',
                'module' => 'Configurações & Acessos',
                'description' => 'Permite visualizar a lista de unidades físicas da clínica.',
            ],
            [
                'name' => 'Cadastrar Unidade da Clínica',
                'slug' => 'units.create',
                'module' => 'Configurações & Acessos',
                'description' => 'Permite cadastrar novas filiais e unidades físicas de atendimento.',
            ],
            [
                'name' => 'Editar Unidade da Clínica',
                'slug' => 'units.edit',
                'module' => 'Configurações & Acessos',
                'description' => 'Permite editar dados de endereço, mapas, telefone e status da unidade.',
            ],
            [
                'name' => 'Excluir Unidade da Clínica',
                'slug' => 'units.delete',
                'module' => 'Configurações & Acessos',
                'description' => 'Permite remover filiais desativadas.',
            ],

            [
                'name' => 'Gerenciar Perfis de Acesso (RBAC)',
                'slug' => 'roles.manage',
                'module' => 'Configurações & Acessos',
                'description' => 'Exclusivo do Superadministrador para criar perfis e definir permissões.',
            ],
        ];

        $permissions = [
            ...$permissions,
            ...FinancePermissions::definitions(),
            ...ReportPermissions::definitions(),
        ];

        $permissionModels = [];
        foreach ($permissions as $permData) {
            $permissionModels[$permData['slug']] = Permission::updateOrCreate(
                ['slug' => $permData['slug']],
                $permData
            );
        }

        // 2. Perfis Padrão do Sistema
        $adminRole = Role::updateOrCreate(
            ['slug' => 'admin'],
            [
                'name' => 'Administrador Geral',
                'description' => 'Acesso a todas as rotas operacionais, médicas e administrativas da clínica.',
                'is_system' => true,
            ]
        );

        $editorRole = Role::updateOrCreate(
            ['slug' => 'editor'],
            [
                'name' => 'Editor de Conteúdo',
                'description' => 'Gerenciamento de páginas institucionais, serviços, exames, banners e mensagens.',
                'is_system' => true,
            ]
        );

        $receptionRole = Role::updateOrCreate(
            ['slug' => 'recepcao'],
            [
                'name' => 'Recepcionista / Atendente',
                'description' => 'Controle da agenda de consultas, cadastro de agendamentos e visualização de contatos.',
                'is_system' => true,
            ]
        );

        $doctorRole = Role::updateOrCreate(
            ['slug' => 'medico'],
            [
                'name' => 'Médico / Especialista',
                'description' => 'Visualização da própria agenda médica e lista de pacientes.',
                'is_system' => true,
            ]
        );

        // 3. Vincula permissões aos perfis padrão
        // Admin: todas as permissões (exceto roles.manage reservado ao superadmin)
        $adminPermSlugs = array_filter(
            array_keys($permissionModels),
            fn ($slug) => $slug !== 'roles.manage'
        );
        $adminRole->permissions()->sync(
            Permission::whereIn('slug', $adminPermSlugs)->pluck('id')->toArray()
        );

        // Editor: conteúdo institucional, marketing, serviços e leads
        $editorPermSlugs = [
            'pages.view', 'pages.edit',
            'legal_pages.view', 'legal_pages.create', 'legal_pages.edit', 'legal_pages.delete',
            'blog.view', 'blog.create', 'blog.edit', 'blog.delete',
            'consultations.view', 'consultations.create', 'consultations.edit', 'consultations.delete',
            'exams.view', 'exams.create', 'exams.edit', 'exams.delete',
            'combos.view', 'combos.create', 'combos.edit', 'combos.delete',
            'therapies.view', 'therapies.create', 'therapies.edit', 'therapies.delete',
            'dentistry.view', 'dentistry.create', 'dentistry.edit', 'dentistry.delete',
            'banners.view', 'banners.create', 'banners.edit', 'banners.delete',
            'testimonials.view', 'testimonials.create', 'testimonials.edit', 'testimonials.delete',
            'convenios.view', 'convenios.create', 'convenios.edit', 'convenios.delete',
            'menus.view', 'menus.edit',
            'benefits.view', 'benefits.create', 'benefits.edit', 'benefits.delete',
            'leads.view', 'leads.edit',
            'contact_messages.view', 'contact_messages.edit',
        ];
        $editorRole->permissions()->sync(
            Permission::whereIn('slug', $editorPermSlugs)->pluck('id')->toArray()
        );

        // Recepção: agendamentos, clientes, visualização de agenda, leads e mensagens
        $receptionPermSlugs = [
            'appointments.view', 'appointments.create', 'appointments.edit',
            'clients.view', 'clients.create', 'clients.edit',
            'professionals.view',
            'schedule.view',
            'leads.view', 'leads.edit',
            'contact_messages.view', 'contact_messages.edit',
            ...FinancePermissions::receptionSlugs(),
            ...ReportPermissions::receptionSlugs(),
        ];
        $receptionRole->permissions()->sync(
            Permission::whereIn('slug', $receptionPermSlugs)->pluck('id')->toArray()
        );

        // Médico: visualização de agenda, agendamentos e clientes
        $doctorPermSlugs = [
            'appointments.view',
            'clients.view',
            'professionals.view',
            'schedule.view',
            ...ReportPermissions::doctorSlugs(),
        ];
        $doctorRole->permissions()->sync(
            Permission::whereIn('slug', $doctorPermSlugs)->pluck('id')->toArray()
        );

        // Financeiro: gestão financeira da unidade
        $financeRole = Role::updateOrCreate(
            ['slug' => 'financeiro'],
            [
                'name' => 'Financeiro',
                'description' => 'Gestão financeira da unidade: recebimentos, despesas, caixa, comissões e relatórios.',
                'is_system' => true,
            ]
        );
        $financeRole->permissions()->sync(
            Permission::whereIn('slug', [
                ...FinancePermissions::financeRoleSlugs(),
                ...ReportPermissions::financeRoleSlugs(),
            ])->pluck('id')->toArray()
        );

        // 4. Marca o usuário atual como Superadministrador
        $superadmin = User::first();
        if ($superadmin) {
            $superadmin->update(['is_superadmin' => true]);
            $superadmin->roles()->syncWithoutDetaching([$adminRole->id]);
        }
    }
}

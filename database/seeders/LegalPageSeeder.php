<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PublishStatus;
use App\Models\LegalPage;
use Illuminate\Database\Seeder;

class LegalPageSeeder extends Seeder
{
    public function run(): void
    {
        $privacyHtml = <<<'HTML'
<h2>1. Informações Gerais e Compromisso</h2>
<p>A nossa clínica está comprometida com a proteção, sigilo e transparência no tratamento de dados pessoais e de saúde de nossos pacientes, visitantes e colaboradores, atuando em rigorosa conformidade com a <strong>Lei Geral de Proteção de Dados (Lei nº 13.709/2018 - LGPD)</strong>, com o Código de Ética Médica e resoluções do Conselho Federal de Medicina (CFM).</p>

<h2>2. Dados Pessoais Coletados</h2>
<p>Coletamos dados necessários para viabilizar os serviços de saúde e a comunicação institucional:</p>
<ul>
    <li><strong>Dados Cadastrais:</strong> Nome completo, CPF, data de nascimento, telefone de contato, e-mail e endereço.</li>
    <li><strong>Dados de Saúde:</strong> Histórico clínico, especialidade procurada, exames realizados e anotações médicas indispensáveis ao prontuário médico.</li>
    <li><strong>Dados de Navegação:</strong> Informações de cookies estritamente necessários para a segurança e integridade das sessões no site.</li>
</ul>

<h2>3. Finalidade do Tratamento</h2>
<p>Os dados tratados destinam-se exclusivamente a:</p>
<ul>
    <li>Realização e confirmação de agendamentos presenciais ou consultas online;</li>
    <li>Cumprimento de obrigações legais, regulatórias e manutenção do prontuário médico;</li>
    <li>Comunicação sobre horários, laudos e orientações de preparo para procedimentos;</li>
    <li>Garantia da segurança da navegação e prevenção a fraudes digitais.</li>
</ul>

<h2>4. Uso de Cookies</h2>
<p>Utilizamos cookies essenciais para garantir o funcionamento seguro do portal e dos serviços digitais. Não compartilhamos informações de navegação com terceiros para fins de comercialização de dados.</p>

<h2>5. Sigilo Médico e Compartilhamento</h2>
<p>O sigilo médico é um dever legal inegociável. Os dados de saúde são armazenados sob elevados padrões de criptografia e controles de acesso, sendo compartilhados unicamente com os profissionais de saúde envolvidos diretamente no seu plano de cuidado ou por determinação judicial expressa.</p>

<h2>6. Seus Direitos como Titular</h2>
<p>Você pode, a qualquer momento, solicitar a confirmação da existência de tratamento, o acesso aos seus dados cadastrais, a correção de dados incompletos ou inexatos, respeitados os prazos legais de guarda de prontuários estipulados pelo CFM.</p>

<h2>7. Canal de Contato</h2>
<p>Para exercer seus direitos ou tirar dúvidas sobre o tratamento de dados pessoais, entre em contato diretamente com nossa equipe através da nossa página de Contato ou pelo canal do nosso Encarregado de Proteção de Dados (DPO).</p>
HTML;

        $termsHtml = <<<'HTML'
<h2>1. Aceitação dos Termos</h2>
<p>Ao acessar o site institucional e utilizar nossos recursos de agendamento online e consulta de serviços, você declara ter lido, compreendido e concordado integralmente com as disposições estabelecidas nestes Termos de Uso.</p>

<h2>2. Utilização dos Serviços Digitais</h2>
<p>O usuário se compromete a fornecer informações verdadeiras, atualizadas e completas durante o preenchimento de formulários de contato e solicitações de agendamento online. O uso inadequado do sistema que prejudique o funcionamento da plataforma ou os atendimentos a outros pacientes acarretará o cancelamento da reserva.</p>

<h2>3. Caráter Informativo do Conteúdo</h2>
<p>Os textos, artigos do blog e descrições de especialidades disponibilizados neste site têm caráter exclusivamente educativo e informativo. Não substituem, sob nenhuma hipótese, a consulta presencial, o diagnóstico clínico ou a orientação direta fornecida por profissional médico devidamente registrado no CRM.</p>

<h2>4. Cancelamentos e Reagendamentos</h2>
<p>Pedimos a gentileza de comunicar eventuais desistências ou necessidades de reagendamento com antecedência mínima de 24 horas, permitindo que o horário vago seja disponibilizado a outro paciente que necessite de atendimento.</p>

<h2>5. Propriedade Intelectual</h2>
<p>Todas as marcas, logotipos, layouts, imagens e conteúdos veiculados neste portal são de propriedade exclusiva da clínica ou licenciados para seu uso, sendo vedada qualquer reprodução total ou parcial sem autorização prévia por escrito.</p>

<h2>6. Atualizações destes Termos</h2>
<p>Reservamo-nos o direito de aprimorar e atualizar estes Termos de Uso periodicamente para refletir mudanças regulatórias ou melhorias na prestação dos nossos serviços.</p>
HTML;

        LegalPage::updateOrCreate(
            ['slug' => 'politica-de-privacidade'],
            [
                'title' => 'Política de Privacidade',
                'content' => $privacyHtml,
                'meta_title' => 'Política de Privacidade | Clínica Base',
                'meta_description' => 'Conheça nossa Política de Privacidade e o compromisso da clínica com a proteção dos seus dados pessoais em conformidade com a LGPD.',
                'status' => PublishStatus::Published,
                'published_at' => now(),
            ]
        );

        LegalPage::updateOrCreate(
            ['slug' => 'termos-de-uso'],
            [
                'title' => 'Termos de Uso',
                'content' => $termsHtml,
                'meta_title' => 'Termos de Uso | Clínica Base',
                'meta_description' => 'Condições e termos de uso dos serviços digitais e do sistema de agendamento online da clínica.',
                'status' => PublishStatus::Published,
                'published_at' => now(),
            ]
        );
    }
}

<?php

declare(strict_types=1);

namespace console\controllers;

use Yii;
use yii\console\Controller;

/**
 * Controller para inicialização do RBAC do Yii2
 */
class RbacController extends Controller
{
    public function actionInit(): int
    {
        $auth = Yii::$app->authManager;

        // Limpa todas as permissões, roles e atribuições anteriores
        $auth->removeAll();

        // ==========================================
        // 1. CRIAR PERMISSÕES
        // ==========================================

        // Permissões de Utilizadores
        $criarUtilizador = $auth->createPermission('criarUtilizador');
        $criarUtilizador->description = 'Criar Utilizador';
        $auth->add($criarUtilizador);

        $visualizarUtilizador = $auth->createPermission('visualizarUtilizador');
        $visualizarUtilizador->description = 'Visualizar Utilizador';
        $auth->add($visualizarUtilizador);

        $editarUtilizador = $auth->createPermission('editarUtilizador');
        $editarUtilizador->description = 'Editar Utilizador';
        $auth->add($editarUtilizador);

        $eliminarUtilizador = $auth->createPermission('eliminarUtilizador');
        $eliminarUtilizador->description = 'Eliminar Utilizador';
        $auth->add($eliminarUtilizador);

        $bloquearUtilizador = $auth->createPermission('bloquearUtilizador');
        $bloquearUtilizador->description = 'Ativar / Bloquear Utilizador';
        $auth->add($bloquearUtilizador);

        // Permissões de Unidades de Saúde / Hospitais
        $criarHospital = $auth->createPermission('criarHospital');
        $criarHospital->description = 'Criar Hospital / Clínica';
        $auth->add($criarHospital);

        $visualizarHospital = $auth->createPermission('visualizarHospital');
        $visualizarHospital->description = 'Visualizar Hospital / Clínica';
        $auth->add($visualizarHospital);

        $editarHospital = $auth->createPermission('editarHospital');
        $editarHospital->description = 'Editar Hospital / Clínica';
        $auth->add($editarHospital);

        $eliminarHospital = $auth->createPermission('eliminarHospital');
        $eliminarHospital->description = 'Eliminar Hospital / Clínica';
        $auth->add($eliminarHospital);

        // Permissões de Recursos do Hospital (Salas e Equipamentos)
        $criarRecursoHospital = $auth->createPermission('criarRecursoHospital');
        $criarRecursoHospital->description = 'Criar Sala ou Equipamento do Hospital';
        $auth->add($criarRecursoHospital);

        $visualizarRecursoHospital = $auth->createPermission('visualizarRecursoHospital');
        $visualizarRecursoHospital->description = 'Visualizar Salas e Equipamentos do Hospital';
        $auth->add($visualizarRecursoHospital);

        $editarRecursoHospital = $auth->createPermission('editarRecursoHospital');
        $editarRecursoHospital->description = 'Editar Salas e Equipamentos do Hospital';
        $auth->add($editarRecursoHospital);

        $eliminarRecursoHospital = $auth->createPermission('eliminarRecursoHospital');
        $eliminarRecursoHospital->description = 'Eliminar Salas e Equipamentos do Hospital';
        $auth->add($eliminarRecursoHospital);

        // Permissões de Profissionais do Hospital
        $associarProfissionalHospital = $auth->createPermission('associarProfissionalHospital');
        $associarProfissionalHospital->description = 'Associar Profissional à Instituição';
        $auth->add($associarProfissionalHospital);

        $visualizarProfissionalHospital = $auth->createPermission('visualizarProfissionalHospital');
        $visualizarProfissionalHospital->description = 'Visualizar Profissionais da Instituição';
        $auth->add($visualizarProfissionalHospital);

        $editarProfissionalHospital = $auth->createPermission('editarProfissionalHospital');
        $editarProfissionalHospital->description = 'Editar Associação de Profissional à Instituição';
        $auth->add($editarProfissionalHospital);

        $removerProfissionalHospital = $auth->createPermission('removerProfissionalHospital');
        $removerProfissionalHospital->description = 'Remover Profissional da Instituição';
        $auth->add($removerProfissionalHospital);

        // Permissões de Especialidades
        $criarEspecialidade = $auth->createPermission('criarEspecialidade');
        $criarEspecialidade->description = 'Criar Especialidade';
        $auth->add($criarEspecialidade);

        $visualizarEspecialidade = $auth->createPermission('visualizarEspecialidade');
        $visualizarEspecialidade->description = 'Visualizar Especialidades';
        $auth->add($visualizarEspecialidade);

        $editarEspecialidade = $auth->createPermission('editarEspecialidade');
        $editarEspecialidade->description = 'Editar Especialidade';
        $auth->add($editarEspecialidade);

        $eliminarEspecialidade = $auth->createPermission('eliminarEspecialidade');
        $eliminarEspecialidade->description = 'Eliminar Especialidade';
        $auth->add($eliminarEspecialidade);

        // Permissões de Configuração do Sistema
        $visualizarConfiguracaoSistema = $auth->createPermission('visualizarConfiguracaoSistema');
        $visualizarConfiguracaoSistema->description = 'Visualizar Configurações Globais do Sistema';
        $auth->add($visualizarConfiguracaoSistema);

        $editarConfiguracaoSistema = $auth->createPermission('editarConfiguracaoSistema');
        $editarConfiguracaoSistema->description = 'Editar Configurações Globais do Sistema';
        $auth->add($editarConfiguracaoSistema);

        // Permissões de Agendas e Horários
        $criarAgendaHorario = $auth->createPermission('criarAgendaHorario');
        $criarAgendaHorario->description = 'Criar Agenda / Horário';
        $auth->add($criarAgendaHorario);

        $visualizarAgendaHorario = $auth->createPermission('visualizarAgendaHorario');
        $visualizarAgendaHorario->description = 'Visualizar Agenda / Horários';
        $auth->add($visualizarAgendaHorario);

        $editarAgendaHorario = $auth->createPermission('editarAgendaHorario');
        $editarAgendaHorario->description = 'Editar Agenda / Horários';
        $auth->add($editarAgendaHorario);

        $eliminarAgendaHorario = $auth->createPermission('eliminarAgendaHorario');
        $eliminarAgendaHorario->description = 'Eliminar Agenda / Horários';
        $auth->add($eliminarAgendaHorario);

        // Permissões de Agendamentos e Sessões
        $visualizarAgendamento = $auth->createPermission('visualizarAgendamento');
        $visualizarAgendamento->description = 'Visualizar Agendamentos e Sessões';
        $auth->add($visualizarAgendamento);

        $marcarAgendamento = $auth->createPermission('marcarAgendamento');
        $marcarAgendamento->description = 'Marcar Sessão / Consulta';
        $auth->add($marcarAgendamento);

        $cancelarAgendamento = $auth->createPermission('cancelarAgendamento');
        $cancelarAgendamento->description = 'Cancelar ou Remarcar Sessão';
        $auth->add($cancelarAgendamento);

        $visualizarMapaGlobalMarcacoes = $auth->createPermission('visualizarMapaGlobalMarcacoes');
        $visualizarMapaGlobalMarcacoes->description = 'Visualizar Mapa Global de Marcações';
        $auth->add($visualizarMapaGlobalMarcacoes);

        // Permissões Clínicas
        $registarNotaClinica = $auth->createPermission('registarNotaClinica');
        $registarNotaClinica->description = 'Registar Notas e Evolução Clínica';
        $auth->add($registarNotaClinica);

        $visualizarHistoricoClinico = $auth->createPermission('visualizarHistoricoClinico');
        $visualizarHistoricoClinico->description = 'Consultar Histórico Clínico do Paciente';
        $auth->add($visualizarHistoricoClinico);

        // Permissões de Relatórios e Indicadores
        $visualizarRelatoriosDesempenho = $auth->createPermission('visualizarRelatoriosDesempenho');
        $visualizarRelatoriosDesempenho->description = 'Consultar Indicadores e Relatórios de Desempenho';
        $auth->add($visualizarRelatoriosDesempenho);

        // Permissões de Perfil Pessoal
        $atualizarDadosPessoais = $auth->createPermission('atualizarDadosPessoais');
        $atualizarDadosPessoais->description = 'Atualizar Dados Pessoais do Próprio Perfil';
        $auth->add($atualizarDadosPessoais);

        // ==========================================
        // 2. CRIAR ROLES E ATRIBUIR PERMISSÕES
        // ==========================================

        // Role: PACIENTE / UTENTE
        $paciente = $auth->createRole('paciente');
        $paciente->description = 'Paciente / Utente';
        $auth->add($paciente);

        $auth->addChild($paciente, $visualizarAgendaHorario);
        $auth->addChild($paciente, $visualizarAgendamento);
        $auth->addChild($paciente, $marcarAgendamento);
        $auth->addChild($paciente, $cancelarAgendamento);
        $auth->addChild($paciente, $visualizarHistoricoClinico);
        $auth->addChild($paciente, $atualizarDadosPessoais);

        // Role: PROFISSIONAL DE SAÚDE / TERAPEUTA
        $profissional = $auth->createRole('profissional');
        $profissional->description = 'Profissional de Saúde / Terapeuta';
        $auth->add($profissional);

        $auth->addChild($profissional, $criarAgendaHorario);
        $auth->addChild($profissional, $visualizarAgendaHorario);
        $auth->addChild($profissional, $editarAgendaHorario);
        $auth->addChild($profissional, $eliminarAgendaHorario);
        $auth->addChild($profissional, $visualizarAgendamento);
        $auth->addChild($profissional, $registarNotaClinica);
        $auth->addChild($profissional, $visualizarHistoricoClinico);
        $auth->addChild($profissional, $atualizarDadosPessoais);

        // Role: REPRESENTANTE DO HOSPITAL / RESPONSÁVEL
        $representanteHospital = $auth->createRole('representanteHospital');
        $representanteHospital->description = 'Responsável do Hospital / Representante';
        $auth->add($representanteHospital);

        $auth->addChild($representanteHospital, $associarProfissionalHospital);
        $auth->addChild($representanteHospital, $visualizarProfissionalHospital);
        $auth->addChild($representanteHospital, $editarProfissionalHospital);
        $auth->addChild($representanteHospital, $removerProfissionalHospital);
        $auth->addChild($representanteHospital, $criarRecursoHospital);
        $auth->addChild($representanteHospital, $visualizarRecursoHospital);
        $auth->addChild($representanteHospital, $editarRecursoHospital);
        $auth->addChild($representanteHospital, $eliminarRecursoHospital);
        $auth->addChild($representanteHospital, $visualizarMapaGlobalMarcacoes);
        $auth->addChild($representanteHospital, $visualizarRelatoriosDesempenho);
        $auth->addChild($representanteHospital, $atualizarDadosPessoais);

        // Role: SYS ADMIN (ADMINISTRADOR DO SISTEMA)
        $sysAdmin = $auth->createRole('sysAdmin');
        $sysAdmin->description = 'Administrador do Sistema';
        $auth->add($sysAdmin);

        $auth->addChild($sysAdmin, $criarUtilizador);
        $auth->addChild($sysAdmin, $visualizarUtilizador);
        $auth->addChild($sysAdmin, $editarUtilizador);
        $auth->addChild($sysAdmin, $eliminarUtilizador);
        $auth->addChild($sysAdmin, $bloquearUtilizador);

        $auth->addChild($sysAdmin, $criarHospital);
        $auth->addChild($sysAdmin, $visualizarHospital);
        $auth->addChild($sysAdmin, $editarHospital);
        $auth->addChild($sysAdmin, $eliminarHospital);

        $auth->addChild($sysAdmin, $criarEspecialidade);
        $auth->addChild($sysAdmin, $visualizarEspecialidade);
        $auth->addChild($sysAdmin, $editarEspecialidade);
        $auth->addChild($sysAdmin, $eliminarEspecialidade);

        $auth->addChild($sysAdmin, $visualizarConfiguracaoSistema);
        $auth->addChild($sysAdmin, $editarConfiguracaoSistema);

        // Exemplo opcional para atribuir a role ao utilizador admin (substitui 7 pelo ID real do admin):
        $adminUser = \common\models\User::findOne(['username' => 'admin']);
        if ($adminUser !== null) {
             $auth->assign($sysAdmin, $adminUser->id);
        }

        echo "RBAC inicializado com sucesso!\n";

        return self::EXIT_CODE_NORMAL;
    }
}
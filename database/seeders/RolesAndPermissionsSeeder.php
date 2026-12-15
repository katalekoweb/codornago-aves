<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Perfis e permissões do sistema (Spatie Laravel Permission).
 *
 * Convenção dos nomes: "modulo:acao" (ex.: lotes:criar).
 * É idempotente: pode ser executado várias vezes sem duplicar nada.
 */
class RolesAndPermissionsSeeder extends Seeder
{
    private const GUARD = 'web';

    private const CRUD = ['listar', 'visualizar', 'criar', 'editar', 'eliminar'];
    private const READ = ['listar', 'visualizar'];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        /*
        |--------------------------------------------------------------------------
        | Permissões por módulo
        |--------------------------------------------------------------------------
        | Módulos da exploração (usados por gestor, funcionário e visualizador).
        */

        $farmModules = [
            // Aves e lotes
            'exploracoes'          => self::CRUD,
            'membros'              => self::CRUD,   // farm_users
            'tipos_aves'           => self::CRUD,
            'lotes'                => self::CRUD,
            'movimentos_lotes'     => self::CRUD,
            'registos_diarios'     => self::CRUD,

            // Ração e alimentação
            'tipos_racao'          => self::CRUD,
            'racoes'               => self::CRUD,
            'stock_racao'          => self::CRUD,
            'horarios_alimentacao' => self::CRUD,
            'alimentacao'          => self::CRUD,   // feeding_records
            'consumo_racao'        => self::READ,   // resumo derivado, nunca manual

            // Agenda e saúde
            'agenda'               => self::CRUD,
            'vacinas'              => self::CRUD,
            'vacinacao_agendas'    => self::CRUD,
            'vacinacoes'           => self::CRUD,

            // Ovos, vendas e financeiro
            'producao_ovos'        => self::CRUD,
            'vendas_ovos'          => self::CRUD,
            'transacoes'           => self::CRUD,

            // Câmaras e inteligência artificial
            'camaras'              => self::CRUD,
            'regras_ia'            => self::CRUD,
            'alertas'              => ['listar', 'visualizar', 'editar', 'eliminar'],

            // Notificações
            'notificacoes'         => ['listar', 'visualizar', 'editar'],   // notification_settings
            'notificacoes_logs'    => self::READ,

            // Relatórios
            'relatorios'           => ['visualizar', 'exportar'],
        ];

        /*
        | Módulos de administração da plataforma (só admin).
        */

        $platformModules = [
            'paises'      => self::CRUD,
            'utilizadores' => self::CRUD,
            'perfis'      => self::CRUD,
            'permissoes'  => self::CRUD,
            'actividades' => self::READ,
            'sistema'     => ['limpar_cache', 'migrar', 'storage_link'],
        ];

        $farmPermissions = $this->makePermissions($farmModules);
        $platformPermissions = $this->makePermissions($platformModules);

        /*
        |--------------------------------------------------------------------------
        | Perfis
        |--------------------------------------------------------------------------
        */

        // Admin: recebe sempre todas as permissões.
        $admin = Role::findOrCreate('admin', self::GUARD);
        $admin->syncPermissions(Permission::where('guard_name', self::GUARD)->get());

        // Gestor: gere tudo na sua exploração, sem administração da plataforma.
        $gestor = Role::findOrCreate('gestor', self::GUARD);
        $gestor->syncPermissions(array_merge(
            $farmPermissions,
            ['actividades:listar', 'actividades:visualizar'],
        ));

        // Funcionário: poucas permissões, só trabalho operacional do dia a dia.
        $funcionario = Role::findOrCreate('funcionario', self::GUARD);
        $funcionario->syncPermissions([
            // Consulta
            'tipos_aves:listar', 'tipos_aves:visualizar',
            'lotes:listar', 'lotes:visualizar',
            'racoes:listar', 'racoes:visualizar',
            'stock_racao:listar', 'stock_racao:visualizar',
            'horarios_alimentacao:listar', 'horarios_alimentacao:visualizar',
            'vacinas:listar', 'vacinas:visualizar',
            'vacinacao_agendas:listar', 'vacinacao_agendas:visualizar',
            'alertas:listar', 'alertas:visualizar',

            // Registos diários
            'registos_diarios:listar', 'registos_diarios:visualizar',
            'registos_diarios:criar', 'registos_diarios:editar',
            'alimentacao:listar', 'alimentacao:visualizar', 'alimentacao:criar',
            'producao_ovos:listar', 'producao_ovos:visualizar',
            'producao_ovos:criar', 'producao_ovos:editar',
            'vacinacoes:listar', 'vacinacoes:visualizar', 'vacinacoes:criar',
            'movimentos_lotes:listar', 'movimentos_lotes:visualizar', 'movimentos_lotes:criar',

            // Agenda: vê e marca tarefas como feitas
            'agenda:listar', 'agenda:visualizar', 'agenda:editar',
        ]);

        // Visualizador: apenas leitura, sem configurações sensíveis.
        $readOnlyModules = array_diff_key($farmModules, array_flip([
            'membros', 'camaras', 'regras_ia', 'notificacoes',
        ]));

        $visualizador = Role::findOrCreate('visualizador', self::GUARD);
        $visualizador->syncPermissions($this->readOnlyNames($readOnlyModules));

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * Cria as permissões de cada módulo e devolve os nomes criados.
     *
     * @param  array<string, array<int, string>>  $modules
     * @return array<int, string>
     */
    private function makePermissions(array $modules): array
    {
        $names = [];

        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                $name = "{$module}:{$action}";

                Permission::findOrCreate($name, self::GUARD);

                $names[] = $name;
            }
        }

        return $names;
    }

    /**
     * Só as permissões de leitura de cada módulo.
     *
     * @param  array<string, array<int, string>>  $modules
     * @return array<int, string>
     */
    private function readOnlyNames(array $modules): array
    {
        $names = [];

        foreach ($modules as $module => $actions) {
            foreach (array_intersect($actions, ['listar', 'visualizar', 'exportar']) as $action) {
                $names[] = "{$module}:{$action}";
            }
        }

        return $names;
    }
}

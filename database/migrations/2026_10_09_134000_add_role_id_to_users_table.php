<?php

declare(strict_types=1);

use App\Models\Role;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Adiciona coluna role_id na tabela users
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')
                ->nullable()
                ->after('email')
                ->constrained('roles')
                ->nullOnDelete();

            // Torna o campo legado 'role' nullable para transição suave
            $table->string('role')->nullable()->change();
        });

        // 2. Migra os papéis dos usuários existentes para role_id
        $adminRole = DB::table('roles')->where('slug', 'admin')->first();
        $editorRole = DB::table('roles')->where('slug', 'editor')->first();

        $users = DB::table('users')->get();
        foreach ($users as $u) {
            // Se já tem role_user vinculado
            $pivotRole = DB::table('role_user')->where('user_id', $u->id)->first();
            if ($pivotRole) {
                DB::table('users')->where('id', $u->id)->update(['role_id' => $pivotRole->role_id]);

                continue;
            }

            // Fallback por superadmin ou coluna legada
            if ($u->is_superadmin || $u->role === 'admin') {
                if ($adminRole) {
                    DB::table('users')->where('id', $u->id)->update(['role_id' => $adminRole->id]);
                }
            } elseif ($u->role === 'editor') {
                if ($editorRole) {
                    DB::table('users')->where('id', $u->id)->update(['role_id' => $editorRole->id]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });
    }
};

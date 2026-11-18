<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('categories')->insertOrIgnore([
            'name' => 'Profil utilisateur',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('categories')
            ->where('name', 'Profil utilisateur')
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')
                    ->from('tickets')
                    ->whereColumn('tickets.category_id', 'categories.id');
            })
            ->delete();
    }
};

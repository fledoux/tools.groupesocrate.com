<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('groups', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('group_user', function (Blueprint $table): void {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('group_id')->constrained()->cascadeOnDelete();
            $table->primary(['user_id', 'group_id']);
            $table->index('group_id');
        });

        $now = now();
        $defaultGroupId = DB::table('groups')->insertGetId([
            'slug' => 'utilisateur',
            'name' => 'Utilisateur',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('groups')->insert([
            'slug' => 'admin',
            'name' => 'Admin',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('group_user')->insertUsing(
            ['user_id', 'group_id'],
            DB::table('users')->select('id')->selectRaw('? as group_id', [$defaultGroupId]),
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_user');
        Schema::dropIfExists('groups');
    }
};

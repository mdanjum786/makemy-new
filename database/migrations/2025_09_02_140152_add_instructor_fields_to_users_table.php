<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	/**
	 * Run the migrations.
	 */
	public function up(): void
	{
		Schema::table('users', function (Blueprint $table) {
			$table->boolean('is_instructor')->default(false)->after('remember_token');
			$table->string('avatar')->nullable()->after('is_instructor');
			$table->text('bio')->nullable()->after('avatar');
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::table('users', function (Blueprint $table) {
			if (Schema::hasColumn('users', 'bio')) {
				$table->dropColumn('bio');
			}
			if (Schema::hasColumn('users', 'avatar')) {
				$table->dropColumn('avatar');
			}
			if (Schema::hasColumn('users', 'is_instructor')) {
				$table->dropColumn('is_instructor');
			}
		});
	}
};

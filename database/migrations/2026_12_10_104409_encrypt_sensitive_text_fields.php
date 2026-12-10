<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('support_requests', function (Blueprint $table): void {
            $table->text('subject')->change();
        });

        Schema::table('trip_messages', function (Blueprint $table): void {
            $table->text('body')->change();
        });

        Schema::table('budget_expenses', function (Blueprint $table): void {
            $table->text('notes')->nullable()->change();
        });

        $encrypt = fn (string $value): string => Crypt::encryptString($value);
        $this->transformValues('support_requests', ['subject', 'message', 'staff_response'], $encrypt);
        $this->transformValues('trip_messages', ['body'], $encrypt);
        $this->transformValues('budget_expenses', ['notes'], $encrypt);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $decrypt = fn (string $value): string => Crypt::decryptString($value);
        $this->transformValues('support_requests', ['subject', 'message', 'staff_response'], $decrypt);
        $this->transformValues('trip_messages', ['body'], $decrypt);
        $this->transformValues('budget_expenses', ['notes'], $decrypt);

        Schema::table('support_requests', function (Blueprint $table): void {
            $table->string('subject', 120)->change();
        });

        Schema::table('trip_messages', function (Blueprint $table): void {
            $table->string('body', 1000)->change();
        });

        Schema::table('budget_expenses', function (Blueprint $table): void {
            $table->string('notes', 500)->nullable()->change();
        });
    }

    /**
     * @param  list<string>  $columns
     * @param  callable(string): string  $transform
     */
    private function transformValues(string $table, array $columns, callable $transform): void
    {
        DB::table($table)
            ->select(['id', ...$columns])
            ->orderBy('id')
            ->chunkById(100, function ($rows) use ($table, $columns, $transform): void {
                foreach ($rows as $row) {
                    $updates = [];

                    foreach ($columns as $column) {
                        if ($row->{$column} !== null) {
                            $updates[$column] = $transform($row->{$column});
                        }
                    }

                    if ($updates !== []) {
                        DB::table($table)->where('id', $row->id)->update($updates);
                    }
                }
            });
    }
};

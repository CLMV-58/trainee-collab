<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const CMS_TABLES = ['cms_home', 'cms_about', 'cms_contact'];

    public function up(): void
    {
        if (! Schema::hasTable('users')) {
            throw new RuntimeException('The users table is required before removing the legacy user table.');
        }

        $columnsToAdd = [];
        if (! Schema::hasColumn('users', 'profile_photo_path')) {
            $columnsToAdd[] = 'profile_photo_path';
        }
        if (! Schema::hasColumn('users', 'deleted_at')) {
            $columnsToAdd[] = 'deleted_at';
        }

        if ($columnsToAdd !== []) {
            Schema::table('users', function (Blueprint $table) use ($columnsToAdd): void {
                if (in_array('profile_photo_path', $columnsToAdd, true)) {
                    $table->string('profile_photo_path')->nullable();
                }
                if (in_array('deleted_at', $columnsToAdd, true)) {
                    $table->softDeletes();
                }
            });
        }

        if (Schema::hasTable('user')) {
            $this->copyAccounts('user', 'users');
        }

        foreach (self::CMS_TABLES as $tableName) {
            $this->dropCmsUserId($tableName);
        }

        Schema::dropIfExists('user');
    }

    public function down(): void
    {
        if (! Schema::hasTable('user')) {
            Schema::create('user', function (Blueprint $table): void {
                $table->id();
                $table->string('name')->nullable();
                $table->string('email')->unique()->nullable();
                $table->string('password')->nullable();
                $table->string('profile_photo_path')->nullable();
                $table->rememberToken();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (Schema::hasTable('users')) {
            $this->copyAccounts('users', 'user');
        }

        foreach (self::CMS_TABLES as $tableName) {
            if (! Schema::hasTable($tableName) || Schema::hasColumn($tableName, 'user_id')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table): void {
                $table->unsignedBigInteger('user_id')->nullable();
                $table->unique('user_id');
                $table->foreign('user_id')->references('id')->on('user')->cascadeOnDelete();
            });
        }
    }

    private function copyAccounts(string $source, string $destination): void
    {
        $columns = array_values(array_intersect(
            Schema::getColumnListing($source),
            Schema::getColumnListing($destination)
        ));

        foreach (['id', 'name', 'email', 'password'] as $requiredColumn) {
            if (! in_array($requiredColumn, $columns, true)) {
                throw new RuntimeException("Cannot migrate user accounts: the {$source} table is missing {$requiredColumn}.");
            }
        }

        DB::transaction(function () use ($source, $destination, $columns): void {
            foreach (DB::table($source)->orderBy('id')->get() as $sourceAccount) {
                $account = array_intersect_key((array) $sourceAccount, array_flip($columns));
                if ($account['name'] === null || $account['email'] === null || $account['password'] === null) {
                    throw new RuntimeException("Cannot migrate user account {$account['id']}: name, email, and password are required.");
                }

                $existingById = DB::table($destination)->where('id', $account['id'])->first();
                if ($existingById !== null) {
                    foreach ($columns as $column) {
                        if ($existingById->{$column} !== $account[$column]) {
                            throw new RuntimeException(
                                "Cannot migrate user account {$account['id']}: conflicting {$column} in {$destination}."
                            );
                        }
                    }

                    continue;
                }

                if (DB::table($destination)->where('email', $account['email'])->exists()) {
                    throw new RuntimeException(
                        "Cannot migrate user account {$account['id']}: its email already exists in {$destination}."
                    );
                }

                DB::table($destination)->insert($account);
            }
        });
    }

    private function dropCmsUserId(string $tableName): void
    {
        if (! Schema::hasTable($tableName) || ! Schema::hasColumn($tableName, 'user_id')) {
            return;
        }

        foreach (Schema::getForeignKeys($tableName) as $foreignKey) {
            if (in_array('user_id', $foreignKey['columns'], true)) {
                Schema::table($tableName, function (Blueprint $table) use ($foreignKey): void {
                    $foreignKeyName = DB::connection()->getDriverName() === 'sqlite'
                        ? $foreignKey['columns']
                        : $foreignKey['name'];
                    $table->dropForeign($foreignKeyName);
                });
            }
        }

        foreach (Schema::getIndexes($tableName) as $index) {
            if (! in_array('user_id', $index['columns'], true) || ($index['primary'] ?? false)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($index): void {
                if ($index['unique']) {
                    $table->dropUnique($index['name']);
                } else {
                    $table->dropIndex($index['name']);
                }
            });
        }

        Schema::table($tableName, function (Blueprint $table): void {
            $table->dropColumn('user_id');
        });
    }
};

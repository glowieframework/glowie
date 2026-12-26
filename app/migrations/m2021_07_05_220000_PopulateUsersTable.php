<?php

namespace Glowie\Migrations;

use Glowie\Core\Database\Migration;
use Glowie\Models\Users;

/**
 * Sample migration for Glowie application.
 * @category Migration
 * @package glowieframework/glowie
 * @author Glowie
 * @copyright Copyright (c) Glowie
 * @license MIT
 * @link https://glowie.gabrielsilva.dev.br
 * @see https://glowie.gabrielsilva.dev.br/docs/latest/extra/migrations
 */
class m2021_07_05_220000_PopulateUsersTable extends Migration
{

    /**
     * Runs the migration.
     * @return bool Returns true on success or false on errors.
     */
    public function run()
    {
        $usersModel = new Users();

        $usersModel->create([
            'name' => 'Lorem Ipsum',
            'email' => 'lorem@ipsum.com',
            'password' => '123'
        ]);

        $usersModel->create([
            'name' => 'Jane Doe',
            'email' => 'janedoe@gmail.com',
            'password' => 'jane@2021'
        ]);

        $usersModel->create([
            'name' => 'John Oliver',
            'email' => 'john_oliver@hotmail.com',
            'password' => 'iloveburrito'
        ]);
    }

    /**
     * Rolls back the migration.
     * @return bool Returns true on success or false on errors.
     */
    public function rollback()
    {
        $usersModel = new Users();

        return $usersModel->whereNotNull('id')->delete();
    }
}

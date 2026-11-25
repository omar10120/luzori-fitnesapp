<?php

use App\Helpers\SeederHelper;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $permissions = [
            [
                'name' => 'videogallery',
                'sub_permission' => [
                    'videogallery-list',
                    'videogallery-add',
                    'videogallery-edit',
                    'videogallery-delete',
                ],
            ],
        ];

        SeederHelper::seedPermissions($permissions);

        $sub_permission = array_merge(
            array_column($permissions, 'name'),
            ...array_column($permissions, 'sub_permission')
        );

        $roles = [
            [
                'name' => 'admin',
                'permissions' => $sub_permission,
            ],
        ];

        SeederHelper::seedRoles($roles);
    }

    public function down(): void
    {
        //
    }
};

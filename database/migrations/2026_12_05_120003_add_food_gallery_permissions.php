<?php

use App\Helpers\SeederHelper;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $permissions = [
            [
                'name' => 'foodgallery',
                'sub_permission' => [
                    'foodgallery-list',
                    'foodgallery-add',
                    'foodgallery-edit',
                    'foodgallery-delete',
                ],
            ],
        ];

        SeederHelper::seedPermissions($permissions);

        SeederHelper::seedRoles([
            [
                'name' => 'admin',
                'permissions' => array_merge(
                    array_column($permissions, 'name'),
                    ...array_column($permissions, 'sub_permission')
                ),
            ],
        ]);
    }

    public function down(): void
    {
        //
    }
};

<?php

return [
    [
        'name' => 'Users', //Répresente toutes les permissions liées aux utilisateurs
        'flag' => 'users.index', //Est l'identifiant unique de la permission
        'parent_flag' => 'core.system',
    ],
    [
        'name' => 'Create',
        'flag' => 'users.create',
        'parent_flag' => 'users.index',
    ],
    [
        'name' => 'Edit',
        'flag' => 'users.edit',
        'parent_flag' => 'users.index',
    ],
    [
        'name' => 'Delete',
        'flag' => 'users.destroy',
        'parent_flag' => 'users.index',
    ],
    [
        'name' => 'Roles',
        'flag' => 'roles.index', //Voir la liste des rôles
        'parent_flag' => 'core.system',
    ],
    [
        'name' => 'Create',
        'flag' => 'roles.create',
        'parent_flag' => 'roles.index',
    ],
    [
        'name' => 'Edit',
        'flag' => 'roles.edit',
        'parent_flag' => 'roles.index',
    ],
    [
        'name' => 'Delete',
        'flag' => 'roles.destroy',
        'parent_flag' => 'roles.index',
    ],
];

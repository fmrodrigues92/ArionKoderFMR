<?php

return [
    // orgId 100
    [
        'sub'   => '1',
        'email' => 'member@example100.com',
        'role'  => 'member', // member | manager | admin
        'orgId' => 100,
    ],
    [
        'sub'   => '2',
        'email' => 'pm@example100.com',
        'role'  => 'manager',
        'orgId' => 100,
    ],
    [
        'sub'   => '3',
        'email' => 'admin@example100.com',
        'role'  => 'admin',
        'orgId' => 100,
    ],

    // Other org
    [
        'sub'   => '4',
        'email' => 'member@example200.com',
        'role'  => 'member',
        'orgId' => 200,
    ],
];

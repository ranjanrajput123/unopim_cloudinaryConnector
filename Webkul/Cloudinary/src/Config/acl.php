<?php

return [
    [
        'key'   => 'configuration.cloudinary',
        'name'  => 'cloudinary::app.acl.cloudinary.index',
        'route' => 'cloudinary.settings.index',
        'sort'  => 4,
    ],
    [
        'key'   => 'configuration.cloudinary.settings',
        'name'  => 'cloudinary::app.acl.settings.index',
        'route' => 'cloudinary.settings.index',
        'sort'  => 1,
    ],
    [
        'key'   => 'configuration.cloudinary.settings.update',
        'name'  => 'cloudinary::app.acl.settings.update',
        'route' => 'cloudinary.settings.store',
        'sort'  => 1,
    ],
    [
        'key'   => 'configuration.cloudinary.sync',
        'name'  => 'cloudinary::app.acl.sync.index',
        'route' => 'cloudinary.sync.media',
        'sort'  => 2,
    ],
    [
        'key'   => 'configuration.cloudinary.logs',
        'name'  => 'cloudinary::app.acl.logs.index',
        'route' => 'cloudinary.settings.index',
        'sort'  => 3,
    ],
];

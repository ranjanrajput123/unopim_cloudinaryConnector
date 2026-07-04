<?php

return [
    'components' => [
        'layouts' => [
            'sidebar' => [
                'menu' => [
                    'cloudinary' => [
                        'name'  => 'Cloudinary',
                    ],
                ],
            ],
        ],
    ],

    'acl' => [
        'cloudinary' => [
            'index'  => 'Cloudinary',
            'settings' => [
                'index'  => 'Paramètres',
                'update' => 'Mettre à jour les paramètres',
            ],
            'sync' => [
                'index' => 'Synchroniser',
            ],
            'logs' => [
                'index' => 'Journaux de synchronisation',
            ],
        ],
    ],

    'logs' => [
        'datagrid' => [
            'id'         => 'ID',
            'created_at' => 'Créé le',
            'model_type' => 'Type de modèle',
            'model_id'   => 'ID du modèle',
            'field'      => 'Champ',
            'status'     => 'Statut',
            'search_placeholder' => 'Rechercher par modèle ou champ',
            'synced'     => 'Synchronisé',
            'pending'    => 'En attente',
            'delete'     => 'Supprimer',
        ],
    ],

    'settings' => [
        'title' => 'Paramètres Cloudinary',
        'general' => 'Général',
        'credentials' => 'Identifiants',
        'active' => [
            'label' => 'Enable Cloudinary Connector',
        ],
        'cloud_name' => [
            'label'        => 'Cloud Name',
            'placeholder'  => 'Enter Cloud Name',
            'required'     => 'Cloud Name is required when connector is enabled.',
        ],
        'api_key' => [
            'label'        => 'API Key',
            'placeholder'  => 'Enter API Key',
            'required'     => 'API Key is required when connector is enabled.',
        ],
        'api_secret' => [
            'label'        => 'API Secret',
            'placeholder'  => 'Enter API Secret',
            'required'     => 'API Secret is required when connector is enabled.',
        ],
        'folder' => [
            'label'        => 'Upload Folder',
            'placeholder'  => 'unopim',
        ],
        'auto_sync' => [
            'label' => 'Enable Auto Sync',
        ],
        'connection' => [
            'success'         => 'Connection to Cloudinary is successful.',
            'connection_failed' => 'Connection to Cloudinary failed: :error',
            'unreachable'     => 'Cloudinary responded with status :code. :error',
            'missing_credentials' => 'Please provide Cloud Name, API Key, and API Secret.',
        ],
        'validation' => [
            'cloud_name_required' => 'Le champ Cloud Name est requis.',
            'api_key_required' => 'Le champ API Key est requis.',
            'api_secret_required' => 'Le champ API Secret est requis.',
        ],
        'saved' => 'Paramètres Cloudinary enregistrés avec succès.',
        'save' => 'Enregistrer',
    ],

    'upload' => [
        'uploaded' => 'Media uploaded to Cloudinary successfully.',
        'failed' => 'Media upload failed: :error',
        'file_not_found' => 'Local file not found: :path',
        'api_error' => 'Cloudinary API returned an error with status code :code.',
    ],

    'delete' => [
        'deleted' => 'Cloudinary asset deleted successfully.',
        'failed' => 'Failed to delete Cloudinary asset: :error',
        'api_error' => 'Cloudinary API returned an error with status code :code.',
    ],

    'sync' => [
        'title'    => 'Synchroniser',
        'existing' => 'Synchroniser les médias existants',
        'disabled' => 'Le connecteur Cloudinary est désactivé. Activez-le avant de synchroniser.',
        'started'  => 'Synchronisation des médias lancée. Cela peut prendre un moment.',
        'completed' => 'Synchronisation des médias terminée.',
    ],

    'restore' => [
        'title'    => 'Restaurer les médias',
        'started'  => 'Restauration des médias lancée. Cela peut prendre un moment.',
        'completed' => 'Restauration des médias terminée.',
    ],
];

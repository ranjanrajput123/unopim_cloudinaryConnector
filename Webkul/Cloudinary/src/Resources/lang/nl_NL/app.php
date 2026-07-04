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
                'index'  => 'Instellingen',
                'update' => 'Instellingen bijwerken',
            ],
            'sync' => [
                'index' => 'Synchroniseren',
            ],
            'logs' => [
                'index' => 'Synchronisatielogs',
            ],
        ],
    ],

    'logs' => [
        'datagrid' => [
            'id'         => 'ID',
            'created_at' => 'Aangemaakt op',
            'model_type' => 'Modeltype',
            'model_id'   => 'Model-ID',
            'field'      => 'Veld',
            'status'     => 'Status',
            'search_placeholder' => 'Zoeken op model of veld',
            'synced'     => 'Gesynchroniseerd',
            'pending'    => 'In behandeling',
            'delete'     => 'Verwijderen',
        ],
    ],

    'settings' => [
        'title' => 'Cloudinary Settings',
        'general' => 'General',
        'credentials' => 'Credentials',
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
            'cloud_name_required' => 'The Cloud Name field is required.',
            'api_key_required' => 'The API Key field is required.',
            'api_secret_required' => 'The API Secret field is required.',
        ],
        'saved' => 'Cloudinary settings saved successfully.',
        'save' => 'Save',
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
        'title'    => 'Synchroniseren',
        'existing' => 'Bestaande media synchroniseren',
        'disabled' => 'Cloudinary-connector is uitgeschakeld. Schakel het in voordat u synchroniseert.',
        'started'  => 'Mediasynchronisatie gestart. Dit kan even duren.',
        'completed' => 'Mediasynchronisatie voltooid.',
    ],

    'restore' => [
        'title'    => 'Media herstellen',
        'started'  => 'Mediaherstel gestart. Dit kan even duren.',
        'completed' => 'Mediaherstel voltooid.',
    ],
];

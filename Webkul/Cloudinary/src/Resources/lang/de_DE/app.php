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
                'index'  => 'Einstellungen',
                'update' => 'Einstellungen aktualisieren',
            ],
            'sync' => [
                'index' => 'Medien synchronisieren',
            ],
            'logs' => [
                'index' => 'Synchronisierungsprotokolle',
            ],
        ],
    ],

    'logs' => [
        'datagrid' => [
            'id'         => 'ID',
            'created_at' => 'Erstellt am',
            'model_type' => 'Modelltyp',
            'model_id'   => 'Modell-ID',
            'field'      => 'Feld',
            'status'     => 'Status',
            'search_placeholder' => 'Nach Modell oder Feld suchen',
            'synced'     => 'Synchronisiert',
            'pending'    => 'Ausstehend',
            'delete'     => 'Löschen',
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
        'title'    => 'Synchronisieren',
        'existing' => 'Bestehende Medien synchronisieren',
        'disabled' => 'Cloudinary Connector ist deaktiviert. Bitte vor der Synchronisierung aktivieren.',
        'started'  => 'Mediensynchronisierung gestartet. Dies kann eine Weile dauern.',
        'completed' => 'Mediensynchronisierung abgeschlossen.',
    ],

    'restore' => [
        'title'    => 'Medien wiederherstellen',
        'started'  => 'Wiederherstellung der Medien gestartet. Dies kann eine Weile dauern.',
        'completed' => 'Wiederherstellung der Medien abgeschlossen.',
    ],
];

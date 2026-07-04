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
                'index'  => 'Configurações',
                'update' => 'Atualizar configurações',
            ],
            'sync' => [
                'index' => 'Sincronizar',
            ],
            'logs' => [
                'index' => 'Registros de sincronização',
            ],
        ],
    ],

    'logs' => [
        'datagrid' => [
            'id'         => 'ID',
            'created_at' => 'Criado em',
            'model_type' => 'Tipo de modelo',
            'model_id'   => 'ID do modelo',
            'field'      => 'Campo',
            'status'     => 'Status',
            'search_placeholder' => 'Buscar por modelo ou campo',
            'synced'     => 'Sincronizado',
            'pending'    => 'Pendente',
            'delete'     => 'Excluir',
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
        'title'    => 'Sincronizar',
        'existing' => 'Sincronizar mídias existentes',
        'disabled' => 'O conector Cloudinary está desativado. Ative-o antes de sincronizar.',
        'started'  => 'Sincronização de mídia iniciada. Isso pode demorar um pouco.',
        'completed' => 'Sincronização de mídia concluída.',
    ],

    'restore' => [
        'title'    => 'Restaurar mídia',
        'started'  => 'Restauração de mídia iniciada. Isso pode demorar um pouco.',
        'completed' => 'Restauração de mídia concluída.',
    ],
];

<?php

namespace Webkul\Cloudinary\DataGrids;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Webkul\Cloudinary\Models\CloudinaryMediaMapping;
use Webkul\DataGrid\DataGrid;

class SyncLogsDataGrid extends DataGrid
{
    protected $searchPlaceholder = 'admin::app.components.datagrid.toolbar.search_by.model';

    public function prepareQueryBuilder()
    {
        $queryBuilder = DB::table('cloudinary_media_mappings')->select(
            'id',
            'created_at',
            'model_type',
            'model_id',
            'field',
            'status',
            'extra'
        );

        return $queryBuilder;
    }

    public function prepareColumns()
    {
        $this->addColumn([
            'index'      => 'id',
            'label'      => trans('cloudinary::app.logs.datagrid.id'),
            'type'       => 'integer',
            'searchable' => false,
            'filterable' => false,
            'sortable'   => true,
        ]);

        $this->addColumn([
            'index'      => 'created_at',
            'label'      => trans('cloudinary::app.logs.datagrid.created_at'),
            'type'       => 'date_range',
            'searchable' => false,
            'filterable' => false,
            'sortable'   => false,
            'closure'    => function ($row) {
                $timezone = auth('admin')->user()->timezone ?? config('app.timezone');

                try {
                    $display = Carbon::parse($row->created_at)->setTimezone($timezone)->toDateTimeString();
                } catch (\Exception $e) {
                    $display = $row->created_at;
                }

                return '<span class="icon-calendar"></span> '.$display;
            },
        ]);

        $this->addColumn([
            'index'      => 'model_type',
            'label'      => trans('cloudinary::app.logs.datagrid.model_type'),
            'type'       => 'string',
            'searchable' => true,
            'filterable' => true,
            'sortable'   => true,
        ]);

        $this->addColumn([
            'index'      => 'model_id',
            'label'      => trans('cloudinary::app.logs.datagrid.model_id'),
            'type'       => 'integer',
            'searchable' => false,
            'filterable' => true,
            'sortable'   => true,
        ]);

        $this->addColumn([
            'index'      => 'field',
            'label'      => trans('cloudinary::app.logs.datagrid.field'),
            'type'       => 'string',
            'searchable' => true,
            'filterable' => true,
            'sortable'   => true,
        ]);

        $this->addColumn([
            'index'      => 'status',
            'label'      => trans('cloudinary::app.logs.datagrid.status'),
            'type'       => 'dropdown',
            'searchable' => false,
            'filterable' => true,
            'sortable'   => true,
            'options'    => [
                'type'   => 'basic',
                'params' => [
                    'options' => [
                        ['label' => trans('cloudinary::app.logs.datagrid.synced'), 'value' => 1],
                        ['label' => trans('cloudinary::app.logs.datagrid.pending'), 'value' => 0],
                    ],
                ],
            ],
            'closure' => function ($row) {
                return $row->status
                    ? '<span class="label-completed">'.trans('cloudinary::app.logs.datagrid.synced').'</span>'
                    : '<span class="label-pending">'.trans('cloudinary::app.logs.datagrid.pending').'</span>';
            },
        ]);
    }

    public function prepareActions()
    {
        $this->addAction([
            'index'  => 'delete',
            'icon'   => 'icon-delete',
            'title'  => trans('cloudinary::app.logs.datagrid.delete'),
            'method' => 'DELETE',
            'url'    => function ($row) {
                return route('cloudinary.media-mappings.destroy', $row->id);
            },
        ]);
    }
}

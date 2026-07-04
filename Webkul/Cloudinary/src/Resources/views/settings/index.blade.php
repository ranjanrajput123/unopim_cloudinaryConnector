@php
    $activeTab = match (true) {
        request()->has('logs') && bouncer()->hasPermission('configuration.cloudinary.logs') => 'logs',
        request()->has('history')                                                        => 'history',
        default                                                                          => 'general',
    };
@endphp

<x-admin::layouts.with-history
    :activeTab="$activeTab"
    history-id="1"
>
    <x-slot:entityName>
        cloudinary_settings
    </x-slot>
    <x-slot:title>
        @lang('cloudinary::app.settings.title')
    </x-slot>

    <x-slot:tabs>
        @if (bouncer()->hasPermission('configuration.cloudinary.logs'))
            <a href="?logs">
                <div class="{{ $activeTab === 'logs' ? '-mb-px border-violet-700 border-b-2 transition' : '' }} pb-3.5 px-2.5 text-base font-medium text-gray-600 dark:text-gray-300 cursor-pointer">
                    @lang('cloudinary::app.sync.logs')
                </div>
            </a>
        @endif
    </x-slot>

    <x-slot:tabContents>
        @if ($activeTab === 'general')
            <v-cloudinary-settings></v-cloudinary-settings>

            @pushOnce('scripts')
                <script type="text/x-template" id="v-cloudinary-settings-template">
                    <x-admin::form
                        v-slot="{ meta, errors, handleSubmit }"
                        as="div"
                        ref="storeConfigurations"
                    >
                        <form
                            @submit="handleSubmit($event, storeConfigurations)"
                            ref="storeConfigurationsForm"
                        >
                            <div class="flex justify-between items-center">
                                <p class="text-xl text-gray-800 dark:text-slate-50 font-bold">
                                    @lang('cloudinary::app.settings.title')
                                </p>
                                @if (bouncer()->hasPermission('configuration.cloudinary.settings.update'))
                                    <div class="flex gap-x-2.5 items-center">
                                        <button
                                            type="submit"
                                            class="primary-button"
                                            :disabled="isLoading"
                                        >
                                            @lang('cloudinary::app.settings.save')
                                        </button>
                                    </div>
                                @endif
                            </div>

                            <div class="flex gap-2.5 mt-3.5 max-xl:flex-wrap">
                                <div class="flex flex-col gap-2 w-[360px] max-w-full max-sm:w-full">
                                    <div class="bg-white dark:bg-cherry-900 rounded box-shadow" style="height:-webkit-fill-available">
                                        <div class="flex items-center justify-between p-1.5">
                                            <div class="flex items-center justify-between">
                                                <p class="p-2.5 text-base text-gray-800 dark:text-white font-semibold">
                                                    @lang('cloudinary::app.settings.general')
                                                </p>
                                            </div>
                                            <span class="text-2xl p-1.5 rounded-md cursor-pointer transition-all hover:bg-violet-50 dark:hover:bg-cherry-800 icon-arrow-up"></span>
                                        </div>
                                        <div class="px-4 pb-4">
                                            <div class="mb-4 !mb-0">
                                                <label class="flex gap-1 items-center mb-1.5 text-xs text-gray-600 dark:text-gray-300 font-medium">
                                                    @lang('cloudinary::app.settings.active.label')
                                                </label>
                                                <x-admin::form.control-group class="!mb-0">
                                                    <x-admin::form.control-group.control
                                                        type="switch"
                                                        name="enabled"
                                                        value="1"
                                                        :label="trans('cloudinary::app.settings.active.label')"
                                                        ::checked="formData?.enabled"
                                                    />
                                                    <x-admin::form.control-group.error control-name="enabled" />
                                                </x-admin::form.control-group>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-2 flex-1 max-xl:flex-auto text-gray-600 dark:text-gray-300">
                                    <template v-if="isLoading">
                                        <div class="shimmer h-[400px] p-4 bg-white dark:bg-cherry-900 rounded box-shadow"></div>
                                    </template>
                                    <template v-else>
                                        <div class="p-4 bg-white dark:bg-cherry-900 rounded box-shadow">
                                            <p class="text-base font-semibold mb-4">
                                                @lang('cloudinary::app.settings.credentials')
                                            </p>

                                            <div class="mb-4">
                                                <div class="flex flex-col gap-2 mt-2">
                                                    <label class="text-sm break-words required">@lang('cloudinary::app.settings.cloud_name.label')</label>
                                                    <x-admin::form.control-group class="!mb-0">
                                                        <x-admin::form.control-group.control
                                                            type="text"
                                                            name="cloud_name"
                                                            id="cloud_name"
                                                            rules="required"
                                                            :label="trans('cloudinary::app.settings.cloud_name.label')"
                                                            ::value="formData?.cloud_name"
                                                        />
                                                        <x-admin::form.control-group.error control-name="cloud_name" />
                                                    </x-admin::form.control-group>
                                                </div>
                                            </div>

                                            <div class="mb-4">
                                                <div class="flex flex-col gap-2 mt-2">
                                                    <label class="text-sm break-words required">@lang('cloudinary::app.settings.api_key.label')</label>
                                                    <x-admin::form.control-group class="!mb-0">
                                                        <x-admin::form.control-group.control
                                                            type="text"
                                                            name="api_key"
                                                            id="api_key"
                                                            rules="required"
                                                            :label="trans('cloudinary::app.settings.api_key.label')"
                                                            ::value="formData?.api_key"
                                                        />
                                                        <x-admin::form.control-group.error control-name="api_key" />
                                                    </x-admin::form.control-group>
                                                </div>
                                            </div>

                                            <div class="mb-4">
                                                <div class="flex flex-col gap-2 mt-2">
                                                    <label class="text-sm break-words required">@lang('cloudinary::app.settings.api_secret.label')</label>
                                                    <x-admin::form.control-group class="!mb-0">
                                                        <x-admin::form.control-group.control
                                                            type="password"
                                                            name="api_secret"
                                                            id="api_secret"
                                                            rules="required"
                                                            :label="trans('cloudinary::app.settings.api_secret.label')"
                                                            ::value="formData?.api_secret"
                                                        />
                                                        <x-admin::form.control-group.error control-name="api_secret" />
                                                    </x-admin::form.control-group>
                                                </div>
                                            </div>

                                            <div class="mb-4">
                                                <div class="flex flex-col gap-2 mt-2">
                                                    <label class="text-sm break-words">@lang('cloudinary::app.settings.folder.label')</label>
                                                    <x-admin::form.control-group class="!mb-0">
                                                        <x-admin::form.control-group.control
                                                            type="text"
                                                            name="folder"
                                                            id="folder"
                                                            :label="trans('cloudinary::app.settings.folder.label')"
                                                            ::value="formData?.folder"
                                                        />
                                                        <x-admin::form.control-group.error control-name="folder" />
                                                    </x-admin::form.control-group>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="p-4 bg-white dark:bg-cherry-900 rounded box-shadow">
                                            <p class="text-base font-semibold mb-4">
                                                @lang('cloudinary::app.settings.auto_sync.label')
                                            </p>

                                            <div class="mb-4">
                                                <label class="flex gap-1 items-center mb-1.5 text-xs text-gray-600 dark:text-gray-300 font-medium">
                                                    @lang('cloudinary::app.settings.auto_sync.label')
                                                </label>
                                                <x-admin::form.control-group class="!mb-0">
                                                    <x-admin::form.control-group.control
                                                        type="switch"
                                                        name="auto_sync_enabled"
                                                        value="1"
                                                        :label="trans('cloudinary::app.settings.auto_sync.label')"
                                                        ::checked="formData?.auto_sync_enabled"
                                                    />
                                                    <x-admin::form.control-group.error control-name="auto_sync_enabled" />
                                                </x-admin::form.control-group>
                                            </div>
                                        </div>

                                        @if (bouncer()->hasPermission('configuration.cloudinary.sync'))
                                            <div class="p-4 bg-white dark:bg-cherry-900 rounded box-shadow">
                                                <p class="text-base font-semibold mb-4">
                                                    @lang('cloudinary::app.sync.title')
                                                </p>

                                                <div class="flex gap-2.5">
                                                    <button
                                                        type="button"
                                                        class="secondary-button"
                                                        @click="syncMedia"
                                                        :disabled="isSyncing"
                                                    >
                                                        @lang('cloudinary::app.sync.existing')
                                                    </button>
                                                    <button
                                                        type="button"
                                                        class="secondary-button"
                                                        @click="restoreMedia"
                                                        :disabled="isRestoring"
                                                    >
                                                        @lang('cloudinary::app.restore.title')
                                                    </button>
                                                </div>
                                            </div>
                                        @endif
                                    </template>
                                </div>
                            </div>
                        </form>
                    </x-admin::form>
                </script>

                <script type="module">
                    app.component('v-cloudinary-settings', {
                        template: '#v-cloudinary-settings-template',
                        props: {
                            configurations: {
                                type: Object,
                                required: true
                            }
                        },
                        data() {
                            return {
                                isLoading: false,
                                isSyncing: false,
                                isRestoring: false,
                                formData: null,
                            };
                        },

                        mounted() {
                            this.loadData();
                        },

                        methods: {
                            loadData() {
                                this.isLoading = true;

                                this.$axios.get("{{ route('cloudinary.settings.get') }}")
                                .then((response) => {
                                    this.formData = response.data.data;
                                    this.isLoading = false;
                                })
                                .catch((error) => {
                                    console.error('Error fetching cloudinary settings:', error);
                                });
                            },

                            storeConfigurations(params, { resetForm, setErrors }) {
                                this.isLoading = true;

                                let formData = new FormData(this.$refs.storeConfigurationsForm);

                                this.$axios.post("{{ route('cloudinary.settings.store') }}", formData)
                                    .then((response) => {
                                        this.$emitter.emit('add-flash', {
                                            type: 'success',
                                            message: response.data.message
                                        });

                                        this.formData = response?.data?.data || this.formData;
                                    })
                                    .catch(error => {
                                        this.$emitter.emit('add-flash', {
                                            type: 'error',
                                            message: error.response?.data?.message || 'Something went wrong'
                                        });

                                        if (error.response?.status === 400 || error.response?.status === 422) {
                                            setErrors(error.response.data.errors || {});
                                        }
                                    }).finally(() => this.isLoading = false);
                            },

                            syncMedia() {
                                this.isSyncing = true;

                                this.$axios.post("{{ route('cloudinary.sync.media') }}")
                                    .then((response) => {
                                        this.$emitter.emit('add-flash', {
                                            type: 'success',
                                            message: response.data.message
                                        });
                                    })
                                    .catch(error => {
                                        this.$emitter.emit('add-flash', {
                                            type: 'error',
                                            message: error.response?.data?.message || 'Sync failed'
                                        });
                                    }).finally(() => this.isSyncing = false);
                            },

                            restoreMedia() {
                                this.isRestoring = true;

                                this.$axios.post("{{ route('cloudinary.restore.media') }}")
                                    .then((response) => {
                                        this.$emitter.emit('add-flash', {
                                            type: 'success',
                                            message: response.data.message
                                        });
                                    })
                                    .catch(error => {
                                        this.$emitter.emit('add-flash', {
                                            type: 'error',
                                            message: error.response?.data?.message || 'Restore failed'
                                        });
                                    }).finally(() => this.isRestoring = false);
                            },
                        },
                    });
                </script>
            @endPushOnce
        @endif

        @if ($activeTab === 'logs' && bouncer()->hasPermission('configuration.cloudinary.logs'))
            @include('cloudinary::logs.index')
        @endif
    </x-slot>
</x-admin::layouts.with-history>

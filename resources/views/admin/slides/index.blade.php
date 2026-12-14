<x-core::layouts.admin :title="__('Slides')">
    <item-list
        url-base="/api/slides"
        fields="id,image_id,position,status,body"
        table="slides"
        title="slides"
        include="image"
        :searchable="['body']"
        :sorting="['position']"
        :draggable="$can('update slides')"
    >
        <template #top-buttons v-if="$can('create slides')">
            <x-core::create-button :url="route('admin::create-slide')" :label="__('Create slide')" />
        </template>

        <template #columns="{ sortArray }">
            <item-list-column-header
                name="checkbox"
                v-if="$can('update slides')||$can('delete slides')"
            ></item-list-column-header>
            <item-list-column-header
                name="position"
                sortable
                :sort-array="sortArray"
                :label="$t('Order')"
            ></item-list-column-header>
            <item-list-column-header
                name="status_translated"
                sortable
                :sort-array="sortArray"
                :label="$t('Status')"
            ></item-list-column-header>
            <item-list-column-header name="image" :label="$t('Image')"></item-list-column-header>
            <item-list-column-header
                name="body_translated"
                sortable
                :sort-array="sortArray"
                :label="$t('Content')"
            ></item-list-column-header>
        </template>

        <template #table-row="{ model, checkedModels, loading }">
            <td class="checkbox" v-if="$can('update slides')||$can('delete slides')">
                <item-list-checkbox
                    :model="model"
                    :checked-models-prop="checkedModels"
                    :loading="loading"
                ></item-list-checkbox>
            </td>
            <td class="drag-handle" v-if="$can('update slides')">
                <i class="icon-grip-vertical"></i>
            </td>
            <td>
                <item-list-status-button :model="model"></item-list-status-button>
            </td>
            <td>
                <item-list-edit-link :url="'/admin/slides/' + model.id + '/edit'" :enabled="$can('update slides')"
                    ><img v-if="model.image_id" :src="model.thumb" alt="" height="27"
                /></item-list-edit-link>
            </td>
            <td>
                <item-list-edit-link
                    :url="'/admin/slides/' + model.id + '/edit'"
                    :enabled="$can('update slides')"
                    :label="model.body_translated"
                ></item-list-edit-link>
            </td>
        </template>
    </item-list>
</x-core::layouts.admin>

<template>
    <!-- Pagination Component -->
     <div class="pt2 text-center">
        <span>Showing {{ paginationData.form }} to {{ paginationData.to }} of {{ paginationData.total }} results</span>
        <Bootstrap5Pagination
        :data="paginationData"
        @pagination-change-page="handlePageChange"
        class="pt-4"
        :limit="0"
        align="center"
        :keepLength="true"
        :show-disabled="true"
        ></Bootstrap5Pagination>

     </div>
</template>

<script setup>
    import {Bootstrap5Pagination} from 'laravel-vue-pagination';
    //props nos auida a recivir la informacion del componente papá
    const props = defineProps({
        paginationData: {
            type: Object,
            required: true
        }
    });
    //El emit nos ayuda a regresar el valor seleccionado al componente papá

const emit = defineEmits(['page-changed']);

const paginationChange = (page) => {
    emit('paginationChange', page);
}
</script>
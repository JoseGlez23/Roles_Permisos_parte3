<template>
    <div>
        <div class="firm-check form-check-inline">
            <input class="form-check-input" type="radio" name="show" id="all" value="all" checked @change="filter">
            <label class="form-check-label" for="all">All</label>
        </div>
        <div class="firm-check form-check-inline">
            <input class="form-check-input" type="radio" name="show" id="active" value="active" @change="filter">
            <label class="form-check-label" for="active">Active</label>
        </div>
        <div class="firm-check form-check-inline">
            <input class="form-check-input" type="radio" name="show" id="inactive" value="inactive" @change="filter">
            <label class="form-check-label" for="user">Inactive</label>
        </div>
    </div>
</template>

<script setup>
    // El emit nos ayuda a regresar el valor seleccionado al componente papá
    const emit = defineEmits(['filter']);
    const filter = (e) => {
        // Emitimos el evento con el valor del radio seleccionado
        emit('filter', e.target.value);
    };
</script>
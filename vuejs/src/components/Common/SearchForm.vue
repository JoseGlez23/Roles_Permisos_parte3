<template>
    <form>
        <div class="input-group mb-3">
            <input type="text" class="form-control input-search" @input="search" placeholder="Search">
        </div>
    </form>
</template>

<script setup>
    //El emit nos ayuda a regresar el valor seleccionado al componente papá
    const emit = defineEmits(['search']);
    const search = (e) => {
        // Emitimos el evento con el valor del input
        emit('search', e.target.value);
    };
</script>
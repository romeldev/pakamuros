<template>
    <div>
        <BuscadorGenerico
            :api="api"
            :icon="icon"
            :placeholder="placeholder"
            :headers="headers"
            :filters="filters"
        />
    </div>
</template>

<script>
export default {
    data() {
        return {
            placeholder: "Buscar diagnostico",
            icon: "mdi-account",
            api: '/buscar/dx',

            filters: [
                { text: 'Codigo', value: 'Codigo' },
                { text: 'Descripcion', value: 'Descripcion' },
            ],

            headers: [
                { text: 'Código', value: 'Codigo' },
                { text: 'Descripción', value: 'Descripcion' },
            ],
        }
    }
}
</script>

<style>

</style>
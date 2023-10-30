<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
        </v-card-subtitle>
        <v-card-text>
            grafico...
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-chart-line',
            title: 'INCREMENTO DE PESO',
        }
    }
}
</script>

<style>

</style>
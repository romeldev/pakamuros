
<template>
    <v-card elevation="0">
        <v-card-text>
        </v-card-text>
    </v-card>
</template>

<script>
import HCIdentificacion from "@moduleArchivo/components/common/HCIdentificacion.vue";
export default {
    props: {
        id: {
            type: String / Number,
            default: null,
        },
    },
    components: {
        HCIdentificacion,
    },
    data: () => ({
        options: [
            { text: 'SOLICITUDES MEDICAS', icon: 'img-solicitudes.png', color: 'primary' },
            { text: 'APOYO AL DIAGNOSTICO', icon: 'img-bioingenieria.png', color: 'primary' },
            { text: 'APOYO AL TRATAMIENTO', icon: 'img-farmacia.png', color: 'primary' },
            { text: 'OTROS DOCUMENTOS', icon: 'img-aglutinante.png', color: 'primary' },
        ]
    }),
    mounted() {
    },
    methods: {
    }
}
</script>

<style scoped>
.v-card__text,
.v-card__title {
    word-break: normal;
    padding: 0.2rem !important;
    /* maybe !important  */
}

.custom-title {
    background-color: rgba(255, 255, 255, 0.9);
    font: 1.5rem;
}
</style>

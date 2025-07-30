<template>
    <v-btn
        :class="_isSigned? 'firma': ''"
        @click="goReport"
    >
        <v-icon left>{{ icon }}</v-icon>
        {{ title }}
    </v-btn>
</template>

<script>
import { mapState } from 'vuex'

export default {
    data() {
        return {
            icon: 'mdi-file-document-outline',
            title: 'REPORTE',
            signing: false,
        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.topico.atencion.atencion,
            reporteTopico: (state) => state.topico.atencion.reporteTopico,
        }),

        _isSigned() {
            return this.reporteTopico.IsSigned === true
        }
    },

    methods: {
        goReport() {
            window.open(`/topico/reportes/${this.atencion.IdAtencion}/formato`, '_blank')
        },
    }
}
</script>

<style>

</style>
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
            atencion: (state) => state.rehabilitacion.atencion.atencion,
            reporteReh: (state) => state.rehabilitacion.atencion.reporteReh,
        }),

        _isSigned() {
            return this.reporteReh.IsSigned === true
        }
    },

    methods: {
        goReport() {
            window.open(`/rehabilitacion/reportes/${this.atencion.IdAtencion}/formato`, '_blank')
        },
    }
}
</script>

<style>

</style>
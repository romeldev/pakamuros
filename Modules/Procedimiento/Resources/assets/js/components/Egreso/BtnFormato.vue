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
            title: 'Informe',
            signing: false,
        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.procedimiento.atencion.atencion,
            docInformeProcedimiento: (state) => state.procedimiento.atencion.docInformeProcedimiento,
        }),

        _isSigned() {
            return this.docInformeProcedimiento.IsSigned === true
        }
    },

    methods: {
        goReport() {
            window.open(`/reporte/informe-procedimiento/${this.atencion.IdAtencion}`, '_blank')
        },
    }
}
</script>

<style>

</style>
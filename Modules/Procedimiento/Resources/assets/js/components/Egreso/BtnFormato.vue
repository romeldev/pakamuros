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
            orden: (state) => state.procedimiento.orden.orden,
            atencion: (state) => state.procedimiento.orden.atencion,
            docInformeProcedimiento: (state) => state.procedimiento.orden.docInformeProcedimiento,
        }),

        _isSigned() {
            return this.docInformeProcedimiento.IsSigned === true
        }
    },

    methods: {
        goReport() {
            window.open(`/reporte/informe-procedimiento/${this.orden.IdOrden}`, '_blank')
        },
    }
}
</script>

<style>

</style>
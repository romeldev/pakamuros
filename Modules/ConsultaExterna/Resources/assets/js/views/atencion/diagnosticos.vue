<template>
    <Diagnosticos ref="Interconsultas"
        :IdAtencion="atencion.IdAtencion"
        :Diagnosticos="diagnosticos"

        :items="diagnosticos"
        :loading="loading"
        :IdClasificacion="1"

        hide-orden
        show-lab-his
        :customHeaders="headers"
    />
</template>

<script>
import {mapState} from 'vuex'
import Diagnosticos from '@moduleCommon/components/AtencionDiagnostico/Index.vue'

export default {
    components: {
        Diagnosticos,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
        }),
    },

    data() {
        return {
            items: [],
            loading: false,

            headers: [
                { text: 'CIE', value: 'Codigo' },
                { text: 'Descripcion', value: 'Diagnostico' },
                { text: 'Tipo', value: 'SubClasificacionDx' },
                { text: 'Lab(HIS)', value: 'LabConfHIS' },
                { text: 'CPres', value: 'LabConfHIS' },
                { text: 'Grupo', value: 'GrupoHIS' },
                { text: 'SubGrupo', value: 'SubGrupoHIS' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],
        }
    },


    mounted() {
        // this.getData()
    },

    methods: {
        async getData() {
            this.loading = true
            await this.$store.dispatch('externa/atencion/getDiagnosticos')
            this.loading = false
        }
    },
}
</script>

<style>

</style>

<template>
    <Terapias ref="Terapias"
        :IdAtencion="atencion.IdAtencion"
        :IdPaciente="atencion.IdPaciente"
        :IdServicio="atencion.IdServicioIngreso"
        :IdMedico="atencion.IdMedicoIngreso"
        :items="terapias"
        :loading="loading"
        :Diagnosticos="diagnosticos"

        :readMode="!canEdit"
    />
</template>

<script>
import {mapState} from 'vuex'
import Terapias from '@moduleReh/components/OrdenTerapia/Index.vue'

export default {
    components: {
        Terapias,
    },

    data() {
        return {
            loading: false,
        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
            terapias: (state) => state.externa.atencion.terapias,
        }),

        canEdit(){
            const esMedicoIngreso = this.$user().IdMedico && this.$user().IdMedico==this.atencion.IdMedicoIngreso
            return esMedicoIngreso
        },
    },

    mounted() {
        this.getData()
    },

    methods: {
        async getData() {
            this.loading = true
            await this.$store.dispatch('externa/atencion/getTerapias')
            this.loading = false
        }
    },
}
</script>

<style>

</style>

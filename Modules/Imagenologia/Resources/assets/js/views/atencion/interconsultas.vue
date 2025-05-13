<template>
    <Interconsultas ref="Interconsultas"
        :IdAtencion="atencion.IdAtencion"
        :IdPaciente="atencion.IdPaciente"
        :IdServicio="atencion.IdServicioIngreso"
        :IdMedicoSolicitante="atencion.IdMedicoIngreso"
        :IdEspecialidadSolicitante="atencion.IdEspecialidadIngreso"
        :Diagnosticos="diagnosticos"

        :items="interconsultas"
        :loading="loading"

        :readMode="!canEdit"
    />
</template>

<script>
import {mapState} from 'vuex'
import Interconsultas from '@moduleCommon/components/Interconsulta/Index.vue'

export default {
    components: {
        Interconsultas,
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
            interconsultas: (state) => state.externa.atencion.interconsultas,
        }),
        canEdit(){
            const esMedicoIngreso = this.$user().IdMedico && this.$user().IdMedico==this.atencion.IdMedicoIngreso
            return esMedicoIngreso
        },
    },
}
</script>

<style>

</style>

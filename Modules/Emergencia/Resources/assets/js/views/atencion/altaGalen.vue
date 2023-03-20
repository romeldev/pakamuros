<template>
    <div>
        <v-btn @click="openAlta()">Alta</v-btn>
        <AltaForm ref="AltaForm"/>
    </div>
</template>

<script>
import AltaForm from '../../components/Alta/AltaForm.vue'
import { mapState } from 'vuex'

export default {
    components: {
        AltaForm,
    },


    computed: {
         ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,
            paciente: (state) => state.emergencia.atencion.atencion.paciente,
            estancias: (state) => state.emergencia.atencion.estancias,
            diagnosticos: (state) => state.emergencia.atencion.diagnosticos,
        }),
    },

    mounted() {
        this.openAlta()
    },

    methods: {
        openAlta() {
            this.$refs.AltaForm.openForm(this.atencion.IdAtencion)
        }
    }
}
</script>

<style>

</style>

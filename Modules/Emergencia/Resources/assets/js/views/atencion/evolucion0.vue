<template>
    <v-row>
        <v-col cols="12" sm="7" md="8">
            <EvolucionForm ref="EvolucionForm"
                :loading="loading"
                @submited="$refs.EvolucionList.updateItem($event)"
            />
        </v-col>
        <v-col cols="12" sm="5" md="4">
            <EvolucionList ref="EvolucionList"
                @selected="handeSelected"
                @unselected="handeUnselected"
                :loading="loading"
                @click:crud="$refs.EvolucionForm.openForm($event)"
                :evolucionActual="evolucionActual"
            />
        </v-col>
    </v-row>
</template>

<script>

import EvolucionForm from '../../components/Evolucion/EvolucionForm.vue'
import EvolucionList from '../../components/Evolucion/EvolucionList.vue'

import { mapState, mapGetters } from 'vuex'

export default {
    components: {
        EvolucionForm,
        EvolucionList,
    },

    data() {
        return {
            loading: false,
        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,
            evoluciones: (state) => state.emergencia.evolucion.evoluciones,
            evolucion: (state) => state.emergencia.evolucion.evolucion,
            emitEvolucionAction: (state) => state.emergencia.evolucion.emitAction,
        }),

        ...mapGetters({
            estanciaActual: 'emergencia/atencion/GET_ESTANCIA_ACTUAL',
            evolucionActual: 'emergencia/evolucion/GET_EVOLUCION_ACTUAL',
        }),
    },

    watch: {
        evolucion(data) {
            if(data){
                if(data.IdEvolucion == this.evolucionActual.IdEvolucion){
                    this.$refs.EvolucionForm.openForm({action: 'edit', item: data })
                }else {
                    this.$refs.EvolucionForm.openForm({action: 'show', item: data })
                }
            }else {
                this.$refs.EvolucionForm.closeForm()
            }
        },

        emitEvolucionAction(action) {
            if(action=='create'){
                this.$store.commit('emergencia/evolucion/SET_EMIT_ACTION', null)
                this.$refs.EvolucionForm.openForm({action: 'create' })
            }
        }
    },

    mounted() {
        this.getData()
    },

    methods: {
        handeSelected({item, index}) {
            this.$refs.EvolucionForm.openForm({action: 'show', item, index})
        },

        handeUnselected(){
            this.$refs.EvolucionForm.closeForm()
        },

        async getData() {
            this.loading = true
            await this.$store.dispatch('emergencia/evolucion/loadData', this.atencion.IdAtencion)
            this.loading = false

            // seleccionar evolucion para responder interconsulta
            this.selectInterconsultaEvolucion()
        },

        selectInterconsultaEvolucion(){
            const accion = this.$route.query.accion
            if(accion == 'responseInterconsulta'){
                const IdEvolucion = this.$route.query.IdEvolucion
                const index = this.evoluciones.findIndex(evolucion => evolucion.IdEvolucion == IdEvolucion)
                const item = this.evoluciones[index]
                console.log({IdEvolucion, index, item})
                this.$refs.EvolucionList.onSelected(item, index)
                this.$refs.EvolucionForm.selectTab('tab-interconsultas')
            }
        }
    }
}
</script>

<style>

</style>

<template>
    <v-row>
        <v-col cols="12" sm="4">
            <EvolucionItems ref="EvolucionItems"
                :IdAtencion="atencion.IdAtencion"
            />
        </v-col>

        <!-- <v-col cols="12" sm="8">
            <EvolucionItem ref="EvolucionItem"
            />
        </v-col> -->
        <!-- <v-col cols="12" sm="8">
            <EvolucionForm ref="EvolucionForm"
                :loading="loading"
                @submited="updateItem($event)"
            />
        </v-col> -->
    </v-row>
</template>

<script>

import EvolucionForm from '../../components/Evolucion/EvolucionForm.vue'
import EvolucionList from '../../components/Evolucion/EvolucionList.vue'

import EvolucionItems from '../../components/Evolucion/EvolucionItems.vue'
import EvolucionItem from '../../components/Evolucion/EvolucionItem.vue'

import { mapState, mapGetters } from 'vuex'

export default {
    components: {
        EvolucionForm,
        EvolucionList,

        EvolucionItems,
        EvolucionItem,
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
            evoAction: (state) => state.emergencia.evolucion.action,
        }),

        ...mapGetters({
            estanciaActual: 'emergencia/atencion/GET_ESTANCIA_ACTUAL',
            evolucionActual: 'emergencia/evolucion/GET_EVOLUCION_ACTUAL',
        }),
    },

    watch: {
        evoAction(action) {
            this.initForm(action)
        },

    },

    mounted() {
        // this.getData()
        // if(this.evoAction) {
        //     this.$refs.EvolucionForm.openForm({action: this.evoAction, item: this.evolucion })
        // }else {
        //     this.$refs.EvolucionForm.closeForm()
        // }
        // this.initForm(this.evoAction)
    },

    methods: {
        initForm(action) {
            if(action) {
                // console.log('init action:', action)
                // console.log('init evolucion:', this.evolucion)
                this.$refs.EvolucionForm.openForm({action: action, item: this.evolucion })
            }else {
                this.$refs.EvolucionForm.closeForm()
            }
        },

        updateItem({action, item}) {
            console.log('updateItem', {action, item})

            if(action=='create') {
                this.evoluciones.unshift(item)
                this.$store.commit('emergencia/evolucion/SET_ACTION', 'edit')
                this.$store.commit('emergencia/evolucion/SET_EVOLUCION', item)
            }

            if(action=='edit') {
                const index = this.evoluciones.findIndex(evolucion => evolucion.IdEvolucion == item.IdEvolucion)
                this.evoluciones.splice(index, 1, item)
                this.$store.commit('emergencia/evolucion/SET_EVOLUCION', item)
            }

            if(action=='delete') {
                const index = this.evoluciones.findIndex(evolucion => evolucion.IdEvolucion == item.IdEvolucion)
                this.evoluciones.splice(index, 1)
                this.$store.commit('emergencia/evolucion/SET_ACTION', null)
                this.$store.commit('emergencia/evolucion/SET_EVOLUCION', null)
            }
        },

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

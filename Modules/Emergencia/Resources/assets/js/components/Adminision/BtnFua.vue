<template>
    <div>
        <v-menu offset-y v-show="_servicio.GeneraFuaEnCita">
            <template v-slot:activator="{ on, attrs }">
                <v-btn
                    :color="_canGenerar? 'warning': 'info'"
                    dark
                    v-bind="attrs"
                    v-on="on"
                >
                    <v-icon left>mdi-table</v-icon>
                    FUA
                </v-btn>
            </template>
            <v-list dense class="my-0">
                <v-list-item @click="onGenerar()" v-if="_canGenerar">
                    <v-list-item-title>Generar</v-list-item-title>
                </v-list-item>
                <v-list-item @click="onReporte()" v-if="_canReporte">
                    <v-list-item-title>Reporte</v-list-item-title>
                </v-list-item>
                <v-list-item @click="onEliminar()" v-if="_canEliminar">
                    <v-list-item-title>Eliminar</v-list-item-title>
                </v-list-item>
            </v-list>
        </v-menu>

        <FuaForm ref="FuaForm"  @submited="handleFuaForm"/>
    </div>
</template>

<script>
import { mapState } from 'vuex'
import FuaForm from '@moduleSIS/components/Fua/FuaForm.vue'

export default {
    props: {
        form: { type: Object },
    },

    components: {
        FuaForm,
    },

    computed: {
        ...mapState({
            servicios: (state) => state.repo.maestras.servicios,
        }),

        _servicio() {
            return this.servicios.find(x => x.IdServicio == this.form.IdServicioIngreso) || {}
        },

        _canGenerar(){
            return this.form.IdFua == null
        },

        _canEliminar(){
            return this.form.IdFua != null
        },

        _canReporte(){
            return this.form.IdFua != null
        },
    },

    methods: {
        onGenerar() {
            const action = 'create'
            const item = {
                IdAtenciones: [this.form.IdAtencion],
                Manual: true
            }

            this.$refs.FuaForm.open({action, item})
        },

        onEliminar() {
            console.log('onEliminar')
        },

        onReporte() {
            window.open(`/sis/fuas/${this.form.IdFua}/pdf`, '_blank')
        },

        handleFuaForm({action, item}) {
            this.form.IdFua = item.IdFua
        },
    }
}
</script>

<style>

</style>
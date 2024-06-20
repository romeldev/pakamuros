<template>
    <div>
        <v-menu offset-y v-show="_servicio.GeneraFuaEnCita">
            <template v-slot:activator="{ on, attrs }">
                <v-btn
                color="primary"
                dark
                v-bind="attrs"
                v-on="on"
                >
                    FUA
                </v-btn>
            </template>
            <v-list dense class="my-0">
                <v-list-item @click="onGenerar()">
                    <v-list-item-title>Generar</v-list-item-title>
                </v-list-item>
                <v-list-item @click="onEliminar()">
                    <v-list-item-title>Eliminar</v-list-item-title>
                </v-list-item>
                <v-list-item @click="onReporte()">
                    <v-list-item-title>Reporte</v-list-item-title>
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
        }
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
            console.log('onReporte')
        },

        handleFuaForm({action, item}) {
            this.form.IdFua = item.IdFua
        },
    }
}
</script>

<style>

</style>
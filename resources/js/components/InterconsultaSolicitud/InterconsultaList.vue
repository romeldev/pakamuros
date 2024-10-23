<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}


            <v-spacer></v-spacer>
            <v-btn rounded class="ml-3" x-small color="primary"
                @click="openForm('create', null)"
                v-if="!readMode"
            >
                <v-icon small left>mdi-plus</v-icon> Nueva
            </v-btn>
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
                :loading="loading"
            >
                <template v-slot:[`item.FechaSolicitud`]="{ item }" >
                    {{ item.FechaSolicitud | moment('DD/MM/YYYY HH:mm A')}}
                </template>
                <template v-slot:[`item.EstadoItem`]="{ item }" >
                    <v-chip x-small dark outlined
                        :color="item.EstadoItem.color"
                        v-html="item.EstadoItem.text"
                    ></v-chip>
                </template>

                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                            >
                                    <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list>
                            <v-list-item @click="clickCrud('show', item, index )">
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index )">
                                <v-list-item-title>Actualizar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )">
                                <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('click:open-respuesta', item, index )">
                                <v-list-item-title>Respuesta</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('click:open-respuesta', item, index )">
                                <v-list-item-title>Resumen</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>


            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
import {mapState} from 'vuex'

export default {
    props: {
        IdTipoServicio: { type: Number },
        IdEvolucion: { type: Number },
        IdAtencion: { type: Number },
        IdServicio: { type: Number },
        IdPaciente: { type: Number },
        readMode: { type: Boolean, default: false },
    },

    data() {
        return {
            icon: 'mdi-handshake',
            title: 'INTERCONSULTAS',
            loading: false,

            headers: [
                { text: 'ID', value: 'IdInterconsulta' },
                { text: 'Fecha Solicitud', value: 'FechaSolicitud' },
                { text: 'Especialidad Solicitante', value: 'EspecialidadSolicitante' },
                { text: 'Medico Solicitante', value: 'MedicoSolicitante' },
                { text: 'Especialidad Solicitada', value: 'EspecialidadSolicitada' },
                { text: 'Motivo', value: 'MotivoInterconsulta' },
                { text: 'Estado', value: 'EstadoItem' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],
        }
    },


    computed: {
        ...mapState({
            interconsultas: state => state.emergencia.evolucion.interconsultas,
        }),

        items() {
            return this.interconsultas.filter(interconsulta => interconsulta.IdEvolucion == this.IdEvolucion)
        }
    },

    methods: {
        clickCrud(action='create', item=null, index=null){
            this.$emit('click:crud', {action, item, index})
        },

        openForm(action='create', item=null, index=null) {
            if(action=='create') {
                item = {
                    IdEvolucion: this.IdEvolucion,
                    IdAtencion: this.IdAtencion,
                    IdPaciente: this.IdPaciente,
                    IdServicio: this.IdServicio,
                }
            }
            this.$emit('click:crud',{action, item, index})
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    IdAtencion: this.IdAtencion,
                }
                const {data} = await axios.get('/emergencia/interconsultas', {params})
                this.items = data.data

                console.log(this.items)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            if(action=='create'){
                this.interconsultas.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.interconsultas.findIndex(item => item.IdInterconsulta == item.IdInterconsulta && item.IdEvolucion == this.IdEvolucion)
                this.interconsultas.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.interconsultas.findIndex(item => item.IdInterconsulta == item.IdInterconsulta && item.IdEvolucion == this.IdEvolucion)
                this.interconsultas.splice(foundIndex, 1, item)
            }
        },
    }
}
</script>

<style>

</style>

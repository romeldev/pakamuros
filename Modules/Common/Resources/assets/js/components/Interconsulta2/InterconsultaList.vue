<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon size="20" left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-btn small color="primary" class="ml-1"
                icon
                @click="clickCrud()"
                v-if="!readonly"
                title="Nueva Interconsulta"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>
        </v-card-subtitle>
        <v-divider class="ma-0" v-if="items.length"></v-divider>
        <v-card-text class="pa-0" v-if="items.length">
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
                    >{{item.EstadoItem.text}}</v-chip>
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
                        <v-list dense>
                            <v-list-item @click="clickCrud('show', item, index )">
                                <v-list-item-title>
                                            <v-icon small left>mdi-eye</v-icon>
                                            Ver
                                        </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index )" v-if="item.Estado==1 && !readonly">
                                <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="generateTickent(item)">
                                <v-list-item-title class="primary--text">
                                            <v-icon small class="primary--text" left>mdi-ticket-account</v-icon>
                                            Ticket
                                        </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )" v-if="item.Estado==1 && !readonly">
                                <v-list-item-title class="error--text">
                                            <v-icon small class="error--text" left>mdi-delete</v-icon>
                                            Eliminar
                                        </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="generateReport(item)" v-if="item.Estado==2">
                                <v-list-item-title class="warning--text">
                                            <v-icon small class="warning--text" left>mdi-file</v-icon>
                                            Reporte
                                        </v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        readonly: { type: Boolean, default: false },

        IdAtencion: { type: Number },
        IdPaciente: { type: Number },
        IdServicio: { type: Number },
        IdMedicoSolicitante: { type: Number },
        IdEspecialidadSolicitante: { type: Number },

        IdEvolucion: { type: Number },
        IdTipoServicio: { type: Number },

        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
    },

    data() {
        return {
            icon: 'mdi-handshake',
            title: 'INTERCONSULTAS CE',
            apiResource: '/common/interconsultas',

            headers: [
                { text: 'ID', value: 'IdInterconsulta', align: 'center' },
                { text: 'Fecha Registro', value: 'FechaSolicitud', align: 'center' },
                { text: 'Especialidad', value: 'EspecialidadSolicitada' },
                { text: 'Motivo', value: 'MotivoInterconsulta' },
                { text: 'Estado', value: 'EstadoItem', align: 'center' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],
        }
    },

    methods: {

        generateTickent(item) {
            window.open(`/common/interconsultas/${item.IdInterconsulta}/ticket`, '_blank')
        },

        generateReport(item) {
            window.open(`/common/interconsultas/${item.IdInterconsulta}/report`, '_blank')
        },

        clickCrud(action='create', item=null){
            if(action=='create') {
                item = {
                    IdEvolucion: this.IdEvolucion,
                    IdAtencion: this.IdAtencion,
                    IdPaciente: this.IdPaciente,
                    IdServicio: this.IdServicio,
                    IdMedicoSolicitante: this.IdMedicoSolicitante,
                    IdEspecialidadSolicitante: this.IdEspecialidadSolicitante,
                }
            }
            this.$emit('click:crud',{action, item})
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    IdAtencion: this.IdAtencion,
                }
                const {data} = await axios.get(`${this.apiResource}`, {params})
                this.items = data.data
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(item => item.IdInterconsulta == item.IdInterconsulta)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(item => item.IdInterconsulta == item.IdInterconsulta)
                this.items.splice(foundIndex, 1, item)
            }
        },
    }
}
</script>

<style scoped>
    @keyframes heartbeat {
        0% {
            transform: scale(1);
            /* background-color: red; */
        }
        50% {
            transform: scale(1.1);
            /* background-color: yellow; */
        }
        100% {
            transform: scale(1);
            /* background-color: blue; */
        }
    }

    .heartbeat-chip {
        animation: heartbeat 1s infinite;
    }
</style>

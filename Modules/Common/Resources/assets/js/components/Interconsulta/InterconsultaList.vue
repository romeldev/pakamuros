<template>
    <v-card outlined>
        <!-- <pre>{{_props }}</pre> -->
        <v-card-subtitle class="d-flex py-2">
            <v-icon left :size="20">{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <!-- <v-spacer></v-spacer> -->
            <v-btn rounded class="ml-1" small icon color="primary"
                @click="openForm('create', null)"
                v-if="!readMode"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-0">
            <v-data-table dense v-if="items.length > 0"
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

                <template v-slot:[`item.EspecialidadSolicitada`]="{ item }" >
                    {{ item.EspecialidadSolicitada }}
                    <v-chip outlined color="orange" class="ml-3" small
                        :class="{'heartbeat-chip': item.Estado==1}"
                        v-if="item.IdInterconsulta==IdIterconsultaResponder"
                        @click="$emit('click:responder', item)"
                    >Responder</v-chip>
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
                                <v-icon small left>mdi-eye</v-icon>
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index )" v-if="item.Estado==1 && !readMode">
                                <v-icon class="success--text" small left>mdi-pencil</v-icon>
                                <v-list-item-title class="success--text">Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )" v-if="item.Estado==1 && !readMode">
                                <v-icon class="error--text" small left>mdi-delete</v-icon>
                                <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="generaTicket(item)">
                                <v-icon class="primary--text" small left>mdi-printer</v-icon>
                                <v-list-item-title class="primary--text">Ticket</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="generaFormato(item)">
                                <v-icon class="error--text" small left>mdi-file-pdf-box</v-icon>
                                <v-list-item-title class="error--text">Formato</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="generateReport(item)" v-if="item.Estado==2">
                                <v-icon class="warning--text" small left>mdi-file</v-icon>
                                <v-list-item-title class="warning--text">Reporte</v-list-item-title>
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
        readMode: { type: Boolean, default: false },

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
            title: 'INTERCONSULTAS',
            apiResource: '/common/interconsultas',
            // loading: false,
            // items: [],

            headers: [
                { text: 'ID', value: 'IdInterconsulta', align: 'center' },
                { text: 'Fecha Solicitud', value: 'FechaSolicitud', align: 'center' },
                // { text: 'Especialidad Solicitante', value: 'EspecialidadSolicitante' },
                // { text: 'Medico Solicitante', value: 'MedicoSolicitante' },
                { text: 'Especialidad', value: 'EspecialidadSolicitada' },
                { text: 'Motivo', value: 'MotivoInterconsulta' },
                { text: 'Estado', value: 'EstadoItem', align: 'center' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],

            IdIterconsultaResponder: null,
        }
    },

    mounted() {
        this.IdIterconsultaResponder = localStorage.getItem('IdIterconsultaResponder')
    },

    methods: {

        generaTicket(item) {
            window.open(`/common/interconsultas/${item.IdInterconsulta}/ticket`, '_blank')
        },

        generaFormato(item) {
            window.open(`/common/interconsultas/${item.IdInterconsulta}/formato`, '_blank')
        },

        generateReport(item) {
            window.open(`/common/interconsultas/${item.IdInterconsulta}/report`, '_blank')
        },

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
                    IdMedicoSolicitante: this.IdMedicoSolicitante,
                    IdEspecialidadSolicitante: this.IdEspecialidadSolicitante,
                }

                console.log('create interconsulta', item)
            }
            this.$emit('click:crud',{action, item, index})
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

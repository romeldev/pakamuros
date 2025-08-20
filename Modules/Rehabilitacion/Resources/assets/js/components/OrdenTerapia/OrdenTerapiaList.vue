<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon size="20" left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-btn small color="primary" class="ml-1"
                icon
                @click="clickCrud('create', null, null)"
                v-if="!readMode"
                title="Nueva Orden"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>
            <v-spacer></v-spacer>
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
                <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm A') }}
                </template>
                <template v-slot:[`item.EstadoText`]="{ item }" >
                    <v-chip x-small rounded dark :color="colorEstado(item.EstadoText)">
                        {{ item.EstadoText }}
                    </v-chip>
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
                            <v-list-item @click="clickCrud('edit', item, index )" v-if="!readMode">
                                <v-list-item-title class="success--text">
                                    <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                    Editar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )" v-if="!readMode">
                                <v-list-item-title class="error--text">
                                    <v-icon small class="error--text" left>mdi-delete</v-icon>
                                    Eliminar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="printHojaMedico(item)">
                                <v-list-item-title class="primary--text">
                                    <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                    Hoja Médico
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="printTicketMedico(item)">
                                <v-list-item-title class="cyan--text">
                                    <v-icon small class="cyan--text" left>mdi-file</v-icon>
                                    Ticket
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
        readMode: { type: Boolean, default: false },
        IdAtencion: { type: Number },
        IdServicio: { type: Number },
        IdMedico: { type: Number },
        items: { type: Array, default: () => [] },
        loading: { type: Boolean },
    },

    data() {
        return {
            icon: 'mdi-gymnastics',
            title: 'ÓRDENES DE TERAPIA',
            // loading: false,
            apiResource:  '/rehabilitacion/ordenes-terapias',

            headers: [
                { text: 'N° Orden', value: 'IdOrdenTerapia', align: 'center' },
                { text: 'Fecha', value: 'Fecha', align: 'center' },
                { text: 'Terapia', value: 'Terapia', align: 'center' },
                { text: 'Estado', value: 'EstadoText', align: 'center' },
                { text: 'Acciones', value: 'actions', width: 80, align: 'center' },
            ],

            form: new Form({

            })
        }
    },

    mounted() {
        // this.getData()
    },

    methods: {
        clickCrud(action='create', item=null, index=null){
            if(action=='create') {
                item = {
                    IdAtencion: this.IdAtencion,
                    IdServicio: this.IdServicio,
                    IdMedico: this.IdMedico,
                }

                console.log('create', item)
            }
            this.$emit('click:crud', {action, item, index})
        },
        colorEstado(estadoText) {
            switch(estadoText) {
            case 'REGISTRADO': return 'primary'
            case 'FINALIZADO': return 'success'
            case 'CANCELADO': return 'red'
            default: return 'default'
            }
        },
        async getData() {
            try {
                this.loading = true
                const params = {
                    BuscarPor: 'IdAtencion',
                    BuscarTexto: this.IdAtencion
                }
                const {data} = await this.form.get(this.apiResource, {params})
                this.items = data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        openForm(action='create', item=null, index=null) {
            if(action=='create') {
                item = {
                    IdEvolucion: this.IdEvolucion
                }
            }
            this.$emit('click:crud',{action, item, index})
        },

        updateItem({action, item, index}){
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdOrdenTerapia == item.IdOrdenTerapia)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdOrdenTerapia == item.IdOrdenTerapia)
                this.items.splice(foundIndex, 1, item)
            }
        },

        printHojaMedico(item){
            window.open(`/rehabilitacion/ordenes-terapias/${item.IdOrdenTerapia}/hoja-medico`,'_blank');
        },

        printTicketMedico(item){
            window.open(`/rehabilitacion/ordenes-terapias/${item.IdOrdenTerapia}/ticket-medico`,'_blank');
        }
    }
}
</script>

<style>

</style>

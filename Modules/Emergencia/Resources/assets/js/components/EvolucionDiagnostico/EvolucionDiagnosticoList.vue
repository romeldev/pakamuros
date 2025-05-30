<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left size="20">{{ icon }}</v-icon>&nbsp;<b class="mt-1">{{ title }}</b>
            <!-- <v-spacer></v-spacer> -->
            <v-btn class="ml-1" icon small @click="openForm('create', null)" v-if="!readMode">
                <v-icon color="primary">mdi-plus</v-icon>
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
            >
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
                                        <v-list-item @click="openForm('show', item, index )" icon small>
                                            <v-icon small left>mdi-eye</v-icon>
                                            <v-list-item-title>Ver</v-list-item-title>
                                        </v-list-item>
                                        <v-list-item @click="openForm('edit', item, index )" icon small v-if="!readMode">
                                            <v-icon class="success--text" small left>mdi-pencil</v-icon>
                                            <v-list-item-title class="success--text">Editar</v-list-item-title>
                                        </v-list-item>
                                        <v-list-item @click="openForm('delete', item, index )" icon small v-if="!readMode">
                                            <v-icon class="error--text" small left>mdi-delete</v-icon>
                                            <v-list-item-title class="error--text">Eliminar</v-list-item-title>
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
        readMode: { type: Boolean },
        IdClasificacion: { type: Number },
        IdEvolucion: { type: Number },

        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
    },

    data() {
        return {
            icon: 'mdi-loupe',
            title: 'DIAGNÓSTICOS',

            headers: [
                { text: 'Orden', value: 'OrdenDx', align: 'center' },
                { text: 'CIE 10', value: 'Codigo', align: 'center' },
                { text: 'Descripción', value: 'Diagnostico' },
                { text: 'Tipo', value: 'SubClasificacionDx', align: 'center' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],
        }
    },


    methods: {
        openForm(action='create', item=null, index=null) {
            if(action=='create') {
                item = {
                    IdEvolucion: this.IdEvolucion
                }
            }
            console.log('item form', item)
            this.$emit('click:crud',{action, item, index})
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    IdEvolucion: this.IdEvolucion,
                }
                const {data} = await axios.get('/emergencia/evolucion-diagnosticos', {params})
                this.items = data.data
                this.$emit('update:diagnosticos', this.items)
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
                const foundIndex = this.items.findIndex(x => x.IdEvolucionDiagnostico == item.IdEvolucionDiagnostico)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdEvolucionDiagnostico == item.IdEvolucionDiagnostico)
                console.log('foundIndex', foundIndex)
                this.items.splice(foundIndex, 1, item)
            }
        },
    }
}
</script>

<style>

</style>

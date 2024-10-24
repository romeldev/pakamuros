<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}

            <v-spacer></v-spacer>
            <v-btn rounded class="ml-3" x-small color="primary"
                @click="clickCrud('create')"
                v-if="!readMode"
            >
                <v-icon small left>mdi-plus</v-icon> Nuevo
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
                <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm A') }}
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
                                <v-list-item-icon>
                                    <v-icon>mdi-eye</v-icon>
                                </v-list-item-icon>
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index )" v-if="!readMode">
                                <v-list-item-icon>
                                    <v-icon>mdi-pencil</v-icon>
                                </v-list-item-icon>
                                <v-list-item-title>Actualizar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )" v-if="!readMode">
                                <v-list-item-icon>
                                    <v-icon color="error">mdi-delete</v-icon>
                                </v-list-item-icon>
                                <v-list-item-title>Eliminar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="onPrint(item)">
                                <v-list-item-icon>
                                    <v-icon>mdi-printer</v-icon>
                                </v-list-item-icon>
                                <v-list-item-title>Imprimir</v-list-item-title>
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
        IdEmpleado: { type: Number },
        SecuenciaEstancia: { type: Number },
    },

    data() {
        return {
            icon: 'mdi-file-document-arrow-right-outline',
            title: 'SOLICITUDES DE INSUMOS',
            loading: false,
            apiResource: `/enfermeria/solicitudes-insumos`,

            headers: [
                { text: 'ID', value: 'IdSolicitudInsumo' },
                { text: 'Fecha', value: 'Fecha' },
                { text: 'Servicio', value: 'Servicio' },
                { text: 'Responsable', value: 'Empleado' },
                { text: '', value: 'actions' },
            ],

            items: [],
            itemsLoaded: false,

            form: new Form({

            })
        }
    },

    mounted() {
        this.getData()
    },

    methods: {
        clickCrud(action='create', item=null, index=null){
            if(action=='create') {
                item = {
                    IdAtencion: this.IdAtencion,
                    IdEmpleado: this.IdEmpleado,
                    SecuenciaEstancia: this.SecuenciaEstancia,
                }
            }
            this.$emit('click:crud', {action, item, index})
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    IdAtencion: this.IdAtencion
                }
                const {data} = await this.form.get(this.apiResource, {params})
                this.items = data.data
                this.itemsLoaded = true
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
                const foundIndex = this.items.findIndex(x => x.IdSolicitudInsumo == item.IdSolicitudInsumo)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdSolicitudInsumo == item.IdSolicitudInsumo)
                this.items.splice(foundIndex, 1, item)
            }
        },

        onPrint(item){
            window.open(`/enfermeria/solicitudes-insumos/${item.IdSolicitudInsumo}/ticket`,'_blank');
        }
    }
}
</script>

<style>

</style>

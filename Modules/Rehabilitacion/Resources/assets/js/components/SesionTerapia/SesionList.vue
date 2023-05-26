<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}

            <v-spacer></v-spacer>
            <v-btn rounded class="ml-3" x-small color="primary"
                @click="clickTriajeCrud('create')"
                v-if="!readMode && loadedOrder"
            >
                <v-icon small left>mdi-plus</v-icon> Triaje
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
                <template v-slot:[`item.index`]="{ index }" >
                    {{ items.length - index }}
                </template>
                <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm A') }}
                </template>

                <template v-slot:[`item.EstadoItem`]="{ item }" >
                    {{ item.EstadoItem }}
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
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index )" v-if="!readMode">
                                <v-list-item-title>Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )" v-if="!readMode">
                                <v-list-item-title>Eliminar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickTriajeCrud('edit', item, index )" v-if="!readMode">
                                <v-list-item-title>Editar Triaje</v-list-item-title>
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
        IdOrdenTerapia: { type: Number },
        items: { type: Array, default: () => [] },
        loading: { type: Boolean },
        loadedOrder: { type: Boolean, default: false },
    },

    data() {
        return {
            icon: 'mdi-gymnastics',
            title: 'SESIONES',
            apiResource: `/externa/atenciones-terapias`,

            headers: [
                // { text: 'N°', value: 'index' },
                { text: 'ID', value: 'IdSesion' },
                { text: 'Fecha', value: 'Fecha' },
                { text: 'Responable', value: 'Empleado' },
                { text: 'Estado', value: 'EstadoItem' },
                { text: '', value: 'actions', align: 'center', width: 80 },
            ],

            // items: [],
            // loading: false,
        }
    },


    methods: {
        clickTriajeCrud(action='create', item=null, index=null){
            if(action=='create') {
                item = {
                    IdOrdenTerapia: this.IdOrdenTerapia,
                }
            }else {
                item = {
                    IdOrdenTerapia: item.IdOrdenTerapia,
                    IdSesion: item.IdSesion,
                    ...item.SignosVitales,
                }
            }
            this.$emit('click:triaje-crud', {action, item, index})
        },

        clickCrud(action='create', item=null, index=null){
            this.$emit('click:crud', {action, item, index})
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
            // console.log('updateItem', {action, item, index})
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdSesion == item.IdSesion)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdSesion == item.IdSesion)
                this.items.splice(foundIndex, 1, item)
            }
            this.$emit('update:items', this.items)
        },
    }
}
</script>

<style>

</style>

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
                                <v-list-item-title>Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )" v-if="!readMode">
                                <v-list-item-icon>
                                    <v-icon color="error">mdi-delete</v-icon>
                                </v-list-item-icon>
                                <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('clone', item, index )" v-if="!readMode">
                                <v-list-item-icon>
                                    <v-icon>mdi-content-copy</v-icon>
                                </v-list-item-icon>
                                <v-list-item-title>Clonar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'

export default {
    props: {
        IdEvolucion: { type: Number },
        readMode: { type: Boolean, default: false },
    },

    data() {
        return {
            icon: 'mdi-food',
            title: 'DIETAS',
            loading: false,

            headers: [
                { text: 'Codigo', value: 'IdEvolucionDieta' },
                { text: 'TipoRacion', value: 'DietaTipoRacion' },
                { text: 'Dieta/Consistencia', value: 'DietaDescripcion' },
                // { text: 'Estado', value: 'Estado' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],
        }
    },

    computed: {
        ...mapState({
            dietas: state => state.emergencia.evolucion.dietas,
        }),

        items() {
            return this.dietas.filter(dieta => dieta.IdEvolucion == this.IdEvolucion)
        },
    },

    methods: {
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
            if(action=='create'){
                this.dietas.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.dietas.findIndex(item => item.IdDieta == item.IdDieta && item.IdEvolucion == this.IdEvolucion)
                this.dietas.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.dietas.findIndex(item => item.IdDieta == item.IdDieta && item.IdEvolucion == this.IdEvolucion)
                this.dietas.splice(foundIndex, 1, item)
            }
        },

    }
}
</script>

<style>

</style>

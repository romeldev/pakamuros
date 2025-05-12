<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon size="20" left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-btn small color="primary" class="ml-1" 
                icon
                @click="clickCrud('create', null, null)"
                v-if="!readMode /*&& Diagnosticos.length == 0*/"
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
                <!--template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm A') }}
                </template-->

                <template v-slot:[`item.HisLab`]="{ item }" >
                        {{ (item.HisLab.Codigo == LAB_NUMERIC && item.HisLab.Estado == '1' )  ? item.LabNumeric : item.HisLab.Valor}}
                    </template>

                    <template v-slot:[`item.HisLab2`]="{ item }" >
                        {{ (item.HisLab2.Codigo == LAB_NUMERIC && item.HisLab2.Estado == '1')  ? item.Lab2Numeric : item.HisLab2.Valor}}
                    </template>

                    <template v-slot:[`item.HisLab3`]="{ item }" >
                        {{ (item.HisLab3.Codigo == LAB_NUMERIC && item.HisLab3.Estado == '1')  ? item.Lab3Numeric : item.HisLab3.Valor}}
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
        Diagnosticos: { type: Array, default: () => [] },
        IdMedico: { type: Number },
        items: { type: Array, default: () => [] },
    },

    data() {
        return {
            icon: 'mdi-clipboard-list',
            title: 'OTRAS ACTIVIDADES - HIS',
            apiResource:  '/his/otra-actividad',

            headers: [
                { text: 'Código', value: 'Codigo', align: 'center' },
                { text: 'Actividad', value: 'Actividad' },
                { text: 'Tipo Dx', value: 'SubClasificacionDx', align: 'center' },
                { text: 'Lab 1', value: 'HisLab', align: 'center' },
                { text: 'Lab 2', value: 'HisLab2', align: 'center' },
                { text: 'Lab 3', value: 'HisLab3', align: 'center' },
                { text: '', value: 'actions', width: 80, align: 'center' },
            ],

            form: new Form({

            }),

            //items: [],
            loading: false,
            LAB_NUMERIC: 999999,
        }
    },

    mounted() {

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
                const foundIndex = this.items.findIndex(x => x.Id == item.Id)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.Id == item.Id)
                this.items.splice(foundIndex, 1, item)
            }
        },
    }
}
</script>

<style>

</style>

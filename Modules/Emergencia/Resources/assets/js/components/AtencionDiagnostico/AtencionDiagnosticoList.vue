<template>
    <v-card outlined>
        <!-- <pre>{{ _props }}</pre> -->
        <v-card-subtitle class="d-flex py-2">
            {{ title }}
            <!-- EVO: {{IdEvolucion}} -->
            <v-spacer></v-spacer>
            <v-btn rounded class="ml-3" x-small color="primary" @click="openForm('create', null)" v-if="!readMode">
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
                mobile-breakpoint="0"
            >
                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-btn @click="openForm('edit', item, index )" icon small v-if="!readMode">
                        <v-icon small>mdi-pencil</v-icon>
                    </v-btn>
                    <v-btn @click="openForm('delete', item, index )" icon small v-if="!readMode">
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'

export default {
    props: {
        IdAtencion: { type: Number },
        IdClasificacion: { type: Number },
        readMode: { type: Boolean },
    },

    data() {
        return {
            title: 'DIAGNOSTICOS INGRESO',
            loading: false,

            headers: [
                // { text: 'ID', value: 'IdAtencionDiagnostico' },
                { text: 'Orden', value: 'OrdenDx' },
                { text: 'CIE', value: 'Codigo' },
                { text: 'Descripcion', value: 'Diagnostico' },
                { text: 'Tipo', value: 'SubClasificacionDx' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],
        }
    },

    computed: {
        ...mapState({
            diagnosticos: state => state.emergencia.atencion.diagnosticos,
        }),

        items() {
            return this.diagnosticos.filter(diagnostico => diagnostico.IdClasificacionDx==this.IdClasificacion)
        },
    },


    methods: {
        openForm(action='create', item=null, index=null) {
            if(action=='create') {
                item = {
                    IdAtencion: this.IdAtencion,
                    IdClasificacionDx: this.IdClasificacion,
                }
            }
            this.$emit('click:crud',{action, item, index})
        },

        updateItem({action, item, index}){
            if(action=='create'){
                this.diagnosticos.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.diagnosticos.findIndex(x => x.IdAtencionDiagnostico == item.IdAtencionDiagnostico)
                this.diagnosticos.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.diagnosticos.findIndex(x => x.IdAtencionDiagnostico == item.IdAtencionDiagnostico)
                this.diagnosticos.splice(foundIndex, 1, item)
            }
        },
    }
}
</script>

<style>

</style>

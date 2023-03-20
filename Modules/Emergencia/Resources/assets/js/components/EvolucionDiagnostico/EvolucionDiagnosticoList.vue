<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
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
        IdClasificacion: { type: Number },
        IdEvolucion: { type: Number },
        readMode: { type: Boolean },
    },

    data() {
        return {
            icon: 'mdi-emoticon-sick-outline',
            title: 'DIAGNOSTICOS',
            loading: false,

            headers: [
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
            diagnosticos: state => state.emergencia.evolucion.diagnosticos,
        }),

        items() {
            return this.diagnosticos.filter(diagnostico => diagnostico.IdEvolucion == this.IdEvolucion)
        },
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
                this.diagnosticos.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.diagnosticos.findIndex(x => x.IdEvolucionDiagnostico == item.IdEvolucionDiagnostico && item.IdEvolucion == this.IdEvolucion)
                this.diagnosticos.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.diagnosticos.findIndex(x => x.IdEvolucionDiagnostico == item.IdEvolucionDiagnostico && item.IdEvolucion == this.IdEvolucion)
                console.log('foundIndex', foundIndex)
                this.diagnosticos.splice(foundIndex, 1, item)
            }
        },
    }
}
</script>

<style>

</style>

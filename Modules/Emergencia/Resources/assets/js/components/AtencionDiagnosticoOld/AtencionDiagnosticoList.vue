<template>
    <v-card outlined>
        <v-card-subtitle class="pb-0 pt-2 d-flex">
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn rounded x-small color="primary" @click="openForm('create', null)">
                <v-icon small>mdi-plus</v-icon> Nuevo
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
                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-btn @click="openForm('edit', item, index )" icon small>
                        <v-icon small>mdi-pencil</v-icon>
                    </v-btn>
                    <v-btn @click="openForm('delete', item, index )" icon small>
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>

import {mapState} from 'vuex'

export default {
    props: {
        IdAtencion: { type: Number },
        IdClasificacion: { type: Number },
        IdVisitaMedica: { type: Number },
    },

    data() {
        return {
            title: 'DIAGNOSTICOS',
            loading: false,

            headers: [
                { text: 'Tipo', value: 'SubClasificacionDx' },
                { text: 'CIE', value: 'Codigo' },
                { text: 'Descripcion', value: 'Diagnostico' },
                { text: 'Orden', value: 'OrdenDx' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],
        }
    },

    mounted() {
        this.getData()
    },

    computed: {
        ...mapState({
            diagnosticos: (state) => state.emergencia.atencion.diagnosticos,
        }),

        items () {
            return this.diagnosticos
        }
    },

    methods: {

        openForm(action='create', item=null, index=null) {
            this.$emit('click:crud',{action, item, index})
        },

        async getData() {
            this.loading = true
            const diagnosticos =  await this.$store.dispatch('emergencia/atencion/getDiagnosticos')
            this.loading = false
            // try {
            //     this.loading = true
            //     const params = {
            //         IdAtencion: this.IdAtencion,
            //         IdVisitaMedica: this.IdVisitaMedica,
            //     }
            //     const {data} = await axios.get('/emergencia/atencion-diagnosticos', {params})
            //     this.items = data.data
            //     this.$emit('update:diagnosticos', data.data)
            // } catch (error) {
            //     this.$toast('error', error.message)
            // } finally {
            //     this.loading = false
            // }
        },


        updateItem({action, item, index}){
            // console.log({action, item, index})
            // console.log('updateItem', item)
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                this.items.splice(index, 1)
            } else if(action=='edit'){
                this.items.splice(index, 1, item)
            }
        },
    }
}
</script>

<style>

</style>

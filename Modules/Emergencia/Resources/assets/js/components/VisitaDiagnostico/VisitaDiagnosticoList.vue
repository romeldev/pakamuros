<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            {{ title }}
            <!-- V: {{IdVisitaMedica}} -->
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


export default {
    props: {
        IdClasificacion: { type: Number },
        IdVisitaMedica: { type: Number },
        readMode: { type: Boolean },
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

            items: [],
        }
    },


    methods: {

        openForm(action='create', item=null, index=null) {
            if(action=='create') {
                item = {
                    IdVisitaMedica: this.IdVisitaMedica
                }
            }
            console.log('item form', item)
            this.$emit('click:crud',{action, item, index})
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    IdVisitaMedica: this.IdVisitaMedica,
                }
                const {data} = await axios.get('/emergencia/visita-diagnosticos', {params})
                this.items = data.data
                this.$emit('update:diagnosticos', data.data)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },


        updateItem({action, item, index}){
            // console.log({action, item, index})
            // console.log('updateItem', item)
            if(action=='create'){

                console.log('updata list > create', item)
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

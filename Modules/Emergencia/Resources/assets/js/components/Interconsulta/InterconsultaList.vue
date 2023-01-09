<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn rounded class="ml-3" x-small color="primary" @click="openForm('create', null)">
                <v-icon small left>mdi-plus</v-icon> Nueva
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
                <template v-slot:[`item.FechaSolicitud`]="{ item }" >
                    {{ item.FechaSolicitud | moment('DD/MM/YYYY HH:mm A')}}
                </template>
                <template v-slot:[`item.EstadoItem`]="{ item }" >
                    <v-chip small dark
                        :color="item.EstadoItem.color"
                        v-html="item.EstadoItem.text"
                    ></v-chip>
                </template>

                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-btn @click="$emit('click:open-respuesta', {interconsulta: item})" x-small rounded class="info">
                        Responder
                    </v-btn>
                    <v-btn @click="$emit('click:open-atencion', {interconsulta: item})" x-small rounded class="success">
                        Atencion
                    </v-btn>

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


export default {
    props: {
        IdTipoServicio: { type: Number },
        IdAtencion: { type: Number },
        IdEstancia: { type: Number },
    },

    data() {
        return {
            icon: 'mdi-handshake',
            title: 'INTERCONSULTAS',
            loading: false,

            headers: [
                { text: 'ID', value: 'IdInterconsulta' },
                { text: 'Fecha', value: 'FechaSolicitud' },
                { text: 'Estado', value: 'EstadoItem', align: 'center' },
                { text: 'Servicio', value: 'Servicio' },
                { text: 'Medico', value: 'Medico' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],

            loveDialog: false,
        }
    },


    methods: {

        openForm(action='create', item=null, index=null) {
            if(action=='create') {
                item = {
                    IdInterconsulta: null,
                    IdAtencion: this.IdAtencion,
                    IdEstancia: this.IdEstancia,
                    MotivoSolicitud: null,
                    IdServicio: null,
                    IdMedico: null,
                }
            }
            this.$emit('click:crud',{action, item, index})
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    IdAtencion: this.IdAtencion,
                }
                const {data} = await axios.get('/emergencia/interconsultas', {params})
                this.items = data.data
                this.$emit('update:diagnosticos', this.items)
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
                this.items.unshift(item)
            } else if(action=='delete'){
                this.items.splice(index, 1)
            } else if(action=='edit'){
                this.items.splice(index, 1, item)
            }
            this.$emit('update:diagnosticos', this.items)
        },
    }
}
</script>

<style>

</style>

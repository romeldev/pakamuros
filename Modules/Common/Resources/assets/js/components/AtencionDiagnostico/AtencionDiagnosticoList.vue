<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn rounded class="ml-3" x-small color="primary" @click="openForm('create', null)" v-if="!readMode">
                <v-icon small left>mdi-plus</v-icon> Nuevo
            </v-btn>
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense
                :headers="_headers"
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
export default {
    props: {
        readMode: { type: Boolean },
        IdAtencion: { type: Number },
        IdClasificacion: { type: Number },

        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false},

        customHeaders: { type: Array, default: () => [] },
    },

    data() {
        return {
            icon: 'mdi-emoticon-sick-outline',
            title: 'DIAGNOSTICOS',
            headers: [
                { text: 'CIE', value: 'Codigo' },
                { text: 'Descripcion', value: 'Diagnostico' },
                { text: 'Tipo', value: 'SubClasificacionDx' },
                { text: 'Orden', value: 'OrdenDx' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],
        }
    },

    computed: {
        _headers() {
            if( this.customHeaders.length > 0 ){
                return this.customHeaders
            } else {
                return this.headers
            }
        }
    },

    methods: {
        openForm(action='create', item=null, index=null) {
            if(action=='create') {
                item = {
                    IdAtencion: this.IdAtencion
                }
            }
            console.log('item form', item)
            this.$emit('click:crud',{action, item, index})
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    IdAtencion: this.IdAtencion,
                }
                const {data} = await axios.get('/common/atencion-diagnosticos', {params})
                this.items = data.data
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
                const foundIndex = this.items.findIndex(x => x.IdAtencionDiagnostico == item.IdAtencionDiagnostico)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdAtencionDiagnostico == item.IdAtencionDiagnostico)
                console.log('foundIndex', foundIndex)
                this.items.splice(foundIndex, 1, item)
            }
        },
    }
}
</script>

<style>

</style>

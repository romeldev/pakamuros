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

export default {
    props: {
        parentForm: { type: Object },
    },

    data() {
        return {
            title: 'DIAGNOSTICOS',
            loading: false,

            headers: [
                { text: 'CIE', value: 'Codigo' },
                { text: 'Descripcion', value: 'Descripcion' },
                { text: 'Tipo', value: 'SubclasificacionDx' },
                { text: 'Orden', value: 'OrdenDx' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],
        }
    },

    computed: {
        items () {
            return this.parentForm.diagnosticos
        }
    },

    methods: {

        handleBuscadorDiagnostico({item}) {
            this.items.push({
                Codigo: item.Codigo,
                Descripcion: item.Descripcion,
                SubclasificacionDx: null,
                OrdenDx: null,
            })
        },

        openForm(action='create', item=null, index=null) {
            this.$emit('click:crud',{action, item, index})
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

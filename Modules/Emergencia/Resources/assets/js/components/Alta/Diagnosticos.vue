<template>
    <v-card outlined>
        <v-card-subtitle class="pb-0 pt-2">
            {{ title }}
            <v-btn icon small color="primary" @click="openForm('create', null)">
                <v-icon small>mdi-plus</v-icon>
            </v-btn>
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense
                :headers="headers"
                :items="_items"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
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
            <ErrorMessage :message="form.errors.get(formKey)" class="ml-3" />
        </v-card-text>
        <DiagnosticoForm ref="DiagnosticoForm"
            :ordenesDx="ordenesDx"
            :tiposDx="tiposDx"
            @click:submit="handleForm"
        />
    </v-card>
</template>

<script>

import DiagnosticoForm from './DiagnosticoForm.vue'

export default {
    components: {
        DiagnosticoForm
    },

    props: {
        items: { type: Array, default: () => [] },
        ordenesDx: { type: Array, default: () => [] },
        tiposDx: { type: Array, default: () => [] },
        form: { type: Object },
        formKey: { type: String },
    },

    data() {
        return {
            title: 'DIAGNOSTICOS',

            headers: [
                { text: 'Tipo', value: 'SubclasificacionDx' },
                { text: 'CIE', value: 'Codigo' },
                { text: 'Descripcion', value: 'Diagnostico' },
                { text: 'Orden', value: 'OrdenDx' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            // items: [],

            indexEdit: null,
        }
    },

    computed: {
        _items() {
            return this.form[this.formKey]
        }
    },

    methods: {
        openForm(action='create', item=null, index=null) {
            this.$refs.DiagnosticoForm.openForm(action, item, index)
        },

        handleForm({action, item, index}){
            // console.log('handleForm', item)
            let itemsTmp = JSON.parse(JSON.stringify(this._items))
            if(action=='create'){
                const foundItem = itemsTmp.find(x => x.IdDiagnostico == item.IdDiagnostico)
                if(foundItem){
                    this.$toast('warning', `El diagnostico "${item.Diagnostico}" ya fue agregado`)
                    return
                }
                // itemsTmp.unshift(item)

                this._items.unshift(item)
            } else if(action=='delete'){
                // itemsTmp.splice(index, 1)
            } else if(action=='edit'){
                // itemsTmp.splice(index, 1, item)
            }

            // this.form[this.formKey].push()
            this.$refs.DiagnosticoForm.closeForm()
            // this.$emit('update:items', itemsTmp)
        },
    }
}
</script>

<style>

</style>

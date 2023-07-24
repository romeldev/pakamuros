<template>
    <v-card outlined>
        <v-card-subtitle class="pb-0 pt-2">
            {{ title }}
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <BuscadorDiagnostico ref="BuscadorDiagnostico" class="px-3 py-2" @selected="addItem" v-if="!readonly"/>

            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
            >

                <template v-slot:[`item.Diagnostico`]="{ item, index }" >
                    <span>{{ item.Diagnostico }}</span>
                    <v-icon color="error"
                        v-if="form.errors.has(`${formKey}.${index}.IdDiagnostico`)"
                        :title="form.errors.get(`${formKey}.${index}.IdDiagnostico`)"
                    >
                        mdi-alert-circle-outline
                    </v-icon>
                </template>

                <template v-slot:[`item.IdSubClasificacionDx`]="{ item, index }" >
                    <select
                        v-model="item.IdSubClasificacionDx"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formKey}.${index}.IdSubClasificacionDx`)
                        }"
                        :title="form.errors.get(`${formKey}.${index}.IdSubClasificacionDx`) || '' "
                    >
                        <option :value="null">Seleccione</option>
                        <option
                            v-for="(x, key) in tiposDx"
                            :key="key"
                            :value="x.value"
                            v-html="x.text"
                        ></option>
                    </select>
                </template>

                <template v-slot:[`item.IdOrdenDx`]="{ item, index }" >
                    <select
                        v-model="item.IdOrdenDx"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formKey}.${index}.IdOrdenDx`)
                        }"
                        :title="form.errors.get(`${formKey}.${index}.IdOrdenDx`) || '' "
                    >
                        <option :value="null">Seleccione</option>
                        <option
                            v-for="(x, key) in ordenesDx"
                            :key="key"
                            :value="x.value"
                            v-html="x.text"
                        ></option>
                    </select>
                </template>

                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-btn @click="removeItem(item, index )" icon small v-if="!readonly">
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>

            <ErrorMessage
                v-if="form.errors.has(formKey)"
                :message="form.errors.get(formKey)"
            />
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'

export default {
    props: {
        form: { type: Object },
        formKey: { type: String },

        title: { type: String },
        IdClasificacionDx: { type: Number },
        readonly: { type: Boolean },
    },

    data() {
        return {
            headers: [
                { text: 'CIE', value: 'Codigo' },
                { text: 'Descripcion', value: 'Diagnostico' },
                { text: 'Tipo', value: 'IdSubClasificacionDx', align: 'center', width: 120 },
                { text: 'Orden', value: 'IdOrdenDx', align: 'center', width: 120 },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            indexEdit: null,
        }
    },

    computed: {
        items() {
            return this.form[this.formKey]
        },

        ...mapState({
            subclasificacionesDx: state => state.repo.maestras.subclasificacionesDx,
            ordenesDx: state => state.repo.maestras.ordenesDx,
        }),

        tiposDx() {
            return this.subclasificacionesDx.filter(x => x.IdClasificacionDx == this.IdClasificacionDx)
        }
    },

    methods: {
        addItem({item}) {
            const foundItem = this.items.find(x => x.IdDiagnostico == item.IdDiagnostico)
            if(foundItem){
                this.$toast('warning', 'El diagnóstico ya fue agregado')
                return
            }

            this.items.push({
                IdDiagnostico: item.IdDiagnostico,
                Codigo: item.Codigo,
                Diagnostico: item.Descripcion,
                IdSubClasificacionDx: null,
                IdOrdenDx: null,
            })
        },

        removeItem(item, index) {
            this.items.splice(index, 1)
        },

        handleForm({action, item, index}){
            // console.log('handleForm', item)
            let itemsTmp = JSON.parse(JSON.stringify(this.items))
            if(action=='create'){
                const foundItem = itemsTmp.find(x => x.IdDiagnostico == item.IdDiagnostico)
                if(foundItem){
                    this.$toast('warning', `El diagnostico "${item.Diagnostico}" ya fue agregado`)
                    return
                }
                // itemsTmp.unshift(item)

                this.items.unshift(item)
            } else if(action=='delete'){
                // itemsTmp.splice(index, 1)
            } else if(action=='edit'){
                // itemsTmp.splice(index, 1, item)
            }
        },
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;
        text-align-last:center !important;
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 0 0 2px 0!important;
        border-color: red !important
    }
</style>

<template>
    <v-card outlined>
        <v-card-subtitle class="pb-0 pt-2 d-flex">
            {{ title }}
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-card-text class="pa-0">

            <BuscadorDiagnostico ref="BuscadorDiagnostico" class="px-3 py-2" @selected="addItem" />

            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
                :loading="loading"
            >

                <template v-slot:[`item.Diagnostico`]="{ item, index }" >
                    <span>{{ item.Diagnostico }}</span>
                    <v-icon color="error"
                        v-if="form.errors.has(`diagnosticos.${index}.IdDiagnostico`)"
                        :title="form.errors.get(`diagnosticos.${index}.IdDiagnostico`)"
                    >
                        mdi-alert-circle-outline
                    </v-icon>
                </template>

                <template v-slot:[`item.IdSubclasificacionDx`]="{ item, index }" >
                    <select
                        v-model="item.IdSubclasificacionDx"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`diagnosticos.${index}.IdSubclasificacionDx`)
                        }"
                        :title="form.errors.get(`diagnosticos.${index}.IdSubclasificacionDx`) || '' "
                    >
                        <option :value="null">Seleccione</option>
                        <option
                            v-for="(x, key) in subclasificacionesDx"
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
                            'input-invalid': form.errors.has(`diagnosticos.${index}.IdOrdenDx`)
                        }"
                        :title="form.errors.get(`diagnosticos.${index}.IdOrdenDx`) || '' "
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
                    <v-btn @click="removeItem(item, index )" icon small>
                        <v-icon color="error" small>mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>

            <ErrorMessage class="ml-3"
                v-if="form.errors.has('diagnosticos')"
                :message="form.errors.get('diagnosticos')"
            />
        </v-card-text>
    </v-card>
</template>

<script>

export default {
    props: {
        form: { type: Object },
        ordenesDx: { type: Array, default: () => [] },
        subclasificacionesDx: { type: Array, default: () => [] },
        title: { type: String, default: 'DIAGNÓSTICOS' },
        readonly: { type: Boolean },
        clearable: { type: Boolean },
    },

    data() {
        return {
            loading: false,

            headers: [
                { text: 'CIE 10', value: 'CodigoDiagnostico' },
                { text: 'Descripción', value: 'Diagnostico' },
                { text: 'Tipo', value: 'IdSubclasificacionDx', align: 'center', width: 120 },
                { text: 'Orden', value: 'IdOrdenDx', align: 'center', width: 120 },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],
        }
    },

    mounted() {
    },

    computed: {
        items () {
            return this.form.diagnosticos
        }
    },

    methods: {

        addItem({item}) {
            const foundItem = this.items.find(x => x.IdDiagnostico == item.IdDiagnostico)
            if(foundItem){
                this.$toast('warning', 'El diagnóstico ya fue agregado')
                return
            }

            // si es el primer diagnostico agregar la subclasificacion y orden por defecto
            let IdSubclasificacionDx = null
            let IdOrdenDx = null
            if(this.items.length == 0){
                const tipo = this.subclasificacionesDx.find(x => x.text==='Definitivo')
                const orden = this.ordenesDx.find(x => x.text==='Principal')
                IdSubclasificacionDx = tipo? tipo.value: null
                IdOrdenDx = orden? orden.value: null
            }else {
                const orden = this.ordenesDx.find(x => x.text==='Secundario')
                IdOrdenDx = orden? orden.value: null
            }

            this.items.push({
                IdDiagnostico: item.IdDiagnostico,
                CodigoDiagnostico: item.Codigo,
                Diagnostico: item.Descripcion,
                IdSubclasificacionDx: this.form.TipoAtencion==1? IdSubclasificacionDx: null,
                IdOrdenDx: IdOrdenDx,
            })
        },

        removeItem(item, index) {
            this.items.splice(index, 1)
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

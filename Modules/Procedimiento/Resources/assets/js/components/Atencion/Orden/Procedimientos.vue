<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>PROCEDIMIENTOS</b>
            <!--v-btn x-small rounded class="primary ml-3" v-if="!readonly" @click="openBuscarMedicamento()">
                <v-icon left x-small>mdi-magnify</v-icon><span class="ml-n2">Buscar</span>
            </v-btn-->
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense
                :headers="headers"
                :items="form.Procedimientos"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
            >

                <template v-slot:[`item.CantidadSolicitada`]="{ item, index }" >
                    <input type="number"
                        :readonly="readonly"
                        v-model="item.CantidadSolicitada"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Procedimientos.${index}.CantidadSolicitada`)
                        }"
                        :title="form.errors.get(`Procedimientos.${index}.CantidadSolicitada`) || '' "
                    >
                </template>
                <template v-slot:[`item.IdDiagnostico`]="{ item, index }" >
                    <select
                        :disabled="readonly"
                        v-model="item.IdDiagnostico"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Procedimientos.${index}.IdDiagnostico`)
                        }"
                        :title="form.errors.get(`Procedimientos.${index}.IdDiagnostico`) || '' "
                    >
                        <option
                            v-for="(x, key) in form.Diagnosticos"
                            :key="key"
                            :value="x.IdDiagnostico"
                            v-html="x.Codigo"
                            :title="x.Descripcion"
                        ></option>
                    </select>
                </template>
                <template v-slot:[`item.actions`]="{ item }" >
                    <v-btn @click="removeItem(item)" icon x-small :disabled="readonly">
                        <v-icon color="error">mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>

        <BuscarMedicamento
            ref="BuscarMedicamento"
            @click:select="handleBuscarMedicamento"
            :closeAfterSelect="false"
        />
    </v-card>
</template>

<script>
import BuscarMedicamento from './BuscarMedicamento.vue'
export default {
    components: {
        BuscarMedicamento
    },

    props: {
        form: {
            type: Object,
            required: true
        },

        unidadesTiempo: {
            type: Array,
            default: () => []
        },
        readonly: { type: Boolean },
        clearable: { type: Boolean },
    },

    data() {
        return {
            headers: [
                { text: 'Código', value: 'Codigo', align: 'center' },
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'DX', value: 'IdDiagnostico', width: 80, align: 'center' },
                { text: 'Cantidad', value: 'CantidadSolicitada', width: 80, align: 'center' },
                { text: 'Acciones', value: 'actions', width: 60, align: 'center' }
            ],
        }
    },

    methods: {
        openBuscarMedicamento(){
            this.$refs.BuscarMedicamento.open()
        },

        handleBuscarMedicamento({item}) {
            const itemFound = this.form.Procedimientos.find(x => x.Codigo === item.Codigo)

            if(itemFound) {
                this.$toast('warning', `El procedimiento <b>${itemFound.Codigo}</b> ya está agregado.`)
                return
            }

            this.form.Procedimientos.push({
                IdProducto: item.IdProducto,
                Codigo: item.Codigo,
                Descripcion: item.Descripcion,
                CantidadSolicitada: item.CantidadSolicitada,
                IdDiagnostico: item.IdDiagnostico,
            })

        },

        removeItem(item) {
            const index = this.form.Procedimientos.findIndex(x => x.Codigo === item.Codigo)
            this.form.Procedimientos.splice(index, 1)
        }
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;

        text-align-last:center !important;

        background: rgb(211, 211, 211);
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 1px !important;
        border-color: red !important
    }
</style>

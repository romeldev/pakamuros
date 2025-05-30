<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>{{ title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-2">
            <v-row dense v-show="!readonly">
                <v-col cols="12" md="3">
                    <v-select dense outlined
                        :items="ordenesDx"
                        label="Orden"
                        v-model="formCrud.Orden"
                        hide-details="auto"
                        :error="formCrud.errors.has('Orden')"
                        :error-messages="formCrud.errors.get('Orden')"
                        return-object
                    ></v-select>
                </v-col>
                <v-col cols="12" md="6">
                    <select-dx
                        clearable
                        return-object
                        v-model="formCrud.Diagnostico"
                        :error="formCrud.errors.has('Diagnostico')"
                        :error-messages="formCrud.errors.get('Diagnostico')"
                        ref="SelectDx"
                    ></select-dx>
                </v-col>
                
                <v-col cols="12" md="3">
                    <v-select dense outlined
                        :items="_subClasificacionesDx"
                        label="Tipo"
                        v-model="formCrud.Tipo"
                        hide-details="auto"
                        :error="formCrud.errors.has('Tipo')"
                        :error-messages="formCrud.errors.get('Tipo')"
                        class="my-custom-select"
                        return-object
                    >
                        <template #append-outer>
                            <v-btn small style="width: 28px; height: 28px; margin-top: 6px;" fab color="primary" dark @click="addItem()">
                                <v-icon>mdi-plus</v-icon>
                            </v-btn>
                        </template>
                    </v-select>
                </v-col>
                <v-col cols="12">
                    <v-data-table dense
                        :headers="headers"
                        :items="items"
                        hide-default-footer
                        disable-pagination
                        disable-filtering
                        disable-sort
                        class="elevation-2 rounded"
                    >
                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-btn icon small @click="removeItem(item)" v-if="!readonly">
                                <v-icon color="error" small>mdi-delete</v-icon>
                            </v-btn>
                        </template>
                    </v-data-table>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex';
import SelectDx from '@moduleCommon/components/Select/SelectDx.vue'
export default {
    components: {
        SelectDx
    },
    props: {
        form: { type: Object },
        formKey: { type: String },
        IdClasificacionDx: { type: Number, default: 2 }, // 2 = Ingreso hosp emer
        readonly: { type: Boolean, default: false },
    },

    data() {
        return {
            title: 'DIAGNÓSTICOS DE INGRESO',

            headers: [
                { text: 'Orden', value: 'Orden', width: '100' },
                { text: 'CIE 10', value: 'Codigo', align: 'center', width: '100' },
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'Tipo', value: 'Tipo', align: 'center', width: '100' },
                { text: 'Acciones', value: 'actions', align: 'center', width: '60' },
            ],

            // items: [],

            formCrud: new Form({
                Orden: null,
                Tipo: null,
                Diagnostico: null,
            })
        }
    },

    computed: {
        ...mapState({
            ordenesDx: state => state.repo.maestras.ordenesDx || [],
            subClasificacionesDx: state => state.repo.maestras.subclasificacionesDx || [],
        }),

        _subClasificacionesDx() {
            return this.subClasificacionesDx.filter(item => item.IdClasificacionDx === this.IdClasificacionDx);
        },

        items() {
            return this.form[this.formKey] || []
        }
    },

    methods: {
        resetInputs() {
            this.formCrud.reset()
            this.formCrud.clear()
        },

        removeItem(item) {
            const index = this.items.findIndex(i => i.Codigo === item.Codigo)
            this.items.splice(index, 1)
        },

        addItem() {
            if(!this.validateForm()) return
            this.items.push({
                IdDiagnostico: this.formCrud.Diagnostico.IdDiagnostico,
                Codigo: this.formCrud.Diagnostico.Codigo,
                Descripcion: this.formCrud.Diagnostico.Descripcion,
                IdOrden: this.formCrud.Orden.value,
                Orden: this.formCrud.Orden.text,
                IdTipo: this.formCrud.Tipo.value,
                Tipo: this.formCrud.Tipo.text,
            })

            this.$toast('info', 'Diagnostico agregado!')
            this.formCrud.reset()

            if(this.items.length) {
                this.formCrud.Orden = this.ordenesDx.find(item => item.value === 2)
                this.$refs.SelectDx.initFocus()
            }
        },

        validateForm() {
            this.formCrud.clear()
            if(this.formCrud.Tipo == null) {
                this.formCrud.errors.set('Tipo', 'Seleccione el tipo');
            }

            if(this.formCrud.Orden == null || this.formCrud.Orden === '') {
                this.formCrud.errors.set('Orden', 'Seleccione el orden');
            }

            if(this.formCrud.Diagnostico == null) {
                this.formCrud.errors.set('Diagnostico', 'Seleccione un diagnóstico');
            }else {
                if(this.items.find(item => item.Codigo === this.formCrud.Diagnostico.Codigo)) {
                    this.formCrud.errors.set('Diagnostico', 'El diagnóstico ya fue agregado');
                }
            }
            return this.formCrud.errors.any()===false
        },
    }
}
</script>

<style scoped>
    .my-custom-select >>> .v-input__append-outer {
        margin-top: 0 !important;
    }
</style>

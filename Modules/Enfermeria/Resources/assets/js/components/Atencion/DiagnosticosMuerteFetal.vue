<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>{{ title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-0">

            <v-row class="ma-0" v-show="!readonly">
                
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
                        :items="ordenesDx"
                        label="Orden"
                        v-model="formCrud.Orden"
                        hide-details="auto"
                        :error="formCrud.errors.has('Orden')"
                        :error-messages="formCrud.errors.get('Orden')"
                        return-object
                    ></v-select>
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
                            <v-btn icon color="primary" @click="addItem()">
                                <v-icon>mdi-plus</v-icon>
                            </v-btn>
                        </template>
                    </v-select>
                </v-col>
            </v-row>
            <v-data-table dense
                :headers="headers"
                :items="items"
                hide-default-footer
                disable-pagination
                disable-filtering
                disable-sort
            >
                <template v-slot:[`item.actions`]="{ item }" >
                    <v-btn icon small @click="removeItem(item)" v-if="!readonly">
                        <v-icon>mdi-delete-outline</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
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
            title: 'DIAGNÓSTICOS DE MUERTE FETAL',

            headers: [
                { text: 'TIPO', value: 'Tipo', align: 'center', width: '100' },
                { text: 'CIE', value: 'Codigo', align: 'center', width: '100' },
                { text: 'DESCRIPCIÓN', value: 'Descripcion' },
                { text: 'ORDEN', value: 'Orden', width: '100' },
                
                { text: '', value: 'actions', align: 'center', width: '60' },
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
            return this.subClasificacionesDx.filter(item => item.IdSubclasificacionDx === 306 || item.IdSubclasificacionDx === 307);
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
                IdOrdenDx: this.formCrud.Orden.value,
                Orden: this.formCrud.Orden.text,
                IdSubclasificacionDx: this.formCrud.Tipo.value,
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

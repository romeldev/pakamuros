<template>
    <v-card>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-text-field dense solo
                        placeholder="Codigo diagnosticos"
                        v-model="CodigoDx"
                        hide-details="auto"
                        :error-messages="CodigoDxError"
                        append-icon="mdi-magnify"
                        @click:append="$refs.BuscarDiagnostico.openForm()"
                        @keyup.enter="buscarDxPorCodigo()"
                        :loading="buscandoDx"
                        :readonly="buscandoDx"
                    ></v-text-field>
                </v-col>

                <v-col cols="12">
                    <v-data-table dense
                        :headers="headers"
                        :items="form.diagnosticos"
                        disable-filtering
                        disable-pagination
                        disable-sort
                        hide-default-footer
                    >

                        <template v-slot:[`item.Diagnostico`]="{ item, index }" >
                            <span
                                :class="{
                                    'input-invalid': form.errors.has(`diagnosticos.${index}.IdDiagnostico`)
                                }"
                                :title="form.errors.get(`diagnosticos.${index}.IdDiagnostico`) || '' "
                                v-html="item.Diagnostico"
                            ></span>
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
                                <option :value="null">Select</option>
                                <option
                                    v-for="(x, key) in subclasificacionesDx"
                                    :key="key"
                                    :value="x.value"
                                    v-html="x.text"
                                ></option>
                            </select>
                        </template>

                        <template v-slot:[`item.actions`]="{ item, index }" >
                            <v-btn @click="removeItem(item, index )" icon small>
                                <v-icon small>mdi-delete</v-icon>
                            </v-btn>
                        </template>

                    </v-data-table>
                    <error-message :message="form.errors.get(`diagnosticos`)"></error-message>
                </v-col>
            </v-row>
        </v-card-text>

        <!-- <BuscarDiagnostico ref="BuscarDiagnostico" @click:select="handleSelectDiagnostico" /> -->
        <DiagnosticoForm ref="DiagnosticoForm" @click:select="handleSelectDiagnostico" />
    </v-card>
</template>

<script>

import DiagnosticoForm from './DiagnosticoForm.vue'

export default {
    components: {
        DiagnosticoForm
    },
    props: {
        subclasificacionesDx: { type: Array, default: () => [] },
        diagnosticos: { type: Array, default: () => [] },
        form: { type: Object },
    },

    data() {
        return {
            headers: [
                { value: 'CodigoDiagnostico', text: 'CODIGO' },
                { value: 'Diagnostico', text: 'DIAGNOSTICO' },
                { value: 'IdSubclasificacionDx', text: 'TIPO', align: 'center', width: 120 },
                { value: 'actions', text: '' },
            ],

            CodigoDx: null,
            CodigoDxError: null,
            buscandoDx: false,
            items: [],
        }
    },

    computed: {
        _Diagnostico() {
            return null
        },
    },

    methods: {

        async buscarDxPorCodigo() {
            try {
                this.CodigoDxError = null
                this.buscandoDx = true
                const data = await this.$store.dispatch('repo/main/diagnosticoPorCodigo', { Codigo: this.CodigoDx })
                if(data){
                    this.addItem({
                        IdDiagnostico: data.IdDiagnostico,
                        Diagnostico: data.Descripcion,
                        IdSubclasificacionDx: null,
                        CodigoDiagnostico: data.CodigoCIE10,
                    })
                }else{
                    this.$toast('warning', 'El diagnostico no existe')
                }
            } catch (error) {
                if(error.response && error.response.status==422){
                    const errors = error.response.data.errors
                    if( 'Codigo' in errors  ){
                        this.CodigoDxError = errors.Codigo
                    }
                }else{
                    this.$toast('error', error.message)
                }
            } finally {
                this.buscandoDx = false
            }
        },

        handleSelectDiagnostico(data) {
            const add = this.addItem({
                IdDiagnostico: data.IdDiagnostico,
                Diagnostico: data.Descripcion,
                IdSubclasificacionDx: null,
                CodigoDiagnostico: data.CodigoCIE10,
            })

            if(add){
                this.$refs.BuscarDiagnostico.closeForm()
            }
        },

        removeItem(item, index){
            this.form.diagnosticos.splice(index, 1)
        },

        addItem(item){
            console.log('addItem', this.form)
            const foundItem = this.form.diagnosticos.find(x => x.IdDiagnostico == item.IdDiagnostico)
            console.log('addItem end')

            if(foundItem) {
                this.$toast('warning', 'El diagnostico ya fue agregado.')
                return false
            }

            this.form.diagnosticos.push(item)
            this.CodigoDx = null
            return true
        }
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

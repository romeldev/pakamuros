<template>
    <v-card outlined>
        <v-card-title class="d-flex">
            DIAGNOSTICOS
            <v-spacer></v-spacer>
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
        </v-card-title>
        <v-card-text>
            <v-data-table dense
                :headers="headers"
                :items="_diagnosticos"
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
        </v-card-text>

        <BuscarDiagnostico ref="BuscarDiagnostico" @click:select="handleSelectDiagnostico" />
    </v-card>
</template>

<script>

export default {
    props: {
        form: { type: Object },
        subclasificacionesDx: { type: Array, default: () => [] },
        Tipo: { type: Number },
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
        }
    },

    computed: {
        _diagnosticos() {
            return this.form.diagnosticos.filter(x => x.Tipo == this.Tipo)
        }
    },

    methods: {

        async buscarDxPorCodigo() {
            try {
                this.CodigoDxError = null
                this.buscandoDx = true
                const data = await this.$store.dispatch('repo/main/diagnosticoPorCodigo', { Codigo: this.CodigoDx })
                if(data){
                    this.handleSelectDiagnostico(data)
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
                Tipo: this.Tipo,
            })

            if(add){
                this.$refs.BuscarDiagnostico.closeForm()
            }
        },

        removeItem(item, index){
            const deleteIndex = this.form.diagnosticos.findIndex(x => x.IdDiagnostico == item.IdDiagnostico && x.Tipo == this.Tipo)
            this.form.diagnosticos.splice(deleteIndex, 1)
        },

        addItem(item){
            const foundItem = this.form.diagnosticos.find(x => x.IdDiagnostico == item.IdDiagnostico && x.Tipo == this.Tipo)

            if(foundItem) {
                this.$toast('warning', 'El diagnostico ya fue agregado.')
                return false
            }

            this.form.diagnosticos.push(item)

            this.CodigoDx = null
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

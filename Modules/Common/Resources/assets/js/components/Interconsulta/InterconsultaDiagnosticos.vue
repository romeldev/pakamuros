<template>
    <v-card outlined>
        <v-card-text class="pa-0">

            <BuscadorDiagnostico ref="BuscadorDiagnostico" @selected="handleSelectDiagnostico" v-if="!readonly"  class="ma-3"/>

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
                            'input-invalid': form.errors.has(`Diagnosticos.${index}.IdDiagnostico`)
                        }"
                        :title="form.errors.get(`Diagnosticos.${index}.IdDiagnostico`) || '' "
                        v-html="item.Diagnostico"
                    ></span>
                </template>

                <template v-slot:[`item.IdSubclasificacionDx`]="{ item, index }" >
                    <select
                        v-model="item.IdSubclasificacionDx"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Diagnosticos.${index}.IdSubclasificacionDx`)
                        }"
                        :title="form.errors.get(`Diagnosticos.${index}.IdSubclasificacionDx`) || '' "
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
                    <v-btn @click="removeItem(item, index )" icon small :disabled="readonly">
                        <v-icon color="error" small>mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>

            <error-message :message="form.errors.get(`Diagnosticos`)"></error-message>
        </v-card-text>
    </v-card>
</template>

<script>

export default {
    props: {
        form: { type: Object },
        subclasificacionesDx: { type: Array, default: () => [] },
        Tipo: { type: Number },
        readonly: { type: Boolean },
        clearable: { type: Boolean },
    },

    data() {
        return {
            headers: [
                { value: 'CodigoDiagnostico', text: 'CIE 10', align: 'center', },
                { value: 'Diagnostico', text: 'Descripción' },
                { value: 'Tipo', text: 'Tipo', align: 'center', width: 120 },
                { value: 'actions', text: 'Acciones', align: 'center', },
            ],
        }
    },

    computed: {
        _diagnosticos() {
            return this.form.Diagnosticos.filter(x => x.Tipo == this.Tipo)
        }
    },

    methods: {

        handleSelectDiagnostico({item}) {
            const add = this.addItem({
                IdDiagnostico: item.IdDiagnostico,
                Diagnostico: item.Descripcion,
                IdSubclasificacionDx: null,
                CodigoDiagnostico: item.Codigo,
                Tipo: this.Tipo,
            })
        },

        removeItem(item, index){
            const deleteIndex = this.form.Diagnosticos.findIndex(x => x.IdDiagnostico == item.IdDiagnostico && x.Tipo == this.Tipo)
            this.form.Diagnosticos.splice(deleteIndex, 1)
        },

        addItem(item){
            const foundItem = this.form.Diagnosticos.find(x => x.IdDiagnostico == item.IdDiagnostico && x.Tipo == this.Tipo)

            if(foundItem) {
                this.$toast('warning', 'El diagnóstico ya fue agregado.')
                return false
            }

            this.form.Diagnosticos.push(item)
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

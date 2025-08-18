<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <span class="font-weight-bold mr-3">
                {{ title }}
            </span>

            <BuscarDiagnosticoDialog ref="BuscarDiagnosticoDialog" @select="handleBuscarDiagnostico"
                :close-after-select="false" v-if="!readonly" />
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <div style="height: 90px; overflow-y: auto;">
                <v-data-table dense :headers="headers" :items="items" disable-filtering disable-sort disable-pagination
                    hide-default-footer>
                    <template v-slot:[`item.actions`]="{ item }">
                        <v-btn icon small @click="removeItem(item)" v-if="!readonly">
                            <v-icon small>mdi-delete</v-icon>
                        </v-btn>
                    </template>
                    <template v-slot:[`item.FechaAntecedente`]="{ item, index }">
                        <input v-model="item.FechaAntecedente" type="date" :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formKey}.${index}.FechaAntecedente`)
                        }" :readonly="readonly" placeholder="Establecimiento" />
                    </template>
                    <template v-slot:[`item.MedicacionActual`]="{ item, index }">
                        <input v-model="item.MedicacionActual" type="text" :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formKey}.${index}.MedicacionActual`)
                        }" :readonly="readonly" placeholder="Medicación Actual" />
                    </template>

                </v-data-table>
            </div>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        title: {
            type: String,
            default: 'DIAGNÓSTICOS'
        },

        form: {
            type: Object,
            required: true
        },

        formKey: {
            type: String,
            required: true
        },

        readonly: {
            type: Boolean,
            default: false
        }
    },

    data() {
        return {

            headers: [
                { text: 'Código', value: 'Codigo', width: 100 },
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'Fecha A.', value: 'FechaAntecedente' },
                { text: 'Medicación Actual.', value: 'MedicacionActual' },
                { text: '', value: 'actions', width: 50 }
            ],
        }
    },

    computed: {
        items() {
            return this.form[this.formKey]
        },

        procedimientos() {
            return this.form.Procedimientos
        }
    },

    methods: {
        handleBuscarDiagnostico(data) {
            this.addItem(data)
        },

        addItem(item) {
            const foundItem = this.items.find(i => i.IdDiagnostico === item.IdDiagnostico)

            if (foundItem) {
                this.$toast('warning', `El diagnóstico ${item.Codigo} ya ha sido agregado`)
                return
            }

            this.items.push({
                IdDiagnostico: item.IdDiagnostico,
                Codigo: item.Codigo,
                Descripcion: item.Descripcion
            })
        },

        removeItem(item) {
            // valida que el diagnostico no se este usando en las cirugias
            const foundProcedimientos = this.procedimientos.filter(i => i.IdDiagnostico === item.IdDiagnostico)
            if (foundProcedimientos.length) {
                const codigos = foundProcedimientos.map(x => x.Codigo).join(', ')
                this.$toast('warning', `El diagnóstico ${item.Codigo} no puede ser eliminado porque está siendo usado el los procedimientos (${codigos})`)
                return
            }

            const index = this.items.findIndex(x => x.IdDiagnostico === item.IdDiagnostico)
            this.items.splice(index, 1)
        },
    }
}
</script>

<style></style>
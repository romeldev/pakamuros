<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2 mb-n2">
            {{ title }}
            <BuscarDiagnosticoDialog
                ref="BuscarDiagnosticoDialog"
                @select="handleBuscarDiagnostico"
                :close-after-select="false"
                v-if="!readonly"
            />
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table
                dense
                :headers="headers"
                :items="items"
                disable-filtering
                disable-sort
                disable-pagination
                hide-default-footer
            >
                <template v-slot:[`item.Tipo`]="{ item, index }" >
                    <select v-model="item.Tipo"
                        :class="{
                            'input-cell': true,
                            // 'input-invalid': form.errors.has(`detalles.Diagnosticos.${index}.Tipo`)
                        }"
                        :disabled="readonly"
                    >
                        <option v-for="(item, key) in tiposDx"
                            :key="key"
                            :value="item.value"
                        >
                            {{ item.text }}
                        </option>
                    </select>
                </template>
                <template v-slot:[`item.actions`]="{ item }" >
                    <v-btn icon small @click="removeItem(item)" :disabled="readonly">
                        <v-icon color="error" small>mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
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
                { text: 'Código', value: 'Codigo', width: 70, align: 'center' },
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'Tipo', value: 'Tipo', width: 120, align: 'center' },
                { text: 'Acciones', value: 'actions', width: 50, align: 'center' }
            ],

            tiposDx: [
                { text: 'Presuntivo', value: 'Presuntivo' },
                { text: 'Definitivo', value: 'Definitivo' },
                { text: 'Repetido', value: 'Repetido' },
            ]
        }
    },

    computed: {
        items() {
            return this.form[this.formKey]
        }
    },

    methods: {
        handleBuscarDiagnostico(data) {
            this.addItem(data)
        },

        addItem(item) {
            // Validar si el código es null o vacío
            if (!item.Codigo) {
                this.$toast('warning', 'El Diagnóstico debe tener CÓDIGO.');
                return; // Detener la ejecución si el código es inválido
            }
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
            console.log('Diagnóstico agregado:', this.items)
        },

        removeItem(item) {
            const index = this.items.findIndex(x => x.IdDiagnostico === item.IdDiagnostico)
            if (index !== -1) {
                this.items.splice(index, 1)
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
    background-color: #f1f1f1a9;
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

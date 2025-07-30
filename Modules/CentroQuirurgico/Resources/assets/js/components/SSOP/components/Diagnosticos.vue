<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <span class="font-weight-bold mr-3">
                {{ title }}
            </span>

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
                <template v-slot:[`item.actions`]="{ item }" >
                    <v-btn icon small @click="removeItem(item)" :disabled="readonly">
                        <v-icon small color="error">mdi-delete</v-icon>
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
                { text: 'Código', value: 'CodigoCIE10', width: 100 , align: 'center'},
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'Acciones', value: 'actions', width: 50, align: 'center' }
            ],
        }
    },

    computed: {
        items() {
         //   console.log('Items:', this.form[this.formKey])
            return this.form[this.formKey]
        },
    },

    methods: {
        handleBuscarDiagnostico(data) {
            this.addItem(data)
        },

        addItem(item) {
            const foundItem = this.items.find(i => i.IdDiagnostico === item.IdDiagnostico)

            if(foundItem) {
                this.$toast('warning', `El diagnóstico ${item.CodigoCIE10} ya ha sido agregado`)
                return
            }

            this.items.push({
                IdDiagnostico: item.IdDiagnostico,
                CodigoCIE10: item.CodigoCIE10,
                Descripcion: item.Descripcion
            })
        },

        removeItem(item) {
            // valida que el diagnostico no se este usando en las cirugias
            const procedimientos = this.form.Procedimientos.filter(i => i.IdDiagnostico === item.IdDiagnostico)
            if(procedimientos.length) {
                const codigos = procedimientos.map(x => x.CodigoCIE10).join(', ')
                this.$toast('warning', `El diagnóstico ${item.CodigoCIE10} no puede ser eliminado porque está siendo usado en los procedimientos (${codigos})`)
                return
            }

            const index = this.items.findIndex(x => x.IdDiagnostico === item.IdDiagnostico)
            this.items.splice(index, 1)
        },
    }
}
</script>

<style>

</style>
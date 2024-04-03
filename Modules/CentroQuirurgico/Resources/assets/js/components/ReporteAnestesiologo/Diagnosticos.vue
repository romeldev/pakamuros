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
                    <v-btn icon small @click="removeItem(item)" v-if="!readonly">
                        <v-icon small>mdi-delete</v-icon>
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

        dxKey: {
            type: String,
            required: true
        },

        cirugiasKey: {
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
                { text: '', value: 'actions', width: 50 }
            ],
        }
    },

    computed: {
        items() {
            return this.form[this.dxKey]
        },

        cirugias() {
            return this.form[this.cirugiasKey]
        }
    },

    methods: {
        handleBuscarDiagnostico(data) {
            this.addItem(data)
        },

        addItem(item) {
            const foundItem = this.items.find(i => i.IdDiagnostico === item.IdDiagnostico)

            if(foundItem) {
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
            const foundCirugias = this.cirugias.filter(i => i.IdDiagnostico === item.IdDiagnostico)

            if(foundCirugias.length) {
                const codigos = foundCirugias.map(x => x.Codigo).join(', ')
                this.$toast('warning', `El diagnóstico ${item.Codigo} no puede ser eliminado porque está siendo usado en las cirugías (${codigos})`)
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
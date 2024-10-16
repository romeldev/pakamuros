<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <span class="font-weight-bold mr-3">
                {{ title }}
            </span>

            <v-spacer></v-spacer>
            <div style="width: 300px"  v-if="!readonly">
                <v-autocomplete dense outlined rounded small
                    :items="medicos"
                    label="Buscar..."
                    hide-details="auto"
                    @change="handleBuscar"
                    ref="buscar"
                    return-object
                >
                    <template #append>
                        <v-icon color="primary">mdi-magnify</v-icon>
                    </template>
                </v-autocomplete>
            </div>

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
                        <v-icon small color="error">mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from  'vuex'

export default {
    props: {
        title: {
            type: String,
            default: 'ANESTESIÓLOGOS'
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
        },
    },

    data() {
        return {

            headers: [
                { text: 'Nombre', value: 'ApellidosNombres' },
                { text: '', value: 'actions', width: 50 }
            ],
        }
    },

    computed: {
        items() {
            return this.form[this.formKey]
        },

        ...mapState({
            medicos: state => state.repo.maestras.medicos,
        })
    },

    methods: {
        handleBuscar(data) {
            this.addItem(data)
        },

        addItem(item) {
            this.$refs.buscar.reset()

            const foundItem = this.items.find(i => i.IdEmpleado === item.IdEmpleado)

            if(foundItem) {
                this.$toast('warning', `El anestesiologo ${item.text} ya ha sido agregado`)
                return
            }

            //verificar que el anestesiologo no este asignado como cirujano
            const foundCirujano = this.form.Cirujanos.find(i => i.IdEmpleado === item.IdEmpleado)
            if(foundCirujano) {
                this.$toast('warning', `El profesional seleccionado ${item.text} ya ha sido asignado como cirujano`)
                return
            }

            this.items.push({
                IdEmpleado: item.IdEmpleado,
                ApellidosNombres: item.text,
            })
        },

        removeItem(item) {
            const index = this.items.findIndex(x => x.IdEmpleado === item.IdEmpleado)
            this.items.splice(index, 1)
        },
    }
}
</script>

<style>

</style>

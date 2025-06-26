<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <span class="font-weight-bold mr-3">
                {{ title }}
            </span>

            <v-spacer></v-spacer>
            <div style="width: 300px" v-if="!readonly">
                <v-autocomplete dense outlined rounded :items="medicos" placeholder="Buscar..." hide-details="auto"
                    @change="handleBuscar" ref="buscar" return-object>
                    <template #append>
                        <v-icon>mdi-magnify</v-icon>
                    </template>
                </v-autocomplete>
            </div>

        </v-card-subtitle>
        <v-card-text class="pa-0">
            <div style="height: 100px; overflow-y: auto;">
                <v-data-table dense :headers="headers" :items="items" disable-filtering disable-sort disable-pagination
                    hide-default-footer>
                    <template v-slot:[`item.Rol`]="{ item, index }">
                        <select v-model="item.Rol" :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formKey}.${index}.Rol`)
                        }" :readonly="readonly">
                            <option v-for="(item, key) in tiposR" :key="key" :value="item.value">
                                {{ item.text }}
                            </option>
                        </select>
                    </template>
                    <template v-slot:[`item.actions`]="{ item }">
                        <v-btn icon small @click="removeItem(item)" v-if="!readonly">
                            <v-icon small>mdi-delete</v-icon>
                        </v-btn>
                    </template>
                </v-data-table>
            </div>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'

export default {
    props: {
        title: {
            type: String,
            default: 'CIRUJANOS'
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
                { text: 'Rol', value: 'Rol', width: '100px' },
                { text: 'Acciones', value: 'actions', width: 50 }
            ],
            tiposR: [
                { text: 'Principal', value: 'Principal' },
                { text: 'Asistente', value: 'Asistente' },

            ]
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

            if (foundItem) {
                this.$toast('warning', `El cirujano ${item.text} ya ha sido agregado`)
                return
            }

            //verificar que el cirujano no este asignado como anestesiologo
            const foundCirujano = this.form.Cirujanos.find(i => i.IdEmpleado === item.IdEmpleado)
            if (foundCirujano) {
                this.$toast('warning', `El profesional seleccionado ${item.text} ya ha sido asignado como anestesiologo`)
                return
            }

            this.items.push({
                IdEmpleado: item.IdEmpleado,
                ApellidosNombres: item.text,
                //IdCirujanoProfesional: null,
                //IdCirujanoProfesional: item.IdCirujanoProfesional,
            })
        },

        async removeItem(item) {
            console.log('🔍 Item recibido para eliminar:', item)
            try {
                // Llamada al backend usando POST para eliminar
                await axios.post('/cqx/eliminar-cirujano', {
                    id: item.IdCirujanoProfesional
                })
                // Eliminar visualmente de la lista
                const index = this.items.findIndex(x =>
                    Number(x.IdCirujanoProfesional) === Number(item.IdCirujanoProfesional)
                )
                if (index !== -1) {
                    this.items.splice(index, 1)
                    this.$toast('success', 'Cirujano eliminado correctamente')
                   
                }
            } catch (error) {
                console.error('Error al eliminar del backend:', error)
                this.$toast('error', 'No se pudo eliminar el cirujano')
            }
        }
    }
}
</script>

<style scoped>
.input-cell {
    /* width: 100% !important; */

    width: 100% !important;
    outline: 0 !important;
    text-align-last: center !important;
    background-color: #D7D7D7 !important;
}
</style>
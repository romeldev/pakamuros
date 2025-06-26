<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <span class="font-weight-bold mr-3">
                {{ title }}
            </span>

            <BuscarEnfermeroDialog ref="BuscarEnfermeroDialog" @select="handleBuscarEnfermero"
                :close-after-select="false" v-if="!readonly" />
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
                    <!-- Cirujanos -->
                    <!-- <template v-slot:[`item.ApellidoPaterno`]="{ item }">
                    {{ item.ApellidoPaterno }}
                </template> -->
                </v-data-table>
            </div>
        </v-card-text>
    </v-card>
</template>

<script>
//import BuscarEnfermeroDialog from '../../../../../../../resources/js/components/common/BuscarEnfermeroDialog.vue';
import BuscarEnfermeroDialog from '../ReporteAnestesiologo/BuscarEnfermeroDialog.vue'

export default {
    components: {
        BuscarEnfermeroDialog,
    },
    props: {
        title: {
            type: String,
            default: 'ENFERMERAS'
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
                // { text: 'Nombres', value: 'ApellidoPaterno', width: 100 },
                { text: 'Nombres', value: 'ApellidosNombres' },
                { text: 'Rol', value: 'Rol' },
                { text: 'Acciones', value: 'actions' }
            ],
            tiposR: [
                { text: 'Circulante', value: 'Circulante' },
                { text: 'Instrumentista', value: 'Instrumentista' },

            ]


        }
    },

    computed: {
        items() {
            return this.form[this.formKey]
        },

    },

    methods: {
        handleBuscarEnfermero(data) {
            this.addItem(data)
        },
        addItem(item) {
            const foundItem = this.items.find(i => i.IdEmpleado === item.IdEmpleado)

            if (foundItem) {
                this.$toast('warning', `El diagnóstico ${item.ApellidosNombres} ya ha sido agregado`)
                return
            }

            this.items.push({
                IdEmpleado: item.IdEmpleado,
                //  ApellidoPaterno: item.ApellidoPaterno,
                // ApellidosNombres: item.text,
                ApellidosNombres: item.ApellidosNombres,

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
                    this.$toast('success', 'Enfermero(a) eliminado correctamente')

                }
            } catch (error) {
                console.error('Error al eliminar del backend:', error)
                this.$toast('error', 'No se pudo eliminar el Enfermero(a)')
            }
        }



    }
}
</script>

<style scoped>
.input-cell {
    width: 100% !important;
    outline: 0 !important;
    text-align-last: center !important;
    background-color: #D7D7D7 !important;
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

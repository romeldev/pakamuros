<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <span class="font-weight-bold mr-3">
                {{ title }}
            </span>

            <v-spacer></v-spacer>
            <!-- <div style="width: 300px" v-if="!readonly">
                <v-autocomplete dense outlined rounded
                    :items="medicos"
                    placeholder="Buscar..."
                    hide-details="auto"
                    @change="handleBuscar"
                    ref="buscar"
                    return-object
                    :disabled="true"
                >
                    <template #append>
                        <v-icon>mdi-magnify</v-icon>
                    </template>
                </v-autocomplete>
            </div> -->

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
            <template v-slot:[`item.Cirujanos`]="{ item }">
                    <div v-if="item.Cirujanos && item.Cirujanos.length > 0">
                        <div v-for="(proc, i) in item.Cirujanos" :key="i">
                            {{ proc.ApellidosNombres }}
                        </div>
                    </div>
                    <div v-else></div>
                </template>
                <template v-slot:[`item.CirujanossRol`]="{ item }">
                    <div v-if="item.Cirujanos && item.Cirujanos.length">
                        <div v-for="(anest, i) in item.Cirujanos" :key="i">
                            {{ anest.Rol }}
                        </div>
                    </div>
                    <div v-else>—</div>
                </template>
            <template v-slot:[`item.Rol`]="{ item, index }" >
                    <select v-model="item.Rol"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formKey}.${index}.Rol`)
                        }"
                        :readonly="readonly"
                    >
                        <option v-for="(item, key) in tiposR"
                            :key="key"
                            :value="item.value"
                        >
                            {{ item.text }}
                        </option>
                    </select>
                </template>
                <!-- <template v-slot:[`item.actions`]="{ item }" >
                    <v-btn icon small @click="removeItem(item)" v-if="!readonly">
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn>
                </template> -->
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from  'vuex'

export default {
    props: {
        IdCuenta: {
            type: [String, Number],
            required: true,
        },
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
            apiResource: '/cqx/reporte-anestesiologo',
            loading: false,
            items: [],


            headers: [
            { text: 'Nombres', value: 'Cirujanos', width: '250px' },
            { text: 'Rol', value: 'CirujanossRol', width: 50 },
                { text: '', value: 'actions', width: 50 }
            ],
            tiposR: [
                { text: 'Principal', value: 'Principal'  },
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
    mounted() {
    console.log("IdProgramacion actual:", this.IdProgramacion); // 👈 Verificar antes de llamar a getData()
    this.getData();
  },

    methods: {
        async getData() {
      try {
        this.loading = true;
        const { data } = await axios.get(this.apiResource, {
          params: {
            BuscarTexto: this.IdCuenta,
          },
        });
        console.log('Datos recibidos:', data);
        this.items = [data.data]; 
      } catch (error) {
        console.error('Error cargando datos:', error);
        this.$toast('error', error.message);
      } finally {
        this.loading = false;
      }
    },
        handleBuscar(data) {
            this.addItem(data)
        },

        addItem(item) {
            this.$refs.buscar.reset()

            const foundItem = this.items.find(i => i.IdEmpleado === item.IdEmpleado)

            if(foundItem) {
                this.$toast('warning', `El cirujano ${item.text} ya ha sido agregado`)
                return
            }

            //verificar que el cirujano no este asignado como anestesiologo
            const foundCirujano = this.form.Anestesiologos.find(i => i.IdEmpleado === item.IdEmpleado)
            if(foundCirujano) {
                this.$toast('warning', `El profesional seleccionado ${item.text} ya ha sido asignado como anestesiologo`)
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

<style scoped>
    .input-cell {
        /* width: 100% !important; */

        background-color: #D7D7D7 !important;
    }


</style>
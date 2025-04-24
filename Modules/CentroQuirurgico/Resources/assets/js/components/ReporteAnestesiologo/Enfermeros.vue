<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <span class="font-weight-bold mr-3">
                {{ title }}
            </span>

            <!-- <BuscarEnfermeroDialog 
               ref="BuscarEnfermeroDialog" 
               @select="handleBuscarEnfermero"
               :close-after-select="false" 
               v-if="!readonly" />  -->
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table 
               dense 
               :headers="headers" 
               :items="items" 
               disable-filtering 
               disable-sort 
               disable-pagination
               hide-default-footer>
               <template v-slot:[`item.Enfermeras`]="{ item }">
                    <div v-if="item.Enfermeras && item.Enfermeras.length > 0">
                        <div v-for="(proc, i) in item.Enfermeras" :key="i">
                            {{ proc.ApellidosNombres }}
                        </div>
                    </div>
                    <div v-else></div>
                </template>
                <template v-slot:[`item.EnfermerasRol`]="{ item }">
                    <div v-if="item.Enfermeras && item.Enfermeras.length">
                        <div v-for="(anest, i) in item.Enfermeras" :key="i">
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
                <!-- <template v-slot:[`item.actions`]="{ item }">
                    <v-btn icon small @click="removeItem(item)" v-if="!readonly">
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn>
                </template> -->
                <!-- Cirujanos -->
                <!-- <template v-slot:[`item.ApellidoPaterno`]="{ item }">
                    {{ item.ApellidoPaterno }}
                </template> -->
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
 //import BuscarEnfermeroDialog from '../../../../../../../resources/js/components/common/BuscarEnfermeroDialog.vue';
 import BuscarEnfermeroDialog from './BuscarEnfermeroDialog.vue';

export default {
    components: {
        BuscarEnfermeroDialog,
    },
    props: {
        IdCuenta: {
            type: [String, Number],
            required: true,
        },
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
            apiResource: '/cqx/reporte-anestesiologo',
            loading: false,
            items: [],


            headers: [
                { text: 'Nombres', value: 'Enfermeras', width: '250px' },
                { text: 'Rol', value: 'EnfermerasRol', width: 50 },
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
        handleBuscarEnfermero(data) {
            this.addItem(data)
        },
        addItem(item) {
            const foundItem = this.items.find(i => i.IdEmpleado === item.IdEmpleado)

            if(foundItem) {
                this.$toast('warning', `El diagnóstico ${item.ApellidoPaterno} ya ha sido agregado`)
                return
            }

            this.items.push({
                IdEmpleado: item.IdEmpleado,
                ApellidoPaterno: item.ApellidoPaterno,
                
            })
        },
        removeItem(item) {
            // valida que el diagnostico no se este usando en las cirugias
          
            const index = this.items.findIndex(x => x.IdEmpleado === item.IdEmpleado)
            this.items.splice(index, 1)
        },


  
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;
        text-align-last:center !important;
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

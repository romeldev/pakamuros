<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <span class="font-weight-bold mr-3">{{ title }}</span>
          

            <v-spacer></v-spacer>
            <div v-if="!readonly">
                <v-autocomplete 
                    dense 
                    outlined 
                    rounded
                    :items="medicos"
                    placeholder="Buscar..."
                    hide-details="auto"
                    @change="handleBuscar"
                    ref="buscar"
                    return-object
                >
                        <v-icon>mdi-magnify</v-icon>
                </v-autocomplete>
        
            </div>
        </v-card-subtitle>

        <v-card-text class="pa-0">
            <v-data-table 
                dense 
                :headers="headers" 
                :items="items" 
                disable-filtering 
                disable-pagination 
                disable-sort
                hide-default-footer 
                :loading="loading">
                <template v-slot:[`item.actions`]="{ item }">
                    <v-btn icon small @click="removeItem(item)" v-if="!readonly">
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn>
                </template>
                <!-- Cirujanos -->
                <template v-slot:[`item.Anestesiologos`]="{ item }">
                    {{ item.Anestesiologos }}
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>
  
  <script>
  import axios from 'axios'
  import {  mapState } from "vuex";

  
  export default {
    props: {
        IdCuenta: {
            type: [String, Number],
            required: true,
        },
        title: {
            type: String,
            default: 'ANESTESIOLOGOS',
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
        apiResource: '/cqx/programaciones',
        loading: false,
        items: [],
        headers: [
          
          { text: 'Anestesiologos', value: 'Anestesiologos', width: '200px' },
          {  value: 'ApellidosNombres'  },
          { text: '', value: 'actions', width: 50 }
        ],
      }
    },
    computed: {
        // items() {
        //     return this.form[this.formKey]
        // },

        ...mapState({
            medicos: state => state.repo.maestras.medicos,
        })
    },
  
    mounted() {
      console.log(`IdCuenta recibido: ${this.IdCuenta}`)
      this.getData()
    },
  
    methods: {
        handleBuscar(data) {
            this.addItem(data)
        },

        addItem(item) {
            this.$refs.buscar.reset()

            const foundItem = (this.items || []).find(i => i.IdEmpleado === item.IdEmpleado)

            if (foundItem) {
                this.$toast('warning', `El cirujano ${item.text} ya ha sido agregado`)
                return
            }

            // Verificar que el cirujano no esté asignado como anestesiólogo
            const foundCirujano = (this.form.Anestesiologos || []).find(i => i.IdEmpleado === item.IdEmpleado)

            if (foundCirujano) {
                this.$toast('warning', `El profesional seleccionado ${item.text} ya ha sido asignado como anestesiólogo`)
                return
            }

            this.items.push({
                IdEmpleado: item.IdEmpleado,
                Anestesiologos: item.text, // Aquí cambio 'ApellidosNombres' por 'Cirujanos'
            })
        },

        removeItem(item) {
            const index = this.items.findIndex(x => x.IdEmpleado === item.IdEmpleado)
            this.items.splice(index, 1)
        },
      async getData() {
        try {
          this.loading = true
          const { data } = await axios.get(this.apiResource, {
            params: {
              BuscarPor: 'NroCuenta',
              BuscarTexto: this.IdCuenta,
              itemsPerPage: 100, // Ajusta según tu necesidad
              page: 1,
            },
          })
  
          this.items = data.data || []
        } catch (error) {
          console.error('Error cargando datos:', error)
          this.$toast('error', error.message)
        } finally {
          this.loading = false
        }
      },
    },
  }
  </script>
  
  <style scoped>
  .theme--light.v-data-table .v-data-table__wrapper th {
    background: #3b454d !important;
    color: #fff !important;
  }
  
  .v-data-table__wrapper {
    font-size: 14px;
  }
  </style>
  
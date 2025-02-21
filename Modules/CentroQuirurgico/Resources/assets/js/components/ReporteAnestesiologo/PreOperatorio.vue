<template>
    <v-card outlined>
      <v-card-subtitle class="d-flex py-2">
        <span class="font-weight-bold mr-3">{{ title }}</span>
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
          :loading="loading"
        >
          <!-- Diagnosticos -->
          <template v-slot:[`item.Diagnosticos`]="{ item }">
            <div v-if="item.Diagnosticos && item.Diagnosticos.length > 0">
              <div v-for="(dx, i) in item.Diagnosticos" :key="i">
                <b>{{ dx.Codigo }}</b> - {{ dx.Descripcion }}
              </div>
            </div>
            <div v-else>Sin Diagnósticos</div>
          </template>
              <!-- Procedimientos -->
              <template v-slot:[`item.Procedimientos`]="{ item }">
            <div v-if="item.Procedimientos && item.Procedimientos.length > 0">
              <div v-for="(dx, i) in item.Procedimientos" :key="i">
                <b>{{ dx.Codigo }}</b> - {{ dx.Nombre }}
              </div>
            </div>
            <div v-else>Sin Diagnósticos</div>
          </template>
  
          <!-- Cirujanos -->
          <template v-slot:[`item.Cirujanos`]="{ item }">
            {{ item.Cirujanos }}
          </template>
  
          <!-- Anestesiologos -->
          <template v-slot:[`item.Anestesiologos`]="{ item }">
            {{ item.Anestesiologos }}
          </template>
  
          <!-- Observaciones -->
          <template v-slot:[`item.Observaciones`]="{ item }">
            {{ item.Observaciones }}
          </template>
          <template v-slot:item.TratamientoPreSop="{ item }">
          <v-textarea v-model="item.TratamientoPreSop" dense outlined rows="2"  ></v-textarea>
        </template>
        <template v-slot:item.ComplicacionPreSop="{ item }">
          <v-textarea v-model="item.ComplicacionPreSop" dense outlined rows="2"  ></v-textarea>
        </template>
        </v-data-table>
      </v-card-text>
    </v-card>
  </template>
  
  <script>
  import axios from 'axios'
  
  export default {
    props: {
      IdCuenta: {
        type: [String, Number],
        required: true,
      },
      title: {
        type: String,
        default: 'CIRUGÍAS',
      },
    },
  
    data() {
      return {
        apiResource: '/cqx/programaciones',
        loading: false,
        items: [],
        headers: [
          { text: 'Diagnósticos', value: 'Diagnosticos', width: '250px' },
          { text: 'Procedimientos', value: 'Procedimientos', width: '350px' },
          { text: 'Especialidad', value: 'Especialidad', width: '250px' },
          { text: 'T. Anestsia', value: 'TipoAnestesia', width: '250px' },
          { text: 'Estancia Hosp.', value: '', width: '250px' },
          { text: 'Tratamiento para SOP', value: 'TratamientoPreSop', width: '250px' },
          { text: 'Complicacion para SOP', value: 'ComplicacionPreSop', width: '250px' },
        
        ],
      }
    },
  
    mounted() {
      console.log(`IdCuenta recibido: ${this.IdCuenta}`)
      this.getData()
    },
  
    methods: {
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
  
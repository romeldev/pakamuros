<template>
  <v-card outlined>
    <v-card-subtitle class="d-flex py-2">
      <span class="font-weight-bold mr-3">{{ title }}</span>
    </v-card-subtitle>

    <v-card-text class="pa-0">
      <v-data-table dense :headers="headers" :items="items" disable-filtering disable-pagination disable-sort
        hide-default-footer :loading="loading">
        <!-- Diagnosticos -->
        <template v-slot:[`item.diagnosticos`]="{ item }">
          <div v-if="item.diagnosticos && item.diagnosticos.length > 0">
            <div v-for="(dx, i) in item.diagnosticos" :key="i">
              <b>{{ dx.Codigo }}</b> - {{ dx.Descripcion }}
            </div>
          </div>
          <div v-else>Sin Diagnósticos</div>
        </template>
        <!-- Procedimientos -->
        <template v-slot:[`item.procedimientos`]="{ item }">
          <div v-if="item.procedimientos && item.procedimientos.length > 0">
            <div v-for="(dx, i) in item.procedimientos" :key="i">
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
          <v-textarea v-model="item.TratamientoPreSop" dense outlined rows="2"></v-textarea>
        </template>
        <template v-slot:item.ComplicacionesPreSop="{ item }">
          <v-textarea v-model="item.ComplicacionPreSop" dense outlined rows="2"></v-textarea>
        </template>
        <template v-slot:item.especialidad.Descripcion="{ item }">
          {{ item.especialidad ? item.especialidad.Descripcion : '-' }}
        </template>
 
      </v-data-table>
    </v-card-text>
  </v-card>
</template>
  
  <script>
  import axios from 'axios'
  import { mapState,mapGetters } from 'vuex'

  export default {
    props: {
      IdCuenta: {
        type: [String, Number],
        required: true,
      },
      // programacion: {
      //       type: Object,
      //       required: true,
      //   },
      title: {
        type: String,
        default: 'CIRUGÍAS',
      },
    },
  
    data() {
      return {
        apiResource: '/cqx/reporte-anestesiologo',
        loading: false,
        items: [],
        headers: [
          { text: 'Diagnósticos', value: 'diagnosticos', width: '250px' },
          { text: 'Procedimientos', value: 'procedimientos', width: '350px' },
          { text: 'Especialidad', value: 'especialidad.Descripcion', width: '250px' },
      //    { text: 'T. Anestsia', value: 'TipoAnestesia', width: '250px' },
        //  { text: 'Estancia Hosp.', value: 'Servicio', width: '250px' },
          { text: 'Tratamiento para SOP', value: 'TratamientoPreSop', width: '250px' },
          { text: 'Complicacion para SOP', value: 'ComplicacionesPreSop', width: '250px' },
        
        ],
      }
    },
    computed: {
        ...mapState({
            reporteAnestesiologo: state => state.cqx.atencion.reporteAnestesiologo,
         //   programacion: state => state.cqx.atencion.programacion,
            reporteCirujano: state => state.cqx.atencion.reporteCirujano,
            medicos: state => state.repo.maestras.medicos,
            tiposAnestesia: state => state.cqx.meta.tiposAnestesia,
            destinosPaciente: state => state.cqx.meta.destinosPaciente,
            servicios: state => state.repo.maestras.servicios,


            atencion: (state) => state.cqx.atencion.data,
            paciente: (state) => state.cqx.atencion.data.Paciente || {},
            emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
            readonly() {
            return ['delete', 'show'].includes(this.action)
        }


        }),
     

    },
  
    mounted() {
      console.log("IdProgramacion actual:", this.IdProgramacion); // 👈 Verificar antes de llamar a getData()
      this.getData();
    },
  
    methods: {
      async getData() {
        try {
          this.loading = true
          const { data } = await axios.get(this.apiResource, {
            params: {
              BuscarTexto: this.IdCuenta, // Cambia a IdAtencion si es necesario
              itemsPerPage: 100,
              page: 1,
            },
          })

          console.log(' Datos recibidos:', data) // 🔍 Verifica en consola qué datos llegan
          this.items = data || []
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
  
<template>
  <v-card outlined>
    <v-card-subtitle class="d-flex py-2">
      <span class="font-weight-bold mr-3">{{ title }}</span>
    </v-card-subtitle>

    <v-card-text class="pa-0">
      <v-data-table dense :headers="headers" :items="items" disable-filtering disable-pagination disable-sort
        hide-default-footer :loading="loading">
        <!-- Diagnosticos -->
        <template v-slot:[`item.Diagnosticos`]="{ item }">
          <div v-if="item.Diagnosticos && item.Diagnosticos.length > 0">
            <div v-for="(dx, i) in item.Diagnosticos" :key="i">
              <b>{{ dx.Codigo }}</b> - {{ dx.Descripcion }}
            </div>
          </div>
          <div v-else>Sin Diagnósticos</div>
        </template>
        <template v-slot:[`item.Procedimientos`]="{ item }">
          <div v-if="item.Procedimientos && item.Procedimientos.length > 0">
            <div v-for="(proc, i) in item.Procedimientos" :key="i">
              <b>{{ proc.Codigo }}</b> - {{ proc.Nombre }}
            </div>
          </div>
          <div v-else>Sin Procedimientos</div>
        </template>
        <template v-slot:[`item.Estancias`]="{ item }">
          <ul style="list-style-type: none; padding: 0;">
            <li v-for="estancia in item.Estancias" :key="estancia">{{ estancia }}</li>
          </ul>
        </template>
        <template v-slot:item.TratamientoSOP="{ item }">
          <v-textarea v-model="item.TratamientoSOP" dense outlined rows="2"
            placeholder="Escribir Tratamiento SOP"></v-textarea>
        </template>
        <template v-slot:item.ComplicacionesSOP="{ item }">
          <v-textarea v-model="item.ComplicacionesSOP" dense outlined rows="2"
            placeholder="Escribir Complicaciones SOP"></v-textarea>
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
      programacionCqx: {
        type: Object,
        default: () => null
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
        apiResource: '/cqx/reporte-cirujano',
        loading: false,
        items: [],
        headers: [
          { text: 'Diagnósticos', value: 'Diagnosticos', width: '250px' },
          { text: 'Procedimientos', value: 'Procedimientos', width: '350px' },
          { text: 'Especialidad', value: 'Especialidad', width: '250px' },
        { text: 'Estancia', value: 'Estancia', width: '250px' },
        { text: 'Tratamiento para SOP', value: 'TratamientoSOP', width: '250px' },
        { text: 'Complicacion para SOP', value: 'ComplicacionesSOP', width: '250px' },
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
     // console.log('programacionCqxwwwwwwwwwwww', this.programacionCqx)
      if (this.programacionCqx) {
        this.items = [this.programacionCqx]  // 👈 se mete como un solo item
      }

    },
  
    methods: {
    //   async getData() {
    //   try {
    //     this.loading = true;
    //     const { data } = await axios.get(this.apiResource, {
    //       params: {
    //         BuscarTexto: this.IdCuenta,
    //       },
    //     });
    //     console.log('Datos recibidos:', data);
    //     this.items = [data.data]; 
    //   } catch (error) {
    //     console.error('Error cargando datos:', error);
    //     this.$toast('error', error.message);
    //   } finally {
    //     this.loading = false;
    //   }
    // },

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
  
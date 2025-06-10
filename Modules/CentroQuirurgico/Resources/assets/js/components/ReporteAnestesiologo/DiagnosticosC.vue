<template>
  <v-card outlined>
    <v-card-subtitle class="d-flex py-2">
      <span class="font-weight-bold mr-3">{{ title }}</span>
      <v-spacer></v-spacer>
    </v-card-subtitle>

    <v-card-text class="pa-0">
      <!-- Altura como si fuera una sola fila (~50px) -->
      <div style="height: 90px; overflow-y: auto;">
        <v-data-table
          dense
          :headers="headers"
          :items="DiagnosticosCirujanos" 
          disable-filtering
          disable-sort
          disable-pagination
          hide-default-footer
        >
          <!-- Slot para Diagnósticos -->
          <template v-slot:[`item.DiagnosticosCirujanos`]="{ item }">
            <div v-if="item.Codigo">
              {{ item.Codigo }} - {{ item.Descripcion }}
            </div>
            <div v-else>—</div>
          </template>

          <!-- Slot para roles (si es necesario) -->
          <template v-slot:[`item.Rol`]="{ item }">
            <div v-if="item.Rol">
              {{ item.Rol }}
            </div>
            <div v-else>—</div>
          </template>
        </v-data-table>
      </div>
    </v-card-text>
  </v-card>
</template>

  
  <script>
  export default {
    props: {
      IdCuenta: {
        type: [String, Number],
        required: true,
      },
      // IdProgramacion: {
      //   type: [String, Number],
      //   required: true,
      // },
      DiagnosticosCirujanos: {  // Propiedad que recibe el array DiagnosticosCirujanos
        type: Array,
        default: () => [],
      },
      title: {
        type: String,
        default: 'DIAGNÓSTICOS POST QUIRÚRGICOS(REGISTRADO POR CIRUJANO)',
      },
      formKey: {
        type: String,
        required: true,
      },
    },
  
    data() {
      return {
        headers: [
          { text: 'Código', value: 'Codigo', width: 100  },  // Asegúrate de que esto coincida con la propiedad en los datos
          { text: 'Descripción', value: 'Descripcion' },
        ],
      };
    },
  
    mounted() {
     // console.log("DIAGNÓSTICOS POST QUIRÚRGICOS recibidos en el componente hijo:", this.DiagnosticosCirujanos);
    }
  };
  </script>
  
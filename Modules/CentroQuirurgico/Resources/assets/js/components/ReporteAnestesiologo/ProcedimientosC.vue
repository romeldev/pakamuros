<template>
    <v-card outlined>
      <v-card-subtitle class="d-flex py-2">
        <span class="font-weight-bold mr-3">{{ title }}</span>
        <v-spacer></v-spacer>
      </v-card-subtitle>
  
      <v-card-text class="pa-0">
          <div style="height: 90px; overflow-y: auto;">
        <v-data-table
          dense
          :headers="headers"
          :items="ProcedimientosCirujanos" 
          disable-filtering
          disable-sort
          disable-pagination
          hide-default-footer
        >
          <!-- Slot para Diagnósticos -->
          <template v-slot:[`item.ProcedimientosCirujanos`]="{ item }">
            <div v-if="item.Codigo">
              {{ item.Codigo }} - {{ item.Nombre }}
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
      ProcedimientosCirujanos: {  // Propiedad que recibe el array DiagnosticosCirujanos
        type: Array,
        default: () => [],
      },
      title: {
        type: String,
        default: 'CIRUGÍAS REALIZADAS(REGISTRADO POR CIRUJANO)',
      },
      formKey: {
        type: String,
        required: true,
      },
    },
  
    data() {
      return {
        headers: [
          { text: 'Código', value: 'Codigo', width: 100  }, 
            //{ text: 'Dx', value: 'Diagnostico', width: 100 },
                { text: 'Tipo', value: 'Tipo', width: 100 },
          { text: 'Descripción', value: 'Nombre' },
        ],
      };
    },
  
    mounted() {
    //  console.log("DIAGNÓSTICOS POST QUIRÚRGICOS recibidos en el componente hijo:", this.ProcedimientosCirujanos);
    }
  };
  </script>
  
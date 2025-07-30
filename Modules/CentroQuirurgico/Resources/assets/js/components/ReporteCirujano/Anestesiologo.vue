<template>
    <v-card outlined>
      <v-card-subtitle class="d-flex py-2">
        <span class="font-weight-bold mr-3">{{ title }}</span>
        <v-spacer></v-spacer>
      </v-card-subtitle>
  
      <v-card-text class="pa-0">
         <div style="height: 100px; overflow-y: auto;">
        <v-data-table
          dense
          :headers="headers"
          :items="Anestesiologos" 
          disable-filtering
          disable-sort
          disable-pagination
          hide-default-footer
        >
          <!-- Slot para nombres -->
          <template v-slot:[`item.Anestesiologos`]="{ item }">
            <div v-if="item.ApellidosNombres">
              {{ item.ApellidosNombres }}
            </div>
            <div v-else>—</div>
          </template>
  
          <!-- Slot para roles -->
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
      /* IdProgramacion: {
        type: [String, Number],
        required: true,
      }, */
      Anestesiologos: {  // Prop de Anestesiologos que recibe del padre
        type: Array,
        default: () => [],
      },
      title: {
        type: String,
        default: 'ANESTESIÓLOGOS'
      },
      formKey: {
        type: String,
        required: true
      },
    },
  
    data() {
      return {
        headers: [
          { text: 'Nombres', value: 'ApellidosNombres', width: '250px' },  
          { text: 'Rol', value: 'Rol', width: '150px' },  
        ],
      };
    },
  
    mounted() {
     // console.log("Anestesiologos recibidos en el componente hijo:", this.Anestesiologos);
    }
  };
  </script>
  
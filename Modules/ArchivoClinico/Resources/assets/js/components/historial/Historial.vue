<template>
  <v-dialog v-model="dialog" persistent max-width="900">
    <v-card class="mx-auto">
      <v-toolbar>
        <v-icon left class="mr-2">{{ icon }}</v-icon>
        <v-toolbar-title class="mr-4">{{ title }}</v-toolbar-title>

        <v-text-field
          v-model="search"
          placeholder="N° Historia"
          hide-details
          dense
          filled
          rounded
          class="mr-4"
          style="max-width: 180px;"
        ></v-text-field>

        <v-text-field
          v-model="search"
          label="Desde"
          hide-details
          type="date"
          dense
          class="mr-4 mt-2"
          style="max-width: 180px;"
        ></v-text-field>

        <v-text-field
          label="Hasta"
          v-model="search"
          hide-details
          type="date"
          dense
          class="mr-4 mt-2"
          style="max-width: 180px;"
        ></v-text-field>

         <v-btn
            icon
            color="indigo"
          >
            <v-icon>mdi-magnify</v-icon>
          </v-btn>


        <v-spacer></v-spacer>
        <v-btn icon @click="close()">
          <v-icon>mdi-close</v-icon>
        </v-btn>
      </v-toolbar>

      <v-card-text class="p-0"><!-- #00ACC1 #1976D2 -->
        <v-tabs
          dark
          background-color="#1976D2" 
          show-arrows
        >
          <v-tabs-slider color="teal lighten-3"></v-tabs-slider>

          <v-tab
            v-for="tab in tabs"
            :key="tab.value"
            :href="`#${tab.value}`"
          >
            {{ tab.text }}
          </v-tab>
        </v-tabs>
        <!-- Aquí va el contenido principal -->
        <div class="text-h2 pa-12"></div>
      </v-card-text>
    </v-card>
  </v-dialog>
</template>
<script>
  export default {

    data() {
      return {
        title: 'HISTORIAL ATENCIONES',
        icon: 'mdi-file-document-multiple-outline',
        dialog: false,
        search: null,
        date: null,

        tabs: [
          { text: 'Antecedentes', value: 'antecedentes' },
          { text: 'Diagnósticos', value: 'diagnosticos' },
          { text: 'Laboratorio', value: 'laboratorio' },
          { text: 'Imágenes', value: 'imagenes' },
          { text: 'Anatomía Patológica', value: 'anatomia-patologica' },
          { text: 'Procedimientos', value: 'procedimientos' },
        ],
      };
    },
    methods: {
      open(){
        this.dialog = true
      },

      confirm() {

      },

      close() {
        this.dialog = false
      },
    },
  };
</script>

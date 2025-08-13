<template>
  <v-dialog v-model="dialog" persistent max-width="920">
    <v-card
      class="mt-2"
      style="max-height: 80vh; display: flex; flex-direction: column;"
    >
      <!-- Header -->
      <v-card-title class="pt-4">
        <v-icon left class="mr-2">{{ icon }}</v-icon>
        {{ title }}

        <v-text-field
          v-model="form.NroHistoria"
          placeholder="N° Historia"
          hide-details
          dense
          filled
          rounded
          class="mr-4"
          style="max-width: 180px;"
        ></v-text-field>

        <v-text-field
          v-model="form.FechaDesde"
          label="Desde"
          hide-details
          type="date"
          dense
          class="mr-4 mt-2"
          style="max-width: 180px;"
        ></v-text-field>

        <v-text-field
          label="Hasta"
          v-model="form.FechaHasta"
          hide-details
          type="date"
          dense
          class="mr-4 mt-2"
          style="max-width: 180px;"
        ></v-text-field>

        <v-btn icon color="indigo" @click="getData()">
          <v-icon>mdi-magnify</v-icon>
        </v-btn>

        <v-spacer></v-spacer>
        <v-btn icon @click="close()">
          <v-icon>mdi-close</v-icon>
        </v-btn>
      </v-card-title>

      <v-tabs
        dark
        background-color="#1976D2"
        show-arrows
        v-model="tab"
      >
        <v-tabs-slider color="teal lighten-3"></v-tabs-slider>
        <v-tab
          v-for="(tab, key) in tabs"
          :key="key"
          :href="`#${tab.value}`"
        >
          {{ tab.text }}
        </v-tab>
      </v-tabs>

      <v-card-text style="flex: 1; overflow-y: auto; padding: 0;">
        <v-tabs-items v-model="tab">
          <v-tab-item value="antecedente">

          </v-tab-item>
          <v-tab-item value="diagnostico">
            <Diagnostico />
          </v-tab-item>
          <v-tab-item value="laboratorio">
            <Laboratorio />
          </v-tab-item>
          <v-tab-item value="anamnesis"></v-tab-item>
          
        </v-tabs-items>
      </v-card-text>
    </v-card>
</v-dialog>

</template>
<script>
import Diagnostico from './Diagnostico.vue';
import Laboratorio from './Laboratorio.vue';

  export default {

    components:{
      Diagnostico,
      Laboratorio
    },

    data() {
      return {
        title: 'HISTORIAL ATENCIONES',
        icon: 'mdi-file-document-multiple-outline',
        apiUrl: '/archivoclinico',
        dialog: false,
        tab: 'diagnostico',

        form : new Form({
          NroHistoria: null,
          FechaDesde: null,
          FechaHasta: null,
          function: null,
        }),

        tabs: [
          { text: 'Antecedentes', value: 'antecedente', data: [] },
          { text: 'Diagnósticos', value: 'diagnostico', data: [] },
          { text: 'Laboratorio', value: 'laboratorio', data: [] },
          { text: 'Imágenes', value: 'imagenes', data: [] },
          { text: 'Anatomía Patológica', value: 'anatomia-patologica', data:[] },
          { text: 'Procedimientos', value: 'procedimiento', data: [] },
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

      getData(){
        try {
          this.form.function = this.tab 
          const { data } = this.form.post(`${this.apiUrl}/historial`)
          const item = this.tabs.find(item => item.value == this.tab)
          console.log('data=>>'+JSON.stringify(data))
          item.data = data
          
        } catch (error) {
          console.error(error.message)
          this.$toast('error', error.message)
        }
        /*console.log('tab::'+this.tab);
        const data =[
          { 'value': 1, 'text': 'aaa' },
          { 'value': 1, 'text': 'bb' },
          { 'value': 1, 'text': 'ggg' },
        ]
        const item = this.tabs.find(item => item.value == this.tab)
        item.data = data
        console.log('tabs::'+JSON.stringify(this.tabs))*/
        
      }
    },
  };
</script>

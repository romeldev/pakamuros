<template>
    <v-dialog
      v-model="dialog"
      scrollable
      persistent max-width="520"
    >
      <v-card :loading="loading">
        <v-card-title>
          Historial de Reversiones
          <v-spacer></v-spacer>
          <v-btn @click="close()" dark fab x-small color="error">
              <v-icon>mdi-close</v-icon>
          </v-btn>
        </v-card-title>
        <v-divider class="m-0"></v-divider>
        <v-card-text class="pl-0">

            <!--v-list class="py-1" dense>
              <template v-for="(item, index) in items">
                <v-list-item class="py-1">
                  <v-list-item-content>
                    <v-list-item-title class="font-weight-medium text-body-2">
                      {{ item.Usuario }}
                    </v-list-item-title>
                    <v-list-item-subtitle class="text-caption grey--text">
                      {{ item.Motivo }}
                    </v-list-item-subtitle>
                  </v-list-item-content>

                  <v-list-item-action>
                    <v-icon small class="mr-1 text--disabled">mdi-clock-outline</v-icon>
                    <span class="caption grey--text">{{ item.Fecha || 'Sin fecha' }}</span>
                  </v-list-item-action>
                </v-list-item>

                <v-divider class="m-0" v-if="index < items.length - 1" />
              </template>
            </v-list-->
            <v-timeline
              align-top
              dense
            >
              <v-timeline-item  v-for="(item, index) in items" :key="item.IdAtencionesMotivoEliminarAlta"
                :color="getColor(index)"
                small
              >
                <v-row class="pt-1">
                  <v-col cols="3">
                    <strong>{{ item.Fecha }}</strong>
                  </v-col>
                  <v-col>
                    <strong>{{ item.Usuario }}</strong>
                    <div class="text-caption">
                      {{ item.Motivo }}
                    </div>
                  </v-col>
                </v-row>
              </v-timeline-item>
            </v-timeline>

        </v-card-text>
      </v-card>
    </v-dialog>
</template>

<script>

export default {
  data() {
    return {
      api: '/emergencia/atenciones',
      icon: '',
      title: 'REVERTIR ALTA',
      dialog: false,
      message: null,
      
      IdAtencion: null,
      IdEvolucion: null,

      loading: false,

      items: []

      
    };
  },
  methods: {

    async open(IdAtencion){
      this.items = []
      this.IdAtencion = IdAtencion
      this.dialog = true
      await this.getData()


    },

    async getData(){
      try {
        this.loading = true
        const { data } = await axios.get(`${this.api}/${this.IdAtencion}/historial-reversion-alta`)
        this.items = data.data
        this.items.sort((a,b) => b.IdAtencionesMotivoEliminarAlta - a.IdAtencionesMotivoEliminarAlta)
        
      } catch (error) { 
      } finally{
        this.loading = false
      }
    },

    getColor(index) {
      const customColors = ['#3490dc', '#3f51b5', '#4caf50', '#ff9800'];
      return customColors[index % customColors.length];
    },

    close(){
      this.dialog = false
    }

    
  },
};
</script>

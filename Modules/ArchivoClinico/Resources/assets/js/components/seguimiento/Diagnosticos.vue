<template>
    <v-row justify="center">
      <v-dialog
        v-model="dialog"
        scrollable
        max-width="40rem"
      >
        <v-card>
          <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn dark fab x-small color="error" @click="dialog = false">
                <v-icon >mdi-close</v-icon>
            </v-btn>
          </v-card-title>
          <v-divider class="ma-0"></v-divider>
          <v-card-text class="pt-4" v-if="item">
            <v-list-item three-line>
              <v-list-item-content class="pt-0">
                <v-list-item-title class="pb-1"> <strong>Diagnósticos de Ingreso</strong></v-list-item-title>
                    <v-list-item-subtitle v-for="(dx, index) in item.DiagnosticoIngreso" :key="index">
                    <b>{{ dx.CIE10 }}:</b> {{ dx.Diagnostico }}  | {{ dx.SubClasificacion }}
                    </v-list-item-subtitle><br>

                <v-list-item-content class="pt-0" v-for="(evo, index) in item.Evoluciones" :key="evo.IdEvolucion">
                  <v-list-item-title class="pb-1"> <strong>Evolución {{ index }}</strong> [{{ evo.Servicio }} - {{ evo.Fecha }}] </v-list-item-title>
                    <v-list-item-subtitle v-for="(dx, index) in evo.Diagnosticos" :key="index" >
                        <b>{{ dx.CIE10 }}:</b> {{ dx.Diagnostico }}  | {{ dx.SubClasificacion }}
                    </v-list-item-subtitle>
                </v-list-item-content>

                <v-list-item-content class="pt-0" v-if="item.IdTipoServicio != 1">
                  <v-list-item-title class="pb-1"> <strong>Diagnósticos de Egreso </strong></v-list-item-title>
                    <v-list-item-subtitle v-for="(dx, index2) in item.DiagnosticoEgreso" :key="index2" >
                        <b>{{ dx.CIE10 }}:</b> {{ dx.Diagnostico }}  | {{ dx.SubClasificacion }}
                    </v-list-item-subtitle>
                </v-list-item-content>

                </v-list-item-content>
            </v-list-item>

          </v-card-text>
          <!-- <v-divider class="m-0"></v-divider>
          <v-card-actions>
            <v-btn
              color="blue darken-1"
              text
              @click="dialog = false"
            >
              Cerrar
            </v-btn>
          </v-card-actions> -->
        </v-card>
      </v-dialog>
    </v-row>
</template>
<script>

export default {

    data() {
        return {
            icon: "mdi-loupe",
            title: "DIAGNÓSTICOS",
            dialog: false,
            item: {},

        };
    },
    mounted() {
    //this.getData();
  },

  methods: {

    open(item){
        this.dialog = true
        this.item = item
        
    }
   
  },
}

</script>
<style scoped>

</style>
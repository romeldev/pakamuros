<template>
  <v-dialog v-model="dialog" persistent max-width="500">
    <v-card flat width="100%">
      <v-card-title>
        <v-icon class="mr-2">{{ icon }}</v-icon>
        {{ title }}
        <v-spacer></v-spacer>
        <v-btn @click="close()" dark fab x-small color="error">
            <v-icon>mdi-close</v-icon>
        </v-btn>
      </v-card-title>

      <v-card-text class="mt-3">
        <span v-html="message"></span><br><br>
        <v-textarea
          solo
          :counter="220"
          :maxlength="220"
          :rows="3"
          label="Motivo de confirmación"
        ></v-textarea>
      </v-card-text>

      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="primary" text @click="confirm">Confirmar</v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
export default {
  data() {
    return {
      icon: '',
      title: 'ANULAR ORDEN',
      dialog: false,
      message: null,
      
      
    };
  },
  methods: {

    open( item ){
      this.dialog = true
      this.message = `¿Está seguro de anular la orden del paciente <strong>${item.Paciente}</strong> para el consultorio de <strong>${item.ServicioAtiende}</strong>?`
      console.log({item});
      
    },

    confirm(){

    },

    close(){
      this.dialog = false
    }

    
  },
};
</script>

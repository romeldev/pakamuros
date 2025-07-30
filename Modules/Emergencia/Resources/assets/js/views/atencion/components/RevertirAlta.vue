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

      <v-card-text class="mt-3 pb-0">
        <!--span v-html="message"></span><br><br-->
        <v-textarea
          v-model="form.Motivo"
          solo
          :counter="1000"
          :maxlength="1000"
          :rows="3"
          label="Motivo"
          :error="form.errors.has(`Motivo`)"
          :error-messages="form.errors.get(`Motivo`)"
        ></v-textarea>
      </v-card-text>

      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="primary" :loading="deleting" @click="confirm">Confirmar</v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
export default {
  data() {
    return {
      icon: '',
      title: 'REVERTIR ALTA',
      dialog: false,
      message: null,
      
      form : new Form({
        Motivo: null,
      }),
      IdAtencion: null,
      IdEvolucion: null,

      deleting: false,

      
    };
  },
  methods: {

    open( IdAtencion, IdEvolucion ){
      this.form.reset()
      this.dialog = true
      this.message = `Por favor ingrese el motivo`
      this.IdAtencion = IdAtencion
      this.IdEvolucion = IdEvolucion
    },

    async confirm(){

      if(!this.validarMotivo()) return
      
      try {
        this.deleting = true
        const {data} = await axios.delete(`/emergencia/atenciones/${this.IdAtencion}/alta`, { data: { Motivo: this.form.Motivo } })
        this.$toast('success', 'Se ha revertido el alta correctamente')
        this.$store.commit('emergencia/atencion/SET_ALTA', null)
        this.$store.commit('emergencia/atencion/UPDATE_EVOLUCION_SE_HOSPITALIZA',  { Id: this.IdEvolucion, Valor: 'NO'})
        this.close()
      } catch (error) {
        console.error(error.message)
        this.$toast('error', 'Ocurrió un error al revertir el alta')
      } finally {
        this.deleting = false
      }
    },

    validarMotivo(){
      if (!this.form.Motivo) {
        this.form.errors.set('Motivo', 'El campo motivo es obligatorio')
        return false
      }
      if(this.form.Motivo && this.form.Motivo.trim().length < 6){
        this.form.errors.set('Motivo', 'Debe contener 6 caracteres como mínimo')
        return false
      }

      this.form.errors.clear()
      return true

    },

    close(){
      this.form.clear()
      this.dialog = false
    }

    
  },
};
</script>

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
        <span v-html="message"></span><br><br>
        <v-textarea
          v-model="form.Motivo"
          solo
          :counter="220"
          :maxlength="220"
          :rows="3"
          label="Motivo"
          :error="form.errors.has(`Motivo`)"
          :error-messages="form.errors.get(`Motivo`)"
        ></v-textarea>
      </v-card-text>

      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="primary" :loading="loading" @click="confirm">Confirmar</v-btn>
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
      
      form : new Form({
        IdOrden : null,
        Motivo: null,
      }),

      loading: false,
      
    };
  },
  methods: {

    open( item ){
      this.dialog = true
      this.message = `¿Está seguro de anular la orden del paciente <strong>${item.Paciente}</strong> para el consultorio de <strong>${item.ServicioAtiende}</strong>?`
      this.form.IdOrden = item.IdOrden
      
    },

    async confirm(){

      try {
        this.loading = true
        const {data} = await this.form.put(`/procedimiento/ordenes/${this.form.IdOrden}/anular`)
        this.$emit('submited', { action: 'anular', item: data.data })
        this.$toast('success', 'Registro anulado')
        this.close()
      } catch (error) {
        if(error.response?.status === 422 && error.response.data.errors.message) {
          const errors = error.response.data.errors.message
          const lis = errors.reduce((acc, item) => acc + `<li>${item}</li>`, '')
          this.$toast('error', `<ul>${lis}</ul>`)
        }else {
          this.$toast('error', error)
        }  
      }finally{
        this.loading = false
      }

    },

    close(){
      this.form.clear()
      this.dialog = false
    }

    
  },
};
</script>

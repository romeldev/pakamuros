<template>
  <v-dialog v-model="visible" width="550" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
    <v-card outlined>
        <v-card-title>
            <v-icon left v-if="icon">{{ icon }}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
        <v-card-text class="pt-3">
            <v-row>
                <v-col cols="12">
                  <h4>Datos de usuario con autorización</h4>
                  <v-card class="pa-4" elevation="2">
                    <v-card-text>
                      <p><strong>Nombres:</strong> {{ item.Nombres }}</p>
                      <p><strong>Apellidos:</strong> {{ item.ApellidoPaterno }} {{ item.ApellidoMaterno }}</p>
                    </v-card-text>
                  </v-card>
                </v-col>
            </v-row>
            <v-row>
                <!-- Campo para comentario -->
                <v-col cols="12" sm="12" md="12">
                    <v-textarea
                    clearable
                    dense outlined
                    type="text"
                    label="Motivo"
                    v-model="form.Comentario"
                    hide-details="auto"
                    :error="form.errors.has('Comentario')"
                    :error-messages="form.errors.get('Comentario')"
                    ></v-textarea>
                </v-col>
                <!-- Campo para ingresar contraseña -->
                <v-col cols="12" sm="12" md="12">
                    <v-text-field
                        clearable
                        dense outlined
                        type="password"
                        label="Contraseña"
                        v-model="form.Password"
                        hide-details="auto"
                        :error="form.errors.has('Password')"
                        :error-messages="form.errors.get('Password')"
                    ></v-text-field>
                </v-col>  
            </v-row>
        </v-card-text>
    
        <v-card-actions>
            <v-spacer />
            <v-btn color="error" 
              @click="close()"
            >Cancelar</v-btn>
            <v-btn color="success" 
              @click="checkAutentication()"
              :loading="loading"
            >Confirmar</v-btn>
        </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>


export default {
  name: 'ConfirmaAccion', // Nombre del componente

  data() {
    return {
        icon: 'mdi-database-lock',
        title: 'Confirmación de autorización',
        apiResource: '/common/catalogo-autorizacion',
        apiValidate: '/common/catalogo/validar-usuario',
        visible: false,
        loading: false,
        item: {
            ApellidoPaterno: '',
            ApellidoMaterno: '',
            Nombres: '',
            IdUserAutoriza: '',
        },

        form: new Form({
            Comentario: null,
            Password: null,
        }),
    }
  },
  mounted() {
    this.getData();
    },
  methods: {
    close() {
      this.form.clear()
      this.form.reset()
      this.visible = false
    },
    open({ action, item = null }) {
      this.form.clear()
      this.form.reset()
      this.visible = true
      this.form.IdCatalogoServicio = item
      this.form.action = action
    },
    confirmar(e){
      if (e) {
        this.visible = false
        this.$emit('confirm', {comt: this.form.Comentario, id: this.item.IdUserAutoriza})
      }else{
        this.visible = true
        this.loading = false
      }
      
    },
    async checkAutentication() {
        try {
            this.loading = true
            this.form.clear()
            
            // const response = await axios.post(this.apiResource, this.form.data());
            const response = await axios.post(this.apiValidate, this.form.data());

            if (response.status === 200) {
                this.$toast('success', 'Correcto')
                this.confirmar(true)
            }
        } catch (error) {
            if (error.response) {
            if (error.response.status === 422) {
                this.form.errors.set(error.response.data.errors);
            } else if (error.response.status === 401) {
                this.$toast('error', error.response.data.message);
                this.confirmar(false);
            } else {
                this.$emit('error', 'Error al confirmar la acción');
            }
        } else {
            console.error(error);
        }
        }finally {
            this.loading = false
        }
        
    },
    async getData() {
      try {
        const { data } = await axios.get(`${this.apiResource}`);
        this.item = data.data;  
      } catch (error) {
        //enviar mensaje de error
        console.error('Error al obtener los datos:', error);
      }
    },
  }
}
</script>

<template>
    <v-dialog v-model="dialog" persistent scrollable width="350">
        <v-card>
            <v-card-title >
                <!-- <v-icon v-if="icon" left>{{ icon }}</v-icon> style="background: #842b5f;" -->

                <span>{{ title }}</span>
                <v-spacer></v-spacer>
                <v-btn @click="close()" icon>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3" style="margin-top: 12px;">

                <v-row>
                    <!-- Estado -->
                    <v-col cols="12">
                        <v-select dense outlined :items="estados" label="Estado"
                            v-model="form.Estado" hide-details="auto" :error="form.errors.has('Estado')"
                            :error-messages="form.errors.get('Estado')"></v-select>
                    </v-col>
                    <!-- Respuesta -->
                    <v-col cols="12">
                        <v-textarea
                            solo
                            rows="3"
                            name="input-7-4"
                            v-model="form.Respuesta"
                            label="Respuesta"
                            hide-details="auto"
                            :error="form.errors.has('Respuesta')"
                            :error-messages="form.errors.get('Respuesta')"
                        ></v-textarea>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn
          color="primary"
          @click="onSubmit()"
          v-if="action == 'create'"
          :loading="saving"
          :disabled="loadingForm"
          >Guardar</v-btn
        >
        <v-btn
          color="success"
          @click="onSubmit()"
          v-if="action == 'edit'"
          :loading="saving"
          :disabled="loadingForm"
          >Actualizar</v-btn
        >
      </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

export default {

    data() {
        return {
            
            title: 'ATENDER REPORTE',

            loading: false,

            form: new Form({
                Id: null,
                IdPaciente: null, 
                Observacion: null,
                IdUsuarioAutoriza: null,
                Estado : null,
                Respuesta: null,
                IdUsuarioResuelve: null,
            }),
            estados: [
                //{ text: 'Registrado', value: '1' },
                { text: 'Resuelto', value: 2 },
                { text: 'No Resuelto', value: 3 },
            ],
            loadingForm: false,
            saving: false,
            dialog: false,
            action: 'create'
        }
    },

    methods: {

        open(item){
            this.form.errors.clear();
            this.form.reset()
            this.form.fill(item)
            this.dialog = true
            
        },

        close(){
            this.dialog = false
        },

        onSubmit(){
            this.form.errors.clear();
            if(this.form.Estado == 1){
                this.form.errors.set('Estado', 'El campo estado es obligatorio.');
                return
            }
            if(this.form.Estado == 3){
                if(this.form.Respuesta == '' || this.form.Respuesta == null){
                    this.form.errors.set('Respuesta', 'El campo respuesta es obligatorio.');
                    return
                } 
            }
            this.form.IdUsuarioResuelve = this.$user().IdEmpleado,
            this.form.FechaResolucion = this.$moment().format('YYYY-MM-DD HH:mm:ss')
            this.$emit('saveData','edit',null,this.form)
            this.$toast("success", 'Atendido');
            this.dialog = false
            
        }
    }
}
</script>

<style>

</style>

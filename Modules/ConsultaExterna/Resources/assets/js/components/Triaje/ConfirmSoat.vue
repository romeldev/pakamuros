<template>
    <v-dialog v-model="dialog" max-width="500px" persistent>
      <v-card>
        <v-card-title>
        </v-card-title>
        <v-card-text>
            <v-row>
                <v-col cols="12" class="pb-0">
                    <v-alert
                    text
                    dense
                    color="teal"
                    icon="mdi-alert"
                    border="left"
                        >
                        {{ message }}
                    </v-alert>
                </v-col>
                <v-col cols="12" class="pt-0">
                    <CBuscadorEmpleado @selectedByEmpleado="selected" 
                        label="Autorizado Por" 
                        :empleado="empleadoAutoriza"
                        :error="form.errors.has('IdUsuarioAutoriza')"
                        :error-messages="form.errors.get('IdUsuarioAutoriza')"
                         />
                </v-col>
            </v-row>
            
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn color="green darken-1" text @click="action('ACCEPT')">
            Aceptar
          </v-btn>
          <v-btn color="red darken-1" text @click="action('CANCEL')">
            Cancelar
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
</template>

<script>

export default {
    props: {
        info: {
            type: Object,
            default: () => ({})
        },
    },
    data() {
        return {
            //icon: 'mdi-file',
            //title: '',
            form: new Form({
                'IdUsuarioAutoriza': null,
            }),
            empleadoAutoriza: [],
            empleado: null,
            dialog: false,
            message: `El Paciente cuenta con SIS. ¿Desea continuar con fuente de financiamiento SOAT? de lo contrario registrar cita como SIS`,

        }
    },


    methods:{

        openForm(){
            this.form.reset()
            this.form.clear()
            this.dialog = true
        },
        closeForm(){
            this.form.reset()
            this.form.clear()
            this.dialog = false
        },

        selected(empleado){
            if (empleado) {
                this.form.IdUsuarioAutoriza = empleado.value
                this.empleado = empleado
            }else {
                this.form.IdUsuarioAutoriza = null
                this.empleado = null
            }
        },

        action(action){
            if(action == 'ACCEPT'){
                if(!this.form.IdUsuarioAutoriza){
                    this.form.errors.set('IdUsuarioAutoriza','El campo es Obligatorio')
                    return
                }
                this.$emit('value',action,this.empleado)
                this.empleadoAutoriza = []
            }else{
                this.$emit('value',action,this.empleado)
                this.empleadoAutoriza = []

            }
            this.closeForm()

        }
    }
}
</script>

<style>

</style>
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
                    icon="mdi-clock-fast"
                    border="left"
                        >
                        {{ message }}
                    </v-alert>
                </v-col>
                <v-col cols="12" class="pt-0">
                    <CBuscadorEmpleado @selected="selected" 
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
          <v-btn color="green darken-1" text @click="action('ACEPTAR')">
            Aceptar
          </v-btn>
          <v-btn color="red darken-1" text @click="action('CANCELAR')">
            Cancelar
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
</template>

<script>

import { mapState } from 'vuex';
export default {
    props: {
        info: {
            type: Object,
            default: () => ({})
        },
    },
    data() {
        return {
            icon: 'mdi-file',
            title: 'SERVICIO',
            form: new Form({
                'IdUsuarioAutoriza': null,
            }),
            empleadoAutoriza: [],
            empleado: null,
            dialog: false,
            message: `El paciente cuenta con SIS. ¿Desea continuar con SOAT? de lo contrario registrar cita como SIS`,

        }
    },

    computed: {
        ...mapState({
            config: state => state.system.config,
        }),

        esDeNuestroEstab() {
            return this.info.CodigoEstab == this.config.CodigoEstablecimiento
        }
    },

    methods:{
        submit(){

        },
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
            this.form.IdUsuarioAutoriza = empleado.value
            this.empleado = empleado
            console.log('empleado::'+JSON.stringify(empleado));
            
        },
        action(action){
            if(action == 'ACEPTAR'){
                console.log('action::'+action)
                
                if(!this.form.IdUsuarioAutoriza){
                    this.form.errors.set('IdUsuarioAutoriza','El campo es Obligatorio')
                    return
                }
                this.$emit('value',action,this.empleado)
            }else{
                this.$emit('value',action,this.empleado)

            }
            this.closeForm()

        }
    }
}
</script>

<style>

</style>
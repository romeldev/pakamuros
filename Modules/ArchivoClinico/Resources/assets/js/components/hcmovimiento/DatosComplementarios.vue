<template>
    <v-container class="mt-3">
        <v-row justify="space-between" >
            <v-col  cols="12" md="4" >
                <v-text-field dense outlined placeholder="Responsable de Salida"
                    v-model="empleadoArchivo"
                    readonly
                    label="Responsable de Salida"
                ></v-text-field>
            </v-col>
            <v-col  cols="12" md="4" >
                <BuscadorEmpleados @selected="selected"
                    label="Responsable de Transporte"
                    opcional="T"
                    :empleado="empleadosTransporte"
                    :error="form.errors.has('IdEmpleadoTransporte')"
                    :errorMessages="form.errors.get('IdEmpleadoTransporte')"
                />
            </v-col>
            <v-col  cols="12" md="4" >
                <BuscadorEmpleados @selected="selected"
                    label="Responsable de Recepción"
                    opcional="R"
                    :empleado="empleadosRecepcion"
                    :error="form.errors.has('IdEmpleadoRecepcion')"
                    :errorMessages="form.errors.get('IdEmpleadoRecepcion')" 
                />
            </v-col>
            <v-col  cols="12" md="6" class="pt-0">
                <v-text-field
                    v-model="form.Observacion"
                    label="Oservación"
                ></v-text-field>
            </v-col>
        </v-row>
    </v-container>
</template>

<script>
import BuscadorEmpleados from "./BuscadorEmpleado.vue";

export default {

    props:{
        action: { type: String, default: 'create' },
        empleadosTransporte: { type: Array, default: []},
        empleadosRecepcion: { type: Array, default: []},
        form: { type: Object, default: null},
        empleadoArchivo: { type: String, default: null}
    },
    components:{
        BuscadorEmpleados
    },

    data() {
        return {
        }
    },

    mounted(){

    },

    computed:{

    },

    methods: {

        selected(IdEmpleado, opcional){

            if (IdEmpleado) {
                opcional == 'T' ? this.form.IdEmpleadoTransporte = IdEmpleado : this.form.IdEmpleadoRecepcion = IdEmpleado
            }else{
                opcional == 'T' ? this.form.IdEmpleadoTransporte = null : this.form.IdEmpleadoRecepcion = null
            }

        },

    }
}
</script>

<style scoped>
</style>

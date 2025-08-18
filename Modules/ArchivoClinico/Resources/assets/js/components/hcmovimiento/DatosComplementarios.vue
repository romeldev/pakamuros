<template>
<div>
        <v-row dense class="mt-4 mr-0">
            <v-col  cols="12" sm="12" md="4" >
                <v-text-field dense outlined
                    v-model="empleadoArchivo"
                    readonly hide-details="auto"
                    label="Responsable de Salida"
                ></v-text-field>
            </v-col>
            <v-col  cols="12" sm="6" md="4" >
                <BuscadorEmpleados @selected="selected"
                    label="Responsable de Transporte"
                    opcional="T" hide-details="auto"
                    :empleado="empleadosTransporte"
                    :readonly="readonly"
                    :clearable="clearable"
                    :error="form.errors.has('IdEmpleadoTransporte')"
                    :errorMessages="form.errors.get('IdEmpleadoTransporte')"
                />
            </v-col>
            <v-col  cols="12" sm="6" md="4" >
                <BuscadorEmpleados @selected="selected"
                    label="Responsable de Recepción"
                    opcional="R" hide-details="auto"
                    :empleado="empleadosRecepcion"
                    :readonly="readonly"
                    :clearable="clearable"
                    :error="form.errors.has('IdEmpleadoRecepcion')"
                    :errorMessages="form.errors.get('IdEmpleadoRecepcion')" 
                />
            </v-col>
            <v-col  cols="12" md="12">
                <v-text-field outlined dense hide-details="auto"
                    v-model="form.Observacion"
                    label="Oservación"
                    :readonly="readonly"
                    :clearable="clearable"
                ></v-text-field>
            </v-col>
        </v-row>
        </div>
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
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },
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

<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2" outlined>
            <span class="font-weight-bold">
                {{ title }}
            </span>

            <v-btn class="ml-3" icon small @click="openBuscarCuentaHosp()" v-if="!form.Atencion.IdAtencion">
                <v-icon>mdi-magnify</v-icon>
            </v-btn>
            <v-btn class="ml-3" icon small @click="clearCuentaHosp()" v-if="form.Atencion.IdAtencion && !form.SolicitudSop.IdSolicitudSop">
                <v-icon>mdi-delete-outline</v-icon>
            </v-btn>
        </v-card-subtitle>
        <v-card-text>
            <v-row no-gutters>
                <v-col cols="12">
                    Cuenta: {{ this.form.Atencion.IdCuenta }}
                </v-col>
                <v-col cols="12">
                    Paciente: {{ this.form.Atencion.ApellidosNombres }}
                </v-col>
                <v-col cols="12" sm="6">
                    N° Historia: {{ this.form.Atencion.NumeroHistoria }}
                </v-col>
                <v-col cols="12" sm="">
                    N° Archivo: {{ this.form.Atencion.NumeroArchivo }}
                </v-col>
                <v-col cols="12" sm="6">
                    Sexo: {{ this.form.Atencion.Sexo }}
                </v-col>
                <v-col cols="12" sm="">
                    Edad: {{ this.form.Atencion.Edad }}
                </v-col>
            </v-row>
        </v-card-text>
        <BuscarCuentaHosp ref="BuscarCuentaHosp" @select="handleBuscarCuentaHosp" />
    </v-card>
</template>

<script>
import BuscarCuentaHosp from './BuscarCuentaHosp.vue'

export default {
    components: {
        BuscarCuentaHosp
    },

    props: {
        form: {
            type: Object,
            required: true
        },

        readonly: {
            type: Boolean,
            default: false
        },
    },

    data() {
        return {
            title: 'CUENTA - HOSPITALIZACIÓN',
        }
    },

    methods: {
        openBuscarCuentaHosp() {
            this.$nextTick(() => {
                this.$refs.BuscarCuentaHosp.open({Fecha: this.form.FechaProg })
            })
        },

        handleBuscarCuentaHosp(data) {
            this.form.Atencion.IdAtencion = data.IdAtencion
            this.form.Atencion.IdCuenta = data.IdCuenta
            this.form.Atencion.ApellidosNombres = data.ApellidosNombres
            this.form.Atencion.Edad = data.Edad
            this.form.Atencion.Sexo = data.Sexo
            this.form.Atencion.NumeroHistoria = data.NumeroHistoria
            this.form.Atencion.NumeroArchivo = data.NumeroArchivo
        },

        clearCuentaHosp() {
            this.form.Atencion.IdAtencion = null
            this.form.Atencion.IdCuenta = null
            this.form.Atencion.ApellidosNombres = null
            this.form.Atencion.Edad = null
            this.form.Atencion.Sexo = null
            this.form.Atencion.NumeroHistoria = null
            this.form.Atencion.NumeroArchivo = null
        }
    }
}
</script>

<style>

</style>
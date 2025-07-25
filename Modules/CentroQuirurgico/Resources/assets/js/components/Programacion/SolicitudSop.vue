<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2" outlined>
            <span class="font-weight-bold">
                {{ title }}
            </span>

            <div v-if="!form.Atencion.IdAtencion">
                <v-btn class="ml-3" icon small @click="openBuscarSolicitudSop()" v-if="!form.SolicitudSop.IdSolicitudSop">
                    <v-icon>mdi-magnify</v-icon>
                </v-btn>
                <v-btn class="ml-3" icon small @click="clearSolicitudSop()" v-else>
                    <v-icon>mdi-delete-outline</v-icon>
                </v-btn>
            </div>
        </v-card-subtitle>
        <v-card-text>
            <v-row no-gutters>
                <v-col cols="12">
                    ID Solicitud: {{ this.form.SolicitudSop.IdSolicitudSop }}
                </v-col>
                <v-col cols="12">
                    Fecha Cirugía: {{ this.form.SolicitudSop.fecha_estimada_qx ? $moment(this.form.SolicitudSop.fecha_estimada_qx).format('DD/MM/YYYY') : '' }}
                </v-col>
                <v-col cols="12">
                    Paciente: {{ this.form.SolicitudSop.Paciente }}
                </v-col>
                <v-col cols="12">
                    Cirujano: {{ this.form.SolicitudSop.Cirujano }}
                </v-col>
                <v-col cols="12">
                    Servicio Origen: {{ this.form.SolicitudSop.ServicioOrigen }}
                </v-col>
                <v-col cols="12" sm="6">
                    N° Historia: {{ this.form.SolicitudSop.NumeroHistoria }}
                </v-col>
                <v-col cols="12" sm="6">
                    N° Archivo: {{ this.form.SolicitudSop.NumeroArchivo }}
                </v-col>
            </v-row>
        </v-card-text>
        <BuscarSolicitudSop ref="BuscarSolicitudSop" @select="handleBuscarSolicitudSop" />
    </v-card>
</template>

<script>
import BuscarSolicitudSop from './BuscarSolicitudSop.vue'

export default {
    components: {
        BuscarSolicitudSop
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
            title: 'SOLICITUD - SOP',
        }
    },

    methods: {
        openBuscarSolicitudSop(){
            const fechaSolicitud = this.form.FechaProg? this.$moment(this.form.FechaProg).add(1 , 'days').format('YYYY-MM-DD'): null
            this.$refs.BuscarSolicitudSop.open({
                Fecha: fechaSolicitud,
                NumeroHistoria: this.form.Atencion.NumeroHistoria,
            })
        },

        convertMinutesToHours(minutes) {
            const horas = Math.floor(minutes / 60)
            const minutosRestantes = minutes % 60
            return this.pad(horas, 2) + ":" + this.pad(minutosRestantes, 2);
        },

        handleBuscarSolicitudSop(data) {
            this.form.SolicitudSop.IdSolicitudSop = data.IdSolicitudSop
            this.form.SolicitudSop.IdPaciente = data.Paciente.IdPaciente
            this.form.SolicitudSop.Paciente = data.Paciente.ApellidosNombres
            this.form.SolicitudSop.NumeroHistoria = data.Paciente.NumeroHistoria
            this.form.SolicitudSop.NumeroArchivo = data.Paciente.NumeroArchivo
            this.form.SolicitudSop.ServicioOrigen = data.ServicioOrigen
            this.form.SolicitudSop.IdCirujano = data.IdCirujano
            this.form.SolicitudSop.Cirujano = data.Cirujano
            this.form.Atencion.idFuenteFinanciamiento = data.idFuenteFinanciamiento

            this.form.TiempoHoras = this.convertMinutesToHours(data.TiempoHoras*60)
            this.form.Diagnosticos = data.Diagnosticos
            this.form.Procedimientos = data.Procedimientos
            this.form.Cirujanos.push({
                IdEmpleado: data.IdCirujano,
                ApellidosNombres: data.Cirujano,
            })
        },

        clearSolicitudSop() {
            this.form.SolicitudSop.IdSolicitudSop = null
            this.form.SolicitudSop.IdPaciente = null
            this.form.SolicitudSop.Paciente = null
            this.form.SolicitudSop.ServicioOrigen = null
            this.form.SolicitudSop.IdCirujano = null
            this.form.SolicitudSop.Cirujano = null

            this.form.TiempoHoras = []
            this.form.Diagnosticos = []
            this.form.Procedimientos = []
            this.form.Cirujanos = []
        },

        pad(num, size) {
            var s = num + "";
            while (s.length < size) s = "0" + s;
            return s;
        },
    }
}
</script>

<style>

</style>
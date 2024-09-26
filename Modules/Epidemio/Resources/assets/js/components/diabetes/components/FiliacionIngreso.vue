<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2" outlined>
            <span class="font-weight-bold">
                {{ title }}
            </span>
        </v-card-subtitle>
        <v-card-text>
            <v-row no-gutters>
                <v-col cols="12" sm="6">
                    <v-row no-gutters>
                        <v-col cols="12">
                            <b> Cuenta:</b>
                            {{ atencion.IdCuenta }}
                            <v-chip class="ml-3" x-small dark :color="atencion.EstadoCuentaColor">
                                {{ atencion.EstadoCuenta }}
                            </v-chip>
                        </v-col>
                        <v-col cols="12">
                            <b>Financiamiento:</b> {{ atencion.FuenteFinanciamiento }}
                            <span v-if="atencion.IdFuenteFinanciamiento == 3" v-html="atencion.CodigoAsegurado"></span>
                        </v-col>
                        <v-col cols="12">
                            <b>Servicio:</b> {{ atencion.ServicioIngreso }}
                        </v-col>
                        <v-col cols="12">
                            <b>Fecha:</b> {{ atencion.FechaHoraIngreso | moment('DD/MM/YYYY HH:mm a') }}
                        </v-col>
                        <v-col cols="12">
                            <b>Cond.Estab:</b>
                            {{ condiciones.find(x => x.value == atencion.IdTipoCondicionAlEstab)?.text }}
                        </v-col>
                        <v-col cols="12">
                            <b>Cond.Servicio:</b>
                            {{ condiciones.find(x => x.value == atencion.IdTipoCondicionAlServicio)?.text }}
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-row no-gutters>
                        <v-col cols="12">
                            <b>Médico:</b> {{ atencion.MedicoIngreso }}
                        </v-col>
                        <v-col cols="12">
                            <b>Diagnósticos:</b>
                            <ul style="margin-bottom: 0; list-style-type: none;">
                                <li v-for="(diagnostico, key) in diagnosticos" :key="key">
                                    <b>{{ diagnostico.Codigo }}:</b>
                                    {{ diagnostico.Diagnostico }} - <i>({{ diagnostico.SubClasificacionDx }})</i>
                                </li>
                            </ul>
                        </v-col>
                    </v-row>
                </v-col>


            </v-row>

        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex';

export default {
    props: {
        atencion: { type: Object },
        diagnosticos: { type: Array, default: () => [] },
    },

    data() {
        return {
            title: 'INFORMACION - INGRESO',

            countdown: '',

        }
    },

    computed: {
        ...mapState({
            condiciones: state => state.repo.maestras.tiposCondicionPaciente,
        }),
    },

    mounted() {
        this.updateCountdown();
        this.timer = setInterval(this.updateCountdown, 1000);
    },

    beforeDestroy() {
        clearInterval(this.timer);
    },

    methods: {
        updateCountdown() {
            let fecha = this.atencion.FechaHoraIngreso
            // fecha = '2023-02-06 15:09:00'

            let diff = this.$moment().diff(this.$moment(fecha));
            let days = Math.floor(diff / (1000 * 60 * 60 * 24));
            let hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            let minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            let seconds = Math.floor((diff % (1000 * 60)) / 1000);

            if (days == 0) {
                if (hours == 0) {
                    if (minutes == 0) {
                        this.countdown = `${seconds} segundos`;
                    } else {
                        this.countdown = `${minutes} minutos`;
                    }
                } else {
                    this.countdown = `${hours} horas`;
                }
            } else {
                this.countdown = `${days} dias`;
            }
            // this.countdown = `${days}d ${hours}h ${minutes}m ${seconds}s`
        }
    }
}
</script>

<style></style>

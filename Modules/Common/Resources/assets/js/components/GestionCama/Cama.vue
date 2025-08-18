<template>
    <v-card outlined :color="cama.Color || ''">
        <v-card-subtitle class="d-flex py-2">
            <span :class="{ 'white--text': cama.EsAislado }" class="font-weight-bold text-uppercase">{{ `${cama.Tipo} ${cama.Codigo}` }}</span>
            <v-tooltip top  v-if="esPrestamo">
                <template v-slot:activator="{ on, attrs }">
                    <v-chip x-small v-bind="attrs" v-on="on" class="ml-1" style="margin-top: 2px;">
                        Préstamo
                    </v-chip>
                </template>
                <span>{{ cama.ServicioPropietario }}</span>
            </v-tooltip>
            <v-spacer></v-spacer>
            

            <v-btn icon small dark title="Recibir" v-if="cama.IdEstado == 1 || cama.IdEstado == 3" @click="onRecibir()">
                <v-icon>mdi-hand-extended</v-icon>
            </v-btn>

            <v-menu offset-y v-if="cama.IdEstado==3">
                <template v-slot:activator="{ on, attrs }">
                    <v-btn icon small
                        v-bind="attrs"
                        v-on="on"
                        dark
                        class="ml-3"
                    >
                        <v-icon>mdi-cog</v-icon>
                    </v-btn>
                </template>
                <!-- <v-list dense class="py-0">
                    <v-list-item @click="onLiberar()" v-if="cama.IdEstado===3">
                        <v-list-item-title>Liberar</v-list-item-title>
                    </v-list-item> -->
                    <!-- <v-list-item>
                        <v-list-item-title>Atencion médica</v-list-item-title>
                    </v-list-item>
                    <v-list-item>
                        <v-list-item-title>Atencion enfermería</v-list-item-title>
                    </v-list-item>
                    <v-list-item>
                        <v-list-item-title>Atencion obstétrica</v-list-item-title>
                    </v-list-item> -->
                <!-- </v-list> -->
            </v-menu>

        </v-card-subtitle>
        <v-card-text>
            <div class="text-truncate mb-1" :class="{ 'white--text': cama.EsAislado }">
                <span v-if="cama.IdPaciente">
                    <v-avatar color="white" size="28" title="Masculino" v-if="cama.Paciente.IdTipoSexo==1">
                        <v-icon dark color="blue">
                            mdi-face-man
                        </v-icon>
                    </v-avatar>
                    <v-avatar color="white" size="28" title="Femenino" v-else>
                        <v-icon dark color="pink">
                            mdi-face-woman
                        </v-icon>
                    </v-avatar>
                    {{ cama.Paciente.ApellidosNombres }}
                </span>
                <span v-else>
                    <v-avatar color="white" size="28" title="Libre">
                        <v-icon dark color="grey">
                            mdi-incognito
                        </v-icon>
                    </v-avatar>
                </span>
            </div>
            <div class="font-weight-bold" :class="{ 'white--text': cama.EsAislado }">
                HC: {{ cama.Paciente.NumeroHistoria }}
                
                <span class="ml-3" v-if="cama.IdCuenta">
                    CTA: {{ cama.IdCuenta }}
                </span>
                <v-btn
                    small
                    icon
                    class="mr-2"
                    title="Ir a la atención de enfermería" 
                    v-if="cama.Paciente.NumeroHistoria && cama.IdCuenta"
                    @click="goAtencionEnf(cama.IdAtencion)"
                    >
                    <v-avatar size="32">
                        <img src="/img/icon/enfermera.png">
                    </v-avatar>
                </v-btn>
                <v-btn
                    small
                    icon
                    class="mr-2"
                    title="Ir a la atención médica" 
                    v-if="cama.Paciente.NumeroHistoria && cama.IdCuenta"
                    @click="goAtencionEmerHospi(cama)"
                    >
                    <v-avatar size="32">
                        <img src="/img/icon/medico.png">
                    </v-avatar>
                </v-btn>
                
            </div>
            
        </v-card-text>
    </v-card>
</template>

<script>
import { padEnd } from 'lodash'

export default {
    props: {
        cama: {
            type: Object,
            defaul: () => ({}),
        },
    },

    computed:{
        esPrestamo(){
            return this.cama.IdServicioPropietario != this.cama.IdServicioActual
        }
    },

    methods: {
        onLiberar() {
            this.$emit('click:liberar', JSON.parse(JSON.stringify(this.cama)))
        },

        onRecibir() {
            this.$emit('click:recibir', JSON.parse(JSON.stringify(this.cama)))
        },

        goAtencionEnf(IdAtencion) {
            window.open(`/spa/enfermeria/atencion/${IdAtencion}`, '_blank')
        },

        goAtencionEmerHospi(cama) {                       
            if(cama.UltimaEstancia?.LlegoAlServicio){
                window.open(`/spa/emergencia/atencion/${cama.IdAtencion}`, '_blank')
            }else this.$toast("info", "El Paciente todavía no ha sido recibido en el servicio");
            
           
        },
    }
}
</script>

<style>

</style>
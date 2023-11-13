<template>
    <v-card outlined>
        <v-card-subtitle>
            {{ title  }}
        </v-card-subtitle>

        <v-card-text>
            <table width="100%" border="1" class="text-center">
                <tr>
                    <td colspan="1" width=""></td>
                    <td colspan="1" width="40px"></td>
                    <td colspan="1" width=""></td>
                    <td colspan="1" width=""></td>
                    <td colspan="1" width="40px"></td>
                    <td colspan="1" width=""></td>
                    <td colspan="1" width="40px"></td>
                    <td colspan="1" width=""></td>
                    <td colspan="1" width=""></td>
                    <td colspan="1" width="40px"></td>
                    <td colspan="1" width=""></td>
                    <td colspan="1" width="40px"></td>
                    <td colspan="1" width=""></td>
                    <td colspan="1" width="40px"></td>
                </tr>
                <tr>
                    <td colspan="14" class="text-bold">ATIVIDADES PREVENTIVAS Y OTROS</td>
                </tr>
                <tr>
                    <td colspan="3" class="">PESO (Kg)</td>
                    <td colspan="3" class="">{{ $peso }}</td>
                    <td colspan="2" class="">TALLA (cm)</td>
                    <td colspan="2" class="">{{ $talla }}</td>
                    <td colspan="2" class="">P.A.(mmHg)</td>
                    <td colspan="2" class="">{{ $presion }}</td>
                </tr>
                <tr>
                    <td colspan="2" class="text-bold">DE LA GESTANTE</td>
                    <td colspan="5" class="text-bold">RECIEN NACIDO</td>
                    <td colspan="5" class="text-bold">GESTANTE/ RN/ NIÑO/ ADOLESCENTE/ JOVEN Y ADULTO/ ADULTO MAYOR</td>
                    <td colspan="2" class="text-bold">JOVEN Y ADULTO</td>
                </tr>
                <tr>
                    <td colspan="1" class="">CPN (N°)</td>
                    <td colspan="1" class="">***</td>
                    <td colspan="4" class="">EDAD GEST RN (SEM)</td>
                    <td colspan="1" class="bbr wx">***</td>
                    <td colspan="2" class="">CRED N°</td>
                    <td colspan="1" class="">***</td>
                    <td colspan="1" class="">PAB (cm)</td>
                    <td colspan="1" class="">***</td>
                    <td colspan="1" class="">EVALUACION INTEGRAL</td>
                    <td colspan="1" class="">***</td>
                </tr>

                <tr>
                    <td colspan="1" class="">EDAD GEST</td>
                    <td colspan="1" class="">***</td>
                    <td colspan="1" class="" rowspan="2">APGAR</td>
                    <td colspan="1" class="" rowspan="2">1°</td>
                    <td colspan="1" class="" rowspan="2">***</td>
                    <td colspan="1" class="" rowspan="2">5°</td>
                    <td colspan="1" class="" rowspan="2">***</td>
                    <td colspan="2" class="">R.N PREMATURO</td>
                    <td colspan="1" class="">***</td>
                    <td colspan="1" class="">TAP/EEPD o TEPSI</td>
                    <td colspan="1" class="">***</td>
                    <td colspan="2" class="">ALDULTO MAYOR</td>
                </tr>
                <tr>
                    <td colspan="1" class="">ALTURA UTERINA</td>
                    <td colspan="1" class="">***</td>
                    <!-- <td colspan="1" class="bbr">APGAR</td>
                    <td colspan="1" class="bbr">1°</td>
                    <td colspan="1" class="bbr">***</td>
                    <td colspan="1" class="bbr">5°</td>
                    <td colspan="1" class="bbrl">***</td> -->
                    <td colspan="2" class="">BAJO PESO AL NACER</td>
                    <td colspan="1" class="">***</td>
                    <td colspan="1" class="">CONSEJERIA NUTRICIONAL</td>
                    <td colspan="1" class="">***</td>
                    <td colspan="1" class="">VACAM</td>
                    <td colspan="1" class="">***</td>
                </tr>
                <tr>
                    <td colspan="1" class="">PARTO VERTICAL</td>
                    <td colspan="1" class="">***</td>
                    <td colspan="4" class="">Corte Tardio de Cordón (2 a 3 min)</td>
                    <td colspan="1" class="">***</td>
                    <td colspan="2" class="">ENFER. CONGENITA / SECUELA AL NACER</td>
                    <td colspan="1" class="">***</td>
                    <td colspan="1" class="">CONSEJERIA INTEGRAL</td>
                    <td colspan="1" class="">***</td>
                    <td colspan="1" class="">TAMIZAJE DE SALUD MENTAL</td>
                    <td colspan="1" class="">***</td>
                </tr>
                <tr>
                    <td colspan="1" class="">CONTROL PUERP (N°)</td>
                    <td colspan="1" class="">***</td>
                    <td colspan="5" class=""></td>
                    <td colspan="2" class="">N° FAMILIARES DE GEST / PUERP. CASA MAT.</td>
                    <td colspan="1" class="">***</td>
                    <td colspan="1" class="">IMC (Kg/M<sup>2</sup>)</td>
                    <td colspan="1" class="">{{ $imc }}</td>
                    <td colspan="2" class="">***</td>
                </tr>
            </table>

        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex';

export default {

    data() {
        return {
            title: 'ACTIVIDADES PREVENTIVAS',

            semanas: Array.from({length: 27}, (v, i) => i + 13),

            form: new Form({

                // General
                Peso: null,
                Talla: null,
                Presion: null,

                // Gestante
                Cpn: null,
                EdadGest: null,
                AlturaUterina: null,
                PartoVertical: null,
                ControlPuerp: null,


                // Recien Nacido
                EdadGestRn: null,
                Apgar1: null,
                Apgar5: null,
                CorteTardioCordon: null,

                // Todos
                Cred: null,
                RnPrematuro: null,
                BajoPesoNacer: null,
                EnferCongenita: null,
                NroFamiliaresGest: null,

                Pab: null,
                Tap: null,
                ConsejeriaNutricional: null,
                ConsejeriaIntegral: null,
                Imc: null,

                // Joven y Adulto
                EvaluacionIntegral: null,

                // EdultoMayor
                Vacam: null,
                TamizajeSaludMental: null,
            }),
        }
    },

    async mounted() {
        await this.$store.dispatch('externa/atencion/getActividadesPreventivas')
    },

    computed: {
        ...mapState({
            periodo: state => state.externa.atencion.periodoGestante,
        }),

        controles() {
            return this.periodo.Controles || [];
        },
    },
}
</script>

<style scoped>
    .text-bold {
        font-weight: bold;
    }

    .text-center {
        text-align: center;
    }
</style>
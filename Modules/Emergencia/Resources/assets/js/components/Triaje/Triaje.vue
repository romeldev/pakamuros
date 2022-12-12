<template>
    <v-card flat>
        <!-- <v-card-title>
            Edad en dias:{{ edadDias}}
        </v-card-title> -->
        <v-card-text>
            <v-row>
                <!-- Presion -->
                <v-col cols="12" sm="6" md="4">
                    <!-- <v-text-field dense
                        label="Presion"
                        v-model="form.Presion"
                        hide-details="auto"
                        :error="form.errors.has('Presion')"
                        :error-messages="form.errors.get('Presion')"
                    ></v-text-field> -->

                    <SimpleMask
                        v-model="form.Presion"
                        label="Presion"
                        v-bind:properties="{
                            readonly: false,
                            outlined: false,
                            dense: true,
                            error: form.errors.has('Presion'),
                            errorMessages: form.errors.get('Presion'),
                            hideDetails: 'auto'
                        }"
                        v-bind:options="{
                            humanMask: '###/###',
                            machineMask: '###/###',
                            empty: null,
                            applyAfter: false,
                            alphanumeric: true,
                            lowerCase: false,
                        }"
                    />

                </v-col>
                <!-- Temp -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Temperatura"
                        v-model="form.Temp"
                        hide-details="auto"
                        :error="form.errors.has('Temp')"
                        :error-messages="form.errors.get('Temp')"
                        suffix="°C"


                    ></v-text-field>
                </v-col>
                <!-- Peso -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Peso"
                        v-model="form.Peso"
                        hide-details="auto"
                        :error="form.errors.has('Peso')"
                        :error-messages="form.errors.get('Peso')"
                        suffix="Kg"
                    ></v-text-field>
                </v-col>
                <!-- Talla -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Talla"
                        v-model="form.Talla"
                        hide-details="auto"
                        :error="form.errors.has('Talla')"
                        :error-messages="form.errors.get('Talla')"
                        suffix="cm"
                    ></v-text-field>
                </v-col>
                <!-- Pulso -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Pulso"
                        v-model="form.Pulso"
                        hide-details="auto"
                        :error="form.errors.has('Pulso')"
                        :error-messages="form.errors.get('Pulso')"
                    ></v-text-field>
                </v-col>
                <!-- Sato2 -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        :label="`SATO2 ${rangoSat}`"
                        v-model="form.Sato2"
                        hide-details="auto"
                        :error="form.errors.has('Sato2')"
                        :error-messages="form.errors.get('Sato2')"
                        suffix="%"
                    ></v-text-field>
                </v-col>
                <!-- Fr -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="F.Respiratoria"
                        v-model="form.Fr"
                        hide-details="auto"
                        :error="form.errors.has('Fr')"
                        :error-messages="form.errors.get('Fr')"
                    ></v-text-field>
                </v-col>
                <!-- Fc -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="F.Cardiaca"
                        v-model="form.Fc"
                        hide-details="auto"
                        :error="form.errors.has('Fc')"
                        :error-messages="form.errors.get('Fc')"
                    ></v-text-field>
                </v-col>
            </v-row>

            <v-row>
                <v-col>
                    <alerta-valor title="Frecuencia Cardiaca" :estado="validarFC"></alerta-valor>
                    <alerta-valor title="Frecuencia Respiratoria" :estado="validarFR"></alerta-valor>
                    <alerta-valor title="Saturacion Oxigeno" :estado="validarSat"></alerta-valor>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import SimpleMask from "@/components/common/SimpleMask.vue";
import AlertaValor from './AlertaValor.vue'

export default {
    props: {
        form: {
            type: Object,
            default: () => {}
        }
    },
    components: {
        SimpleMask,
        AlertaValor,
    },


    data() {
        return {
            validar: {
                Presion: null,
                Sistole: null,
                Diastole: null,
                Temp: [36, 37],
                Peso: null,
                Talla: null,
                Pulso: null,
                Sato2: null,
                Fr: null,
                Fc: null,
            }
        }
    },

    computed: {
        rangoSat() {
            return '('+[95, 100].join('-')+')'
        },

        edadDias() {
            let tipoEdad = this.form.IdTipoEdad
            let edad = this.isNull(this.form.Edad)? 0: parseInt(this.form.Edad)
            if(isNaN(edad)) edad = 0

            if( !this.isNull(tipoEdad) ){
                if( tipoEdad==1) { //anios
                    return edad * 365
                }
                if( tipoEdad==2) { //mes
                    return edad * 30
                }
                if( tipoEdad==3) { //dias
                    return edad * 1
                }
                if( tipoEdad==4) { //horas
                    return edad * 0
                }
            }
            return 0
        },

        validarFC() {
            let result = null
            let valor = parseFloat(this.form.Fc)
            if(this.edadDias > 0 && !isNaN(valor)) {
                if( this.edadDias <= 90){
                    if(valor < 110){
                        result = 'down'
                    }else if(valor > 160){
                        result = 'up'
                    }
                }else if( this.edadDias <= 180){
                    if(valor < 110){
                        result = 'down'
                    }else if(valor > 150){
                        result = 'up'
                    }
                }else if( this.edadDias <= 365){
                    if(valor < 90){
                        result = 'down'
                    }else if(valor > 130){
                        result = 'up'
                    }
                }else if( this.edadDias <= 1095){
                    if(valor < 80){
                        result = 'down'
                    }else if(valor > 125){
                        result = 'up'
                    }
                }else if( this.edadDias <= 2190){
                    if(valor < 70){
                        result = 'down'
                    }else if(valor > 125){
                        result = 'up'
                    }
                }else if( this.edadDias <= 4380){
                    if(valor < 60){
                        result = 'down'
                    }else if(valor > 100){
                        result = 'up'
                    }
                }else{
                    if(valor < 60){
                        result = 'down'
                    }else if(valor > 100){
                        result = 'up'
                    }
                }
            }
            return result
        },

        validarFR() {
            let result = null
            let valor = parseFloat(this.form.Fr)
            if(this.edadDias > 0 && !isNaN(valor)) {
                if( this.edadDias <= 90){
                    if(valor < 30){
                        result = 'down'
                    }else if(valor > 60){
                        result = 'up'
                    }
                }else if( this.edadDias <= 180){
                    if(valor < 30){
                        result = 'down'
                    }else if(valor > 45){
                        result = 'up'
                    }
                }else if( this.edadDias <= 365){
                    if(valor < 25){
                        result = 'down'
                    }else if(valor > 40){
                        result = 'up'
                    }
                }else if( this.edadDias <= 1095){
                    if(valor < 20){
                        result = 'down'
                    }else if(valor > 30){
                        result = 'up'
                    }
                }else if( this.edadDias <= 2190){
                    if(valor < 20){
                        result = 'down'
                    }else if(valor > 25){
                        result = 'up'
                    }
                }else if( this.edadDias <= 4380){
                    if(valor < 14){
                        result = 'down'
                    }else if(valor > 22){
                        result = 'up'
                    }
                }else{
                    if(valor < 12){
                        result = 'down'
                    }else if(valor > 18){
                        result = 'up'
                    }
                }
            }
            return result
        },

        validarSat() {
            let result = null
            let valor = parseInt(this.form.Sato2)
            if(!isNaN(valor)) {
                if(valor < 95){
                    result = 'down'
                }else if(valor > 100){
                    result = 'up'
                }
            }
            return result
        }
    },


    methods: {

    }
}
</script>

<style>

</style>

<template>
    <v-card flat>
        <!-- <v-card-title>
            Edad en dias:{{ edadDias}}
        </v-card-title> -->
        <v-card-text>
            <v-row>
                <!-- Presion -->
                <!-- <v-col cols="12" sm="6" md="4">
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
                </v-col> -->

                <!-- PresionSistolica -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        :label="`Presion.S ${rangeStr(vnPS)}`"
                        v-model="form.PresionSistolica"
                        hide-details="auto"
                        :error="form.errors.has('PresionSistolica')"
                        :error-messages="form.errors.get('PresionSistolica')"
                    ></v-text-field>
                </v-col>

                <!-- PresionDiastolica-->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        :label="`Presion.D ${rangeStr(vnPD)}`"
                        v-model="form.PresionDiastolica"
                        hide-details="auto"
                        :error="form.errors.has('PresionDiastolica')"
                        :error-messages="form.errors.get('PresionDiastolica')"
                    ></v-text-field>
                </v-col>

                <!-- Temp -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        :label="`Temperatura ${rangeStr(vnTemp)}`"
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
                        :label="`Pulso ${rangeStr(vnPulso)}`"
                        v-model="form.Pulso"
                        hide-details="auto"
                        :error="form.errors.has('Pulso')"
                        :error-messages="form.errors.get('Pulso')"
                    ></v-text-field>
                </v-col>
                <!-- Sato2 -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        :label="`SATO2 ${rangeStr(vnSAT)}`"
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
                        :label="`F.Respiratoria ${rangeStr(vnFR)}`"
                        v-model="form.Fr"
                        hide-details="auto"
                        :error="form.errors.has('Fr')"
                        :error-messages="form.errors.get('Fr')"
                    ></v-text-field>
                </v-col>
                <!-- Fc -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        :label="`F.Cardiaca ${rangeStr(vnFC)}`"
                        v-model="form.Fc"
                        hide-details="auto"
                        :error="form.errors.has('Fc')"
                        :error-messages="form.errors.get('Fc')"
                    ></v-text-field>
                </v-col>
            </v-row>

            <!-- <v-row>
                <v-col>
                    <alerta-valor title="Frecuencia Cardiaca" :estado="validarFC"></alerta-valor>
                    <alerta-valor title="Frecuencia Respiratoria" :estado="validarFR"></alerta-valor>
                    <alerta-valor title="Saturacion Oxigeno" :estado="validarSat"></alerta-valor>
                </v-col>
            </v-row> -->
        </v-card-text>
    </v-card>
</template>

<script>
import SimpleMask from "@/components/common/SimpleMask.vue";
import AlertaValor from './AlertaValor.vue'

export default {
    props: {
        form: { type: Object, default: () => {} },
        valoresNormalesAll: { type: Array, default: () => [] },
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
            },

            PESO: 1,    //no
            TALLA: 2,   //no
            PS: 4,
            PD: 5,
            TEMP: 6,
            FC: 7,
            FR: 8,
            PULSO: 9,
            SAT: 10,
        }
    },

    computed: {

        valoresNormales() {
            const IdTipoSexo = parseInt(this.form.IdTipoSexo)

            const EdadDias300Anios = 300 * 365;

            return this.valoresNormalesAll.filter(x => {
                const EdadFinalEnDia = x.EdadFinalEnDia!=null? x.EdadFinalEnDia: EdadDias300Anios

                const matchSexo = [IdTipoSexo, 0].includes(x.SexoPaciente)

                const matchEdad = x.EdadInicialEnDia <= this.edadDias && this.edadDias <= EdadFinalEnDia

                return matchSexo && matchEdad
            })
        },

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
                    return edad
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
        },

        vnPS() { return this.getValorNormal(this.PS) },
        vnPD() { return this.getValorNormal(this.PD) },
        vnFR() { return this.getValorNormal(this.FR) },
        vnFC() { return this.getValorNormal(this.FC) },
        vnSAT() { return this.getValorNormal(this.SAT) },
        vnPulso() { return this.getValorNormal(this.PULSO) },
        vnTemp() { return this.getValorNormal(this.TEMP) },

    },


    methods: {

        rangeStr(vn) {
            let range = this.rangeArr(vn)

            if(range.length > 0) {
                return '['+ range.join(' - ')+' ]'
            }
            return ''
        },

        rangeArr(vn) {
            let range = []
            if(vn){
                range = [
                    parseInt(vn.ValorNormalMinimo),
                    parseInt(vn.ValorNormalMaximo),
                ]
            }
            return range
        },

        getValorNormal(key) {
            let range = []
            let item = this.valoresNormales.find(x => x.IdTriajeVariable==key) || null
            return item
            // if(item){
            //     range = [
            //         parseInt(item.ValorNormalMinimo),
            //         parseInt(item.ValorNormalMaximo),
            //     ]
            // }
            // return range
        },
    }
}
</script>

<style>

</style>

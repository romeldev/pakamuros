<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-spacer></v-spacer>
            <v-btn class="primary" small @click="onSubmit()" :loading="saving"> Guardar </v-btn>
        </v-card-subtitle>
        <v-card-text>
            <v-row class="pt-5">
                <v-col cols="12">
                    <v-text-field dense outlined
                        type="date"
                        label="Fecha Apertura"
                        v-model="form.FechaApertura"
                        hide-details="auto"
                        :error="form.errors.has('FechaApertura')"
                        :error-messages="form.errors.get('FechaApertura')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        type="date"
                        label="FUR"
                        v-model="form.Fur"
                        hide-details="auto"
                        :error="form.errors.has('Fur')"
                        :error-messages="form.errors.get('Fur')"
                        :readonly="readonly"
                        @keyup="handleFur"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        type="date"
                        label="Fecha Ecografía"
                        v-model="form.FechaEcografia"
                        hide-details="auto"
                        :error="form.errors.has('FechaEcografia')"
                        :error-messages="form.errors.get('FechaEcografia')"
                        :readonly="readonly"
                        @keyup="handleFechaEcografia"
                    ></v-text-field>
                </v-col>

                <v-col cols="12" sm="6" md="4">
                    <v-select dense outlined
                        :items="tiposCalculo"
                        label="Calculo EG"
                        v-model="form.CalculoEg"
                        hide-details="auto"
                        :error="form.errors.has('CalculoEg')"
                        :error-messages="form.errors.get('CalculoEg')"
                        :readonly="readonly"
                        @change="calcularEg"
                    ></v-select>
                </v-col>

                <v-col cols="12" sm="3" md="4">
                    <v-text-field dense outlined
                        label="EG.(sem.)"
                        v-model="form.EgSem"
                        hide-details="auto"
                        :error="form.errors.has('EgSem')"
                        :error-messages="form.errors.get('EgSem')"
                        :readonly="readonly"
                        :disabled="form.CalculoEg=='fur'"
                        @keyup="handleEgSem"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="3" md="4">
                    <v-text-field dense outlined
                        label="EG.(dias)"
                        v-model="form.EgDia"
                        hide-details="auto"
                        :error="form.errors.has('EgDia')"
                        :error-messages="form.errors.get('EgDia')"
                        :readonly="readonly"
                        :disabled="form.CalculoEg=='fur'"
                        @keyup="handleEgDia"
                    ></v-text-field>
                </v-col>

                <v-col cols="12" sm="6" md="4">
                    <v-select dense outlined
                        :items="tiposCalculo"
                        label="Calculo FPP"
                        v-model="form.CalculoFpp"
                        hide-details="auto"
                        :error="form.errors.has('CalculoFpp')"
                        :error-messages="form.errors.get('CalculoFpp')"
                        :readonly="readonly"
                        @change="calcularFpp"
                    ></v-select>
                </v-col>

                <v-col cols="12" sm="6" md="8">
                    <v-text-field dense outlined
                        type="date"
                        label="FPP"
                        v-model="form.Fpp"
                        hide-details="auto"
                        :error="form.errors.has('Fpp')"
                        :error-messages="form.errors.get('Fpp')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>

                <v-col cols="12" sm="6" md="4">
                    <v-checkbox dense outlined
                        label="Embarazo Gemelar"
                        v-model="form.EsEmbarazoGemelar"
                        hide-details="auto"
                        :error="form.errors.has('EsEmbarazoGemelar')"
                        :error-messages="form.errors.get('EsEmbarazoGemelar')"
                        :readonly="readonly"
                        @change="changeEmbarazoGemelar"
                    ></v-checkbox>
                </v-col>
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense outlined
                        label="N° Gemelar"
                        v-model="form.EmbarazoGemelarCant"
                        hide-details="auto"
                        :error="form.errors.has('EmbarazoGemelarCant')"
                        :error-messages="form.errors.get('EmbarazoGemelarCant')"
                        :readonly="readonly"
                        :disabled="!form.EsEmbarazoGemelar"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense outlined
                        label="Peso Preg."
                        v-model="form.PesoPreGestacional"
                        hide-details="auto"
                        :error="form.errors.has('PesoPreGestacional')"
                        :error-messages="form.errors.get('PesoPreGestacional')"
                        :readonly="readonly"
                        suffix="Kg"
                    ></v-text-field>
                </v-col>

                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                    label="N° Partos"
                    v-model="form.NroPartos"
                    hide-details="auto"
                    :error="form.errors.has('NroPartos')"
                    :error-messages="form.errors.get('NroPartos')"
                    :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                    label="N° Partos Pretermino"
                    v-model="form.NroPartosPretermino"
                    hide-details="auto"
                    :error="form.errors.has('NroPartosPretermino')"
                    :error-messages="form.errors.get('NroPartosPretermino')"
                    :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                    label="N° Aborto"
                    v-model="form.NroAbortos"
                    hide-details="auto"
                    :error="form.errors.has('NroAbortos')"
                    :error-messages="form.errors.get('NroAbortos')"
                    :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                    label="N° Hijos Vivos"
                    v-model="form.NroHijosVivos"
                    hide-details="auto"
                    :error="form.errors.has('NroHijosVivos')"
                    :error-messages="form.errors.get('NroHijosVivos')"
                    :readonly="readonly"
                    ></v-text-field>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
  </template>
  
<script>
import { mapState } from 'vuex'

export default {
    data() {
        return {
            icon: "mdi-file-document-edit-outline",
            title: "PERIODO - PRIMERA ENTREVISTA",
            apiResource: "/externa/gestante-periodos",
            saving: false,
    
            form: new Form({
                IdPeriodo: null,
                FechaApertura: null,

                Fur: null,
                FechaEcografia: null,

                CalculoEg: null,
                EgSem: null,
                EgDia: null,

                CalculoFpp: null,
                Fpp: null,

                EsEmbarazoGemelar: null,
                EmbarazoGemelarCant: null,
                PesoPreGestacional: null,

                NroPartos: null,
                NroPartosPretermino: null,
                NroAbortos: null,
                NroHijosVivos: null,
            }),
    
            tiposCalculoFpp: [
                { value: "fur", text: "Por FUR" },
                { value: "eco", text: "Por ECO" },
            ],

            tiposCalculo: [
                { value: 'manual', text: 'MANUAL' },
                { value: 'fur', text: 'FUR' },
                { value: 'eco', text: 'ECO' },
            ]
        };
    },

    watch: {
        gestantePeriodo: {
            immediate: true,
            deep: true,
            handler(value) {
                if(value){
                    let data = JSON.parse(JSON.stringify(value))
                    data.CalculoEg = data.CalculoEg? data.CalculoEg : 'manual'
                    data.CalculoFpp = data.CalculoFpp? data.CalculoFpp : 'manual'
                    data.FechaApertura = data.FechaApertura? this.$moment(data.FechaApertura).format('YYYY-MM-DD') : this.$moment().format('YYYY-MM-DD')
                    data.FechaEcografia = data.FechaEcografia? this.$moment(data.FechaEcografia).format('YYYY-MM-DD'): null
                    data.Fpp = data.Fpp? this.$moment(data.Fpp).format('YYYY-MM-DD'): null
                    data.Fur = data.Fur? this.$moment(data.Fur).format('YYYY-MM-DD'): null
                    this.form.fill(data)
                    this.form.IdAtencion = this.atencion.IdAtencion
                }
            }
        }
    },

    computed: {
        readonly() {
            return false;
        },
    
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            gestantePeriodo: (state) => state.externa.atencion.gestantePeriodo,
        }),
    },

    methods: {
        handleFechaEcografia() {
            this.calcularFpp()
        },
        
        handleFur() {
            this.calcularEg()
            this.calcularFpp()
        },

        handleEgSem() {
            this.calcularFpp()
        },

        handleEgDia() {
            this.calcularFpp()
        },

        calcularEg() {
            if(this.form.CalculoEg == 'fur') {
                if(this.form.FechaApertura && this.form.Fur) {
                    const diff = this.$moment(this.form.FechaApertura).diff(this.form.Fur, 'days')
                    this.form.EgSem = Math.floor(diff / 7)
                    this.form.EgDia = diff % 7
                }else {
                    this.form.EgSem = null
                    this.form.EgDia = null
                }
            }else {
                this.form.EgSem = null
                this.form.EgDia = null
            }
            this.calcularFpp()
        },

        calcularFpp() {
            console.log('calcularFpp...')
            if(this.form.CalculoFpp == 'fur') {
                this.form.Fpp = this.$moment(this.form.Fur)
                    .add(280, "days")
                    .format("YYYY-MM-DD");
            }else if(this.form.CalculoFpp == 'eco') {

                let semanas = (!isNaN(this.form.EgSem) && parseInt(this.form.EgSem)==this.form.EgSem && parseInt(this.form.EgSem) > 0)? parseInt(this.form.EgSem) : null
                let dias = (!isNaN(this.form.EgDia) && parseInt(this.form.EgDia)==this.form.EgDia && parseInt(this.form.EgDia) >= 0)? parseInt(this.form.EgDia) : 0
                // console.log({
                //     'FechaEcografia': this.form.FechaEcografia? true: false,
                //     'semanas': semanas,
                //     'dias': dias,
                // })

                if(this.form.FechaEcografia && this.form.CalculoEg==='eco' && semanas!==null && dias!==null) {
                    const egDays = (semanas * 7) + dias
                    this.form.Fpp = this.$moment(this.form.FechaEcografia)
                        .add(-egDays, 'days')
                        .add(280, 'days')
                        .format("YYYY-MM-DD");
                }else  {
                    this.form.Fpp = null
                }
            }else {
                this.form.Fpp = null
            }
        },

        changeEmbarazoGemelar() {
            if (!this.form.EsEmbarazoGemelar) {
            this.form.EmbarazoGemelarCant = null;
            }
        },
    
        async onSubmit() {
            try {
                this.saving = true;
                this.form.clear();
        
                const method = this.form.IdPeriodo ? "PUT" : "POST";
                const url = method == "POST"? `${this.apiResource}`: `${this.apiResource}/${this.form.IdPeriodo}`;
                const { data } = await this.form.submit(method, url);
                
                this.$toast("success", "datos guardados!");
          
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.saving = false;
            }
        },
    },
  };
  </script>
  
  <style>
  </style>
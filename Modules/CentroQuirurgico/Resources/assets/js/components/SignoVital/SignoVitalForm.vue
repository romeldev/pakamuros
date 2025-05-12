<template>
    <v-dialog v-model="dialog" width="600" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <!-- {{ Atencion.IdAtencion }} -->
           
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- PresionSistolica -->
                    <v-col cols="6" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            :label="`P.Sist ${rangeStr(vnPS)}`"
                            v-model="form.PresionSistolica"
                            hide-details="auto"
                            :error="form.errors.has('PresionSistolica')"
                            :error-messages="form.errors.get('PresionSistolica')"
                        ></v-text-field>
                    </v-col>
                    <!-- PresionDiastolica-->
                    <v-col cols="6" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            :label="`P.Diast ${rangeStr(vnPD)}`"
                            v-model="form.PresionDiastolica"
                            hide-details="auto"
                            :error="form.errors.has('PresionDiastolica')"
                            :error-messages="form.errors.get('PresionDiastolica')"
                        ></v-text-field>
                    </v-col>
                    <!-- Temp -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            :label="`Temp ${rangeStr(vnTemp)}`"
                            v-model="form.Temp"
                            hide-details="auto"
                            :error="form.errors.has('Temp')"
                            :error-messages="form.errors.get('Temp')"
                            suffix="°C"
                        ></v-text-field>
                    </v-col>
                    <!-- Pulso -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            :label="`Pulso ${rangeStr(vnPulso)}`"
                            v-model="form.Pulso"
                            hide-details="auto"
                            :error="form.errors.has('Pulso')"
                            :error-messages="form.errors.get('Pulso')"
                            suffix="lpm"
                        ></v-text-field>
                    </v-col>
                    <!-- Fc -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            :label="`F.Cardiaca ${rangeStr(vnFC)}`"
                            v-model="form.Fc"
                            hide-details="auto"
                            :error="form.errors.has('Fc')"
                            :error-messages="form.errors.get('Fc')"
                            suffix="lpm"
                        ></v-text-field>
                    </v-col>
                    <!-- Fr -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            :label="`F.Respiratoria ${rangeStr(vnFR)}`"
                            v-model="form.Fr"
                            hide-details="auto"
                            :error="form.errors.has('Fr')"
                            :error-messages="form.errors.get('Fr')"
                            suffix="rpm"
                        ></v-text-field>
                    </v-col>
                    <!-- Sato2 -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            :label="`SATO2 ${rangeStr(vnSAT)}`"
                            v-model="form.Sato2"
                            hide-details="auto"
                            :error="form.errors.has('Sato2')"
                            :error-messages="form.errors.get('Sato2')"
                            suffix="%"
                        ></v-text-field>
                    </v-col>
                     <!-- Peso -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            label="Peso"
                            v-model="form.Peso"
                            hide-details="auto"
                            :error="form.errors.has('Peso')"
                            :error-messages="form.errors.get('Peso')"
                            suffix="Kg"
                        ></v-text-field>
                    </v-col>
                    <!-- Talla -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            label="Talla"
                            v-model="form.Talla"
                            hide-details="auto"
                            :error="form.errors.has('Talla')"
                            :error-messages="form.errors.get('Talla')"
                            suffix="cm"
                        ></v-text-field>
                    </v-col>
                    <!-- Fecha -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Fecha" 
                            v-model="form.Fecha"
                            hide-details="auto"
                            :error="form.errors.has('Fecha')"
                            :error-messages="form.errors.get('Fecha')"
                        ></v-text-field>
                    </v-col>
          
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            label="EKG"
                            v-model="form.Ekg"
                            hide-details="auto"
                            :error="form.errors.has('Ekg')"
                            :error-messages="form.errors.get('Ekg')"
                            suffix="mV"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="4">
                        <v-autocomplete 
                            dense outlined
                            :items="meta.tiposRespiracion"
                            label="T. Respiración"
                            v-model="form.IdTipoRespiracion"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoRespiracion')"
                            :error-messages="form.errors.get('IdTipoRespiracion')"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            label="PAM"
                            v-model="form.Pam"
                            hide-details="auto"
                            :error="form.errors.has('Pam')"
                            :error-messages="form.errors.get('Pam')"
                            suffix=""
                            disabled  
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            label="CO2"
                            v-model="form.Co2"
                            hide-details="auto"
                            :error="form.errors.has('Co2')"
                            :error-messages="form.errors.get('Co2')"
                            suffix=""
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            label="PVC"
                            v-model="form.Pvc"
                            hide-details="auto"
                            :error="form.errors.has('Pvc')"
                            :error-messages="form.errors.get('Pvc')"
                            suffix=""
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            label="BISS"
                            v-model="form.Biss"
                            hide-details="auto"
                            :error="form.errors.has('Biss')"
                            :error-messages="form.errors.get('Biss')"
                            suffix=""
                        ></v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                    :disabled="loadingForm"
                >Guardar</v-btn>
                <v-btn color="success"
                    @click="onSubmit()"
                    v-if="action=='edit'"
                    :loading="saving"
                    :disabled="loadingForm"
                >Actualizar</v-btn>
                <v-btn color="error"
                    @click="onSubmit()"
                    v-if="action=='delete'"
                    :loading="saving"
                    :disabled="loadingForm"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

import {mapState} from 'vuex'

export default {
    props: {
        atencion: { type: Object, default: () => { } },
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },
    data() {
        return {
            icon: 'mdi-heart-pulse',
            title: 'DATOS MONITOREO',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/cqx/signos-vitales',
            readonly: false,

            form: new Form({
                IdSignoVital: null,
                IdAtencion: null,
                Temp: null,
                Peso: null,
                Talla: null,
                Pulso: null,
                Sato2: null,
                Fc: null,
                Fr: null,
                PresionSistolica: null,
                PresionDiastolica: null,
                Fecha: null,
                IdEstancia:null,
                Ekg: null, // se agrego
                IdTipoRespiracion: null, // se agrego
                Pam: null,// se agrego
                Co2: null,// se agrego
                Pvc: null,// se agrego
                Biss: null, //se agrego
            }),
            meta: {
               
                tiposRespiracion: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            index: null,
            action: null,

            ingreso: {},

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
    watch: {
        // Observar cambios en la presión sistólica y diastólica
        'form.PresionSistolica'(newVal) {
            this.calculatePAM();
        },
        'form.PresionDiastolica'(newVal) {
            this.calculatePAM();
        }
    },

    computed: {
        
        ...mapState({
            triajeValoresNormales: state => state.repo.maestras.triajeValoresNormales,
          //  atencion: (state) => state.cqx.atencion.data,

            estancia: (state) => state.cqx.atencion.atencion?.EstanciaActual || {},
            estancias: (state) => state.cqx.atencion.atencion.Estancias,
            emerHosp: (state) => state.cqx.atencion.atencion.EmerHosp,
        }),

        edadDias() {
            let tipoEdad = this.ingreso.IdTipoEdad
            let edad = this.isNull(this.ingreso.Edad)? 0: parseInt(this.ingreso.Edad)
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

        _valoresNormales() {
            const IdTipoSexo = parseInt(this.ingreso.IdTipoSexo)

            const EdadDias300Anios = 300 * 365;

            return this.triajeValoresNormales.filter(x => {
                const EdadFinalEnDia = x.EdadFinalEnDia!=null? x.EdadFinalEnDia: EdadDias300Anios

                const matchSexo = [IdTipoSexo, 0].includes(x.SexoPaciente)

                const matchEdad = x.EdadInicialEnDia <= this.edadDias && this.edadDias <= EdadFinalEnDia

                return matchSexo && matchEdad
            })
        },

        loadingForm() {
            return ( this.loadingMeta || this.loading);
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
        calculatePAM() {
            // Verificamos si los valores de presión sistólica y diastólica son válidos
            const sistolica = parseFloat(this.form.PresionSistolica);
            const diastolica = parseFloat(this.form.PresionDiastolica);

            if (!isNaN(sistolica) && !isNaN(diastolica)) {
                // Aplicamos la fórmula PAM = (PS + 2 * PD) / 3
                const pam = (sistolica + 2 * diastolica) / 3;
                // Asignamos el valor calculado a PAM
                this.form.Pam = pam.toFixed(2); // Redondeamos a dos decimales
            } else {
                this.form.Pam = null;
            }
        },

  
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
            let item = this._valoresNormales.find(x => x.IdTriajeVariable==key) || null
            return item
        },

        async open({action='create', item=null, index=null, ingreso}){ 
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.ingreso = ingreso
            if(!this.loadedMeta) this.getMeta()
            if(action==='create'){
                this.form.IdAtencion = item.IdAtencion
                this.form.Peso = item.Peso
                this.form.Talla = item.Talla
                this.form.Sato2 = item.Sato2
                this.form.Fecha = this.$moment().format('YYYY-MM-DD HH:mm:ss');

              //  this.form.Fecha = this.$moment(item.Fecha).format('YYYY-MM-DD HH:mm:ss')
                //this.form.Fecha = this.$moment().format('YYYY-MM-DDTHH:mm')
            }else{
                const itemTmp = JSON.parse(JSON.stringify(item))
               // itemTmp.Fecha = this.$moment(itemTmp.Fecha).format('YYYY-MM-DDTHH:mm')
                this.form.fill(itemTmp)
            }
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
            this.ingreso = {}
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdSignoVital}`
                const { data } = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Signos Vitales Registrados!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Signos Vitales Actualizados!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Signos Vitales Eliminados!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }

                this.$emit('submited', { item: data.data })

                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaTiposRespiracionForm',
                }
                const { data } = await this.form.get('/cqx/common', { params });
                this.meta = data
                //  this.filteredCondiciones = this.meta.CondicionLaboral
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        }



    }
}
</script>

<style>

</style>

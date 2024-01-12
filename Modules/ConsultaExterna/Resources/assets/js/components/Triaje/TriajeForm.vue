<template>
    <v-dialog v-model="dialog" width="700" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}


                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <BuscarCuenta
                    ref="BuscarCuenta"
                    @searched="handleBuscarCuenta"
                    @onClear="handleClearBuscarCuenta"
                    v-if="action=='create'"
                />

                <v-row>
                    <v-col cols="12">
                        <InfoAtencion :paciente="paciente" :atencion="atencion" />
                    </v-col>

                    <v-col cols="12" sm="5">
                        <InfoPaciente :paciente="paciente" :atencion="atencion" />

                        <InfoFiliacion ref="InfoFiliacion" class="mt-3" v-if="atencion.IdFuenteFinanciamiento==3"/>
                    </v-col>

                    <v-col cols="12" sm="7">
                        <v-row>
                            <!-- Presion -->
                            <v-col cols="6" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    :label="`P.A ${rangeStr(vnPS)}/${rangeStr(vnPD)}`"
                                    v-model="form.Presion"
                                    hide-details="auto"
                                    :error="form.errors.has('Presion')"
                                    :error-messages="form.errors.get('Presion')"
                                ></v-text-field>
                            </v-col>
                            <!-- Temperatura -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    :label="`Temp ${rangeStr(vnTemp)}`"
                                    v-model="form.Temperatura"
                                    hide-details="auto"
                                    :error="form.errors.has('Temperatura')"
                                    :error-messages="form.errors.get('Temperatura')"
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
                                ></v-text-field>
                            </v-col>
                            <!-- FrecRespiratoria -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    :label="`F.R ${rangeStr(vnFR)}`"
                                    v-model="form.FrecRespiratoria"
                                    hide-details="auto"
                                    :error="form.errors.has('FrecRespiratoria')"
                                    :error-messages="form.errors.get('FrecRespiratoria')"
                                ></v-text-field>
                            </v-col>
                            <!-- FrecCardiaca -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    :label="`F.C ${rangeStr(vnFC)}`"
                                    v-model="form.FrecCardiaca"
                                    hide-details="auto"
                                    :error="form.errors.has('FrecCardiaca')"
                                    :error-messages="form.errors.get('FrecCardiaca')"
                                ></v-text-field>
                            </v-col>
                            <!-- SatO2 -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    :label="`SATO2 ${rangeStr(vnSAT)}`"
                                    v-model="form.SatO2"
                                    hide-details="auto"
                                    :error="form.errors.has('SatO2')"
                                    :error-messages="form.errors.get('SatO2')"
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
                        </v-row>
                    </v-col>

                    <v-col cols="12" v-if="$beforeDate('2023-06-21')" class="py-0">
                         <v-alert text prominent dense
                            type="warning"
                            icon="mdi-alert"
                            class="mb-0 text-caption"
                        >
                            <b>Actualizacion! </b> Se unifico el ingreso de la presión sistólica y diastólica en un solo campo llamado presión arterial (PA)
                            debe ingresar los valores separados por una diagonal (/) Ejemplo: 120/80. Además si es menor de edad puede dejarlo vacío
                        </v-alert>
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
import BuscarCuenta from './BuscarCuenta.vue'
import InfoPaciente from './InfoPaciente.vue'
import InfoAtencion from './InfoAtencion.vue'

export default {
    components: {
        InfoPaciente,
        BuscarCuenta,
        InfoAtencion,
    },

    data() {
        return {
            icon: 'mdi-heart-pulse',
            title: 'CE - TRIAJE',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdCuenta: null,
                NroHistoria: null,
                IdAtencion: null,
                Pulso: null,
                Temperatura: null,
                Presion: null,
                FrecCardiaca: null,
                FrecRespiratoria: null,
                Peso: null,
                Talla: null,
                SatO2: null,
            }),

            meta: {
                valoresNormales: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            index: null,
            action: null,

            PESO: 1,    //no
            TALLA: 2,   //no
            PS: 4,
            PD: 5,
            TEMP: 6,
            FC: 7,
            FR: 8,
            PULSO: 9,
            SAT: 10,

            paciente: {},
            atencion: {},

            loadingAtencion: false,
        }
    },

    computed: {
        edadDias() {
            let tipoEdad = this.atencion.IdTipoEdad
            let edad = this.isNull(this.atencion.Edad)? 0: parseInt(this.atencion.Edad)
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
            const IdTipoSexo = parseInt(this.paciente.IdTipoSexo)

            const EdadDias300Anios = 300 * 365;

            return this.meta.valoresNormales.filter(x => {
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

        
        rangeStr(vn, dev=false) {
            let range = this.rangeArr(vn)

            if(dev){
                console.log({vn, range})
            }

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

        handleBuscarCuenta({atencion, paciente, triaje})
        {
            this.atencion = atencion
            this.paciente = paciente
            this.form.IdAtencion = atencion.IdAtencion
            this.form.NroHistoria = paciente.NroHistoria

            if(atencion.IdFuenteFinanciamiento==3){
                this.$nextTick(() => {
                    this.$refs.InfoFiliacion.fetchData(paciente.NroDocumento)
                })
            }
        },

        handleClearBuscarCuenta(){
            this.atencion = {}
            this.paciente = {}
        },

        async openForm({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.index = index

            if(!this.loadedMeta) this.getMeta()

            // this.$nextTick(() => {
            //     this.$refs.BuscarCuenta.clearForm()
            // })

            if(action!='create'){
                try {
                    this.loading = true
                    const {data} = await this.form.get(`/ce/triajes/${item.IdAtencion}`)
                    item = data.data
                    this.form.IdCuenta = item.IdCuenta,
                    this.form.NroHistoria = item.NroHistoriaClinica

                    this.form.IdAtencion = item.IdAtencion,
                    this.form.Pulso = item.TriajePulso
                    this.form.Temperatura = item.TriajeTemperatura

                    this.form.FrecCardiaca = item.TriajeFrecCardiaca
                    this.form.FrecRespiratoria = item.TriajeFrecRespiratoria
                    this.form.Peso = item.TriajePeso
                    this.form.Talla = item.TriajeTalla
                    this.form.SatO2 = item.TriajeSaturacion
                    this.form.Presion = item.TriajePresion
                    this.atencion = item.Atencion
                    this.paciente = item.Paciente


                    this.$nextTick(() => {
                        this.$refs.InfoFiliacion.fillData(item.Filiacion)
                    })

                } catch (error) {
                    this.toast('error', 'No se pudo recuperar la informacion del triaje CE.')
                } finally {
                    this.loading = false
                }
            }else {
                console.log('es nuevo consultar por nro de de docuemento')
            }
        },

        closeForm(){
            this.$refs.InfoFiliacion.clearData()
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
            this.paciente = {}
            this.atencion = {}
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/ce/triajes`: `/ce/triajes/${this.form.IdAtencion}`
                const { data } = await this.form.submit(method, url)

                // return

                if( this.action== 'create'){
                    this.$toast('success', 'Triaje Registrado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Triaje Actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Triaje Eliminado!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                this.closeForm()
            } catch (error) {

                this.form.errors.has('TriajeFecha') && this.$toast('warning', this.form.errors.get('TriajeFecha'))

                this.form.errors.has('IdAtencion') && this.$toast('warning', this.form.errors.get('IdAtencion'))

                if(error.response && error.response.status!=422){
                    this.$toast('error', error.message)
                }
            } finally {
                this.saving = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaSignosVitalesForm',
                }
                const {data} = await this.form.get('/emergencia/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },
    }
}
</script>

<style>

</style>

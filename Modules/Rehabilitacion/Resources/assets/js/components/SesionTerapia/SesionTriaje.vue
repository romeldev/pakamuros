<template>
    <v-dialog v-model="dialog" width="520" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading || loadingTriajeCE">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon >mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- FechaEjecucion -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Fecha Ejecución"
                            v-model="form.FechaEjecucion"
                            hide-details="auto"
                            :error="form.errors.has('FechaEjecucion')"
                            :error-messages="form.errors.get('FechaEjecucion')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>

                    <!-- Presion -->
                    <v-col cols="6" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            :label="`PA ${rangeStr(vnPS)}/${rangeStr(vnPS)}`"
                            v-model="form.Presion"
                            hide-details="auto"
                            :error="form.errors.has('Presion')"
                            :error-messages="form.errors.get('Presion')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- Temp -->
                    <v-col cols="6" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            :label="`Temp ${rangeStr(vnTemp)}`"
                            v-model="form.Temp"
                            hide-details="auto"
                            :error="form.errors.has('Temp')"
                            :error-messages="form.errors.get('Temp')"
                            suffix="°C"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- Pulso -->
                    <v-col cols="6" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            :label="`Pulso ${rangeStr(vnPulso)}`"
                            v-model="form.Pulso"
                            hide-details="auto"
                            :error="form.errors.has('Pulso')"
                            :error-messages="form.errors.get('Pulso')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- Fr -->
                    <v-col cols="6" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            :label="`F. Respiratoria ${rangeStr(vnFR)}`"
                            v-model="form.Fr"
                            hide-details="auto"
                            :error="form.errors.has('Fr')"
                            :error-messages="form.errors.get('Fr')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- Fc -->
                    <v-col cols="6" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            :label="`F. Cardiaca ${rangeStr(vnFC)}`"
                            v-model="form.Fc"
                            hide-details="auto"
                            :error="form.errors.has('Fc')"
                            :error-messages="form.errors.get('Fc')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- Sato2 -->
                    <v-col cols="6" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            :label="`SATO2 ${rangeStr(vnSAT)}`"
                            v-model="form.Sato2"
                            hide-details="auto"
                            :error="form.errors.has('Sato2')"
                            :error-messages="form.errors.get('Sato2')"
                            suffix="%"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                     <!-- Peso -->
                     <v-col cols="6" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            label="Peso"
                            v-model="form.Peso"
                            hide-details="auto"
                            :error="form.errors.has('Peso')"
                            :error-messages="form.errors.get('Peso')"
                            suffix="Kg"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- Talla -->
                    <v-col cols="6" sm="6">
                        <v-text-field dense outlined
                            type="tel"
                            label="Talla"
                            v-model="form.Talla"
                            hide-details="auto"
                            :error="form.errors.has('Talla')"
                            :error-messages="form.errors.get('Talla')"
                            suffix="cm"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <!-- Ausente -->
                    <v-col cols="12" v-if="form.Cancelado">
                        <v-textarea dense outlined
                            rows="2"
                            label="Motivo de Ausencia"
                            v-model="form.MotivoAusencia"
                            hide-details="auto"
                            :error="form.errors.has('MotivoAusencia')"
                            :error-messages="form.errors.get('MotivoAusencia')"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-textarea>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-checkbox dense
                    color="red" class="custom-checkbox"
                    label="Cancelado" @change="limpiarMotivo"
                    v-model="form.Cancelado"
                    hide-details="auto"
                    :error="form.errors.has('Cancelado')"
                    :error-messages="form.errors.get('Cancelado')"
                    v-if="item?.Estado!=2"
                    :readonly="readonly"
                ></v-checkbox>

                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create' && item?.Estado!=2 && readonly==false"
                    :loading="saving"
                    :disabled="loadingForm"
                >Guardar</v-btn>
                <v-btn color="success"
                    @click="onSubmit()"
                    v-if="action=='edit' && item?.Estado!=2 && readonly==false"
                    :loading="saving"
                    :disabled="loadingForm"
                >Actualizar</v-btn>
                <v-btn color="error"
                    @click="onSubmit()"
                    v-if="action=='delete' && item?.Estado!=2 && readonly==false"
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
        Paciente: { type: Object, default: {} },
        IdAtencion: { type: Number }
    },

    data() {
        return {
            icon: 'mdi-heart-pulse',
            title: 'SIGNOS VITALES',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/rehabilitacion/sesion-terapia-triaje',

            form: new Form({
                IdSesion: null,
                IdOrdenTerapia: null,
                FechaEjecucion: this.$moment().format('YYYY-MM-DDTHH:mm'),
                Temp: null,
                Peso: null,
                Talla: null,
                Pulso: null,
                Sato2: null,
                Fc: null,
                Fr: null,
                PresionSistolica: null,
                PresionDiastolica: null,
                Presion: null,
                Cancelado: false,
                MotivoAusencia: null,
                IdAtencion: null
            }),

            item: null,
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

            loadingTriajeCE: false,
        }
    },

    computed: {
        readonly() {
            return ['show', 'delete'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },

        ...mapState({
            triajeValoresNormales: state => state.repo.maestras.triajeValoresNormales,
        }),

        edadDias() {
            let tipoEdad = this.Paciente.IdTipoEdad
            let edad = this.isNull(this.Paciente.Edad)? 0: parseInt(this.Paciente.Edad)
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
            const IdTipoSexo = parseInt(this.Paciente.IdTipoSexo)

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
        rangeStr(vn) {
            let range = this.rangeArr(vn)

            if(range.length > 0) {
                return '['+ range.join(' - ')+' ]'
            }
            return ''
        },

        limpiarMotivo() {
            this.form.MotivoAusencia = '';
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

        async getTriajeCE(IdOrdenTerapia){
            try {
                this.loadingTriajeCE = true
                const {data} = await axios.get(`/rehabilitacion/ordenes-terapias/${IdOrdenTerapia}/triaje-ce`)
                return data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al consultar el triaje CE')
                return null
            } finally {
                this.loadingTriajeCE = false
            }
        },

        async open({action, item}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            if(action==='create'){
                this.form.IdOrdenTerapia = item.IdOrdenTerapia
                this.form.IdAtencion = this.IdAtencion
                this.form.FechaEjecucion = this.$moment().format('YYYY-MM-DDTHH:mm')
                const data = await this.getTriajeCE(item.IdOrdenTerapia);
                if(data){
                    this.form.Temp = data.Temp
                    this.form.Peso = data.Peso
                    this.form.Talla = data.Talla
                    this.form.Pulso = data.Pulso
                    this.form.Sato2 = data.Sato2
                    this.form.Fc = data.Fc
                    this.form.Fr = data.Fr
                    this.form.Presion = data.Presion
                }else {
                    this.$toast('warning', 'El paciente no tiene triaje en el dia');
                }
            }else{
                this.item = JSON.parse(JSON.stringify(item))

                this.form.IdSesion = this.item.IdSesion,
                this.form.IdOrdenTerapia = this.item.IdOrdenTerapia,
                this.form.FechaEjecucion = this.$moment(this.item.FechaEjecucion).format('YYYY-MM-DDTHH:mm')
                this.form.Cancelado = this.item.Estado==0
                this.form.MotivoAusencia = this.item.MotivoAusencia

                this.form.Temp = this.item.SignosVitales?.Temp
                this.form.Peso = this.item.SignosVitales?.Peso
                this.form.Talla = this.item.SignosVitales?.Talla
                this.form.Pulso = this.item.SignosVitales?.Pulso
                this.form.Sato2 = this.item.SignosVitales?.Sato2
                this.form.Fc = this.item.SignosVitales?.Fc
                this.form.Fr = this.item.SignosVitales?.Fr
                this.form.Presion = this.item.SignosVitales?.Presion
            }
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.dialog = false
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdSesion}`
                const { data } = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Triaje registrado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Triaje actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }

                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }

    .custom-checkbox >>> .v-label {
        /* padding-bottom: 0 !important; */

        margin-bottom: 0px !important;
    }
</style>

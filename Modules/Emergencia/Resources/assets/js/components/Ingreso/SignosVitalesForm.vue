<template>
    <v-dialog v-model="dialog" width="800" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" sm="4">
                        <InfoPaciente :pre-admision="ingreso" :loading="loading" />

                        <InfoFiliacion :filiacion="filiacion" :loading="loading" class="mt-3" />
                    </v-col>
                    <v-col cols="12" sm="8">
                        <v-row>
                            <!-- PresionSistolica -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    :label="`P. Sist ${rangeStr(vnPS)}`"
                                    v-model="form.PresionSistolica"
                                    hide-details="auto"
                                    :error="form.errors.has('PresionSistolica')"
                                    :error-messages="form.errors.get('PresionSistolica')"
                                    suffix="mmHg"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                    @keypress="onlyNumber($event)"
                                    maxlength="3"
                                    minlength="2"
                                ></v-text-field>
                            </v-col>
                            <!-- PresionDiastolica-->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    :label="`P. Diast ${rangeStr(vnPD)}`"
                                    v-model="form.PresionDiastolica"
                                    hide-details="auto"
                                    :error="form.errors.has('PresionDiastolica')"
                                    :error-messages="form.errors.get('PresionDiastolica')"
                                    suffix="mmHg"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                    @keypress="onlyNumber($event)"
                                    maxlength="3"
                                    minlength="2"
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
                                    @keypress="onlyNumber($event)"
                                    maxlength="5"
                                    minlength="2"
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
                                    @keypress="onlyNumber($event)"
                                    maxlength="7"
                                    minlength="1"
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
                                    :readonly="readonly"
                                    :clearable="clearable"
                                    @keypress="onlyNumber($event)"
                                    maxlength="7"
                                    minlength="2"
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
                                    suffix="ppm"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                    @keypress="onlyNumber($event)"
                                    maxlength="3"
                                    minlength="1"
                                ></v-text-field>
                            </v-col>
                            <!-- Sato2 -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    :label="`SAT O2 ${rangeStr(vnSAT)}`"
                                    v-model="form.Sato2"
                                    hide-details="auto"
                                    :error="form.errors.has('Sato2')"
                                    :error-messages="form.errors.get('Sato2')"
                                    suffix="%"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                    @keypress="onlyNumber($event)"
                                    maxlength="3"
                                    minlength="1"
                                ></v-text-field>
                            </v-col>
                            <!-- Fr -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    :label="`F. Respiratoria ${rangeStr(vnFR)}`"
                                    v-model="form.Fr"
                                    hide-details="auto"
                                    :error="form.errors.has('Fr')"
                                    :error-messages="form.errors.get('Fr')"
                                    suffix="rpm"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                    @keypress="onlyNumber($event)"
                                    maxlength="2"
                                    minlength="1"
                                ></v-text-field>
                            </v-col>
                            <!-- Fc -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    :label="`F. Cardiaca ${rangeStr(vnFC)}`"
                                    v-model="form.Fc"
                                    hide-details="auto"
                                    :error="form.errors.has('Fc')"
                                    :error-messages="form.errors.get('Fc')"
                                    suffix="ppm"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                    @keypress="onlyNumber($event)"
                                    maxlength="3"
                                    minlength="1"
                                ></v-text-field>
                            </v-col>
                            <!-- Pab -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    label="PAB"
                                    v-model="form.Pab"
                                    hide-details="auto"
                                    :error="form.errors.has('Pab')"
                                    :error-messages="form.errors.get('Pab')"
                                    suffix="cm"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                    @keypress="onlyNumber($event)"
                                    maxlength="7"
                                    minlength="2"
                                ></v-text-field>
                            </v-col>
                            <!-- FechaCreacion -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    type="datetime-local"
                                    label="Fecha de Registro"
                                    v-model="form.FechaCreacion"
                                    hide-details="auto"
                                    :error="form.errors.has('FechaCreacion')"
                                    :error-messages="form.errors.get('FechaCreacion')"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                ></v-text-field>
                            </v-col>
                        </v-row>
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
import InfoPaciente from './InfoPaciente.vue'
import InfoFiliacion from './InfoFiliacion.vue'

export default {
    components: {
        InfoPaciente,
        InfoFiliacion,
    },

    data() {
        return {
            icon: 'mdi-heart-pulse',
            title: 'SIGNOS VITALES',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdIngreso: null,
                IdSigno: null,
                Temp: null,
                Peso: null,
                Talla: null,
                Pulso: null,
                Sato2: null,
                Fc: null,
                Fr: null,
                PresionSistolica: null,
                PresionDiastolica: null,
                FechaCreacion: null,
                Pab: null,
            }),

            meta: {
                valoresNormales: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            index: null,
            action: null,

            ingreso: {},
            filiacion: {},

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
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },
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
        rangeStr(vn) {
            let range = this.rangeArr(vn)

            if(range.length > 0) {
                return '['+ range.join(' - ')+' ]'
            }
            return ''
        },
        onlyNumber(event) {
            const charCode = event.which || event.keyCode;
            
            // Teclas permitidas para todos los campos
            const commonAllowedKeys = [
                46, // . y /
                48,49,50,51,52,53,54,55,56,57  // números 0-9
            ];
            
            // Bloquear cualquier otra tecla no permitida
            if (!commonAllowedKeys.includes(charCode)) {
                event.preventDefault();
            }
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

        async openForm({action='create', item=null, index=null, ingreso}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) await this.getMeta()

            this.ingreso = ingreso
            this.filiacion = ingreso.Filiacion

            if(action!='create'){
                this.loading = true
                const {data} = await this.form.get(`/emergencia/signos-vitales/${item.IdSigno}`)
                this.loading = false

                const itemTmp = data.data
                itemTmp.FechaCreacion = itemTmp.FechaCreacion? this.$moment(itemTmp.FechaCreacion).format('YYYY-MM-DD\THH:mm'): null
                this.form.fill(itemTmp)
            }else {
                this.form.IdIngreso = ingreso.IdIngreso
                this.form.FechaCreacion = this.$moment().format('YYYY-MM-DD\THH:mm')
            }
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false

            this.ingreso = {}
            this.filiacion = {}
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/signos-vitales`: `/emergencia/signos-vitales/${this.form.IdSigno}`
                const { data } = await this.form.submit(method, url)

                this.$emit('submited', { item: data.data })

                // return
                // if( this.action== 'create'){
                //     this.$toast('success', 'Signos Vitales Registrados!')
                //     this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                // }else if( this.action== 'edit'){
                //     this.$toast('success', 'Signos Vitales Actualizados!')
                //     this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                // }else if( this.action== 'delete'){
                //     this.$toast('info', 'Signos Vitales Eliminados!')
                //     this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                // }
                this.closeForm()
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

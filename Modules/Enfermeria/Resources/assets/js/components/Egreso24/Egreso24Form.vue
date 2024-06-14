<template>
    <v-dialog v-model="dialog" width="480" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <table width="100%" border="0">
                    <tr>
                        <td>Descripcion</td>
                        <td>Valor</td>
                    </tr>

                    <tr>
                        <td>
                            <v-input dense hide-details="auto">Diuresis</v-input>
                        </td>
                        <td>
                            <v-text-field dense outlined
                                v-model="form.Diuresis"
                                hide-details="auto"
                                :error="form.errors.has('Diuresis')"
                                :error-messages="form.errors.get('Diuresis')"
                            ></v-text-field>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <v-input dense hide-details="auto">Deposición</v-input>
                        </td>
                        <td>
                            <v-text-field dense outlined
                                v-model="form.Deposicion"
                                hide-details="auto"
                                :error="form.errors.has('Deposicion')"
                                :error-messages="form.errors.get('Deposicion')"
                            ></v-text-field>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <v-input dense hide-details="auto">Vómito</v-input>
                        </td>
                        <td>
                            <v-text-field dense outlined
                                v-model="form.Vomito"
                                hide-details="auto"
                                :error="form.errors.has('Vomito')"
                                :error-messages="form.errors.get('Vomito')"
                            ></v-text-field>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <v-input dense hide-details="auto">Aspiración</v-input>
                        </td>
                        <td>
                            <v-text-field dense outlined
                                v-model="form.Aspiracion"
                                hide-details="auto"
                                :error="form.errors.has('Aspiracion')"
                                :error-messages="form.errors.get('Aspiracion')"
                            ></v-text-field>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <v-input dense hide-details="auto">Drenaje</v-input>
                        </td>
                        <td>
                            <v-text-field dense outlined
                                v-model="form.Drenaje"
                                hide-details="auto"
                                :error="form.errors.has('Drenaje')"
                                :error-messages="form.errors.get('Drenaje')"
                            ></v-text-field>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <v-text-field dense outlined
                                placeholder="Otros 2"
                                v-model="form.Otros1Nombre"
                                hide-details="auto"
                                :error="form.errors.has('Otros1Nombre')"
                                :error-messages="form.errors.get('Otros1Nombre')"
                            ></v-text-field>
                        </td>
                        <td>
                            <v-text-field dense outlined
                                v-model="form.Otros1"
                                hide-details="auto"
                                :error="form.errors.has('Otros1')"
                                :error-messages="form.errors.get('Otros1')"
                            ></v-text-field>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <v-text-field dense outlined
                                placeholder="Otros 2"
                                v-model="form.Otros2Nombre"
                                hide-details="auto"
                                :error="form.errors.has('Otros2Nombre')"
                                :error-messages="form.errors.get('Otros2Nombre')"
                            ></v-text-field>
                        </td>
                        <td>
                            <v-text-field dense outlined
                                v-model="form.Otros2"
                                hide-details="auto"
                                :error="form.errors.has('Otros2')"
                                :error-messages="form.errors.get('Otros2')"
                            ></v-text-field>
                        </td>
                    </tr>
                </table>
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
    data() {
        return {
            icon: 'mdi-water-minus',
            title: 'EGRESOS EN 24 HORAS',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/enfermeria/egresos24',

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
            }),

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

    computed: {
        ...mapState({
            triajeValoresNormales: state => state.repo.maestras.triajeValoresNormales,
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
            if(action==='create'){
                this.form.IdAtencion = item.IdAtencion
                this.form.Peso = item.Peso
                this.form.Talla = item.Talla
                this.form.Sato2 = item.Sato2
            }else{
                this.form.fill(JSON.parse(JSON.stringify(item)))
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
    }
}
</script>

<style>

</style>

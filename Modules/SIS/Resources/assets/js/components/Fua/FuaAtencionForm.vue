<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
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
                <v-row>
                    <v-col cols="12" md="4">
                        <v-row>
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    label="Número de Formato FUA"
                                    v-model="form.NroFormato"
                                    hide-details="auto"
                                    :error="form.errors.has('NroFormato')"
                                    :error-messages="form.errors.get('NroFormato')"
                                ></v-text-field>
                            </v-col>
                            <v-col cols="12">
                                <v-select dense outlined
                                    label="Cod. Prestacion (SIS)"
                                    v-model="form.FuaCodigoPrestacion"
                                    hide-details="auto"
                                    :error="form.errors.has('FuaCodigoPrestacion')"
                                    :error-messages="form.errors.get('FuaCodigoPrestacion')"
                                ></v-select>
                            </v-col>
                        </v-row>
                    </v-col>
                    <v-col cols="12" md="8">
                        <v-row>
                            <v-col cols="12" sm="3">
                                <v-text-field dense outlined
                                    label="Codigo"
                                    v-model="form.ColegioCodigo"
                                    hide-details="auto"
                                    :error="form.errors.has('ColegioCodigo')"
                                    :error-messages="form.errors.get('ColegioCodigo')"
                                ></v-text-field>
                            </v-col>
                            <v-col cols="12" sm="9">
                                <v-text-field dense outlined
                                    label="Colegio"
                                    v-model="form.Colegio"
                                    hide-details="auto"
                                    :error="form.errors.has('Colegio')"
                                    :error-messages="form.errors.get('Colegio')"
                                ></v-text-field>
                            </v-col>

                            <v-col cols="12" sm="3">
                                <v-select dense outlined
                                    label="Nivel"
                                    v-model="form.ColegioNivel"
                                    hide-details="auto"
                                    :error="form.errors.has('ColegioNivel')"
                                    :error-messages="form.errors.get('ColegioNivel')"
                                ></v-select>
                            </v-col>
                            <v-col cols="12" sm="3">
                                <v-select dense outlined
                                    label="Grado"
                                    v-model="form.ColegioGrado"
                                    hide-details="auto"
                                    :error="form.errors.has('ColegioGrado')"
                                    :error-messages="form.errors.get('ColegioGrado')"
                                ></v-select>
                            </v-col>
                            <v-col cols="12" sm="3">
                                <v-text-field dense outlined
                                    label="Seccion"
                                    v-model="form.ColegioSeccion"
                                    hide-details="auto"
                                    :error="form.errors.has('ColegioSeccion')"
                                    :error-messages="form.errors.get('ColegioSeccion')"
                                ></v-text-field>
                            </v-col>
                            <v-col cols="12" sm="3">
                                <v-select dense outlined
                                    label="Turno"
                                    v-model="form.ColegioTurno"
                                    hide-details="auto"
                                    :error="form.errors.has('ColegioTurno')"
                                    :error-messages="form.errors.get('ColegioTurno')"
                                ></v-select>
                            </v-col>
                        </v-row>
                    </v-col>

                    <!-- tabs -->
                    <v-col cols="12">
                        <v-tabs
                            v-model="tab"
                            background-color="primary"
                            dark
                        >
                            <v-tab>CABECERA</v-tab>
                            <v-tab>HOJA REF/CONT</v-tab>
                            <v-tab>DIAGNÓSTICOS</v-tab>
                            <v-tab>FARMACIA</v-tab>
                            <v-tab>PROCEDIMIENTOS</v-tab>
                        </v-tabs>

                        <v-tabs-items v-model="tab">
                            <v-tab-item>
                                <FuaCabecera
                                    :form="form"
                                    :meta="meta"
                                />
                            </v-tab-item>
                            <v-tab-item>
                                N° Hoja Ref/Cont..
                            </v-tab-item>
                            <v-tab-item>
                                <FuaDiagnosticos
                                    :items="form.Diagnosticos"
                                />
                            </v-tab-item>
                            <v-tab-item>
                                <FuaMedicamentos
                                    :items="form.Medicamentos"
                                />
                            </v-tab-item>
                            <v-tab-item>
                                <FuaProcedimientos
                                    :items="form.Procedimientos"
                                />
                            </v-tab-item>
                        </v-tabs-items>

                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    :loading="saving"
                >Guardar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import FuaCabecera from './FuaCabecera.vue'
import FuaDiagnosticos from './FuaDiagnosticos.vue'
import FuaMedicamentos from './FuaMedicamentos.vue'
import FuaProcedimientos from './FuaProcedimientos.vue'

export default {
    props: {
        readMode: { type: Boolean, default: false },
        Diagnosticos: { type: Array, default: () => [] },
    },

    components: {
        FuaCabecera,
        FuaDiagnosticos,
        FuaMedicamentos,
        FuaProcedimientos,
    },

    data() {
        return {
            icon: 'mdi-table',
            title: 'FUA',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/sis/fua',

            filtro: new Form({
                TipoTerapia: null,
                Terapia: null,
            }),

            form: new Form({
                IdCuenta: null,
                Diagnosticos: [],
                Medicamentos: [],
                Procedimientos: [],
            }),


            meta: {
                personalAtencionOptions: [],
                lugarAtencionOptions: [],
                atencionOptions: [],
                saludMentalOptions: [],
                ups: [],
                conceptosPrestacionales: [],
                etnias: [],
            },
            loadingMeta: false,
            loadedMeda: false,

            tab: 0,
        }
    },

    methods: {
        async open(IdCuenta){
            this.form.clear()
            this.form.reset()
            this.dialog = true

            if(!this.loadedMeda) this.getMeta()


            this.form.IdCuenta = IdCuenta

            //obtener la atencion por el numero de cuenta
            this.loading = true
            const {data} = await axios.get(`/sis/fua-atencion/${IdCuenta}`)
            this.loading = false
            this.form.fill(data.data)

        },

        close(){
            this.form.clear()
            this.form.reset()
            this.item = null
            this.index = null
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaFuaAtencionForm',
                }
                const {data} = await axios.get(`/sis/common`, {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los datos meta')
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = 'PUT'
                const url = `${this.apiResource}/${this.form.IdAtencion}`
                const { data } = await this.form.submit(method, url)
                // return
                this.$toast('success', 'Datos guardados!')
                // this.close()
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
    .text-center >>> input {
        text-align: center
    }
</style>

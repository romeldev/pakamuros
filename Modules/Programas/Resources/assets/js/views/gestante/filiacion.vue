<template>
    <v-card tile :outlined="false">
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <Filiacion
                        :meta="meta"
                        :form="form"
                        form-prop="Filiacion"
                    />
                </v-col>
        
                <v-col cols="12" sm="6" lg="8">
                    <AntecedentesObstetricos
                        :meta="meta"
                        :form="form"
                        form-prop="AntecedentesObstetricos"
                    />
                </v-col>
                <v-col cols="12" sm="6" lg="4">
                    <GestacionAnterior
                        :meta="meta"
                        :form="form"
                        form-prop="GestacionAnterior"
                    />
                </v-col>
        
                <v-col cols="12" sm="6" lg="3">
                    <AntecedentesFamiliares
                        :meta="meta"
                        :form="form"
                        form-prop="AntecedentesFamiliares"
                    />
                </v-col>
                <v-col cols="12" sm="6" lg="7">
                    <AntecedentesPersonales
                        :meta="meta"
                        :form="form"
                        form-prop="AntecedentesPersonales"
                    />
                </v-col>
                <v-col cols="12" sm="6" lg="2">
                    <VacunasPrevias
                        :meta="meta"
                        :form="form"
                        form-prop="VacunasPrevias"
                    />
                </v-col>
            </v-row>
        </v-card-text>
        <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn class="success" @click="onSave" :loading="saving" v-if="form.Progreso!==null && form.Progreso > 0">Actualizar</v-btn>
            <v-btn class="primary" @click="onSave" :loading="saving" v-else>Siguiente</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>

import Filiacion from '../../components/HcMaterna/Filiacion.vue';
import AntecedentesFamiliares from '../../components/HcMaterna/AntecedentesFamiliares.vue';
import AntecedentesObstetricos from '../../components/HcMaterna/AntecedentesObstetricos.vue';
import AntecedentesPersonales from '../../components/HcMaterna/AntecedentesPersonales.vue';
import GestacionAnterior from '../../components/HcMaterna/GestacionAnterior.vue';
import VacunasPrevias from '../../components/HcMaterna/VacunasPrevias.vue';

import { mapState } from 'vuex';

export default {
    components: {
        Filiacion,
        AntecedentesFamiliares,
        AntecedentesObstetricos,
        AntecedentesPersonales,
        GestacionAnterior,
        VacunasPrevias,
    },

    data() {
        return {
            form: new Form({
                IdHistoria: null,
                IdPeriodo: null,
                Progreso: null,
                Filiacion: {
                    IdTipoDocumento: null,
                    NroDocumento: null,
                    Direccion: null,
                    IdDistrito: null,
                    IdLocalidad: null,
                    CodSect: null,
                    Telefono: null,
                    Correo: null,

                    CodigoAfiliacionSis: null,
                    IdTipoOcupacion: null,
                    Edad: null,
                    IdGradoInstruccion: null,
                    IdEstadoCivil: null,

                    //temp:
                    Distrito: null,
                },
                AntecedentesObstetricos: {
                    Gestas: null,
                    Abortos: null,
                    Partos: null,
                    PartosDetalle: null,
                    Vaginales: null,
                    Cesareas: null,
                    NacidosVivos: null,
                    NacidosMuertos: null,
                    NacidosViven: null,
                    NacidosMuerto1: null,
                    NacidosMuerto2: null,
                    RnMayorPeso: null,
                },
                GestacionAnterior: {
                    Fecha: null,
                    PartoIntergenAdecuado: false,
                    LactanciaMaterna: null,
                    Terminacion: null,
                    TipoAborto: null,
                    LugarParto: null,

                    Captada: false,
                    ReferidaX: false,
                },
                AntecedentesFamiliares: {
                    Ninguna: false,
                    Alergias: false,
                    EnfHipertensEmb: false,
                    Epilepsia: false,
                    Diabetes: false,
                    EnfCongenitas: false,
                    Gemelares: false,

                    Malaria: false,
                    HipertensionArterial: false,
                    Hipotiroidismo: false,
                    Neoplasia: false,
                    TbcPulmonar: false,
                    Otros: null,
                },
                AntecedentesPersonales: {
                    Ninguna: false,
                    AbortoHabitual: false,
                    Alcoholismo: false,
                    AlergiaMedicamentos: false,
                    Violencia: false,
                    AsmaBronquial: false,
                    Cardiopatia: false,
                    CirugiaPelvUterina: false,
                    Diabetes: false,

                    Eclampsia: false,
                    EnfCongenitas: false,
                    EnfInfecciosas: false,
                    Epilepsia: false,
                    HemorraPostParto: false,
                    HipertensionArterial: false,
                    HojaCoca: false,
                    Infertilidad: false,
                    Neoplasias: false,

                    OtrasDrogas: false,
                    PartoProlog: false,
                    Preeclampsia: false,
                    Prematuridad: false,
                    RetenPlacenta: false,
                    Tabaco: false,
                    TbcPulmonar: false,
                    TranstormMentales: false,
                    Otros: null,
                },
                VacunasPrevias: {
                    Rubeola: false,
                    HepatitisB: false,
                    PapilomaVirus: false,
                },
            }),

            meta: {
                tiposDocumento: [],
                tiposOcupaciones: [],
                gradosInstruccion: [],
                estadosCiviles: [],
            },

            saving: false,
        }
    },

    mounted() {
        this.loadMeta();
    },

    computed: {
        ...mapState({
            atencion: state => state.programas.atencion.atencion,
            historiaMaterna: state => state.programas.atencion.historiaMaterna,
        }),
    },

    watch: {
        historiaMaterna: {
            deep: true,
            immediate: true,
            handler: function (value) {
                if(value) {
                    const struct = this.form.originalData
                    const structData = {}
                    // fill form with value based on struct
                    Object.keys(struct).forEach(key => {
                        const hasKeys = struct[key]!=null && Object.keys(struct[key]).length > 0
                        if(hasKeys===false) {
                            structData[key] = value[key] || struct[key]
                        }else {
                            let structDataItem = {}
                            Object.keys(struct[key]).forEach(subKey => {
                                let valueK = value[key]? (value[key][subKey] || null) : struct[key][subKey]
                                structDataItem[subKey] = valueK
                            })
                            structData[key] = structDataItem
                        }
                    })

                    this.form.fill(structData)
                }
            },
        },
    },

    methods: {
        async loadMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaAtencionGestante'
                }
                const {data} = await axios.get(`/programas/common`, {params})
                this.meta = data.data
            } catch (error) {
                this.$toast('error', 'Error al cargar los meta datos')
            } finally {
                this.loadingMeta = false;
            }
        },

        async onSave() {
            try {
                this.saving = true

                const progreso = this.form.Progreso
                const {data} = await this.form.put(`/programas/historias-maternas/${this.form.IdHistoria}/filiacion`)
                this.$store.commit('programas/atencion/SET_HISTORIA_MATERNA', data.data)

                if(progreso === 0){
                    this.$router.replace({
                        name: 'programas.gestante.atencion.basales',
                        params: {
                            id: this.atencion.IdAtencion,
                        },
                    })
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al guardar los datos de filiación')
            } finally {
                this.saving = false;
            }
        },
    }
}
</script>

<style>

</style>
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
            <v-btn class="primary" @click="onSave" :loading="saving">Guardar</v-btn>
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
                Filiacion: {
                    IdTipoDocumento: null,
                    NroDocumento: null,
                    Direccion: null,
                    Localidad: null,
                    CodSect: null,
                    Departamento: null,
                    Provincia: null,
                    Distrito: null,
                    Telefono: null,
                    Correo: null,

                    CodigoAfiliacionSis: null,
                    Ocupacion: null,
                    Edad: null,
                    Estudios: null,
                    EstadoCivil: null,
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
            controlGestante: state => state.programas.atencion.controlGestante,
        }),
    },

    watch: {
        controlGestante: {
            deep: true,
            immediate: true,
            handler: function (value) {
                console.log('watch controlGestante', value)
                if(value) {
                    this.form.Filiacion = value.Filiacion
                    this.form.AntecedentesObstetricos = value.AntecedentesObstetricos
                    this.form.GestacionAnterior = value.GestacionAnterior
                    this.form.AntecedentesFamiliares = value.AntecedentesFamiliares
                    this.form.AntecedentesPersonales = value.AntecedentesPersonales
                    this.form.VacunasPrevias = value.VacunasPrevias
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
                const {data} = await this.form.put(`/programas/controles-gestantes/${this.atencion.IdAtencion}/filiacion`)
                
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
<template>
    <v-card tile :outlined="false">

        <v-card-text>
            <v-row>
                <v-col cols="12" sm="6" lg="2">
                    <PesoTalla
                        :meta="meta"
                        :form="form"
                        form-prop="PesoTalla"
                    />
                </v-col>
                <v-col cols="12" sm="6" lg="5">
                    <Antitetanica
                        :meta="meta"
                        :form="form"
                        form-prop="Antitetanica"
                    />
                </v-col>
                <v-col cols="12" sm="6" lg="3">
                    <TipoSangre
                        :meta="meta"
                        :form="form"
                        form-prop="TipoSangre"
                    />
                </v-col>
                <v-col cols="12" sm="6" lg="2">
                    <FumaDrogas
                        :meta="meta"
                        :form="form"
                        form-prop="FumaDrogas"
                    />
                </v-col>


                <v-col cols="12" sm="6" lg="4">
                    <Fum
                        :meta="meta"
                        :form="form"
                        form-prop="Fum"
                    />
                </v-col>
                <v-col cols="12" sm="6" lg="4">
                    <Hosp
                        :meta="meta"
                        :form="form"
                        form-prop="Hosp"
                    />
                </v-col>
                <v-col cols="12" sm="6" lg="4">
                    <Emer
                        :meta="meta"
                        :form="form"
                        form-prop="Emer"
                    />
                </v-col>

                <v-col cols="12" sm="6" lg="4">
                    <VioGen
                        :meta="meta"
                        :form="form"
                        form-prop="VioGen"
                    />
                </v-col>
                <v-col cols="12" sm="6" lg="8">
                    <ExamenFisico
                        :meta="meta"
                        :form="form"
                        form-prop="ExamenFisico"
                    />
                </v-col>

                <v-col cols="12">
                    <ExamenesLab
                        :meta="meta"
                        :form="form"
                        form-prop="ExamenesLab"
                    />
                </v-col>

            </v-row>
        </v-card-text>


        <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn class="success" @click="onSave" :loading="saving" v-if="form.Progreso > 1">Actualizar</v-btn>
            <v-btn class="primary" @click="onSave" :loading="saving" v-else>Siguiente</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import { mapState } from 'vuex';

import PesoTalla from '../../components/HcMaterna/PesoTalla.vue';
import Antitetanica from '../../components/HcMaterna/Antitetanica.vue';
import TipoSangre from '../../components/HcMaterna/TipoSangre.vue';
import FumaDrogas from '../../components/HcMaterna/FumaDrogas.vue';
import Fum from '../../components/HcMaterna/Fum.vue';
import Hosp from '../../components/HcMaterna/Hosp.vue';
import Emer from '../../components/HcMaterna/Emer.vue';
import VioGen from '../../components/HcMaterna/VioGen.vue';
import ExamenFisico from '../../components/HcMaterna/ExamenFisico.vue';
import ExamenesLab from '../../components/HcMaterna/ExamenesLab.vue';

export default {
    components: {
        PesoTalla,
        Antitetanica,
        TipoSangre,
        FumaDrogas,
        Fum,
        Hosp,
        Emer,
        VioGen,
        ExamenFisico,
        ExamenesLab,
    },

    data() {
        return {
            form: new Form({
                IdHistoria: null,
                IdPeriodo: null,
                Progreso: null,
                PesoTalla: {
                    Peso: null,
                    Talla: null,
                },
                Antitetanica: {
                    NroDosisPrevia: null,
                    Dosis1Mg: null,
                    Dosis2Mg: null,
                    Dosis1Aplic: false,
                    Dosis2Aplic: false,
                },
                TipoSangre: {
                    Grupo: null,
                    Rh: null,
                },
                FumaDrogas: {
                    NroCigarrosDia: null,
                    Drogas: false,
                },

                Fum: {
                    Fecha: null,
                    Duda: false,
                    EcoFecha: null,
                    EcoEgSem: null,
                    EcoNoAplica: false,
                    Fpp: null
                },
                Hosp: {
                    Fecha: null,
                    DxCodigo: null,
                    DxDescripcion: null,
                },
                Emer: {
                    Fecha: null,
                    DxCodigo: null,
                    DxDescripcion: null,
                },

                VioGen: {
                    Fecha: null,
                    FichaTamizaje: false,
                    Violencia: false,
                },
                ExamenFisico: {
                    Clinico: null,
                    Mamas: null,
                    CuelloUterino: null,
                    Pelvis: null,
                    Odonto: null,
                },
                ExamenesLab: [
                    { Codigo: '1', Numero: 1, Descripcion: 'Emoglobina 1', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '2', Numero: 2, Descripcion: 'Emoglobina 2', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '3', Numero: 1, Descripcion: 'Hemog. de Alta', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '4', Numero: 1, Descripcion: 'Glicemia 1', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '5', Numero: 2, Descripcion: 'Glicemia 2', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '6', Numero: 1, Descripcion: 'VDRL/RPR 1', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '7', Numero: 2, Descripcion: 'VDRL/RPR 2', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '8', Numero: 1, Descripcion: 'TPHA/VDRL (RPR Reactivo)', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '9', Numero: 1, Descripcion: 'Prueba rapida 1', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '10', Numero: 2, Descripcion: 'Prueba rapida 2', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '11', Numero: 1, Descripcion: 'Elisa 1', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '12', Numero: 2, Descripcion: 'Elisa 2', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },

                    { Codigo: '13', Numero: 1, Descripcion: 'Ester Bloxk.', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '14', Numero: 1, Descripcion: 'VTLV1', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '15', Numero: 1, Descripcion: 'Gota Gruesa', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '16', Numero: 1, Descripcion: 'Fluorec. malaria', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '17', Numero: 1, Descripcion: 'Ex. Comp. Orina', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '18', Numero: 1, Descripcion: 'Bacteriuria', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '19', Numero: 1, Descripcion: 'Nitritos', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '20', Numero: 1, Descripcion: 'Urocultivo', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '21', Numero: 1, Descripcion: 'Bk en Esputo', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '22', Numero: 1, Descripcion: 'Listeria', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '23', Numero: 1, Descripcion: 'PAP', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                    { Codigo: '24', Numero: 1, Descripcion: 'Colposcopia', Resultado: '12.5', Unidad: 'g/dl', Fecha: '2020-01-01' },
                ],
            }),

            meta: {
                tiposDocumento: [],
                tiposOcupaciones: [],
                gradosInstruccion: [],
                estadosCiviles: [],
            },

            saving: false,
            loadingMeta: false,
            loadedMeta: false,
        }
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
                    console.log('watch historia materna', value)
                    const struct = this.form.originalData
                    const structData = {}
                    // fill form with value based on struct
                    Object.keys(struct).forEach(key => {
                        const isObject = struct[key]!=null && Object.keys(struct[key]).length > 0
                        if(isObject===false) {
                            structData[key] = value[key] || struct[key]
                        }else {
                            let structDataItem = null

                            if(key === 'ExamenesLab') {
                                structDataItem = []
                                structData[key] = value[key] || struct[key]
                                return
                            }else {
                                structDataItem = {}
                                Object.keys(struct[key]).forEach(subKey => {
                                    let valueK = value[key]? (value[key][subKey] || nullvalue) : struct[key][subKey]
                                    structDataItem[subKey] = valueK
                                })
                            }

                            structData[key] = structDataItem
                        }
                    })

                    console.log('structData', structData)

                    // this.form.fill(structData)
                }
            },
        },
    },


    methods: {
        async onSave() {
            try {
                const progreso = this.form.Progreso
                this.saving = true
                const {data} = await this.form.put(`/programas/historias-maternas/${this.form.IdHistoria}/filiacion`)
                this.$store.commit('programas/atencion/SET_HISTORIA_MATERNA', data.data)
                if(progreso === 1){
                    this.$router.replace({
                        name: 'programas.gestante.atencion.control',
                        params: {
                            id: this.atencion.IdAtencion,
                        },
                    })
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al guardar los datos basales')
            } finally {
                this.saving = false;
            }
        },
    }
}
</script>

<style>

</style>
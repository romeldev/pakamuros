<template>
    <v-row>
        <v-col cols="12" sm="7">
            <AntecedentesObstetricos
                :form="form"
                formProp="AtecedentesObstetricos"
            />
        </v-col>
        <v-col cols="12" sm="5">
            <GestacionAnterior
                :form="form"
                formProp="GestacionAnterior"
            />
        </v-col>

        <v-col cols="12" sm="4">
            <AtecedentesFamiliares
                :form="form"
                formProp="AtecedentesFamiliares"
            />
        </v-col>
        <v-col cols="12" sm="6">
            <AtecedentesPersonales
                :form="form"
                formProp="AtecedentesPersonales"
            />
        </v-col>
        <v-col cols="12" sm="2">
            <VacunasPrevias
                :form="form"
                formProp="VacunasPrevias"
            />
        </v-col>


        <v-col cols="12" sm="2">
            <PesoTalla
                :form="form"
                formProp="PesoTalla"
            />
        </v-col>
        <v-col cols="12" sm="4">
            <Antitetanica
                :form="form"
                formProp="Antitetanica"
            />
        </v-col>
        <v-col cols="12" sm="4">
            <TipoSangre
                :form="form"
                formProp="TipoSangre"
            />
        </v-col>
        <v-col cols="12" sm="2">
            <FumaDrogas
                :form="form"
                formProp="FumaDrogas"
            />
        </v-col>

        <v-col cols="12" sm="4">
            <Fum
                :form="form"
                formProp="Fum"
            />
        </v-col>
        <v-col cols="12" sm="4">
            <Hosp
                :form="form"
                formProp="Hosp"
            />
        </v-col>
        <v-col cols="12" sm="4">
            <Emer
                :form="form"
                formProp="Emer"
            />
        </v-col>

        <v-col cols="12" sm="4">
            <v-row>
                <v-col cols="12">
                    <ViolenciaGenero
                        :form="form"
                        formProp="ViolenciaGenero"
                    />
                </v-col>
                <v-col cols="12">
                    <ExamenFisico
                        :form="form"
                        formProp="ExamenFisico"
                    />
                </v-col>
            </v-row>
        </v-col>
        <v-col cols="12" sm="8">
            <ExamenesLab
                :form="form"
                formProp="ExamenesLab"
            />
        </v-col>

    </v-row>
</template>

<script>

import AntecedentesObstetricos from './AntecedentesObstetricos.vue';
import GestacionAnterior from './GestacionAnterior.vue';
import AtecedentesFamiliares from './AtecedentesFamiliares.vue';
import AtecedentesPersonales from './AtecedentesPersonales.vue';
import VacunasPrevias from './VacunasPrevias.vue';
import PesoTalla from './PesoTalla.vue';
import Antitetanica from './Antitetanica.vue';
import TipoSangre from './TipoSangre.vue';
import FumaDrogas from './FumaDrogas.vue';
import Fum from './Fum.vue';
import Hosp from './Hosp.vue';
import Emer from './Emer.vue';
import ViolenciaGenero from './ViolenciaGenero.vue';
import ExamenFisico from './ExamenFisico.vue';
import ExamenesLab from './ExamenesLab.vue';

export default {
    components: {
        AntecedentesObstetricos,
        GestacionAnterior,
        AtecedentesFamiliares,
        AtecedentesPersonales,
        VacunasPrevias,
        PesoTalla,
        Antitetanica,
        TipoSangre,
        FumaDrogas,
        Fum,
        Hosp,
        Emer,
        ViolenciaGenero,
        ExamenFisico,
        ExamenesLab,
    },

    data() {
        return {
            form: new Form({
                AtecedentesObstetricos: {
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
                AtecedentesFamiliares: {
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
                AtecedentesPersonales: {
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

                ViolenciaGenero: {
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
        }
    }
}
</script>

<style>

</style>
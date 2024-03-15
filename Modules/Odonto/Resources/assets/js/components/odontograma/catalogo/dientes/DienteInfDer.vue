<template>
    <svg viewBox="0 0 53 160">
        <text x="23" y="152">
            <slot>16</slot>
        </text>
        <!--START RAIZ-->
        <RaizUno v-if="'raiz_tipo_1' == raiz.clave" transform="scale(1 -1) translate(0 -160)"></RaizUno>
        <RaizDos v-else-if="'raiz_tipo_2' == raiz.clave" transform="scale(1 -1) translate(0 -160)"></RaizDos>
        <RaizTres v-else-if="'raiz_tipo_3' == raiz.clave" transform="scale(1 -1) translate(0 -160)"></RaizTres>
        <RaizDosA v-else-if="'raiz_tipo_2_b' == raiz.clave" transform="scale(1 -1) translate(0 -160)"></RaizDosA>
        <RaizDosB v-else-if="'raiz_tipo_2_a' == raiz.clave" transform="scale(1 -1) translate(0 -160)"></RaizDosB>
        <!--END RAIZ-->
        <g @click="$emit('seccionClick', 'cara_int')">
            <polygon points="10,40 50,40 40,50 20,50" value="cara_int" class="svg-diente"
                :class="[needle(condiciones.get('cara_int')).getClasses]" />
            <text x="28" y="47" class="svg-text-sm">L</text>
        </g>
        <g @click="$emit('seccionClick', 'cara_med')">
            <polygon points="50,40 50,80 40,70 40,50" value="cara_med" class="svg-diente"
                :class="[needle(condiciones.get('cara_med')).getClasses]" />
            <text x="43" y="62" class="svg-text-sm">M</text>
        </g>
        <g @click="$emit('seccionClick', 'cara_ves')">
            <polygon points="50,80 10,80 20,70 40,70" value="cara_ves" class="svg-diente"
                :class="[needle(condiciones.get('cara_ves')).getClasses]" />
            <text x="28" y="77" class="svg-text-sm">V</text>
        </g>
        <g @click="$emit('seccionClick', 'cara_dis')">
            <polygon points="10,80 20,70 20,50 10,40" value="cara_dis" class="svg-diente"
                :class="[needle(condiciones.get('cara_dis')).getClasses]" />
            <text x="12" y="63" class="svg-text-sm">D</text>
        </g>
        <!-- Start Oclusales-->
        <OcluTipoUnoA @seccionClick="$emit('seccionClick', $event)" v-if="oclusal.clave == 'oclusal_tipo_1d1m'"
            :condiciones="condiciones" transform="translate(0 -40)">
        </OcluTipoUnoA>
        <OcluTipoUnoB @seccionClick="$emit('seccionClick', $event)" v-else-if="oclusal.clave == 'oclusal_tipo_1v1p'"
            :condiciones="condiciones" transform="translate(0 -40)">
        </OcluTipoUnoB>
        <OcluTipoTres @seccionClick="$emit('seccionClick', $event)" v-else-if="oclusal.clave == 'oclusal_tipo_2v1p'"
            :condiciones="condiciones" transform="translate(0 -40)">
        </OcluTipoTres>
        <OcluTipoCuatro @seccionClick="$emit('seccionClick', $event)" v-else-if="oclusal.clave == 'oclusal_tipo_4'"
            :condiciones="condiciones" transform="translate(0 -40)">
        </OcluTipoCuatro>
        <OcluTipoCincoA v-else-if="oclusal.clave == 'oclusal_tipo_5_2v3p'" :condiciones="condiciones"
            transform="translate(0 -40)" @seccionClick="$emit('seccionClick', $event)">
        </OcluTipoCincoA>
        <OcluTipoCincoB v-else-if="oclusal.clave == 'oclusal_tipo_5_1d_2v2P'" :condiciones="condiciones"
            transform="translate(0 -40)" @seccionClick="$emit('seccionClick', $event)">
        </OcluTipoCincoB>
        <OcluTipoCincoC v-else-if="oclusal.clave == 'oclusal_tipo_5_2v2P_1m'" :condiciones="condiciones"
            transform="translate(0 -40)" @seccionClick="$emit('seccionClick', $event)">
        </OcluTipoCincoC>
        <!-- CONDICIONES -->
        <Corona v-if="condiciones.has('corona')" transform="translate(0 -40)"
            :class="[needle(condiciones.get('corona')).getClasses]" @seccionClick="$emit('seccionClick', $event)">
        </Corona>
        <Diastema v-if="condiciones.has('diastema')" transform="translate(0 -40)"
            :class="[needle(condiciones.get('diastema')).getClasses]" @seccionClick="$emit('seccionClick', $event)">
        </Diastema>
        <Fusion v-if="condiciones.has('fusion')" transform="translate(0 135)"
            :class="[needle(condiciones.get('fusion')).getClasses]" @seccionClick="$emit('seccionClick', $event)">
        </Fusion>
        <Geminacion transform="translate(0 135)" v-if="condiciones.has('geminacion')"
            :class="[needle(condiciones.get('geminacion')).getClasses]" @seccionClick="$emit('seccionClick', $event)">
        </Geminacion>
        <PiezaAusente v-if="condiciones.has('pieza_dentaria_ausente')" transform="translate(0 -40)"
            :class="[needle(condiciones.get('pieza_dentaria_ausente')).getClasses]"
            @seccionClick="$emit('seccionClick', $event)">
        </PiezaAusente>
        <ApaOrtoFijo v-if="condiciones.has('apa_ort_fijo')" transform="translate(0 100)"
            :class="[needle(condiciones.get('apa_ort_fijo')).getClasses]">
        </ApaOrtoFijo>
        <ApaOrtoRem v-if="condiciones.has('apa_ort_removible')" transform="scale(1 -1) translate(0 -160)"
            :class="[needle(condiciones.get('apa_ort_removible')).getClasses]">
        </ApaOrtoRem>
        <EspigoMunon v-if="condiciones.has('espigo_munon')" class="svg-espigo-munon"
            transform="scale(1 -1) translate(0 -160)" :class="[needle(condiciones.get('espigo_munon')).getClasses]">
        </EspigoMunon>
        <Edentulo v-if="condiciones.has('edentulos')" :class="[needle(condiciones.get('edentulos')).getClasses]"
            transform="translate(0 -40)">
        </Edentulo>
        <PiezaErupcion v-if="condiciones.has('pieza_dentaria_erupcion')"
            :class="[needle(condiciones.get('pieza_dentaria_erupcion')).getClasses]"
            transform="scale(1 -1) translate(0 -160)">
        </PiezaErupcion>
        <PiezaExtruida transform="scale(1 -1) translate(0 -160)" v-if="condiciones.has('pieza_dentaria_extruida')"
            :class="[needle(condiciones.get('pieza_dentaria_extruida')).getClasses]">
        </PiezaExtruida>
        <PiezaIntruida transform="scale(1 -1) translate(0 -160)" v-if="condiciones.has('pieza_dentaria_intruida')"
            :class="[needle(condiciones.get('pieza_dentaria_intruida')).getClasses]">
        </PiezaIntruida>
        <Pulpotomia transform="scale(1 -1) translate(0 -160)" v-if="condiciones.has('pulpotomia')"
            :class="[needle(condiciones.get('pulpotomia')).getClasses]">
        </Pulpotomia>
        <TratamientoConducto transform="translate(0 10)" v-if="condiciones.has('tratamiento_conducto')"
            :class="[needle(condiciones.get('tratamiento_conducto')).getClasses]">
        </TratamientoConducto>
        <FractCorona transform="translate(0 -20)" v-if="condiciones.has('frac_dental_corona')"
            :class="[needle(condiciones.get('frac_dental_corona')).getClasses]">
        </FractCorona>
        <FractRaiz transform="translate(15 20)" v-if="condiciones.has('frac_dental_raiz')"
            :class="[needle(condiciones.get('frac_dental_raiz')).getClasses]">
        </FractRaiz>
        <ProtesisParcialFija transform="scale(1 -1) translate(0 -160)"
            v-if="condiciones.has('protesis_dental_parcial_fija')"
            :class="[needle(condiciones.get('protesis_dental_parcial_fija')).getClasses]">
        </ProtesisParcialFija>
        <ProtesisCompleta transform="translate(0 100)" v-if="condiciones.has('protesis_dental_completa')"
            :class="[needle(condiciones.get('protesis_dental_completa')).getClasses]">
        </ProtesisCompleta>
        <ProtesisParcialRem transform="translate(0 100)" v-if="condiciones.has('protesis_dental_parcial_removible')"
            :class="[needle(condiciones.get('protesis_dental_parcial_removible')).getClasses]">
        </ProtesisParcialRem>
        <PiezaClavija transform="scale(1 -1) translate(0 -160)" v-if="condiciones.has('pieza_dentaria_clavija')"
            :class="[needle(condiciones.get('pieza_dentaria_clavija')).getClasses]">
        </PiezaClavija>
        <PiezaSupernumeraria transform="translate(0 40)" v-if="condiciones.has('pieza_dentaria_supernumeraria')"
            :class="[needle(condiciones.get('pieza_dentaria_supernumeraria')).getClasses]">
        </PiezaSupernumeraria>
        <Sellantes transform="translate(0 -40)" v-if="condiciones.has('sellantes')"
            :class="[needle(condiciones.get('sellantes')).getClasses]">
        </Sellantes>
        <GiroversionDer transform="scale(1 -1) translate(0 -160)"  v-if="condiciones.has('giroversion_der')"
            :class="[needle(condiciones.get('giroversion_der')).getClasses]">
        </GiroversionDer>
        <GiroversionIzq transform="scale(1 -1) translate(0 -160)"  v-if="condiciones.has('giroversion_izq')"
            :class="[needle(condiciones.get('giroversion_izq')).getClasses]">
        </GiroversionIzq>
    </svg>
</template>

<script>
import RaizUno from "../raices/RaizUno";
import RaizDos from "../raices/RaizDos.vue";
import RaizDosA from "../raices/RaizDosA";
import RaizDosB from "../raices/RaizDosB";
import RaizTres from "../raices/RaizTres";
import OcluTipoUnoA from "../oclusales/TipoUnodUnom.vue";
import OcluTipoUnoB from "../oclusales/TipoUnovUnop.vue";
import OcluTipoTres from "../oclusales/TipoTres.vue";
import OcluTipoCuatro from "../oclusales/TipoCuatro.vue";
import OcluTipoCincoA from "../oclusales/TipoCincoA.vue";
import OcluTipoCincoB from "../oclusales/TipoCincoB.vue";
import OcluTipoCincoC from "../oclusales/TipoCincoC.vue";
import condComp from "../condiciones";
export default {
    name: "Diente",
    props: {
        raiz: { type: Object },
        oclusal: { type: Object },
        condiciones: { type: Map, default: () => new Map() },
    },
    components: {
        RaizUno,
        RaizDos,
        RaizDosA,
        RaizDosB,
        RaizTres,
        OcluTipoUnoA,
        OcluTipoUnoB,
        OcluTipoTres,
        OcluTipoCuatro,
        OcluTipoCincoA,
        OcluTipoCincoB,
        OcluTipoCincoC,
        ...condComp,
    },
    methods: {
        getClass(condiciones) {
            return condiciones.map((condicion) => {
                return condicion.clave;
            });
        },
    },
};
</script>

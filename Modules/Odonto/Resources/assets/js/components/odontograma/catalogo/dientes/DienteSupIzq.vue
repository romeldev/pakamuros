<template>
    <svg viewBox="0 0 53 160">
        <text x="23" y="17">
            <slot>16</slot>
        </text>
        <!--START RAIZ-->
        <RaizUno v-if="'raiz_tipo_1' == raiz.clave"></RaizUno>
        <RaizDos v-else-if="'raiz_tipo_2' == raiz.clave"></RaizDos>
        <RaizTres v-else-if="'raiz_tipo_3' == raiz.clave"></RaizTres>
        <RaizDosA v-else-if="'raiz_tipo_2_b' == raiz.clave"></RaizDosA>
        <RaizDosB v-else-if="'raiz_tipo_2_a' == raiz.clave"></RaizDosB>
        <!--END RAIZ-->
        <g @click="$emit('seccionClick', 'cara_ves')">
            <polygon points="10,80 20,90 40,90 50,80" value="cara_ves" class="svg-diente"
                :class="[needle(condiciones.get('cara_ves')).getClasses]" />
            <text x="28" y="87" class="svg-text-sm">V</text>
        </g>
        <g @click="$emit('seccionClick', 'cara_dis')">
            <polygon points="50,80 50,120 40,110 40,90" value="cara_dis" class="svg-diente"
                :class="[needle(condiciones.get('cara_dis')).getClasses]" />
            <text x="43" y="100" class="svg-text-sm">D</text>
        </g>
        <g @click="$emit('seccionClick', 'cara_int')">
            <polygon points="50,120 10,120 20,110 40,110" value="cara_int" class="svg-diente"
                :class="[needle(condiciones.get('cara_int')).getClasses]" />
            <text x="29" y="117" class="svg-text-sm">P</text>
        </g>
        <g @click="$emit('seccionClick', 'cara_med')">
            <polygon points="10,80 10,120 20,110 20,90" value="cara_med" class="svg-diente"
                :class="[needle(condiciones.get('cara_med')).getClasses]" />
            <text x="13" y="100" class="svg-text-sm">M</text>
        </g>
        <!-- Start Oclusales-->
        <OcluTipoUnoA @seccionClick="$emit('seccionClick', $event)" v-if="oclusal.clave == 'oclusal_tipo_1d1m'"
            :condiciones="condiciones"></OcluTipoUnoA>
        <OcluTipoUnoB @seccionClick="$emit('seccionClick', $event)" v-else-if="oclusal.clave == 'oclusal_tipo_1v1p'"
            :condiciones="condiciones"></OcluTipoUnoB>
        <OcluTipoTres @seccionClick="$emit('seccionClick', $event)" v-else-if="oclusal.clave == 'oclusal_tipo_2v1p'"
            :condiciones="condiciones"></OcluTipoTres>
        <OcluTipoCuatro @seccionClick="$emit('seccionClick', $event)" v-else-if="oclusal.clave == 'oclusal_tipo_4'"
            :condiciones="condiciones"></OcluTipoCuatro>
        <OcluTipoCincoA v-else-if="oclusal.clave == 'oclusal_tipo_5_2v3p'" :condiciones="condiciones"
            @seccionClick="$emit('seccionClick', $event)"></OcluTipoCincoA>
        <OcluTipoCincoB v-else-if="oclusal.clave == 'oclusal_tipo_5_1d_2v2P'" :condiciones="condiciones"
            @seccionClick="$emit('seccionClick', $event)"></OcluTipoCincoB>
        <OcluTipoCincoC v-else-if="oclusal.clave == 'oclusal_tipo_5_2v2P_1m'" :condiciones="condiciones"
            @seccionClick="$emit('seccionClick', $event)"></OcluTipoCincoC>
        <!-- CONDICIONES -->
        <Corona v-if="condiciones.has('corona')" :class="[needle(condiciones.get('corona')).getClasses]"
            @seccionClick="$emit('seccionClick', $event)"></Corona>
        <Diastema v-if="condiciones.has('diastema')" :class="[needle(condiciones.get('diastema')).getClasses]"
            @seccionClick="$emit('seccionClick', $event)"></Diastema>
        <Fusion v-if="condiciones.has('fusion')" :class="[needle(condiciones.get('fusion')).getClasses]"
            @seccionClick="$emit('seccionClick', $event)"></Fusion>
        <Geminacion v-if="condiciones.has('geminacion')" :class="[needle(condiciones.get('geminacion')).getClasses]"
            @seccionClick="$emit('seccionClick', $event)"></Geminacion>
        <PiezaAusente v-if="condiciones.has('pieza_dentaria_ausente')"
            :class="[needle(condiciones.get('pieza_dentaria_ausente')).getClasses]"
            @seccionClick="$emit('seccionClick', $event)"></PiezaAusente>
        <ApaOrtoFijo v-if="condiciones.has('apa_ort_fijo')"
            :class="[needle(condiciones.get('apa_ort_fijo')).getClasses]"></ApaOrtoFijo>
        <ApaOrtoRem v-if="condiciones.has('apa_ort_removible')"
            :class="[needle(condiciones.get('apa_ort_removible')).getClasses]"></ApaOrtoRem>
        <EspigoMunon v-if="condiciones.has('espigo_munon')" class="svg-espigo-munon"
            :class="[needle(condiciones.get('espigo_munon')).getClasses]"></EspigoMunon>
        <Edentulo v-if="condiciones.has('edentulos')" :class="[needle(condiciones.get('edentulos')).getClasses]">
        </Edentulo>
        <PiezaErupcion v-if="condiciones.has('pieza_dentaria_erupcion')"
            :class="[needle(condiciones.get('pieza_dentaria_erupcion')).getClasses]"></PiezaErupcion>
        <PiezaExtruida v-if="condiciones.has('pieza_dentaria_extruida')"
            :class="[needle(condiciones.get('pieza_dentaria_extruida')).getClasses]"></PiezaExtruida>
        <PiezaIntruida v-if="condiciones.has('pieza_dentaria_intruida')"
            :class="[needle(condiciones.get('pieza_dentaria_intruida')).getClasses]"></PiezaIntruida>
        <Pulpotomia v-if="condiciones.has('pulpotomia')" :class="[needle(condiciones.get('pulpotomia')).getClasses]">
        </Pulpotomia>
        <TratamientoConducto v-if="condiciones.has('tratamiento_conducto')"
            :class="[needle(condiciones.get('tratamiento_conducto')).getClasses]"></TratamientoConducto>
        <FractCorona v-if="condiciones.has('frac_dental_corona')"
            :class="[needle(condiciones.get('frac_dental_corona')).getClasses]"></FractCorona>
        <FractRaiz v-if="condiciones.has('frac_dental_raiz')"
            :class="[needle(condiciones.get('frac_dental_raiz')).getClasses]"></FractRaiz>
        <ProtesisParcialFija v-if="condiciones.has('protesis_dental_parcial_fija')" :class="[
            needle(condiciones.get('protesis_dental_parcial_fija')).getClasses,
        ]"></ProtesisParcialFija>
        <ProtesisCompleta v-if="condiciones.has('protesis_dental_completa')"
            :class="[needle(condiciones.get('protesis_dental_completa')).getClasses]"></ProtesisCompleta>
        <ProtesisParcialRem v-if="condiciones.has('protesis_dental_parcial_removible')" :class="[
            needle(condiciones.get('protesis_dental_parcial_removible')).getClasses,
        ]"></ProtesisParcialRem>
        <PiezaClavija v-if="condiciones.has('pieza_dentaria_clavija')"
            :class="[needle(condiciones.get('pieza_dentaria_clavija')).getClasses]"></PiezaClavija>
        <PiezaSupernumeraria v-if="condiciones.has('pieza_dentaria_supernumeraria')" :class="[
            needle(condiciones.get('pieza_dentaria_supernumeraria')).getClasses,
        ]"></PiezaSupernumeraria>
        <Sellantes v-if="condiciones.has('sellantes')" :class="[needle(condiciones.get('sellantes')).getClasses]">
        </Sellantes>
        <GiroversionDer v-if="condiciones.has('giroversion_der')"
            :class="[needle(condiciones.get('giroversion_der')).getClasses]">
        </GiroversionDer>
        <GiroversionIzq v-if="condiciones.has('giroversion_izq')"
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
import FractCorona from "../condiciones/FractCorona.vue";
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
        FractCorona,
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

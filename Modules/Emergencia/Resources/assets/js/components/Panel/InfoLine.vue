<template>
    <div>

        <span class="d-flex">
            {{ paciente.ApellidosNombres }} ({{ paciente.EdadText }})
            <v-icon v-html="paciente.IdTipoSexo==1? 'mdi-human-male': 'mdi-human-female'"></v-icon>
            <Alergias :paciente="paciente" />
        </span>

        {{ estanciaActual.Servicio }} | {{ estanciaActual.Cama?.Codigo }}
    </div>
</template>

<script>
import Alergias from '@moduleEmer/components/Alergia/Index.vue'


export default {
    props: {
        paciente: { type: Object },
        atencion: { type: Object },
        estanciaActual: { type: Object },
    },

    components: {
        Alergias,
    },

    methods: {

    },
}
</script>

<style>

</style>

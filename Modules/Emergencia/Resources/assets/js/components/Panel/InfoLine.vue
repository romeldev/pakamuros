<template>
    <div>

        <span class="d-flex">
            <v-avatar color="white" size="24" title="Masculino" v-if="paciente.IdTipoSexo==1">
                <v-icon dark color="blue">
                    <!-- mdi-gender-male -->
                    mdi-face-man
                </v-icon>
            </v-avatar>
            <v-avatar color="white" size="24" title="Femenino" v-else>
                <v-icon dark color="pink">
                    <!-- mdi-gender-female -->
                    mdi-face-woman
                </v-icon>
            </v-avatar>
            &nbsp;{{ paciente.ApellidosNombres }} ({{ paciente.EdadText }})


            <Alergias :paciente="paciente" class="ml-2"/>&nbsp;
            {{ estanciaActual.Servicio }}
        </span>



        <v-chip v-if="estanciaActual.Cama?.Codigo" small class="ml-2" color="orange" dark>
            <v-icon left>mdi-bed</v-icon>
            <b>{{ estanciaActual.Cama?.Codigo }}</b>
        </v-chip>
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

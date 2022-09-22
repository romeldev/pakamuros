<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <PacienteHistoria
                        :form="form"
                        :documento-tipos="documentoTipos"
                        :historia-tipos="historiaTipos"
                    />
                </v-col>
                <v-col cols="12">
                    <PacienteDatos
                        :form="form"
                        :sexo-tipos="sexoTipos"
                        :etnias="etnias"
                        :idiomas="idiomas"
                        :estadosCiviles="estadosCiviles"
                        :instruccionGrados="instruccionGrados"
                        :procedenciaTipos="procedenciaTipos"
                        :ocupaciones="ocupaciones"
                    />
                </v-col>
                <v-col cols="12">
                    <PacienteTutor
                        :form="form"
                        :documento-tipos="documentoTipos"
                    />
                </v-col>
                <v-col cols="12">
                    <PacienteUbigeo
                        :form="form"
                        :paises="paises"
                        :departamentos="departamentos"
                    />
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import PacienteHistoria from '../paciente/PacienteHistoria.vue'
import PacienteDatos from '../paciente/PacienteDatos.vue'
import PacienteTutor from '../paciente/PacienteTutor.vue'
import PacienteUbigeo from '../paciente/PacienteUbigeo.vue'

export default {

    components: {
        PacienteHistoria,
        PacienteDatos,
        PacienteTutor,
        PacienteUbigeo,
    },

    props: {
        form: { type: Object },

        documentoTipos: { type: Array, default: () => [] },
        historiaTipos: { type: Array, default: () => [] },
        sexoTipos: { type: Array, default: () => [] },
        etnias: { type: Array, default: () => [] },
        idiomas: { type: Array, default: () => [] },
        estadosCiviles: { type: Array, default: () => [] },
        instruccionGrados: { type: Array, default: () => [] },
        procedenciaTipos: { type: Array, default: () => [] },
        ocupaciones: { type: Array, default: () => [] },
        edadTipos: { type: Array, default: () => [] },
        paises: { type: Array, default: () => [] },
        departamentos: { type: Array, default: () => [] },
    },

    

    methods: {
        
    }
}
</script>

<style>

</style>
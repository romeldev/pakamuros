<template>
    <v-row no-gutters>
        <v-col cols="12">
            <span class="custom-label">
                Enfermera confirma verbalmente con el equipo:
            </span>
        </v-col>
        <v-col cols="12">
            <v-checkbox dense
                label="El nombre del procedimiento registrado"
                hide-details="auto"
                class="custom-checkbox"
                v-model="form.salida_1"
            ></v-checkbox>
        </v-col>
        <v-col cols="12">
            <v-checkbox dense
                label="Que el recuentro de instrumentos, gasas y agujas son correcto (o no aplicable)"
                hide-details="auto"
                class="custom-checkbox"
                v-model="form.salida_2"
            ></v-checkbox>
        </v-col>
        <v-col cols="12">
            <v-checkbox dense
                label="La muestra o espécimen es etiquetado (incluye el nombre del paciente)"
                hide-details="auto"
                class="custom-checkbox"
                v-model="form.salida_3"
            ></v-checkbox>
        </v-col>
        <v-col cols="12">
            <v-checkbox dense
                label="Si hay problemas para corregir en algun instrumento"
                hide-details="auto"
                class="custom-checkbox"
                v-model="form.salida_4"
            ></v-checkbox>
        </v-col>
        <v-col cols="12">
            <v-checkbox dense
                label="El cirujano, anestesiólogo y enfermera revisa los temas claves para la recuperación y  manejo posterior de estos pacientes."
                hide-details="auto"
                class="custom-checkbox"
                v-model="form.salida_5"
            ></v-checkbox>
        </v-col>

        <v-col cols="12" class="mt-3">
            <v-textarea
                dense
                outlined
                rows="3"
                label="Otros"
                hide-details="auto"
                class="custom-checkbox"
                v-model="form.salida_6"
            ></v-textarea>
        </v-col>


    </v-row>
</template>

<script>

export default {
    props: {
        form: {
            type: Object,
            required: true
        }
    }
}
</script>

<style scoped>
    .custom-checkbox >>> label {
        margin-bottom: 0 !important;
    }

    .custom-radio >>> label {
        margin-bottom: 0 !important;
    }

    .custom-label {
        margin-left: 30px;
        margin-top: 8px;
        font-size: 16px;
        display: block;
    }
</style>
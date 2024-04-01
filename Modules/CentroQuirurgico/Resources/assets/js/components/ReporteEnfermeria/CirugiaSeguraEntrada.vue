<template>
    <v-row no-gutters>
        <v-col cols="12">
            <v-checkbox dense
                label="Si ha confirmado en el paciente: Nombre, Procedimiento a realiza y Concentimiento informado"
                hide-details="auto"
                class="custom-checkbox"
                v-model="form.entrada_1"
            ></v-checkbox>
        </v-col>

        <v-col cols="12">
            <v-divider class="my-2"></v-divider>
            <v-checkbox dense
                label="Se ha marcado la zona a ser operada"
                hide-details="auto"
                class="custom-checkbox"
                v-model="form.entrada_2"
            ></v-checkbox>
        </v-col>
        <v-col cols="12">
            <v-checkbox dense
                label="No se aplica"
                hide-details="auto"
                class="custom-checkbox"
                v-model="form.entrada_3"
            ></v-checkbox>
        </v-col>
        <v-col cols="12">
            <v-checkbox dense
                label="Se ha completado la revisión de seguridad de la anestesia"
                hide-details="auto"
                class="custom-checkbox"
                v-model="form.entrada_4"
            ></v-checkbox>
        </v-col>
        <v-col cols="12">
            <v-checkbox dense
                label="Oxímetro colocado en el paciente y funcionando"
                hide-details="auto"
                class="custom-checkbox"
                v-model="form.entrada_5"
            ></v-checkbox>
        </v-col>

        <v-col cols="12">
            <span class="custom-label">
                Si sabe si el paciente tiene alérgias conocidas
            </span>
            <v-radio-group row
                v-model="form.entrada_6"
                hide-details="auto"
                style="margin-top: 0;"
            >
                <v-radio
                    label="SI"
                    value="SI"
                    class="custom-radio"
                ></v-radio>
                <v-radio
                    label="NO"
                    value="NO"
                    class="custom-radio"
                ></v-radio>
            </v-radio-group>
        </v-col>

        <v-col cols="12">
            <span class="custom-label">
                Dificultad en la vía respiratoria riesgo de aspiración
            </span>
            <v-radio-group row
                v-model="form.entrada_7"
                hide-details="auto"
                style="margin-top: 0;"
            >
                <v-radio
                    label="SI y equipamiento/asistencia disponible"
                    value="SI"
                    class="custom-radio"
                ></v-radio>
                <v-radio
                    label="NO"
                    value="NO"
                    class="custom-radio"
                ></v-radio>
            </v-radio-group>
        </v-col>

        <v-col cols="12">
            <span class="custom-label">
                Riesgo de pérdida de mas de 500 ml de sangre (71/kg en niños)
            </span>
            <v-radio-group row
                v-model="form.entrada_8"
                hide-details="auto"
                style="margin-top: 0;"
            >
                <v-radio dense
                    label="SI y tiene una vía EV y reemplazo planificado"
                    value="SI"
                    class="custom-radio"
                ></v-radio>
                <v-radio
                    label="NO"
                    value="NO"
                    class="custom-radio"
                ></v-radio>
            </v-radio-group>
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
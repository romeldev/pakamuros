<template>
    <v-row no-gutters>
        <!-- <v-col cols="12">
            <v-checkbox dense
                label="Confirme que todos los miembros del equipo se han presentado por su nombre y función"
                hide-details="auto"
                class="custom-checkbox"
                v-model="form.pausa_1"
            ></v-checkbox>
        </v-col> -->
  
        <v-row>
            <v-col cols="6">
                <span >Confirme que todos los miembros del equipo se han presentado por su nombre y función</span>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="Sí"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.pausa_1"
                ></v-checkbox>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="No"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.pausa_1"
                ></v-checkbox>
            </v-col>
            <v-col cols="4">
                <v-checkbox
                    dense
                    label="No Aplica"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.pausa_1"
                ></v-checkbox>
            </v-col>
        </v-row>
        <v-row>
            <v-col cols="6">
                <span >Cirujano, anestesiólogo y enfermera confirman verbalmente: Nombre del paciente, Zona a ser operada y Procedimiento</span>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="Sí"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.pausa_2"
                ></v-checkbox>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="No"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.pausa_2"
                ></v-checkbox>
            </v-col>
            <v-col cols="4">
                <v-checkbox
                    dense
                    label="No Aplica"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.pausa_2"
                ></v-checkbox>
            </v-col>
        </v-row>
        <v-col cols="6" >
        </v-col>
        <v-col cols="6" class="d-flex justify-end" >
            <v-textarea dense outlined rows="1"  
            v-model="form.entrada_6" hide-details="auto"
            :error="form.errors.has('entrada_6')"
            :error-messages="form.errors.get('entrada_6')">
                <template v-slot:label>
                    <span >Observaciones</span>
                </template>
            </v-textarea>
        </v-col>
        <!-- <v-col cols="12">
            <v-checkbox dense
                label="Cirujano, anestesiólogo y enfermera confirman verbalmente: Nombre del paciente, Zona a ser operada y Procedimiento"
                hide-details="auto"
                class="custom-checkbox"
                v-model="form.pausa_2"
            ></v-checkbox>
        </v-col> -->
        <v-col cols="12">
                <v-divider class="my-2"></v-divider>
                <span >Anticipación de eventos críticos</span>
            </v-col>
            <v-col cols="12">
                <span >Cirujano revisa:</span>
            </v-col>
        <v-row>
            <v-col cols="6">
                <span >Cuáles son las etapas críticas o inesperadas, duración de la cirugía, pérdida de sangre?</span>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="Sí"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.pausa_3"
                ></v-checkbox>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="No"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.pausa_3"
                ></v-checkbox>
            </v-col>
            <v-col cols="4">
                <v-checkbox
                    dense
                    label="No Aplica"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.pausa_3"
                ></v-checkbox>
            </v-col>
        </v-row>
        <v-row>
            <v-col cols="6">
                <span >Equipo de enestesia revisa: Riesgos especificos del paciente?</span>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="Sí"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.pausa_4"
                ></v-checkbox>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="No"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.pausa_4"
                ></v-checkbox>
            </v-col>
            <v-col cols="4">
                <v-checkbox
                    dense
                    label="No Aplica"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.pausa_4"
                ></v-checkbox>
            </v-col>
        </v-row>
        <v-row>
            <v-col cols="6">
                <span >Equipo de enfermeria revisa: Ha sido confirmada la esterilización? (Incluye los indicadores de resultado) Riesgo específicos relativos al equipo"</span>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="Sí"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.pausa_5"
                ></v-checkbox>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="No"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.pausa_5"
                ></v-checkbox>
            </v-col>
            <v-col cols="4">
                <v-checkbox
                    dense
                    label="No Aplica"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.pausa_5"
                ></v-checkbox>
            </v-col>
        </v-row>
        <v-col cols="6" >
        </v-col>
        <v-col cols="6" class="d-flex justify-end" >
            <v-textarea dense outlined rows="1"  
            v-model="form.entrada_6" hide-details="auto"
            :error="form.errors.has('entrada_6')"
            :error-messages="form.errors.get('entrada_6')">
                <template v-slot:label>
                    <span >Observaciones</span>
                </template>
            </v-textarea>
        </v-col>
        <v-col cols="12">
                <v-divider class="my-2"></v-divider>
                <span > Han sido dados antibióticos profilácticos en los últimos 60 minutos?</span>
            </v-col>
        <v-row>
            <v-col cols="2">
                <v-checkbox
                    dense
                    label="Sí"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_6"
                ></v-checkbox>
            </v-col>
            <v-col cols="2">
                <v-checkbox
                    dense
                    label="No"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_6"
                ></v-checkbox>
            </v-col>
            <v-col cols="6">
                <v-checkbox
                    dense
                    label="No aplica"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_6"
                ></v-checkbox>
            </v-col>

        </v-row>
        <v-col cols="12">
                <span > Están las imágenes radiográficas exhibidas?</span>
            </v-col>
        <v-row>
            <v-col cols="2">
                <v-checkbox
                    dense
                    label="Sí"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_7"
                ></v-checkbox>
            </v-col>
            <v-col cols="2">
                <v-checkbox
                    dense
                    label="No"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_7"
                ></v-checkbox>
            </v-col>
            <v-col cols="8">
                <v-checkbox
                    dense
                    label="No aplica"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_7"
                ></v-checkbox>
            </v-col>
        </v-row>
        <v-col cols="12">
                <span > </span>
            </v-col>
        <v-col cols="6" >
        </v-col>
        <v-col cols="6" class="d-flex justify-end" >
            <v-textarea dense outlined rows="1"  
            v-model="form.entrada_6" hide-details="auto"
            :error="form.errors.has('entrada_6')"
            :error-messages="form.errors.get('entrada_6')">
                <template v-slot:label>
                    <span >Observaciones</span>
                </template>
            </v-textarea>
        </v-col>
 
        
        <!-- <v-col cols="12">
            <v-divider class="my-2"></v-divider>
            <span class="custom-label">
                Anticipación de eventos críticos
            </span>
            <v-checkbox dense
                label="Cirujano revisa: Cuáles son las etapas críticas o inesperadas, duración de la cirugía, pérdida de sangre?"
                hide-details="auto"
                class="custom-checkbox"
                v-model="form.pausa_3"
            ></v-checkbox>
        </v-col> -->
        <!-- <v-col cols="12">
            <v-checkbox dense
                label="Equipo de enestesia revisa: Riesgos especificos del paciente?"
                hide-details="auto"
                class="custom-checkbox"
                v-model="form.pausa_4"
            ></v-checkbox>
        </v-col> -->
        <!-- <v-col cols="12">
            <v-checkbox dense
                label="Equipo de enfermeria revisa: Ha sido confirmada la esterilización? (Incluye los indicadores de resultado) Riesgo específicos relativos al equipo"
                hide-details="auto"
                class="custom-checkbox"
                v-model="form.pausa_5"
            ></v-checkbox>
        </v-col> -->

        <!-- <v-col cols="12">
            <span class="custom-label">
                Han sido dados antibióticos profilácticos en los últimos 60 minutos?
            </span>
            <v-radio-group row
                v-model="form.entrada_6"
                hide-details="auto"
                style="margin-top: 0;"
            >
                <v-radio dense
                    label="SI"
                    value="SI"
                    class="custom-radio"
                ></v-radio>
                <v-radio
                    label="NO"
                    value="NO"
                    class="custom-radio"
                ></v-radio>
                <v-radio dense
                    label="NO APLICA"
                    value="NO APLICA"
                    class="custom-radio"
                ></v-radio>
            </v-radio-group>
        </v-col> -->
<!-- 
        <v-col cols="12">
            <span class="custom-label">
                Están las imágenes radiográficas exhibidas?
            </span>
            <v-radio-group row
                v-model="form.entrada_7"
                hide-details="auto"
                style="margin-top: 0;"
            >
                <v-radio dense
                    label="SI"
                    value="SI"
                    class="custom-radio"
                ></v-radio>
                <v-radio
                    label="NO"
                    value="NO"
                    class="custom-radio"
                ></v-radio>
                <v-radio dense
                    label="NO APLICA"
                    value="NO APLICA"
                    class="custom-radio"
                ></v-radio>
            </v-radio-group>
        </v-col> -->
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
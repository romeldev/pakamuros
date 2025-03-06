<template>
    <v-row no-gutters>
        <!-- <v-col cols="12">
            <v-checkbox dense
                label="Se ha confirmado en el paciente: Nombre, Procedimiento a realiza y Concentimiento informado"
                hide-details="auto"
                class="custom-checkbox"
                v-model="form.entrada_1"
            ></v-checkbox>
        </v-col> -->
        <v-col cols="12">
            <span > Se ha confirmado en el paciente: </span>
        </v-col> 
        <v-row>
            <v-col cols="6">
                <span >Nombre</span>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="Sí"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_2"
                ></v-checkbox>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="No"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_3"
                ></v-checkbox>
            </v-col>
            <v-col cols="4">
                <v-checkbox
                    dense
                    label="No Aplica"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_4"
                ></v-checkbox>
            </v-col>
        </v-row>
        <v-row>
            <v-col cols="6">
                <span >Procedimiento a realizar</span>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="Sí"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_2"
                ></v-checkbox>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="No"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_3"
                ></v-checkbox>
            </v-col>
            <v-col cols="4">
                <v-checkbox
                    dense
                    label="No Aplica"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_4"
                ></v-checkbox>
            </v-col>
        </v-row>
        <v-row>
            <v-col cols="6">
                <span >Consentimiento informado</span>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="Sí"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_2"
                ></v-checkbox>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="No"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_3"
                ></v-checkbox>
            </v-col>
            <v-col cols="4">
                <v-checkbox
                    dense
                    label="No Aplica"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_4"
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
                <span > Se ha marcado la zona a ser operada: </span>
        </v-col> 
        <v-row>
            <v-col cols="6">
               
                <span >No se aplica</span>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="Sí"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_3"
                ></v-checkbox>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="No"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_3"
                ></v-checkbox>
            </v-col>
            <v-col cols="4">
                <v-checkbox
                    dense
                    label="No Aplica"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_3"
                ></v-checkbox>
            </v-col>
        </v-row>

        <v-row>
            <v-col cols="6">
                <span >Se ha completado la revisión de seguridad de la anestesia </span>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="Sí"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_4"
                ></v-checkbox>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="No"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_4"
                ></v-checkbox>
            </v-col>
            <v-col cols="4">
                <v-checkbox
                    dense
                    label="No Aplica"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_4"
                ></v-checkbox>
            </v-col>
        </v-row>
        <v-row>
            <v-col cols="6">
                <span >Oxímetro colocado en el paciente y funcionando </span>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="Sí"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_5"
                ></v-checkbox>
            </v-col>
            <v-col cols="1">
                <v-checkbox
                    dense
                    label="No"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_5"
                ></v-checkbox>
            </v-col>
            <v-col cols="4">
                <v-checkbox
                    dense
                    label="No Aplica"
                    hide-details="auto"
                    class="custom-checkbox"
                    v-model="form.entrada_5"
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
        </v-col> -->

        <v-col cols="12">
            <v-divider class="my-2"></v-divider>
            <span >
                Si sabe si el paciente tiene:
            </span>
        </v-col> 
        <v-col cols="12">
            <span >
                Alérgias conocida?
            </span>
        </v-col> 
        <v-row>
            <v-col cols="3">
                <v-checkbox
                    dense
                    label="Sí"
                    hide-details="auto"
                    
                    v-model="form.entrada_6"
                ></v-checkbox>
            </v-col>
            <v-col cols="3">
                <v-checkbox
                    dense
                    label="No"
                    hide-details="auto"
                   
                    v-model="form.entrada_6"
                ></v-checkbox>
            </v-col>
            <v-col cols="6">
                <v-textarea dense outlined rows="1" 
                v-model="form.entrada_6" hide-details="auto"
                :error="form.errors.has('entrada_6')"
                :error-messages="form.errors.get('entrada_6')">
                    <template v-slot:label>
                        <span style="color: red;">escribir, si es sí</span>
                    </template>
                </v-textarea>
                 
            </v-col>
        </v-row>
        <v-col cols="12">
            <span >
                Dificultad en la vía respiratoria riesgo de asipración
            </span>
        </v-col> 
        <v-row>
            <v-col cols="12">
                <v-checkbox
                    dense
                    label="No"
                    hide-details="auto"
                    v-model="form.entrada_7"
                ></v-checkbox>
                <v-checkbox
                    dense
                    label="Si y equipamiento/ asistencia disponible"
                    hide-details="auto"
                    v-model="form.entrada_7"
                ></v-checkbox>
            </v-col>
          
        </v-row>
   
        <v-col cols="12">
            <span >
                Riesgo de pérdida de más de 500 ml de sangre (71/kg en niños)
            </span>
        </v-col> 
        <v-row>
            <v-col cols="12">
                <v-checkbox
                    dense
                    label="No"
                    hide-details="auto"
                   
                    v-model="form.entrada_8"
                ></v-checkbox>
                <v-checkbox
                    dense
                    label="Si y tiene una vía EV y reemplazo planificado"
                    hide-details="auto"
                  
                    v-model="form.entrada_8"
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
            <span class="custom-label">
                Si sabe si el paciente tiene alérgias conocida?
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
        </v-col> -->

        <!-- <v-col cols="12">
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
        </v-col> -->

        <!-- <v-col cols="12">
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
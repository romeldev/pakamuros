<template>
    <v-row>
        <!-- ANAMNESIS -->
        <v-col cols="12">
            <v-card outlined>
                <v-card-text>
                    <v-col cols="12" md="12">
                        <v-select :items="['GESTANTE', 'PACIENTE PUERPERA Y/O POST OPERADA', 'PACIENTE NO GESTANTE']"
                            label="Condición" outlined dense hide-details v-model="selectedTab" />
                    </v-col>
                    <v-row>
                        <v-col cols="12">
                            <v-row align="center">
                                <v-card-text class="pt-3 pa-0">
                                    <v-col cols="12" sm="12">
                                        <v-tabs v-model="tab" background-color="#E0E0E0" dark class="pa-0">
                                            <!-- Tab 1:  -->
                                            <v-tab :disabled="selectedTab !== 'GESTANTE'">
                                                <div class="d-flex align-center">
                                                    <span style="color: #B34358;">GESTANTE</span>
                                                </div>
                                            </v-tab>
                                            <v-tab :disabled="selectedTab !== 'PACIENTE PUERPERA Y/O POST OPERADA'">
                                                <div class="d-flex align-center">
                                                    <span style="color: #B34358;">PACIENTE PUERPERA Y/O POST
                                                        OPERADA</span>
                                                </div>
                                            </v-tab>
                                            <v-tab :disabled="selectedTab !== 'PACIENTE NO GESTANTE'">
                                                <div class="d-flex align-center">
                                                    <span style="color: #B34358;">PACIENTE NO GESTANTE </span>
                                                </div>
                                            </v-tab>
                                        </v-tabs>
                                    </v-col>
                                    <!-- Contenido de las pestañas -->
                                    <v-tabs-items v-model="tab">
                                        <!-- Contenido Tab 1: Fecha de Anestesiologia -->
                                        <v-tab-item>
                                            <v-card-text  v-if="selectedTab === 'GESTANTE'">
                                                <v-row dense>
                                                    <v-row>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="FUR:"
                                                                hide-details="auto" />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined type="datetime-local"
                                                                label="FPP:" hide-details="auto"></v-text-field>
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="G:"
                                                                hide-details="auto" />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="PARIDAD:"
                                                                placeholder="000/000" hide-details="auto" />
                                                        </v-col>
                                                    </v-row>
                                                    <v-row>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="EG:"
                                                                hide-details="auto" />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="N° PARTOS:"
                                                                hide-details="auto" />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="N° CESAREAS:"
                                                                hide-details="auto" />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-text-field dense outlined label="N° APN:"
                                                                hide-details="auto" />
                                                        </v-col>
                                                         <v-col cols="12" sm="6" md="6">
                                                            <v-text-field dense outlined label="Establecimiento de salud:"
                                                                hide-details="auto" />
                                                        </v-col>
                                                    </v-row>
                                                    <v-row>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-textarea dense outlined rows="3"
                                                                label="MOTIVO DE INGRESO:"
                                                                hide-details="auto"></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-textarea dense outlined rows="3"
                                                                label="ANTECEDENTES OBSTETRICOS IMPORTANTES:"
                                                                hide-details="auto"></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-textarea dense outlined rows="3"
                                                                label="ALERGIA A MEDICAMENTOS:"
                                                                hide-details="auto"></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-textarea dense outlined rows="3"
                                                                label="ANTECEDENTES PATOLOGICOS:"
                                                                hide-details="auto"></v-textarea>
                                                        </v-col>
                                                    </v-row>
                                                </v-row>
                                            </v-card-text>
                                        </v-tab-item>

                                        <v-tab-item >
                                            <v-card-text v-if="selectedTab === 'PACIENTE PUERPERA Y/O POST OPERADA'">
                                                <v-row dense>
                                                    <v-row>
                                                        <v-col cols="12" sm="6" md="2">
                                                            <v-text-field dense outlined label="F.U.P:"
                                                                hide-details="auto" />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="2">
                                                            <v-text-field dense outlined label="G:"
                                                                hide-details="auto" />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="PARIDAD:"
                                                                placeholder="000/000" hide-details="auto" />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="CESAREA:"
                                                                placeholder="000/000" hide-details="auto" />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="2">
                                                            <v-text-field dense outlined label="MENARQUIA:"
                                                                placeholder="000/000" hide-details="auto" />
                                                        </v-col>
                                                    </v-row>
                                                    <v-row>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="RC:"
                                                                hide-details="auto" />
                                                        </v-col>


                                                        <v-col cols="12" sm="6" md="2">
                                                            <v-text-field dense outlined label="DISPAREUNIA:"
                                                                hide-details="auto" />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="DISMENORREA:"
                                                                hide-details="auto" />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="4">
                                                            <v-text-field dense outlined
                                                                label="ALERGICA A MEDICAMENTOS:" hide-details="auto" />
                                                        </v-col>
                                                        <v-col cols="12" sm="12" md="12">
                                                            <v-text-field dense outlined type="datetime-local"
                                                                label="PAP:" hide-details="auto"></v-text-field>
                                                        </v-col>
                                                    </v-row>

                                                    <v-row>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-textarea dense outlined rows="3"
                                                                label="EVOLUCION OBSTETRICA:"
                                                                hide-details="auto"></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-textarea dense outlined rows="3"
                                                                label="ANTECEDENTES OBSTETRICOS IMPORTANTES:"
                                                                hide-details="auto"></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" sm="12" md="12">
                                                            <v-textarea dense outlined rows="3"
                                                                label="ANTECEDENTES PATOLOGICOS:"
                                                                hide-details="auto"></v-textarea>
                                                        </v-col>

                                                    </v-row>
                                                </v-row>

                                            </v-card-text>
                                        </v-tab-item>

                                        <v-tab-item >
                                            <v-card-text v-if="selectedTab === 'PACIENTE NO GESTANTE'">
                                                <v-row dense>
                                                    <v-row>
                                                        <v-col cols="12" sm="6" md="2">
                                                            <v-text-field dense outlined label="FUR:"
                                                                hide-details="auto" />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="2">
                                                            <v-text-field dense outlined label="G:"
                                                                hide-details="auto" />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="PARIDAD:"
                                                                placeholder="000/000" hide-details="auto" />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="CESAREA:"
                                                                placeholder="000/000" hide-details="auto" />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="2">
                                                            <v-text-field dense outlined label="MENARQUIA:"
                                                                placeholder="000/000" hide-details="auto" />
                                                        </v-col>
                                                    </v-row>
                                                    <v-row>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="RC:"
                                                                hide-details="auto" />
                                                        </v-col>


                                                        <v-col cols="12" sm="6" md="2">
                                                            <v-text-field dense outlined label="DISPAREUNIA:"
                                                                hide-details="auto" />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="3">
                                                            <v-text-field dense outlined label="DISMENORREA:"
                                                                hide-details="auto" />
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="4">
                                                            <v-text-field dense outlined
                                                                label="ALERGICA A MEDICAMENTOS:" hide-details="auto" />
                                                        </v-col>
                                                        <v-col cols="12" sm="12" md="12">
                                                            <v-text-field dense outlined type="datetime-local"
                                                                label="PAP:" hide-details="auto"></v-text-field>
                                                        </v-col>
                                                    </v-row>

                                                    <v-row>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-textarea dense outlined rows="3"
                                                                label="EVOLUCION OBSTETRICA:"
                                                                hide-details="auto"></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" sm="6" md="6">
                                                            <v-textarea dense outlined rows="3"
                                                                label="ANTECEDENTES OBSTETRICOS IMPORTANTES:"
                                                                hide-details="auto"></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" sm="12" md="12">
                                                            <v-textarea dense outlined rows="3"
                                                                label="ANTECEDENTES PATOLOGICOS:"
                                                                hide-details="auto"></v-textarea>
                                                        </v-col>

                                                    </v-row>
                                                </v-row>
                                            </v-card-text>
                                        </v-tab-item>
                                    </v-tabs-items>
                                </v-card-text>
                            </v-row>
                        </v-col>
                    </v-row>
                    <v-row>
                    </v-row>
                </v-card-text>

                <!-- <v-card-text>
                    <v-row>
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined label="FUR:" hide-details="auto" />
                        </v-col>
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined type="datetime-local" label="FPP:"
                                hide-details="auto"></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined label="G:" hide-details="auto" />
                        </v-col>
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined label="PARIDAD:" placeholder="000/000" hide-details="auto" />
                        </v-col>
                    </v-row>
                    <v-row>
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined label="EG:" hide-details="auto" />
                        </v-col>
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined label="N° PARTOS:" hide-details="auto" />
                        </v-col>
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined label="N° CESAREAS:" hide-details="auto" />
                        </v-col>
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined label="N° APN:" hide-details="auto" />
                        </v-col>
                    </v-row>
                    <v-row>
                        <v-col cols="12" sm="6" md="6">
                            <v-textarea dense outlined rows="3" label="MOTIVO DE INGRESO:"
                                hide-details="auto"></v-textarea>
                        </v-col>
                        <v-col cols="12" sm="6" md="6">
                            <v-textarea dense outlined rows="3" label="ANTECEDENTES OBSTETRICOS IMPORTANTES:"
                                hide-details="auto"></v-textarea>
                        </v-col>
                           <v-col cols="12" sm="6" md="6">
                            <v-textarea dense outlined rows="3" label="MOTIVO DE INGRESO:"
                                hide-details="auto"></v-textarea>
                        </v-col>
                        <v-col cols="12" sm="6" md="6">
                            <v-textarea dense outlined rows="3" label="ANTECEDENTES OBSTETRICOS IMPORTANTES:"
                                hide-details="auto"></v-textarea>
                        </v-col>
                    </v-row>
                </v-card-text> -->
            </v-card>
        </v-col>
    </v-row>
</template>

<script>
export default {
    props: {
        form: { type: Object },
    },
    data() {
        return {
            icon: 'notranslate mdi mdi-clipboard-edit-outline theme--light',
            //  title: 'APERTURA - NOTA DE OBSTETRICIA',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,
            //  tabdos: null,
            // tabtres: null,
            tab: null, // Inicia en la primera pestaña
            selectedTab: null,
            apiResource: '/obstetricia/notas-obstetricia',


            form: new Form({

            }),


        }
    },
     watch: {
    selectedTab(newVal) {
      if (newVal === 'GESTANTE') {
        this.tab = 0;
      } else if (newVal === 'PACIENTE PUERPERA Y/O POST OPERADA') {
        this.tab = 1;
      } else if (newVal === 'PACIENTE NO GESTANTE') {
        this.tab = 2;
      }
    }
  }
}
</script>

<style></style>
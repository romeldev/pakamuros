<template>
    <v-row>
        <!-- ANAMNESIS -->
        <v-col cols="12">
            <v-card outlined>
                <!-- <v-card-subtitle class="d-flex py-2">
                    <b>ANAMNESIS</b>
                </v-card-subtitle> -->
                <v-card-text>
                    <v-row>
                        <v-col cols="12">
                            <v-row align="center">
                                <v-card-text class="pt-3 pa-0">
                                    <v-col cols="12" sm="12">
                                        <v-tabs v-model="tab" background-color="#fff7b1" dark class="pa-0">
                                            <!-- Tab 1:  -->
                                            <v-tab>
                                                <div class="d-flex align-center">
                                                    <span class="grey--text">EXAMEN FISICO GENERAL</span>
                                                </div>
                                            </v-tab>
                                            <v-tab>
                                                <div class="d-flex align-center">
                                                    <span class="grey--text">EXAMEN OBSTETRICO</span>
                                                </div>
                                            </v-tab>
                                            <v-tab>
                                                <div class="d-flex align-center">
                                                    <span class="grey--text">EMBARAZO MULTIPLE </span>
                                                </div>
                                            </v-tab>
                                        </v-tabs>
                                    </v-col>
                                    <!-- Contenido de las pestañas -->
                                    <v-tabs-items v-model="tab">
                                        <!-- Contenido Tab 1: Fecha de Anestesiologia -->
                                        <v-tab-item>
    <v-card-text>
      <v-row dense>
        <!-- Estado General -->
        <v-col cols="12" md="6">
          <strong>Estado General y Sensorio:</strong>
        </v-col>
        <v-col cols="12" md="6">
          <strong>Piel y Mucosas:</strong>
        </v-col>
        <v-col cols="12" md="6">
          <strong>Boca:</strong>
        </v-col>

        <!-- Cabeza y cuello -->
        <v-col cols="12" md="4">
          <strong>Adenopatías:</strong>
        </v-col>
        <v-col cols="12" md="4">
          <strong>Tiroides:</strong>
        </v-col>
        <v-col cols="12" md="4">
          <strong>Tórax:</strong>
        </v-col>

        <!-- Mamas -->
        <v-col cols="12">
          <strong>Mamas:</strong>
        </v-col>

        <!-- Aparatos -->
        <v-col cols="12" md="4">
          <strong>Aparato Respiratorio:</strong>
        </v-col>
        <v-col cols="12" md="4">
          <strong>Aparato Cardiovascular:</strong>
        </v-col>
        <v-col cols="12" md="4">
          <strong>Aparato Urinario:</strong>
        </v-col>

        <!-- Extremidades -->
        <v-col cols="12" md="6">
          <strong>Extremidades:</strong>
        </v-col>
        <v-col cols="12" md="6">
          <strong>Reflejos Osteotendinosos:</strong>
        </v-col>

        <!-- Abdomen -->
        <v-col cols="12" md="2"><strong>RHA:</strong></v-col>
        <v-col cols="12" md="2"><strong>AU:</strong></v-col>
        <v-col cols="12" md="2"><strong>SPP:</strong></v-col>
        <v-col cols="12" md="2"><strong>FCF:</strong></v-col>
        <v-col cols="12" md="2"><strong>MF:</strong></v-col>

        <!-- Tono Uterino -->
        <v-col cols="12" md="4">
          <strong>Tono Uterino:</strong>
        </v-col>
        <v-col cols="12" md="4">
          <strong>DU:</strong>
        </v-col>
        <v-col cols="12" md="4">
          <strong>PF:</strong>
        </v-col>

        <!-- Genitales Externos -->
        <v-col cols="12">
          <strong>Genitales Externos:</strong>
        </v-col>
      </v-row>
    </v-card-text>
  </v-tab-item>
                                        <v-tab-item>
                                            <v-card-text>
                                                <v-container fluid>
                                                    <v-row dense>
                                                        <!-- ESPECULOSCOPIA -->
                                                        <v-col cols="12" md="6">
                                                            <v-text-field label="ESPECULOSCOPIA" dense hide-details
                                                                readonly />
                                                        </v-col>

                                                        <!-- VAGINA -->
                                                        <v-col cols="12" md="6">
                                                            <v-text-field label="VAGINA" dense hide-details />
                                                        </v-col>

                                                        <!-- CÉRVIX -->
                                                        <v-col cols="12">
                                                            <v-row>
                                                                <v-col cols="3">
                                                                    <v-text-field label="Tamaño (cm)" dense
                                                                        hide-details />
                                                                </v-col>
                                                                <v-col cols="3">
                                                                    <v-text-field label="Posición" dense hide-details />
                                                                </v-col>
                                                                <v-col cols="3">
                                                                    <v-text-field label="Orificios" dense
                                                                        hide-details />
                                                                </v-col>
                                                                <v-col cols="3">
                                                                    <v-text-field label="Consistencia" dense
                                                                        hide-details />
                                                                </v-col>
                                                            </v-row>
                                                        </v-col>

                                                        <!-- Dilatación / Borramiento -->
                                                        <v-col cols="12">
                                                            <v-row>
                                                                <v-col cols="2">
                                                                    <v-text-field label="Dilatación (cm)" dense
                                                                        hide-details />
                                                                </v-col>
                                                                <v-col cols="3">
                                                                    <v-text-field label="Borramiento (%)" dense
                                                                        hide-details />
                                                                </v-col>
                                                                <v-col cols="2">
                                                                    <v-text-field label="Altura P." dense
                                                                        hide-details />
                                                                </v-col>
                                                                <v-col cols="2">
                                                                    <v-text-field label="Membranas O." dense
                                                                        hide-details />
                                                                </v-col>
                                                                <v-col cols="3">
                                                                    <v-text-field label="Variedad P." dense
                                                                        hide-details />
                                                                </v-col>
                                                            </v-row>
                                                        </v-col>

                                                        <!-- Tapón mucoso / Sangrado vaginal -->
                                                        <v-col cols="12">
                                                            <v-row>
                                                                <v-col cols="3">
                                                                    <v-select :items="['Sí', 'No']" label="Pérdida T. M."
                                                                        dense hide-details />
                                                                </v-col>
                                                                <v-col cols="3">
                                                                    <v-select
                                                                        :items="['Sin pérdida', 'Con mal olor', 'Sin mal olor']"
                                                                        label="Sangrado Vaginal" dense hide-details />
                                                                </v-col>
                                                                <v-col cols="3">
                                                                    <v-select
                                                                        :items="['Claro', 'Meconial', 'Fluido', 'Espeso']"
                                                                        label="Líquido Amniótico" dense hide-details />
                                                                </v-col>
                                                                <v-col cols="3">
                                                                    <v-select :items="['Integra', 'Rota']"
                                                                        label="Membranas" dense hide-details />
                                                                </v-col>
                                                            </v-row>
                                                        </v-col>

                                                        <!-- Pelvimetría -->
                                                        <v-col cols="12">
                                                            <v-row>
                                                                <v-col cols="3">
                                                                    <v-select :items="['Superior', 'Medio', 'Inferior']"
                                                                        label="Pelvimetría" dense hide-details />
                                                                </v-col>
                                                                <v-col cols="3">
                                                                    <v-select :items="['Adecuado', 'Contraído']"
                                                                        label="Paredes Pélvicas" dense hide-details />
                                                                </v-col>
                                                                <v-col cols="3">
                                                                    <v-select
                                                                        :items="['Ginecoide', 'Androide', 'Antropoide', 'Platipeloide']"
                                                                        label="Tipo de Pelvis" dense hide-details />
                                                                </v-col>
                                                                <v-col cols="3">
                                                                    <v-select :items="['Sí', 'No', 'Dudosa']"
                                                                        label="Compatibilidad Feto-Pélvica" dense
                                                                        hide-details />
                                                                </v-col>
                                                            </v-row>
                                                        </v-col>
                                                    </v-row>
                                                </v-container>
                                            </v-card-text>
                                        </v-tab-item>

                                        <v-tab-item>
                                            <v-card-text>
                                                <v-row dense>
                                                    <v-col cols="12 " class="pt-0">


                                                    </v-col>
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
            title: 'APERTURA - NOTA DE OBSTETRICIA',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,
            tabdos: 0,
            tabtres: 0,
            tab: 0, // Inicia en la primera pestaña
            apiResource: '/obstetricia/notas-obstetricia',

            form: new Form({

            }),

        }
    },
}
</script>

<style></style>
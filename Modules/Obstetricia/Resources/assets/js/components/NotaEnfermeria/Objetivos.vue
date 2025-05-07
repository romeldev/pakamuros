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
                                                    <!-- Estado General y Sensorio -->
                                                    <v-col cols="12" md="6">
                                                        <v-text-field label="Estado General y Sensorio" outlined dense
                                                            hide-details />
                                                    </v-col>

                                                    <!-- Piel y Mucosas -->
                                                    <v-col cols="12" md="6">
                                                        <v-text-field label="Piel y Mucosas" outlined dense
                                                            hide-details />
                                                    </v-col>

                                                    <!-- Boca -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Boca" outlined dense hide-details />
                                                    </v-col>
                                                        <!-- Cabeza y cuello -->
                                                        <v-col cols="12" md="12">
                                                        <v-text-field label="Cabeza y Cuello" outlined dense hide-details />
                                                    </v-col>

                                                    <!-- Cabeza y cuello -->
                                                    <v-col cols="12" md="4">
                                                        <v-text-field label="Adenopatías" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="4">
                                                        <v-text-field label="Tiroides" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="4">
                                                        <v-text-field label="Tórax" outlined dense hide-details />
                                                    </v-col>

                                                    <!-- Mamas -->
                                                    <v-col cols="12">
                                                        <v-text-field label="Mamas" outlined dense hide-details />
                                                    </v-col>

                                                    <!-- Aparatos -->
                                                    <v-col cols="12" md="6">
                                                        <v-text-field label="Aparato Respiratorio" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="6">
                                                        <v-text-field label="Aparato Cardiovascular" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="4">
                                                        <v-text-field label="Aparato Urinario" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="4">
                                                        <v-text-field label="PPL:" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="4">
                                                        <v-text-field label="PRU:" outlined dense
                                                            hide-details />
                                                    </v-col>

                                                    <!-- Extremidades -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Extremidades" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="4">
                                                        <v-text-field label="Sin edema" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="4">
                                                        <v-text-field label="Edema" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="4">
                                                        <v-text-field label="Reflejos Osteotendinosos" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Abdomen" outlined dense
                                                            hide-details />
                                                    </v-col>

                                                    <!-- Abdomen -->
                                                    <v-col cols="6" md="2">
                                                        <v-text-field label="RHA" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="6" md="2">
                                                        <v-text-field label="AU" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="6" md="2">
                                                        <v-text-field label="SPP" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="6" md="3">
                                                        <v-text-field label="FCF" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="6" md="3">
                                                        <v-text-field label="MF" outlined dense hide-details />
                                                    </v-col>

                                                    <!-- Tono Uterino -->
                                                    <v-col cols="12" md="4">
                                                        <v-text-field label="Tono Uterino" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="4">
                                                        <v-text-field label="DU" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="4">
                                                        <v-text-field label="PF" outlined dense hide-details />
                                                    </v-col>

                                                    <!-- Genitales Externos -->
                                                    <v-col cols="12">
                                                        <v-text-field label="Genitales Externos" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                </v-row>
                                            </v-card-text>
                                        </v-tab-item>

                                        <v-tab-item>
                                            <v-card-text>
                                                <v-row dense>
                                                    <!-- Especuloscopía -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Especuloscopía" outlined dense
                                                            hide-details />
                                                    </v-col>

                                                    <!-- Vagina -->
                                                    <v-col cols="12">
                                                        <v-text-field label="Vagina" outlined dense hide-details />
                                                    </v-col>

                                                    <!-- Cérvix -->
                                                    <v-col cols="12" md="3">
                                                        <v-text-field label="Tamaño" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-select :items="['Central', 'Posterior', 'Anterior']"
                                                            label="Posición" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-text-field label="Orificios" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-select :items="['Blanda', 'Media', 'Dura']"
                                                            label="Consistencia" outlined dense hide-details />
                                                    </v-col>

                                                    <!-- Dilatación y Borramiento -->
                                                    <v-col cols="6" md="2">
                                                        <v-text-field label="Dilatación (cm)" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="6" md="2">
                                                        <v-text-field label="Borramiento (%)" outlined dense
                                                            hide-details />
                                                    </v-col>

                                                    <!-- Altura y Presentación -->
                                                    <v-col cols="12" md="3">
                                                        <v-text-field label="Altura de Presentación" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                      <!-- Altura y Presentación -->
                                                      <v-col cols="12" md="3">
                                                        <v-select :items="['Íntegras', 'Rotas']"
                                                            label="Membranas Ovulares" outlined dense hide-details />
                                                    </v-col>


                                                    <v-col cols="12" md="2">
                                                        <v-text-field label="Variedad de Presentación" outlined dense
                                                            hide-details />
                                                    </v-col>

                                                    <!-- Tapón Mucoso, Prolapso -->
                                                    <v-col cols="12" md="3">
                                                        <v-select :items="['Sí', 'No']" label="Tapón Mucoso" outlined
                                                            dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-text-field label="Procubito" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-text-field label="Prolapso" outlined dense hide-details />
                                                    </v-col>
                                                    <!-- Sangrado -->
                                                    <v-col cols="12" md="3">
                                                        <v-select
                                                            :items="['Sin pérdida', 'Con mal olor', 'Sin mal olor']"
                                                            label="Sangrado Vaginal" outlined dense hide-details />
                                                    </v-col>

                                                    <v-col cols="12" md="1">
                                                        <v-text-field label="Claro" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="1">
                                                        <v-text-field label="Meconail" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="1">
                                                        <v-text-field label="Meconail" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="2">
                                                        <v-text-field label="Sanguinolento" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="2">
                                                        <v-text-field label="Sin pérdida" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="2">
                                                        <v-text-field label="Con mal olor" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="2">
                                                        <v-text-field label="Sin mal olor" outlined dense
                                                            hide-details />
                                                    </v-col>




                                                

                                                    <!-- Pelvimetría -->
                                                    <v-col cols="12">
                                                        <v-divider class="my-2" />
                                                        <h3 class="text-subtitle-1">Pelvimetría</h3>
                                                    </v-col>

                                                    <v-col cols="12" md="4">
                                                        <v-select :items="['Adecuado', 'Estrecho', 'Medio', 'Inferior']"
                                                            label="Plano" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="4">
                                                        <v-select :items="['Adecuado', 'Contraído']"
                                                            label="Paredes Pélvicas" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="4">
                                                        <v-select :items="['Adecuada', 'Inadecuada']"
                                                            label="Compatibilidad Feto-Pélvica" outlined dense
                                                            hide-details />
                                                    </v-col>

                                                    <v-col cols="12" md="4">
                                                        <v-select
                                                            :items="['Ginecoide', 'Androide', 'Antropoide', 'Platipeloide']"
                                                            label="Tipo de Pelvis" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="4">
                                                        <v-select :items="['Sí', 'No', 'Dudosa']" label="Compatibilidad"
                                                            outlined dense hide-details />
                                                    </v-col>
                                                </v-row>
                                            </v-card-text>
                                        </v-tab-item>

                                        <v-tab-item>
                                            <v-card-text>
                                                <v-row dense>
                                                    <v-col cols="12">
                                                        <h3 class="text-subtitle-1 font-weight-bold mb-2">EMBARAZO
                                                            MÚLTIPLE</h3>

                                                        <v-simple-table dense>
                                                            <thead>
                                                                <tr>
                                                                    <th class="text-left">FETOS</th>
                                                                    <th class="text-left">SPP</th>
                                                                    <th class="text-left">FCF</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>F1</td>
                                                                    <td>
                                                                        <v-text-field v-model="f1.spp" dense outlined
                                                                            hide-details placeholder="SPP" />
                                                                    </td>
                                                                    <td>
                                                                        <v-text-field v-model="f1.fcf" dense outlined
                                                                            hide-details placeholder="FCF" />
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>F2</td>
                                                                    <td>
                                                                        <v-text-field v-model="f2.spp" dense outlined
                                                                            hide-details placeholder="SPP" />
                                                                    </td>
                                                                    <td>
                                                                        <v-text-field v-model="f2.fcf" dense outlined
                                                                            hide-details placeholder="FCF" />
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>F3</td>
                                                                    <td>
                                                                        <v-text-field v-model="f3.spp" dense outlined
                                                                            hide-details placeholder="SPP" />
                                                                    </td>
                                                                    <td>
                                                                        <v-text-field v-model="f3.fcf" dense outlined
                                                                            hide-details placeholder="FCF" />
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </v-simple-table>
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
            f1: { spp: '', fcf: '' },
            f2: { spp: '', fcf: '' },
            f3: { spp: '', fcf: '' },

            form: new Form({

            }),


        }
    },
}
</script>

<style></style>
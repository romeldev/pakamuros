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
                                            <v-card-text v-if="selectedTab === 'GESTANTE'">
                                                <v-row dense>
                                                    <!-- Estado General y Sensorio -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Estado General y Sensorio:" outlined dense
                                                            hide-details />
                                                    </v-col>

                                                    <!-- Piel y Mucosas -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Piel y Mucosas:" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <!-- Mamas -->
                                                    <v-col cols="12">
                                                        <v-text-field label="Mamas:" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-alert color="#b3cde0" variant="tonal"
                                                            icon="mdi-human-pregnant" class="mt-2">
                                                            ABDOMEN
                                                        </v-alert>
                                                    </v-col>

                                                    <!-- Abdomen -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Abdomen:" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="6" md="4">
                                                        <v-text-field label="A.U:" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="4">
                                                        <v-select :items="['Encajado', 'No encajado']"
                                                            label="Grado de encajamiento" outlined dense hide-details
                                                            v-model="extremidades" />
                                                    </v-col>
                                                    <v-col cols="12" md="4">
                                                        <v-text-field label="P.F:" outlined dense hide-details />
                                                    </v-col>
                                                    <!-- <v-col cols="6" md="2">
                                                        <v-text-field label="RHA" outlined dense hide-details />
                                                    </v-col> -->

                                                    <v-col cols="6" md="4">
                                                        <v-text-field label="S.P.P:" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="6" md="4">
                                                        <v-text-field label="F.C.F:" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="6" md="4">
                                                        <v-text-field label="M.F:" outlined dense hide-details />
                                                    </v-col>
                                                    <!-- Tono Uterino -->
                                                    <v-col cols="12" md="6">
                                                        <v-text-field label="Tono Uterino:" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="6">
                                                        <v-text-field label="D.U:" outlined dense hide-details />
                                                    </v-col>


                                                    <!-- Genitales Externos -->
                                                    <v-col cols="12">
                                                        <v-divider class="mb-4"></v-divider>
                                                        <v-text-field label="Genitales Externos:" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <!-- Vagina -->
                                                    <v-col cols="12">
                                                        <v-text-field label="Vagina:" outlined dense hide-details />
                                                    </v-col>
                                                    <!-- CERVIX:  -->
                                                    <v-col cols="12" md="12">
                                                        <v-alert color="#b3cde0" variant="tonal"
                                                            icon="mdi-gender-female" class="mt-2">
                                                            CERVIX
                                                        </v-alert>
                                                    </v-col>

                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Cervix: " outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-text-field label="Tamaño:" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-text-field label="Posición:" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-text-field label="Orificios:" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-text-field label="Consistencia:" outlined dense
                                                            hide-details />
                                                    </v-col>

                                                    <v-col cols="12" md="2">
                                                        <v-text-field label="Dilatación:" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="2">
                                                        <v-text-field label="Borramiento:" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="2">
                                                        <v-text-field label="Altura de P." outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-text-field label="Menbranas O." outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-text-field label="Variedad P." outlined dense hide-details />
                                                    </v-col>

                                                    <v-col cols="12" md="3">
                                                        <v-text-field label="Pérdida de T. M." outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-text-field label="Pérdidad de S. V." outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="3">
                                                        <v-text-field label="Prolapso C. U." outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-alert color="#b3cde0" variant="tonal" icon="mdi-water"
                                                            class="mt-2">
                                                            LIQUIDO AMNIOTICO
                                                        </v-alert>
                                                    </v-col>
                                                    <v-col cols="12" md="4">
                                                        <v-select
                                                            :items="['Sin Pérdida', 'Con Pérdida', 'Abundante', 'Regular']"
                                                            label="Sin Pérdida" outlined dense hide-details
                                                            v-model="selectedTab" />
                                                    </v-col>
                                                    <v-col cols="12" md="4">
                                                        <v-select
                                                            :items="['Claro', 'Fluido', 'Espeso', 'Sanguinolento']"
                                                            label="Claro" outlined dense hide-details
                                                            v-model="selectedTab" />
                                                    </v-col>
                                                    <v-col cols="12" md="4">
                                                        <v-select :items="['Con mal olor', 'Sin mal olor']" label="Olor"
                                                            outlined dense hide-details v-model="selectedTab" />
                                                    </v-col>
                                                    <!-- Extremidades -->
                                                    <v-col cols="12" md="12">
                                                        <v-alert color="#b3cde0" variant="tonal" icon="mdi-arm-flex"
                                                            class="mt-2">
                                                            EXTREMIDADES
                                                        </v-alert>
                                                    </v-col>

                                                    <v-col cols="12" md="6">
                                                        <v-select :items="['Sin Edema', 'Con Edema']"
                                                            label="Extremidades" outlined dense hide-details
                                                            v-model="extremidades" />
                                                    </v-col>
                                                    <v-col cols="12" md="6" v-if="extremidades === 'Con Edema'">
                                                        <v-text-field label="Describir Edema" outlined dense
                                                            hide-details v-model="descripcionEdema" />
                                                    </v-col>
                                                </v-row>
                                            </v-card-text>
                                        </v-tab-item>

                                        <v-tab-item>
                                            <v-card-text v-if="selectedTab === 'PACIENTE PUERPERA Y/O POST OPERADA'">
                                                <v-row dense>
                                                    <!-- Estado General y Sensorio -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Estado General y Sensorio:" outlined dense
                                                            hide-details />
                                                    </v-col>

                                                    <!-- Piel y Mucosas -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Piel y Mucosas:" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <!-- Mamas -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Mamas:" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Abdomen:" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Útero:" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Herida Operatoria:" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Genitales Externos:" outlined dense
                                                            hide-details />
                                                    </v-col>

                                                    <!-- Extremidades -->

                                                    <v-col cols="12" md="6">
                                                        <v-select :items="['Sin Edema', 'Con Edema']"
                                                            label="Extremidades" outlined dense hide-details
                                                            v-model="extremidades" />
                                                    </v-col>
                                                    <v-col cols="12" md="6" v-if="extremidades === 'Con Edema'">
                                                        <v-text-field label="Describir Edema" outlined dense
                                                            hide-details v-model="descripcionEdema" />
                                                    </v-col>
                                                </v-row>

                                            </v-card-text>
                                        </v-tab-item>

                                        <v-tab-item>
                                            <v-card-text v-if="selectedTab === 'PACIENTE NO GESTANTE'">
                                                <v-row dense>
                                                    <!-- Estado General y Sensorio -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Estado General y Sensorio:" outlined dense
                                                            hide-details />
                                                    </v-col>

                                                    <!-- Piel y Mucosas -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Piel y Mucosas:" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <!-- Mamas -->
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Mamas:" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Genitales Externos:" outlined dense
                                                            hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Vagina:" outlined dense hide-details />
                                                    </v-col>
                                                    <v-col cols="12" md="12">
                                                        <v-text-field label="Cervix:" outlined dense hide-details />
                                                    </v-col>
                                                    <!-- Extremidades -->

                                                    <v-col cols="12" md="6">
                                                        <v-select :items="['Sin Edema', 'Con Edema']"
                                                            label="Extremidades" outlined dense hide-details
                                                            v-model="extremidades" />
                                                    </v-col>
                                                    <v-col cols="12" md="6" v-if="extremidades === 'Con Edema'">
                                                        <v-text-field label="Describir Edema" outlined dense
                                                            hide-details v-model="descripcionEdema" />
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
            tab: null, // Inicia en la primera pestaña
            selectedTab: null,
            extremidades: null,
            descripcionEdema: '',
            apiResource: '/obstetricia/notas-obstetricia',
            f1: { spp: '', fcf: '' },
            f2: { spp: '', fcf: '' },
            f3: { spp: '', fcf: '' },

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
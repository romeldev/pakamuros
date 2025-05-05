<template>
    <v-row>
        <!-- ANAMNESIS -->
        <v-col cols="12">
            <v-card outlined>
                <v-card-subtitle class="d-flex py-2">
                    <b>ANAMNESIS</b>
                </v-card-subtitle>
                <v-card-text>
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
                    </v-row>
                    <v-row>
                        <v-col cols="12" sm="6" md="6">
                        </v-col>
                        <v-col cols="12" sm="6" md="6">
                            <v-text-field label="MAYOR PESO FETAL ANTERIOR:" solo hide-details dense />
                        </v-col>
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
    }
}
</script>

<style></style>
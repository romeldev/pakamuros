<template>
    <v-card flat>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="12" md="6">
                    <v-row>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="2" auto-grow
                                label="Quirúrgicos"
                                v-model="form.Antecedentes.Quirurgicos"
                                hide-details="auto"
                                :error="form.errors.has('Antecedentes.Quirurgicos')"
                                :error-messages="form.errors.get('Antecedentes.Quirurgicos')"
                                :readonly="readonly"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="2" auto-grow
                                label="Patológicos"
                                v-model="form.Antecedentes.Patologicos"
                                hide-details="auto"
                                :error="form.errors.has('Antecedentes.Patologicos')"
                                :error-messages="form.errors.get('Antecedentes.Patologicos')"
                                :readonly="readonly"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="2" auto-grow
                                label="Obstétricos"
                                v-model="form.Antecedentes.Obstetricos"
                                hide-details="auto"
                                :error="form.errors.has('Antecedentes.Obstetricos')"
                                :error-messages="form.errors.get('Antecedentes.Obstetricos')"
                                :readonly="readonly"
                            ></v-textarea>
                        </v-col>
                     </v-row>
                </v-col>
                <v-col cols="12" sm="12" md="6">
                    <v-row>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="2" auto-grow
                                label="Alérgicos"
                                v-model="form.Antecedentes.Alergicos"
                                hide-details="auto"
                                :error="form.errors.has('Antecedentes.Alergicos')"
                                :error-messages="form.errors.get('Antecedentes.Alergicos')"
                                :readonly="readonly"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="2" auto-grow
                                label="Familiares"
                                v-model="form.Antecedentes.Familiares"
                                hide-details="auto"
                                :error="form.errors.has('Antecedentes.Familiares')"
                                :error-messages="form.errors.get('Antecedentes.Familiares')"
                                :readonly="readonly"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="2" auto-grow
                                label="Antecedentes Otros"
                                v-model="form.Antecedentes.Otros"
                                hide-details="auto"
                                :error="form.errors.has('Antecedentes.Otros')"
                                :error-messages="form.errors.get('Antecedentes.Otros')"
                                :readonly="readonly"
                            ></v-textarea>
                        </v-col>
                     </v-row>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        readonly: { type: Boolean },
        form: { type: Object },
    },

    data() {
        return {
            icon: 'mdi-file-account-outline',
            title: 'ANTECEDENTES',
        }
    },
}
</script>

<style>

</style>

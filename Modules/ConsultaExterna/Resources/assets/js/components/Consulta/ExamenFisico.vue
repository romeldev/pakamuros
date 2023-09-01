<template>
    <v-card flat>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
        </v-card-subtitle>
        <!-- <v-divider class="ma-0"></v-divider> -->
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="6">
                    <v-row>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="General"
                                v-model="form.EF.General"
                                hide-details="auto"
                                :error="form.errors.has('EF.General')"
                                :error-messages="form.errors.get('EF.General')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="Cardiovascular"
                                v-model="form.EF.Cardiovascular"
                                hide-details="auto"
                                :error="form.errors.has('EF.Cardiovascular')"
                                :error-messages="form.errors.get('EF.Cardiovascular')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="Neurologico"
                                v-model="form.EF.Neurologico"
                                hide-details="auto"
                                :error="form.errors.has('EF.Neurologico')"
                                :error-messages="form.errors.get('EF.Neurologico')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="Locomotor"
                                v-model="form.EF.Locomotor"
                                hide-details="auto"
                                :error="form.errors.has('EF.Locomotor')"
                                :error-messages="form.errors.get('EF.Locomotor')"
                            ></v-textarea>
                        </v-col>
                     </v-row>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-row>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="Respiratorio"
                                v-model="form.EF.Respiratorio"
                                hide-details="auto"
                                :error="form.errors.has('EF.Respiratorio')"
                                :error-messages="form.errors.get('EF.Respiratorio')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="Abdomen"
                                v-model="form.EF.Abdomen"
                                hide-details="auto"
                                :error="form.errors.has('EF.Abdomen')"
                                :error-messages="form.errors.get('EF.Abdomen')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="Genitourinario"
                                v-model="form.EF.Genitourinario"
                                hide-details="auto"
                                :error="form.errors.has('EF.Genitourinario')"
                                :error-messages="form.errors.get('EF.Genitourinario')"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="Otros"
                                v-model="form.EF.Otros"
                                hide-details="auto"
                                :error="form.errors.has('EF.Otros')"
                                :error-messages="form.errors.get('EF.Otros')"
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
        form: { type: Object },
    },

    data() {
        return {
            icon: 'mdi-human',
            title: 'EXAMEN FÍSICO',
        }
    },
}
</script>

<style>

</style>

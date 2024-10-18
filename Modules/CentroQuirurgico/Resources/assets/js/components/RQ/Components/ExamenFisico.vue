<template>
    <v-card outlined>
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
                                label="General" clearable
                                v-model="form.EF.General"
                                hide-details="auto"
                                :error="form.errors.has('EF.General')"
                                :error-messages="form.errors.get('EF.General')"
                                :readonly="readonly"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="Cardiovascular" clearable
                                v-model="form.EF.Cardiovascular"
                                hide-details="auto"
                                :error="form.errors.has('EF.Cardiovascular')"
                                :error-messages="form.errors.get('EF.Cardiovascular')"
                                :readonly="readonly"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="Neurológico" clearable
                                v-model="form.EF.Neurologico"
                                hide-details="auto"
                                :error="form.errors.has('EF.Neurologico')"
                                :error-messages="form.errors.get('EF.Neurologico')"
                                :readonly="readonly"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="Locomotor" clearable
                                v-model="form.EF.Locomotor"
                                hide-details="auto"
                                :error="form.errors.has('EF.Locomotor')"
                                :error-messages="form.errors.get('EF.Locomotor')"
                                :readonly="readonly"
                            ></v-textarea>
                        </v-col>
                     </v-row>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-row>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="Respiratorio" clearable
                                v-model="form.EF.Respiratorio"
                                hide-details="auto"
                                :error="form.errors.has('EF.Respiratorio')"
                                :error-messages="form.errors.get('EF.Respiratorio')"
                                :readonly="readonly"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="Abdomen" clearable
                                v-model="form.EF.Abdomen"
                                hide-details="auto"
                                :error="form.errors.has('EF.Abdomen')"
                                :error-messages="form.errors.get('EF.Abdomen')"
                                :readonly="readonly"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="Genitourinario" clearable
                                v-model="form.EF.Genitourinario"
                                hide-details="auto"
                                :error="form.errors.has('EF.Genitourinario')"
                                :error-messages="form.errors.get('EF.Genitourinario')"
                                :readonly="readonly"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                label="Otros" clearable
                                v-model="form.EF.Otros"
                                hide-details="auto"
                                :error="form.errors.has('EF.Otros')"
                                :error-messages="form.errors.get('EF.Otros')"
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
            icon: 'mdi-human',
            title: 'EXAMEN FÍSICO',
        }
    },
}
</script>

<style>

</style>

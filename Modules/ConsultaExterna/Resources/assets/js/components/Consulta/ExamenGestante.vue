<template>
    <v-card flat>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
        </v-card-subtitle>
        <!-- <v-divider class="ma-0"></v-divider> -->
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="6">
                    <v-row>
                        <v-col cols="12">
                            <v-autocomplete dense outlined label="Condición Materna" :items="meta.condicionMaterna"
                                v-model="form.Gestante.IdCondicionMaterna" hide-details="auto"
                                :error-messages="form.errors.get('Gestante.IdCondicionMaterna')" :readonly="readonly">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="12" v-if="form.Gestante.IdCondicionMaterna == 1">
                            <v-text-field dense outlined rows="1" label="Altura Uterina" :disabled="disabled"
                                v-model="form.Gestante.AlturaUterina" hide-details="auto"
                                :error-messages="form.errors.get('Gestante.AlturaUterina')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-row>
                        <v-col cols="12" v-if="form.Gestante.IdCondicionMaterna == 1">
                            <v-text-field dense outlined rows="1" label="Fecha Probable Parto"
                                v-model="form.Gestante.FechaProbableParto" hide-details="auto" type="date"
                                :disabled="disabled" :error-messages="form.errors.get('Gestante.FechaProbableParto')"
                                :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" v-if="form.Gestante.IdCondicionMaterna == 2">
                            <v-text-field dense outlined rows="1" label="Fecha Parto"
                                v-model="form.Gestante.FechaParto" hide-details="auto" type="date"
                                :disabled="disabled" :error-messages="form.errors.get('Gestante.FechaParto')"
                                :readonly="readonly">
                            </v-text-field>
                        </v-col>

                        <v-col cols="12" v-if="form.Gestante.IdCondicionMaterna == 1">
                            <v-row dense>
                                <v-col cols="12" md="6">
                                    <v-text-field dense outlined rows="1" label="Edad Gestancional Semanas"
                                        :readonly="readonly" v-model="form.Gestante.EdadGestacionalSemanas"
                                        :disabled="disabled" hide-details="auto" v-mask="'####'"
                                        :error-messages="form.errors.get('Gestante.EdadGestacionalSemanas')">
                                    </v-text-field>
                                </v-col>
                                <v-col cols="12" md="6">
                                    <v-text-field dense outlined rows="1" label="Edad Gestancional Dias"
                                        :readonly="readonly" v-model="form.Gestante.EdadGestacionalDias"
                                        :disabled="disabled" hide-details="auto" v-mask="'####'"
                                        :error-messages="form.errors.get('Gestante.EdadGestacionalDias')">
                                    </v-text-field>
                                </v-col>
                            </v-row>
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
            meta: [],
            icon: 'mdi-human-pregnant',
            title: 'CONDICIÓN GESTANTE',
        }
    },
    computed: {
        disabled() {
            return this.form.Gestante.IdCondicionMaterna != 1;
        }
    },
    mounted() {
        this.fetchMeta()
    },
    methods: {
        async fetchMeta() {
            try {
                let params = { service: "getGestanteMeta" };
                let { data } = await axios.get('/ce/common', { params })
                this.meta = data
            } catch (error) {
                this.$toast2('error', error)
            }
        }
    }
}
</script>

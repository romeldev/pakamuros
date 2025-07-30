<template>
    <v-card flat>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="6">
                    <v-row>
                        <v-col cols="12">
                            <v-autocomplete dense outlined label="Condición Materna" :items="meta.condicionMaterna"
                                v-model="form.Gestante.IdCondicionMaterna" hide-details="auto" @change="onChangeCondicionMaterna"
                                :error-messages="form.errors.get('Gestante.IdCondicionMaterna')" :readonly="readonly">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined label="Altura Uterina" :disabled="disabled"
                                v-model="form.Gestante.AlturaUterina" hide-details="auto"
                                :error-messages="form.errors.get('Gestante.AlturaUterina')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-row>
                        <v-col cols="6" sm="12" md="6">
                            <v-text-field dense outlined label="Fecha Última Menstruación"
                                v-model="form.Gestante.FechaUltimaMenstruacion" hide-details="auto" type="date"
                                :disabled="disabled" :error-messages="form.errors.get('Gestante.FechaUltimaMenstruacion')"
                                :readonly="readonly">
                                <template #append>
                                    <CalcGestacional ref="calcGestacional" @submit="saveCalcGestacional"
                                        :disabled="disabled || readonly" />
                                </template>
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" sm="12" md="6">
                            <v-text-field dense outlined label="Fecha Probable Parto"
                                v-model="form.Gestante.FechaProbableParto" hide-details="auto" type="date"
                                :disabled="disabled" :error-messages="form.errors.get('Gestante.FechaProbableParto')"
                                :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" v-if="form.Gestante.IdCondicionMaterna == 2">
                            <v-text-field dense outlined label="Fecha Parto" v-model="form.Gestante.FechaParto"
                                hide-details="auto" type="date" :disabled="disabled"
                                :error-messages="form.errors.get('Gestante.FechaParto')" :readonly="readonly">
                            </v-text-field>
                        </v-col>

                        <v-col cols="12">
                            <v-row dense>
                                <v-col cols="12" md="6">
                                    <v-text-field dense outlined label="Edad Gestancional Semanas" :readonly="readonly"
                                        v-model="form.Gestante.EdadGestacionalSemanas" :disabled="disabled"
                                        hide-details="auto" v-mask="'####'"
                                        :error-messages="form.errors.get('Gestante.EdadGestacionalSemanas')">
                                    </v-text-field>
                                </v-col>
                                <v-col cols="12" md="6">
                                    <v-text-field dense outlined label="Edad Gestancional Dias" :readonly="readonly"
                                        v-model="form.Gestante.EdadGestacionalDias" :disabled="disabled"
                                        hide-details="auto" v-mask="'####'"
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
import CalcGestacional from './CalcGestacional.vue';
export default {
    components: {
        CalcGestacional,
    },
    props: {
        readonly: { type: Boolean },
        form: { type: Object },
    },

    data() {
        return {
            isOpen: false,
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
        },
        saveCalcGestacional(values) {
            this.form.Gestante.EdadGestacionalSemanas = values.edadGestacionalSemanas
            this.form.Gestante.EdadGestacionalDias = values.edadGestacionalDias
            this.form.Gestante.FechaProbableParto = values.fechaProbableParto
            this.form.Gestante.FechaUltimaMenstruacion = values.fum
        },
        onChangeCondicionMaterna(){
            if(this.form.Gestante.IdCondicionMaterna == 0){
                this.form.Gestante.AlturaUterina = null
                this.form.Gestante.FechaUltimaMenstruacion = null
                this.form.Gestante.FechaProbableParto = null
                this.form.Gestante.FechaParto = null
                this.form.Gestante.EdadGestacionalSemanas = null
                this.form.Gestante.EdadGestacionalDias = null
            }
        }
    }
}
</script>

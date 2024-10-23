<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
        </v-card-subtitle>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" md="4">
                    <v-select dense outlined label="Cardiológico" hide-details="auto" :items="meta['tiposRiesgos']"
                        v-model="form.IdTipoRiesgoCardio" :error="form.errors.has('IdTipoRiesgoCardio')" clearable
                        :error-messages="form.errors.get('IdTipoRiesgoCardio')" :readonly="readonly" />
                </v-col>
                <v-col cols="12" md="4">
                    <v-select dense outlined label="Endocrinológico" hide-details="auto" :items="meta['tiposRiesgos']"
                        v-model="form.IdTipoRiesgoEndocrino" :error="form.errors.has('IdTipoRiesgoEndocrino')" clearable
                        :error-messages="form.errors.get('IdTipoRiesgoEndocrino')" :readonly="readonly" />
                </v-col>
                <v-col cols="12" md="4">
                    <v-select dense outlined label="Neumológico" hide-details="auto" :items="meta['tiposRiesgos']"
                        v-model="form.IdTipoRiesgoNeumo" :error="form.errors.has('IdTipoRiesgoNeumo')" clearable
                        :error-messages="form.errors.get('IdTipoRiesgoNeumo')" :readonly="readonly" />
                </v-col>
                <v-col cols="12">
                    <v-row dense>
                        <v-col cols="12" md="6">
                            <v-row dense>
                                <v-col cols="4" class="d-flex justify-content-end">
                                    <span class="mt-1"> ASA:</span>
                                </v-col>
                                <v-col cols="8">
                                    <v-radio-group v-model="form.ASA" row dense hide-details single-line class="mt-0">
                                        <v-radio dense label="I" value="I"></v-radio>
                                        <v-radio dense label="II" value="II"></v-radio>
                                        <v-radio dense label="III" value="III"></v-radio>
                                        <v-radio dense label="IV" value="IV"></v-radio>
                                    </v-radio-group>
                                </v-col>
                            </v-row>
                        </v-col>
                        <v-col cols="12" md="6">
                            <VueSwitch v-model="form.Apto" labelFalse="NO APTO" labelTrue="APTO" />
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
    data: () => ({
        icon: "mdi-file-account-outline",
        title: "RIESGOS QUIRÚRGICOS",
        meta: [],
    }),
    computed: {
        color() {
            if (!this.meta["tiposRiesgos"] || !this.form.IdTipoRiesgo) return "";
            let tipo = this.meta["tiposRiesgos"].find(
                (item) => item.value == this.form.IdTipoRiesgo
            );
            return tipo.color;
        },
    },
    created() {
        this.getMeta();
    },
    methods: {
        async getMeta() {
            try {
                let params = { service: "metaRQCardio" };
                let { data } = await axios.get("/cqx/common", { params });
                this.meta = data;
            } catch (error) {
                this.$toast2("error", error);
            }
        },
    },
};
</script>
<style scoped>
.v-radio>>>label {
    margin-bottom: 0 !important;
}
</style>

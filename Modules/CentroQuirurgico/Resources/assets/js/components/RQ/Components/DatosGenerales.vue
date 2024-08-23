<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-text-field dense outlined label="Información de la Cuenta" v-model="form.CuentaInfo"
                        :background-color="form.CuentaColor || 'grey lighten-3'" hide-details="auto"
                        :error="form.errors.has('CuentaInfo')" :error-messages="form.errors.get('CuentaInfo')" readonly>
                    </v-text-field>
                </v-col>
                <v-col cols="12" md="4">
                    <v-autocomplete dense outlined label="ESPECIALIDAD QUIRÚRGICA" :items="especialidades"
                        v-model="form.IdEspecialidad" hide-details="auto" :error="form.errors.has('IdEspecialidad')"
                        :error-messages="form.errors.get('IdEspecialidad')" :readonly="readonly">
                    </v-autocomplete>
                </v-col>
                <v-col cols="12" md="4">
                    <VSelectPaginate outlined v-model="form.Diagnostico" ref="diagnostico" :readonly="readonly"
                        @click:item="handleDiagnostico($event)" @click:clear="clearDiagnostico()"
                        title="Diagnóstico PRE-SOP" api="/cqx/common" service="diagnosticos"
                        :search="isNull(form.IdDiagnostico)" />
                    <ErrorsMsg :errors="form.errors.get('IdDiagnostico')" />
                </v-col>
                <v-col cols="12" md="4">
                    <VSelectPaginate outlined v-model="form.Procedimiento" ref="procedimiento" :readonly="readonly"
                        @click:item="handleProcedimiento($event)" @click:clear="clearProcedimiento()"
                        title="Procedimiento" api="/cqx/common" service="servicios"
                        :search="isNull(form.IdProcedimiento)" />
                    <ErrorsMsg :errors="form.errors.get('IdProcedimiento')" />
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from "vuex";
export default {
    components: {},
    props: {
        readonly: { type: Boolean },
        form: { type: Object },
    },
    computed: {
        ...mapState({
            especialidades: (state) => state.repo.maestras.especialidades || [],
        }),
    },
    methods: {
        handleDiagnostico(item) {
            this.form.IdDiagnostico = item.value;
            this.form.Diagnostico = item.text;
            this.$toast2("success", item.text + " agregado correctamente");
        },
        clearDiagnostico() {
            this.form.IdDiagnostico = null;
            this.form.Diagnostico = null;
        },
        handleProcedimiento(item) {
            this.form.IdProcedimiento = item.value;
            this.form.Procedimiento = item.text;
            this.$toast2("success", item.text + " agregado correctamente");
        },
        clearProcedimiento() {
            this.form.IdProcedimiento = null;
            this.form.Procedimiento = null;
        },
    },
};
</script>

<style></style>

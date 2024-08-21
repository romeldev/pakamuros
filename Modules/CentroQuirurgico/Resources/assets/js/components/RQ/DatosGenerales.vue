<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-text-field dense outlined label="Información de la Cuenta" v-model="form.CuentaInfo"
                        hide-details="auto" :error="form.errors.has('CuentaInfo')"
                        :error-messages="form.errors.get('CuentaInfo')" readonly>
                    </v-text-field>
                </v-col>
                <v-col cols="12" md="4">
                    <v-autocomplete dense outlined label="ESPECIALIDAD QUIRÚRGICA" :items="especialidades"
                        v-model="form.IdEspecialidad" hide-details="auto" :error="form.errors.has('IdEspecialidad')"
                        :error-messages="form.errors.get('IdEspecialidad')" :readonly="readonly">
                    </v-autocomplete>
                </v-col>
                <v-col cols="12" md="4">
                    <v-text-field dense outlined label="Diagnóstico pre-SOP" hide-details="auto"
                        v-model="form.Diagnostico" :loading="form.busy"
                        :readonly="readonly || !isNull(form.IdDiagnostico)" @keydown.enter="buscarDiagnostico"
                        :error-messages="form.errors.get('IdDiagnostico')">
                        <template #append>
                            <v-btn v-if="isNull(form.IdDiagnostico)" icon color="primary"
                                @click="$refs.BuscarDiagnostico.openForm()" :disabled="readonly">
                                <v-icon>mdi-magnify</v-icon>
                            </v-btn>
                            <v-btn v-else icon color="error" @click="clearDiagnostico()" :disabled="readonly">
                                <v-icon>mdi-close</v-icon>
                            </v-btn>
                        </template>
                    </v-text-field>
                    <BuscarDiagnostico ref="BuscarDiagnostico" closeAfterSelect
                        @click:select="handleBuscarDiagnostico" />
                </v-col>
                <v-col cols="12" md="4">
                    <v-text-field dense outlined label="Procedimiento Propuesto" hide-details="auto"
                        v-model="form.Procedimiento" :loading="form.busy"
                        :readonly="readonly || !isNull(form.IdProcedimiento)" @keydown.enter="buscarProcedimiento"
                        :error-messages="form.errors.get('IdProcedimiento')">
                        <template #append>
                            <v-btn v-if="isNull(form.IdProcedimiento)" icon color="primary"
                                @click="$refs.BuscarProcedimiento.openForm()" :disabled="readonly">
                                <v-icon>mdi-magnify</v-icon>
                            </v-btn>
                            <v-btn v-else icon color="error" @click="clearProcedimiento()" :disabled="readonly">
                                <v-icon>mdi-close</v-icon>
                            </v-btn>
                        </template>
                    </v-text-field>
                    <BuscarProcedimiento ref="BuscarProcedimiento" closeAfterSelect
                        @click:select="handleBuscarProcedimiento" />
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from "vuex";
import BuscarDiagnostico from "./BuscarDiagnostico.vue";
export default {
    components: {
        BuscarDiagnostico,
    },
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
        async buscarDiagnostico() {
            this.$refs.BuscarDiagnostico.form.Codigo = this.form.Diagnostico;
            await this.$refs.BuscarDiagnostico.getData();
        },
        handleBuscarDiagnostico(item) {
            this.form.IdDiagnostico = item.IdDiagnostico;
            this.form.Diagnostico = "(" + item.CodigoCIE10 + ")" + item.Descripcion;
            this.$toast2("success", item.Descripcion + " agregado correctamente");
        },
        clearDiagnostico() {
            this.form.IdDiagnostico = null;
            this.form.Diagnostico = null;
        },
        async buscarProcedimiento() {
            this.$refs.BuscarProcedimiento.form.Codigo = this.form.Procedimiento;
            await this.$refs.BuscarProcedimiento.getData();
        },
        handleBuscarProcedimiento(item) {
            this.form.IdProcedimiento = item.IdProcedimiento;
            this.form.Procedimiento = "(" + item.CodigoCIE10 + ")" + item.Descripcion;
            this.$toast2("success", item.Descripcion + " agregado correctamente");
        },
        clearProcedimiento() {
            this.form.IdProcedimiento = null;
            this.form.Procedimiento = null;
        },
    },
};
</script>

<style></style>

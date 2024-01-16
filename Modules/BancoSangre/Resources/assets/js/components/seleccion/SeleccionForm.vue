<template>
    <v-dialog v-model="dialog" scrollable persistent :fullscreen="fullscreen" width="80rem">
        <v-card>
            <v-btn elevation="0" x-small @click="closeForm()" :disabled="form.busy" color="error" title="Cerrar" fab
                absolute right>
                <v-icon color="white">mdi-close</v-icon>
            </v-btn>
            <v-card-title>
                <fieldset class="border-none">
                    <legend class="full-width">
                        <v-btn class="font-weight-bold font-custom control-label" small text readonly>
                            <v-icon left> mdi-format-list-checkbox </v-icon>
                            <strong> DATOS DE SELECCIÓN
                            </strong>
                        </v-btn>
                    </legend>
                    <v-row>
                        <v-col cols="12" md="2">
                            <v-text-field dense outlined type="date" label="Fecha" hide-details="auto"
                                :max="form.fechaSolicitud" v-model="form.fechaSolicitud"
                                :error-messages="form.errors.get('fechaSolicitud')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" md="2">
                            <v-text-field dense outlined type="time" v-model="form.horaSolicitud" label="Hora"
                                hide-details="auto" :error-messages="form.errors.get('horaSolicitud')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" md="2">
                            <v-select v-model="form.tipodonante_id" :items="meta.tipos_donante" dense outlined
                                label="Tipo Donante" hide-details="auto" :error="form.errors.has('tipodonante_id')"
                                :error-messages="form.errors.get('tipodonante_id')" :readonly="readonly"  @change="clearPaciente()">
                            </v-select>
                        </v-col>
                        <v-col cols="12" md="6" v-if="req_paciente">
                            <v-text-field dense outlined hide-details="auto" v-model="form.pacienteGalenhos"
                                label="Paciente" append-icon="mdi-account-search-outline" clearable
                                clear-icon="mdi-close-circle" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                    </v-row>
                </fieldset>
            </v-card-title>
            <v-card-title class="pt-1">
                <v-tabs v-model="tab" dense next-icon="mdi-arrow-right-bold-box-outline"
                    prev-icon="mdi-arrow-left-bold-box-outline" show-arrows>
                    <v-tab href="#tab-1">
                        <v-icon left> mdi-card-account-details-outline </v-icon>
                        DATOS PERSONALES
                    </v-tab>
                </v-tabs>
            </v-card-title>
            <v-card-text>
                <v-tabs-items v-model="tab">
                    <v-tab-item value="tab-1">
                        <PostulanteForm />
                    </v-tab-item>
                </v-tabs-items>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import PostulanteForm from "./form/PostulanteForm.vue";
export default {
    props: {
        fullscreen: { type: Boolean, default: false, },
        readonly: { type: Boolean, default: false, },
    },
    components: {
        PostulanteForm
    },
    data: () => ({
        title: "SELECCIÓN DEL DONANTE",
        icon: "mdi-clipboard-list",
        tab: 'tab-1',
        dialog: false,
        action: "create",
        meta: [],
        form: new Form({
            fechaSolicitud: Moment().format("YYYY-MM-DD"),
            horaSolicitud: Moment().format("HH:mm"),
            tipodonante_id: null,
            id_pacienteGalenhos: null,
        })
    }),
    computed: {
        req_paciente() {
            if (!(this.meta.tipos_donante && this.form.tipodonante_id)) return false;
            return this.meta.tipos_donante.find((x) => x.value == this.form.tipodonante_id)?.req_paciente || false;
        },
    },
    created() {
        this.geMeta();
    },
    methods: {
        clearForm() {
            this.form.reset();
            this.form.clear();
        },
        clearPaciente(){
            this.form.id_pacienteGalenhos = null;
        },
        closeForm() {
            this.clearForm();
            this.$emit("close");
            this.dialog = false;
        },
        openForm(action = 'create', item = null) {
            this.action = action;
            this.item = item;
            this.dialog = true;
        },
        async geMeta() {
            if (this.meta.length > 0) return;
            try {
                this.busy = true;
                let { FETCH } = providers;
                let fallback = (error) => { this.toast2("error", error) }
                let { data } = await FETCH['COMMON_V2']('/bancosangre/common', 'getMetaSeleccion', fallback);
                this.meta = data;
                this.loaded = true;
            } catch (error) {
                this.toast2("error", error)
            } finally {
                this.busy = false;
            }
        },
        submit() {

        }
    }
}
</script>

<style></style>

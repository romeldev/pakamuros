<template>
    <v-dialog v-model="showModal" max-width="30rem" :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card>
            <v-card-title>CARGAR NUEVO ARCHIVO
                <v-fab-transition>
                    <v-btn color="error" fab small dark top right absolute style="margin-top: 30px;" @click="close()">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-fab-transition>
            </v-card-title>
            <v-card-text>
                <v-row dense>
                    <v-col cols="12">
                        <v-text-field v-model="form.IdCuenta" dense hide-details="auto" label="N° CUENTA" outlined
                            append-icon="mdi-account" readonly :error-messages="form.errors.get('IdCuenta')"></v-text-field>
                    </v-col>
                    <v-col cols="12">
                        <v-autocomplete v-model="form.IdPuntoCarga" :items="puntosCarga" dense hide-details="auto"
                            label="PUNTO CARGA" outlined readonly :error-messages="form.errors.get('IdPuntoCarga')">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="9">
                        <v-file-input v-model="form.file" label="ARCHIVO" outlined dense show-size accept="application/pdf"
                            @change="handleFileUpload($event)" :error-messages="form.errors.get('file')">
                        </v-file-input>
                    </v-col>
                    <v-col cols="auto">
                        <v-btn color="primary" @click="save()" :disabled="!form.file" :loading="this.form.busy">SUBIR</v-btn>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex';
export default {
    props: {
        permissions: { type: String, default: false },
        loading: { type: Boolean, default: false },
        idPuntoCarga: { type: Number, default: null },
    },
    data: () => ({
        showModal: false,
        api: "/common/atencion-file",
        form: new Form({
            IdCuenta: null,
            IdPuntoCarga: null,
            file: null,
        }),
    }),
    computed: {
        ...mapState({
            "puntosCarga": (state) => state.repo.maestras.puntosOrdenesMedicas,
        }),
    },
    methods: {
        open(IdCuenta) {
            this.form.IdCuenta = IdCuenta;
            this.form.IdPuntoCarga = this.idPuntoCarga;
            this.showModal = true;
        },
        close() {
            this.form.reset();
            this.form.clear();
            this.$emit("close");
            this.showModal = false;
        },
        async save() {
            try {
                this.form.errors.clear();
                this.form.busy = true;
                let formData = new FormData();
                formData.append("file", this.form.file);
                formData.append("IdCuenta", this.form.IdCuenta);
                formData.append("IdPuntoCarga", this.form.IdPuntoCarga);
                let { data } = await axios.post(this.api, formData, {
                    headers: {
                        "Content-Type": "multipart/form-data",
                    },
                });
                this.$emit("submited", data);
                this.close();
            } catch (error) {
                if (error?.response?.status === 422) {
                    let errors = this.form.extractErrors(error.response);
                    this.form.errors.set(errors);
                }
                this.$toast2('error', error)
            } finally {
                this.form.busy = false;
            }
        },
        handleFileUpload(event) {
            this.form.file = event;
        },
    },
}
</script>

<style></style>

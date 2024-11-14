<template>
    <v-dialog v-model="showModal" max-width="30rem" :fullscreen="$vuetify.breakpoint.smAndDown" persistent>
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
                            append-icon="mdi-account" readonly
                            :error-messages="form.errors.get('IdCuenta')"></v-text-field>
                    </v-col>
                    <v-col cols="12">
                        <v-autocomplete v-model="form.IdPuntoCarga" :items="puntosCarga" dense hide-details="auto"
                            label="PUNTO CARGA" outlined readonly :error-messages="form.errors.get('IdPuntoCarga')">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" v-if="grupos.length > 0">
                        <v-autocomplete v-model="form.IdGrupoFile" :items="grupos" dense hide-details="auto"
                            label="GRUPO" outlined :error-messages="form.errors.get('IdPuntoCarga')">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12">
                        <fieldset>
                            <legend>
                                <v-btn class="font-custom control-label" small text @click="tieneReceta()">
                                    <v-icon>
                                        {{ form.tieneReceta ? 'mdi-checkbox-marked-outline' :
                                            'mdi-checkbox-blank-outline' }}
                                    </v-icon>
                                    TIENE N° RECETA WEB
                                </v-btn>
                            </legend>
                            <v-text-field v-model="form.IdReceta" dense hide-details="auto" label="N°RECETA" outlined
                                clearable :disabled="!form.tieneReceta" :error-messages="form.errors.get('IdReceta')">
                            </v-text-field>
                        </fieldset>
                    </v-col>
                    <v-col cols="9">
                        <v-file-input v-model="form.file" label="ARCHIVO" outlined dense show-size
                            accept="application/pdf" @change="handleFileUpload($event)" hide-details="auto"
                            :error-messages="form.errors.get('file')">
                        </v-file-input>
                    </v-col>
                    <v-col cols="12">
                        <v-text-field v-model="form.fileName" dense hide-details="auto" :readonly="!form.file"
                            label="NOMBRE DE ARCHIVO QUE SE MOSTRARA" outlined
                            :error-messages="form.errors.get('fileName')" @change="changeFileName($event)">
                        </v-text-field>
                    </v-col>
                    <v-col cols="auto">
                        <v-btn color="primary" @click="save()" :disabled="!form.file"
                            :loading="this.form.busy">SUBIR</v-btn>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
// import { mapState } from 'vuex';
export default {
    props: {
        permissions: { type: String, default: false },
        loading: { type: Boolean, default: false },
        idPuntoCarga: { type: Number, default: null },
    },
    data: () => ({
        showModal: false,
        api: "/common/atencion-file",
        meta: new Object(),
        metaSrv: new Object(),
        form: new Form({
            IdCuenta: null,
            IdPuntoCarga: null,
            IdGrupoFile: null,
            tieneReceta: true,
            IdReceta: null,
            file: null,
            fileName: null,
        }),
    }),
    computed: {
        grupos() {
            if (!this.form.IdPuntoCarga) return [];
            if (!this.meta.Grupos) return [];
            return this.meta.Grupos.filter(x => x.IdPuntoCarga == this.form.IdPuntoCarga);
        },
        puntosCarga() {
            return this.meta['PuntosCarga'] || []
        }
    },
    created() {
    },
    methods: {
        open(IdCuenta) {
            this.form.IdCuenta = IdCuenta;
            this.form.IdPuntoCarga = this.idPuntoCarga;
            this.showModal = true;
            this.getMeta();
            // this.findServiciosByPtoCarga();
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
                let dataTemp = this.form.data();
                for (let key of Object.keys(dataTemp)) {
                    if (dataTemp[key] != null) {
                        formData.append(key, dataTemp[key]);
                    }
                }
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
            this.form.fileName = null;
            if (event) {
                this.form.fileName = event.name;
            }
        },
        changeFileName(event) {
            this.form.fileName = null;
            if (event) {
                let original = this.form.file.name;
                let extension = original.split(".").pop();
                //check if event ends with extension
                if (!event.endsWith(`.${extension}`)) {
                    event = `${event}.${extension}`;
                }
                event = event.replace(/[^a-zA-Z0-9.]/g, "");
                this.form.fileName = event;
            }
        },
        tieneReceta() {
            this.form.tieneReceta = !this.form.tieneReceta;
            if (!this.form.tieneReceta) {
                this.form.IdReceta = null;
            }
        },
        async getMeta() {
            if (Object.keys(this.meta).length > 0) return;
            try {
                let params = { service: "getAtencionFilesMetaCRUD" };
                let { data } = await axios.get('/common', { params: params });
                this.meta = data;
            } catch (error) {
                this.$toast2('error', error)
            }
        },
        async findServiciosByPtoCarga() {
            try {
                let params = {
                    service: 'findServiciosByPtoCarga',
                    params: {
                        IdPuntoCarga: this.idPuntoCarga
                    }
                }
                let { data } = await this.$fetchCommon('/archivoclinico/common', params);
                this.metaSrv = data;
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                // this.busy = false
            }
        }
    },
}
</script>

<style></style>

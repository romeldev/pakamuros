<template>
    <v-dialog v-model="showModal" max-width="50rem" :fullscreen="$vuetify.breakpoint.smAndDown" persistent>
        <v-card>
            <v-card-title>
                <v-icon left>mdi-file-upload</v-icon>
                CARGAR NUEVO ARCHIVO
                <!-- <v-fab-transition>
                    <v-btn color="error" fab small dark top right absolute style="margin-top: 30px;" @click="close()">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>

                </v-fab-transition> -->
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon >mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <v-col cols="12">
                        <v-file-input v-model="form.File" label="ARCHIVO" outlined dense show-size
                            accept="application/pdf" @change="handleFileUpload($event)" hide-details="auto"
                            :error-messages="form.errors.get('File')">
                        </v-file-input>
                    </v-col>
                    <v-col cols="12">
                        <v-text-field v-model="form.FileName" dense hide-details="auto" clearable :readonly="!form.File"
                            label="NOMBRE DE ARCHIVO QUE SE MOSTRARÁ" outlined
                            :error-messages="form.errors.get('FileName')" @change="changeFileName($event)">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12">
                        <v-textarea v-model="form.Descripcion" dense hide-details="auto" clearable :readonly="!form.File" rows="2"
                            label="DESCRIPCIÓN" outlined :error-messages="form.errors.get('Descripcion')" max="255">
                        </v-textarea>
                    </v-col>
                    <v-col cols="12">
                        <v-autocomplete v-model="form.EtiquetasId" :items="meta.etiquetas" dense hide-details="auto"
                            label="ETIQUETAS" outlined clearable :error-messages="form.errors.get('EtiquetasId')" multiple>
                            <template v-slot:selection="{ item, index }">
                                <v-chip label outlined color="primary" class="mt-1">
                                    <v-icon left>mdi-label</v-icon>
                                    <span>{{ item.text }}</span>
                                    <v-icon right color="error" @click="rmTag(index)">mdi-close-circle</v-icon>
                                </v-chip>
                            </template>
                        </v-autocomplete>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn v-if="action === 'create'" color="primary" @click="save()" :disabled="!form.File"
                    :loading="this.form.busy">GUARDAR</v-btn>
                <v-btn v-if="action === 'edit'" color="warning" @click="edit()" :loading="this.form.busy">EDITAR</v-btn>
                <v-btn v-if="action === 'delete'" color="error" @click="destroy()"
                    :loading="this.form.busy">ELIMINAR</v-btn>
            </v-card-actions>

        </v-card>
    </v-dialog>
</template>

<script>
// import { mapState } from 'vuex';
export default {
    data: () => ({
        showModal: false,
        action: 'create',
        api: "/libreria/file",
        meta: new Object(),
        form: new Form({
            IdFile: null,
            Uuid: null,
            File: null,
            FileName: null,
            Descripcion: null,
            EtiquetasId: [],
        }),
    }),
    computed: {
    },
    created() {
        this.getMeta();
    },
    methods: {
        openForm(action = 'create', data = null) {
            this.action = action;
            this.showModal = true;
            if (this.isNotNull(data)) {
                this.form.fill(data);
            }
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
                this.$emit("event:success", data);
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
        async edit() {
            try {
                let url = `${this.api}/${this.form.IdFile}`;
                let { data } = await this.form.put(url);
                this.$emit("event:success", data);
                this.close();
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                this.form.busy = false;
            }
        },
        async destroy() {
            try {
                let url = `${this.api}/${this.form.IdFile}`;
                let { data } = await this.form.delete(url);
                this.$emit("event:success", data);
                this.close();
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                this.form.busy = false;
            }
        },
        handleFileUpload(event) {
            this.form.File = event;
            this.form.FileName = null;
            if (event) {
                this.form.FileName = event.name;
            }
        },
        changeFileName(event) {
            this.form.FileName = null;
            if (event) {
                let original = this.form.File.name;
                let extension = original.split(".").pop();
                //check if event ends with extension
                if (!event.endsWith(`.${extension}`)) {
                    event = `${event}.${extension}`;
                }
                event = event.replace(/[^a-zA-Z0-9.]/g, "");
                this.form.FileName = event;
            }
        },
        async getMeta() {
            try {
                let { data } = await this.$fetchCommon("/libreria/common", "metaFile");
                this.meta = data;
            } catch (error) {
                this.$toast2('error', error)
            }
        },
        rmTag(index) {
            this.form.EtiquetasId.splice(index, 1);
        }
    },
}
</script>

<style></style>

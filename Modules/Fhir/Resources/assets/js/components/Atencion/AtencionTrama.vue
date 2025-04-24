<template>
    <v-dialog
        v-model="dialog"
        scrollable
        width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close" tabindex="-1">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pa-3">
                <textarea ref="textCopy" class="hidden-textarea"></textarea>

                <div class="frame-wrapper">
                    <v-icon
                        class="icon-float"
                        v-if="!!trama"
                        small
                        @click="copyTrama"
                        >mdi-content-copy</v-icon
                    >
                    <pre class="frame-code mb-0">{{ trama }}</pre>
                </div>
            </v-card-text>
            <v-card-actions>
                <v-spacer />
                <!-- <v-btn class="orange" dark
                    :loading="sending"
                >
                    <v-icon left>mdi-send</v-icon>
                    Enviar
                </v-btn> -->
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: "mdi-code-json",
            title: "ATENCIÓN - TRAMA",
            apiResource: "/fhir/renhice/atenciones",
            dialog: false,
            loading: false,

            trama: null,
            sending: false,
        };
    },

    methods: {
        copyTrama() {
            const el = this.$refs.textCopy;
            el.value = JSON.stringify(this.trama) || "";
            el.select();
            try {
                const success = document.execCommand("copy");
                if (success) {
                    this.$toast("success", "Trama copiada al portapapeles");
                } else {
                    this.$toast("error", "No se pudo copiar el texto");
                }
            } catch (err) {
                this.$toast("error", "Error al copiar");
            } finally {
                el.value = "";
            }
        },

        async open(atencion) {
            this.dialog = true;
            const data = await this.getTrama(atencion.IdAtencion);
            if (data) {
                this.trama = data;
            }
        },

        close() {
            this.trama = null;
            this.dialog = false;
        },

        async getTrama(id) {
            let trama = null;
            this.loading = true;
            try {
                const { data } = await axios.get(
                    `${this.apiResource}/${id}/build`
                );
                trama = data.data;
            } catch (error) {
                this.$toast("error", "Error al generar la trama FHIR");
            } finally {
                this.loading = false;
            }

            return trama;
        },

        async onSend() {
            try {
                this.saving = true;
                this.form.clear();

                const method =
                    this.action == "edit"
                        ? "PUT"
                        : this.action == "delete"
                        ? "DELETE"
                        : "POST";
                const url =
                    method == "POST"
                        ? `${this.apiResource}`
                        : `${this.apiResource}/${this.form.IdSolicitud}`;
                const { data } = await this.form.submit(method, url);
                // return
                if (this.action == "create") {
                    this.$toast("success", "Atencion Enviada!");
                    this.$emit("submited", {
                        action: this.action,
                        item: data.data,
                    });
                }
                this.close();
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.saving = false;
            }
        },
    },
};
</script>

<style scoped>
.frame-code {
    background: #222221 !important;
    color: #fff !important;
    padding: 16px;
    border-radius: 8px;
}

.frame-wrapper {
    position: relative;
}

.icon-float {
    position: absolute;
    top: 8px;
    right: 8px;
    color: #fff;
    cursor: pointer;
    z-index: 1;
}

.hidden-textarea {
    position: absolute;
    left: -9999px;
    opacity: 0;
}
</style>



<template>
    <v-dialog v-model="dialog" max-width="50rem" persistent >
        <v-card>
            <v-card-title class="justify-center warning-text">
                REGULARIZAR CODIGOS SIGA DE BIENES E INSUMOS
            </v-card-title>
            <v-card-text class="align-center justify-center">
                <v-row>
                    <v-col cols="12">
                        <v-file-input v-model="form.file" label="CATALOGO DE PRODUCTOS FARMACEUTICOS" outlined dense show-size
                            accept=".xls, .xlsx, application/vnd.ms-excel, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                            @change="handleFileUpload($event)" hide-details="auto"
                            :error-messages="form.errors.get('file')">
                        </v-file-input>
                    </v-col>
                    <v-col cols="12" v-if="!isNull(form.Porcentaje)">
                        <v-progress-linear v-model="form.Porcentaje" :color="colorPorcentaje(form.Porcentaje)"
                            height="20">
                            <template v-slot:default="{ value }">
                                <strong>{{ Math.ceil(value) }}%</strong>
                            </template>
                        </v-progress-linear>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-btn elevation="0" label outlined small color="error" :loading="form.busy"
                    @click="close(false)">CANCELAR</v-btn>
                <v-spacer></v-spacer>
                <v-btn elevation="0" label small color="primary" :loading="form.busy" @click="save()">INICIAR
                    PROCESO</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data: () => ({
        dialog: false,
        resolve: null,
        form: new Form({
            Porcentaje: null,
            file: null,
            fileName: null,
            service: 'regularizarCodigosSiga'
        })
    }),
    created() {
        this.connectSocket();
    },
    beforeDestroy() {
        Echo.leave("common");
    },
    methods: {
        connectSocket() {
            Echo.private("common").listen(".regenerar-codigo-siga", (e) => {
                this.echoAction(e);
            });
        },
        async open() {
            this.dialog = true;
            return new Promise((resolve) => {
                this.resolve = resolve;
            });
        },
        close(value) {
            this.dialog = false;
            this.form.clear();
            this.form.reset();
            this.resolve(value);
        },
        handleFileUpload(event) {
            this.form.file = event;
            this.form.fileName = null;
            if (event) {
                this.form.fileName = event.name;
            }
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
                let { data } = await axios.post('/general/regulalizar-codigo-siga', formData, {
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
        echoAction({ progreso }) {
            this.form.Porcentaje = progreso;
        },
        colorPorcentaje(porcentaje) {
            if (porcentaje >= 100) {
                return 'success';
            } else if (porcentaje >= 50) {
                return 'warning';
            } else {
                return 'error';
            }
        },
    },
}
</script>

<style scoped></style>

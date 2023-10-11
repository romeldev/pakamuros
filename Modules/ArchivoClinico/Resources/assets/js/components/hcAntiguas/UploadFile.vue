<template>
    <v-dialog v-model="showModal" max-width="30rem">
        <v-card>
            <v-card-title>CARGAR NUEVO ARCHIVO ATENCIÓN <br> N° HC({{ form.hc }})</v-card-title>
            <v-card-text>
                <v-row dense>
                    <v-col cols="12">
                        <v-text-field v-model="form.date" label="Fecha atención" outlined dense type="date"
                            hide-details="auto"></v-text-field>
                    </v-col>
                    <v-col cols="12">
                        <v-autocomplete v-model="form.servicio_id" :items="servicios" dense hide-details="auto"
                            label="Servicio" outlined>
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="9">
                        <v-file-input v-model="form.file" label="Archivo" outlined dense
                            accept="application/pdf"></v-file-input>
                    </v-col>
                    <v-col cols="auto">
                        <v-btn color="primary" @click="uploadFile" :disabled="!form.file">Subir</v-btn>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex';
export default {
    data: () => ({
        showModal: false,
        form: new Form({
            hc: null,
            date: null,
            servicio_id: null,
            file: null,
        }),
    }),
    computed: {
        ...mapState({
            "servicios": (state) => state.repo.maestras.servicios,
        }),
    },
    methods: {
        open(id) {
            if (id) {
                let split = id.split(" ");
                this.form.hc = split[1];
            }
            this.showModal = true;
        },
        close() {
            this.showModal = false;
        },
        uploadFile() {
            // this.$refs.uploadFile.uploadFile();
        },
    },
}
</script>

<style></style>

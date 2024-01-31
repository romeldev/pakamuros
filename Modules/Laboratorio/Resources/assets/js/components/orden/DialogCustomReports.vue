<template>
    <v-row justify="center">
        <v-dialog v-model="dialogState" scrollable max-width="300px">
            <v-card>
                <v-card-title>Tipo reporte</v-card-title>
                <v-divider></v-divider>
                <v-card-text>
                    <v-list dense>
                        <v-list-item v-for="(item, i) in lista" :key="i" @click="downloadInformePacienteByItem(item)"
                            color="red">
                            <v-list-item-title class="red--text">
                                <v-icon color="red" left dark>mdi-file-document</v-icon>
                                {{ item.Descripcion }}</v-list-item-title>
                        </v-list-item>
                    </v-list>
                </v-card-text>
                <v-divider></v-divider>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="error" outlined @click="close()"> Cancelar </v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </v-row>
</template>

<script>
export default {
    props: {
        showDialog: { type: Boolean, default: false },
        lista: { type: Array },
        parametro: { type: Number / String },
        return: { type: Boolean, default: false },
    },
    data: () => ({
        loading: false,
        loadingSave: false,
    }),
    watch: {
        dialogState(val) {
            if (val === true) {
                this.initialForm();
            }
        },
    },
    computed: {
        dialogState: {
            get() {
                return this.showDialog;
            },
            set(val) {
                this.$emit("update:showDialog", val);
            },
        },
    },
    mounted() {
    },
    methods: {
        initialForm() {

        },
        downloadInformePacienteByItem({ IdExamen, custom_view }) {
            let param = `?idordenlaboratorio=${this.parametro}&idexamen=${IdExamen}&custom_view=${custom_view}`;
            window.open(
                `/laboratorio/orden/resultado/custom-reports/${param}`,
                "_blank"
            );
            this.dialogState = false;
        },
        close() {
            this.dialogState = false;
        },
        swalMessage(message, title = "Advertencia!", icon = "warning") {
            Swal.fire({
                title: title,
                text: message,
                icon: icon,
                confirmButtonText: "Ok",
            });
        },
    },
};
</script>

<style></style>

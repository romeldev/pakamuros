<template>
    <v-dialog v-model="dialog" max-width="30rem" persistent>
        <v-card>
            <v-btn elevation="0" x-small @click="close()" color="error" title="Cerrar" fab absolute right>
                <v-icon color="white">mdi-close</v-icon>
            </v-btn>
            <v-card-title class="justify-center">N° PREVENTA</v-card-title>
            <v-card-text class="align-center justify-center">
                <v-row dense>
                    <v-col cols="12" class="text-center">
                        <h1><strong>{{ nroPreventa }}</strong></h1>
                        <h2><strong>S/.{{ total }}</strong></h2>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data: () => ({
        dialog: false,
        resolve: null,
        nroPreventa: null,
        total: 0,
    }),
    methods: {
        async open({PreventaNumero, Total}) {
            this.dialog = true;
            this.nroPreventa = PreventaNumero;
            this.total = Total;
            return new Promise((resolve) => {
                this.resolve = resolve;
            });
        },
        close() {
            this.dialog = false;
            this.nroPreventa = null;
            this.total = null;
            this.resolve("Valor de retorno");
        },
    },
}
</script>

<style></style>

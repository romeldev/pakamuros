<template>
    <v-dialog v-model="dialog" max-width="50rem" persistent>
        <v-card>
            <v-card-title class="justify-center white--text error-background">
                <v-icon color="black" dark>mdi-alert-circle</v-icon>
                <v-spacer></v-spacer>
                MENSAJE DE API CDC
                <v-spacer></v-spacer>
                <v-btn elevation="0" small @click="close()" title="CERRAR" icon absolute right black>
                    <v-icon color="white">mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="align-center justify-center">
                <v-row dense>
                    <v-col cols="12" class="text-center">
                        <pre>{{ error }}</pre>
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
        msg: null,
    }),
    computed: {
        error() {
            return this.msg ? JSON.parse(this.msg) : null;
        },
    },
    methods: {
        async open(msg) {
            this.dialog = true;
            this.msg = msg;
            return new Promise((resolve) => {
                this.resolve = resolve;
            });
        },
        close() {
            this.dialog = false;
            this.msg = null;
            this.resolve("Valor de retorno");
        },
    },
}
</script>

<style scoped>
.error-background {
    background-color: #fc3b3bc9;
}
</style>

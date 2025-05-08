<template>
    <v-dialog v-model="dialog" max-width="50rem" persistent>
        <v-card>
            <v-card-title class="justify-center white--text error-background">
                <v-icon color="warning">{{ icon }}</v-icon>
                <v-spacer></v-spacer>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn elevation="0" small @click="close()" title="CERRAR" icon absolute right black>
                    <v-icon color="white">mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="align-center justify-center">
                <v-row dense>
                    <v-col cols="12">
                        <pre>{{ error }}</pre>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: {
        title: { type: String, default: "Mensaje de API" },
        icon: { type: String, default: "mdi-alert-circle" },
    },
    data: () => ({
        dialog: false,
        resolve: null,
        decode: false,
        msg: null,
    }),
    computed: {
        error() {
            if (this.isNull(this.msg)) return null;
            if (this.decode) {
                return JSON.parse(this.msg);
            } else {
                return this.msg;
            }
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
    background-color: #f8665b;
}
</style>

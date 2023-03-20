<template>
    <v-dialog v-model="showModal" :persistent="persistent" :fullscreen="fullscreen" :max-width="width">
        <v-card>
            <v-card-title class="text-h5">{{ title }}</v-card-title>
            <v-card-text>
                <CreditNote ref="refForm" @event:succes="handleComprobante" />
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="error" text @click="close()"> Cerrar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import CreditNote from "./CreditNote";
export default {
    props: {
        title: { type: String, default: "" },
        width: { type: String, default: "200mm" },
        height: { type: String, default: "32rem" },
        fullscreen: { type: Boolean, default: false },
        persistent: { type: Boolean, default: true },
    },
    components: {
        CreditNote,
    },
    data: () => ({
        showModal: false,
    }),
    methods: {
        open(data) {
            this.showModal = true;
            this.$nextTick(() => {
                this.$refs.refForm.buscarComprobante(data);
            });
        },
        close() {
            this.showModal = false;
        },
        handleComprobante(data) {
            this.$emit("event:succes", data);
            this.$refs.refForm.clear();
        },
    },
};
</script>

<style></style>

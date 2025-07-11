<template>
    <v-dialog v-model="showModal" :persistent="persistent" :fullscreen="fullscreen" :max-width="width">
        <v-card>
            <v-card-title>
                <v-icon left>mdi-file-document</v-icon>
                NOTA CRÉDITO
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pt-3">
                <Document v-if="url" ref="refDoc" fmtUrl printable :url="url"></Document>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import Document from "./Document";
export default {
    props: {
        title: { type: String, default: "" },
        width: { type: String, default: "200mm" },
        height: { type: String, default: "32rem" },
        fullscreen: { type: Boolean, default: false },
        persistent: { type: Boolean, default: true },
    },
    components: {
        Document,
    },
    data: () => ({
        showModal: false,
        url: null,
    }),
    methods: {
        open(url) {
            this.showModal = true;
            this.$nextTick(() => {
                this.url = url;
            });
        },
        close() {
            this.showModal = false;
            this.url = null;
        },
    },
};
</script>

<style scoped>
.v-btn--fab.v-size--small.v-btn--absolute.v-btn--top {
    top: 0px;
    right: 0px;
}
</style>

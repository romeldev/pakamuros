<template>
    <v-card elevation="0">
        <v-card-title v-if="!hidenHeader">
            <div class="row">
                <div class="col-md-9">
                    <v-tabs v-model="tab" center-active>
                        <v-tab>FORMATO (80MM)</v-tab>
                        <v-tab>FORMATO (70MM)</v-tab>
                        <v-tab>FORMATO (60MM)</v-tab>
                    </v-tabs>
                </div>
                <div class="col-md-3">
                    <v-btn outlined color="primary" @click="print()">
                        <v-icon>mdi-printer</v-icon>IMPRIMIR
                    </v-btn>
                </div>
            </div>
        </v-card-title>
        <v-card-text>
            <iframe type="application/pdf" id="printf" name="printf" :title="title" frameborder="0"
                :style="`overflow: hidden; height: ${height}; width: 100%;`" width="100%" height="500px"
                :src="url_formatted">
            </iframe>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapMutations, mapActions, mapState } from "vuex";
export default {
    props: {
        title: { type: String, default: "" },
        height: { type: String, default: "32rem" },
        hidenHeader: { type: Boolean, default: false },
    },
    data: () => ({
        url: null,
        log: null,
    }),
    computed: {
        ...mapState({
            defaultPrinter: (state) => state.caja.config.defaultPrinter,
        }),
        tab: {
            get() {
                return this.defaultPrinter;
            },
            set(value) {
                this.setDefaultPrinter(value);
            },
        },
        fmt() {
            return this.tab == 0 ? "80" : this.tab == 1 ? "70" : "60";
        },
        url_formatted() {
            let ext = this.hidenHeader ? '' : "/" + this.fmt;
            return this.url + ext;
        },
    },
    methods: {
        ...mapMutations({
            setDefaultPrinter: "caja/config/SET_DEFAULT_PRINTER",
        }),
        open(url) {
            this.url = url;
        },
        print() {
            this.$emit("printed");
            window.frames["printf"].print();
        },
    },
};
</script>

<style></style>

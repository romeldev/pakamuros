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
            <PDFViewer :url="url_formatted" @click:close="closeForm()" id="printf"></PDFViewer>
            <!--<iframe type="application/pdf" id="printf" name="printf" :title="title" frameborder="0"
                :style="`overflow: hidden; height: ${height}; width: 100%;`" width="100%" height="500px"
                :src="url_formatted">
            </iframe>-->
        </v-card-text>
        <AlertPrint ref="AlertPrint" />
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
            defaultPrinterFormat: (state) => state.caja.config.defaultPrinterFormat,
            impresoraDefault: (state) => state.caja.opening.ImpresoraDefault,
        }),
        tab: {
            get() {
                return this.defaultPrinterFormat;
            },
            set(value) {
                this.setDefaultPrinterFormat(value);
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
            setDefaultPrinterFormat: "caja/config/SET_DEFAULT_PRINTER_FORMAT",
            setPrinterConfig: "SET_CONFIG"
        }),
        open(url) {
            this.url = url;
        },
        print() {
            let printName = this.impresoraDefault;
            var baseUrl = window.location.origin;
            let url = `${baseUrl}${this.url_formatted}`;
            this.$store.dispatch('printserver/open', { url, printName })
            this.$emit("printed");
        },
    },
};
</script>

<style></style>

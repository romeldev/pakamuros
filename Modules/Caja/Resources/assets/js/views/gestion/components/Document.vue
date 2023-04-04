<template>
    <v-card elevation="0">
        <v-card-title v-if="!hidenHeader">
            <div class="row">
                <div class="col-md-9">
                    <v-btn-toggle v-model="fmtSelected" mandatory borderless active-class="primary--text text--accent-4"
                        style="width: 100%">
                        <v-btn v-for="(item, i) in fmtOptions" :key="i" label outlined :value="item.value"
                            style="width: 33%">
                            {{ item.text }}
                        </v-btn>
                    </v-btn-toggle>
                </div>
                <div class="col-md-3">
                    <v-btn v-if="printable" outlined color="primary" @click="print()">
                        <v-icon>mdi-printer</v-icon>IMPRIMIR
                    </v-btn>
                </div>
            </div>
        </v-card-title>
        <v-card-text>
            <PDFViewer :url="url_formatted" @click:close="closeForm()" id="printf"></PDFViewer>
        </v-card-text>
        <AlertPrint ref="AlertPrint" />
    </v-card>
</template>

<script>
import { mapMutations, mapActions, mapState } from "vuex";
export default {
    props: {
        height: { type: String, default: "32rem" },
        hidenHeader: { type: Boolean, default: false },
        printable: { type: Boolean, default: false },
        fmtUrl: { type: Boolean, default: false },
        fmtOptions: {
            type: Array,
            default: () => [
                { value: "80", text: "80MM" },
                { value: "70", text: "70MM" },
                { value: "60", text: "60MM" },
            ]
        },
    },
    data: () => ({
        url: null,
    }),
    computed: {
        ...mapState({
            defPrintFmt: (state) => state.caja.config.defPrintFmt,
            impresoraDefault: (state) => state.caja.opening.ImpresoraDefault,
        }),
        fmtSelected: {
            get() {
                return this.defPrintFmt;
            },
            set(value) {
                this.$emit("change:fmt", value);
                this.setDefPrintFmt(value);
            },
        },
        url_formatted() {
            let ext = this.fmtUrl ? ("/" + this.fmtSelected) : "";
            return this.url + ext;
        },
    },
    methods: {
        ...mapMutations({
            setDefPrintFmt: "caja/config/SET_DEF_PRINT_FMT",
            setPrinterConfig: "SET_CONFIG"
        }),
        setUrl(url) {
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

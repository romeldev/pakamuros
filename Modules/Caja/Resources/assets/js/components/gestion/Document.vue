<template>
    <v-card elevation="0">
        <v-card-title v-if="!hidenHeader">
            <v-row dense>
                <v-col cols="12" class="d-flex justify-center align-center">
                    <v-btn-toggle v-model="fmtSelected" mandatory borderless active-class="primary--text text--accent-4"
                        style="width: 100%">
                        <v-btn v-for="(item, i) in fmtOptions" :key="i" label outlined :value="item.value"
                            style="width: 33%">
                            {{ item.text }}
                        </v-btn>
                    </v-btn-toggle>
                <!-- </v-col>
                <v-col class="col-md-3" v-if="printable"> -->
                    <v-btn v-if="printable" color="primary" @click="print()" :loading="busy">
                        <v-icon left>mdi-printer</v-icon>IMPRIMIR
                    </v-btn>
                </v-col>
            </v-row>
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
        url: { type: String, required: true },
    },
    data: () => ({
        busy: false,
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
            setPrintServerConfig: "printserver/SET_CONFIG",
            setPrinterConfig: "SET_CONFIG"
        }),
        async print() {
            let printName = this.impresoraDefault;
            let url = this.url_formatted;
            let data = { url, printName };
            this.busy = true;
            try {
                let res = await this.$refs.AlertPrint.directPrinting(data);
                if (res) {
                    this.$emit("printed");
                }
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.busy = false;
            }

        },
    },
};
</script>

<style></style>

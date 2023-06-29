<template>
    <v-dialog v-model="showModal" max-width="100rem">
        <v-card elevation="0" height="20rem">
            <v-card-title>
                <div class="row">
                    <div class="col-md-10">
                        <v-btn-toggle v-model="fmtSelected" mandatory borderless active-class="primary--text text--accent-4"
                            style="width: 100%">
                            <v-btn v-for="(item, i) in fmtOptions" :key="i" label outlined :value="item.value"
                                style="width: 33%">
                                {{ item.text }}
                            </v-btn>
                        </v-btn-toggle>
                    </div>
                    <div class="col-md-2">
                        <v-btn outlined color="primary" @click="print()">
                            <v-icon>mdi-printer</v-icon>IMPRIMIR
                        </v-btn>
                        <v-btn elevation="0" x-small @click="showModal = !showModal" color="error" title="Cerrar" fab
                            absolute right>
                            <v-icon color="white">mdi-close</v-icon>
                        </v-btn>
                    </div>
                </div>
            </v-card-title>
            <v-card-text>
                <iframe type="application/pdf" id="printf" name="printf" frameborder="0"
                    :style="`overflow: hidden; height: 100%; width: 100%`" height="100%" width="100%" :src="url_formatted">
                </iframe>
                <!-- <PDFViewer :url="url_formatted" @click:close="closeForm()" id="printf" height="20rem" secondaryToolbar>
                </PDFViewer> -->
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapMutations, mapState } from "vuex";
export default {
    props: {
        height: { type: String, default: "32rem" },
    },
    data: () => ({
        showModal: false,
        url: null,
    }),
    computed: {
        ...mapState({
            fmtOptions: (state) => state.hosp.config.brazaleteFmtList,
            fmt: (state) => state.hosp.config.brazaleteFmt,
        }),
        fmtSelected: {
            get() {
                return this.fmt;
            },
            set(value) {
                this.$emit("change:fmt", value);
                this.SET_BRASALETE_FMT(value);
            },
        },
        url_formatted() {
            //check if contains ?
            if (this.url.indexOf("?") >= 0) {
                let qr = `&etapa=${this.fmtSelected}`
                return this.url + qr;
            }
            let qr = `?etapa=${this.fmtSelected}`
            return this.url + qr;
        },
    },
    methods: {
        ...mapMutations({
            SET_BRASALETE_FMT: "hosp/config/SET_BRASALETE_FMT",
        }),
        openModal(url) {
            this.url = url;
            this.showModal = true;
        },
        print() {
            window.frames["printf"].print();
            this.$emit("printed");
        },
    },
};
</script>

<style></style>

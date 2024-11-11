<template>
    <v-card elevation="0">
        <v-card-title class="p-0">
            <v-tabs centered next-icon="mdi-arrow-right-bold-box-outline" prev-icon="mdi-arrow-left-bold-box-outline"
                show-arrows v-model="tab" color="primary" icons-and-text>
                <v-tab href="#tab-1" dense>
                    <v-icon>mdi-information-outline</v-icon>
                    INFO
                </v-tab>
                <v-tab href="#tab-2" dense>
                    <v-icon>mdi-file-cabinet</v-icon>
                    ATENCIONES
                </v-tab>
            </v-tabs>
            <!-- <v-tooltip bottom v-if="tab == 'tab-2'">
                <template v-slot:activator="{ on, attrs }">
                    <v-btn v-bind="attrs" v-on="on" color="success" @click="$refs.uploadFile.open(id)" fab small dark top right absolute style="margin-top: 30px; margin-right: 10px">
                        <v-icon>mdi-cloud-upload-outline</v-icon>
                    </v-btn>
                </template>
                <span>SUBIR ARCHIVO</span>
            </v-tooltip> -->
        </v-card-title>
        <v-card-text>
            <v-tabs-items v-model="tab">
                <v-tab-item value="tab-1">
                    <!-- <div style="width: 100vw; height: 100vh;"> -->
                    <v-row>
                        <v-col cols="12" sm="12" md="4" lg="4" xl="4">
                            <HCIdentificacion ref="hcIdentRef"></HCIdentificacion>
                        </v-col>
                        <v-col v-if="ident" cols="12" sm="12" md="8" lg="8" xl="8">
                            <iframe v-if="ident" type="application/pdf" id="printf" name="printf" frameborder="0"
                                :style="`overflow: hidden; height: 100%; width: 100%`" height="100%" width="100%"
                                :src="url_formatted(ident)" eager>
                            </iframe>
                        </v-col>
                    </v-row>
                </v-tab-item>
                <v-tab-item value="tab-2">
                    <v-card>
                        <v-row>
                            <v-col cols="12" class="mt-2">
                                <v-text-field v-model="search" append-icon="mdi-magnify" label="Buscador" outlined dense
                                    hide-details="auto">
                                </v-text-field>
                            </v-col>
                            <v-col cols="12">
                                <v-data-table :headers="headers" :items="atenciones" disable-sort class="rounded elevation-2" :search="search" dense>
                                    <template #item.actions="{ item }">
                                        <v-btn fab x-small outlined color="success" title="Visualizar" @click="openPDF(item)">
                                            <v-icon small color="success"> mdi-eye </v-icon>
                                        </v-btn>
                                    </template>
                                </v-data-table>
                            </v-col>
                        </v-row>
                        <PDFDialog ref="pdfDialog"></PDFDialog>
                    </v-card>
                </v-tab-item>
            </v-tabs-items>
            <UploadFile ref="uploadFile"></UploadFile>
        </v-card-text>
    </v-card>
</template>

<script>
import HCIdentificacion from "@moduleArchivo/components/common/HCIdentificacion.vue";
import UploadFile from "./UploadFile.vue";
export default {
    props: {
        apiUrl: {
            type: String,
            default: "/archivoclinico/repositorio/antiguas",
        },
        id: {
            type: String / Number,
            default: null,
        },
    },
    components: {
        HCIdentificacion,
        UploadFile,
    },
    data: () => ({
        tab: 'tab-1',
        search: null,
        ident: new Object(),
        atenciones: [],
        menus: [
            { text: 'Info', icon: 'mdi-information-outline', value: "tab-1" },
            { text: 'Atenciones', icon: 'mdi-file-cabinet', value: "tab-2" },
        ],
        headers: [
            { text: 'Archivo', value: 'name' },
            { text: 'F. Actualización', value: 'date', 'width': '15rem', align: 'center' },
            { text: 'Acciones', value: 'actions', sortable: false, "width": "5rem", align: 'center' },
        ]
    }),
    mounted() {
        //next tick
        this.getRecords(this.id);
        this.$nextTick(() => {
            this.$refs.hcIdentRef.getPaciente(this.id);
        });
    },
    methods: {
        url_formatted(item) {
            return this.apiUrl + "/stream?file_dir=" + item.dir;
        },
        getRecords(name_dir) {
            axios.get(this.apiUrl + "/" + name_dir).then(({ data }) => {
                this.ident = data.ident;
                this.atenciones = data.data;
            });
        },
        openPDF(item) {
            let url = this.url_formatted(item);
            this.$refs.pdfDialog.openForm(url);
        },
    },
}
</script>

<style></style>

<template>
    <v-card elevation="0">
        <v-card-title>
            <v-tabs centered next-icon="mdi-arrow-right-bold-box-outline" prev-icon="mdi-arrow-left-bold-box-outline"
                show-arrows v-model="tab" color="primary" dense icons-and-text background-color="blue lighten-5">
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
        <v-card-text class="mt-0">
            <v-tabs-items v-model="tab">
                <v-tab-item value="tab-1">
                    <!-- <div style="width: 100vw; height: 100vh;"> -->
                    <v-row class="ma-0">
                        <v-col cols="12">
                            <HCIdentificacion ref="hcIdentRef"></HCIdentificacion>
                        </v-col>
                        <v-col v-if="ident" cols="12">
                            <v-btn v-if="!showPDF" 
                                color="primary" 
                                @click="showPDF = true"
                                block>
                                <v-icon left>mdi-file-pdf-box</v-icon>
                                Ver Documento PDF
                            </v-btn><!-- Contenedor del PDF que aparece al hacer clic -->
                            <div v-if="showPDF" style="position: relative; height: 50vh;">
                                <iframe 
                                    type="application/pdf" 
                                    frameborder="0"
                                    style="height: 100%; width: 100%;"
                                    :src="url_formatted(ident)" 
                                    eager>
                                </iframe>
                                
                                <!-- Botón para cerrar/mostrar de nuevo -->
                                <v-btn 
                                    dark fab x-small color="error"
                                    style="position: absolute; top: 16px; right: 16px;"
                                    @click="showPDF = false">
                                    <v-icon>mdi-close</v-icon>
                                </v-btn>
                            </div>
                        </v-col>
                    </v-row>
                </v-tab-item>
                <v-tab-item value="tab-2">
                    <!-- <v-card> -->
                        <v-row class="ma-0">
                            <v-col cols="12">
                                <v-text-field v-model="search" append-icon="mdi-magnify" label="Buscador" dense
                                    hide-details="auto" outlined clearable>
                                </v-text-field>
                            </v-col>
                            <v-col cols="12">
                                <v-data-table disable-sort class="elevation-2 rounded" :headers="headers" :items="atenciones" :search="search">
                                    <template #item.actions="{ item }">
                                        <v-btn title="Ver PDF" icon @click="openPDF(item)">
                                            <v-icon size="20" color="red"> mdi-file-pdf-box </v-icon>
                                        </v-btn>
                                    </template>
                                </v-data-table>
                            </v-col>
                        </v-row>
                        <PDFDialog ref="pdfDialog"></PDFDialog>
                    <!-- </v-card> -->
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
        showPDF: false,
        search: null,
        ident: new Object(),
        atenciones: [],
        menus: [
            { text: 'Info', icon: 'mdi-information-outline', value: "tab-1" },
            { text: 'Atenciones', icon: 'mdi-file-cabinet', value: "tab-2" },
        ],
        headers: [
            { text: 'Archivo', value: 'name', align: 'left' },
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

<template>
    <v-card elevation="0">
        <v-card-title>
            <v-tabs next-icon="mdi-arrow-right-bold-box-outline" prev-icon="mdi-arrow-left-bold-box-outline" show-arrows
                v-model="tab">
                <v-tab href="#tab-1">
                    INDENTIFICACIÓN
                </v-tab>
                <v-tab href="#tab-2">
                    ATENCIONES
                </v-tab>
            </v-tabs>
            <v-tabs-items v-model="tab">
                <v-tab-item value="tab-1">
                    <div style="width: 100vw; height: 100vh;">
                        <iframe type="application/pdf" id="printf" name="printf" frameborder="0"
                            :style="`overflow: hidden; height: 100%; width: 100%`" height="100%" width="100%"
                            :src="url_formatted(ident)" eager>
                        </iframe>
                    </div>
                </v-tab-item>
                <v-tab-item value="tab-2">
                    <v-card width="100vw">
                        <v-card-title>
                            <v-text-field v-model="search" append-icon="mdi-magnify" label="Buscador" single-line
                                hide-details></v-text-field>
                        </v-card-title>
                        <v-data-table :headers="headers" :items="atenciones" :search="search">
                            <template #item.actions="{ item }">
                                <v-btn fab x-small outlined color="success" title="Visualizar" @click="openPDF(item)">
                                    <v-icon x-small color="success"> mdi-eye </v-icon>
                                </v-btn>
                            </template>
                        </v-data-table>
                        <PDFDialog ref="pdfDialog"></PDFDialog>
                    </v-card>
                </v-tab-item>
            </v-tabs-items>
        </v-card-title>
    </v-card>
</template>

<script>
export default {
    props: {
        apiUrl: {
            type: String,
            default: "/archivoclinico/repositorio/informatizado",
        },
        id: {
            type: String,
            default: null,
        },
    },
    data: () => ({
        tab: 'tab-1',
        search: null,
        ident: new Object(),
        atenciones: [],
        headers: [
            { text: 'Archivo', value: 'name' },
            { text: 'F.Actualización', value: 'date', 'width': '15rem' },
            { text: '', value: 'actions', sortable: false, "width": "5rem" },
        ]
    }),
    mounted() {
        //next tick
        this.getRecords(this.id);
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

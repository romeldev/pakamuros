<template>
    <div>
        <v-btn icon class="hover-underline" title="HISTORIAL DE IMAGENOLOGÍA" @click="open()">
            <!-- <v-avatar size="28">
                <img src="/img/icon/radiografia.svg">
            </v-avatar> -->
            <v-icon size="26" color="#f0f8ff">mdi-folder-multiple-image</v-icon>
        </v-btn>

        <!-- <v-btn icon small @click="open()" title="Imagenes">
            <v-icon color="#f0f8ff">mdi-radiology-box-outline</v-icon>
        </v-btn> -->
        <v-dialog v-model="dialog" width="60rem" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
            <v-card :loading="form.busy">
                <v-card-title>
                    <v-icon left v-if="icon">{{ icon }}</v-icon>
                    {{ title }}
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small absolute right color="error" style="right: 20px;top: 16px;" @click="close()">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0"></v-divider>
                <v-card-text>
                    <!-- <v-skeleton-loader v-if="form.busy" type="list-item-three-line" :loading="form.busy" /> -->
                    <v-timeline v-if="items && items.length > 0" align-top dense class="ml-n10">
                        <v-timeline-item v-for="(patient, key) in items" :key="key" small color='teal lighten-3'>
                            <v-expansion-panels>
                                <v-expansion-panel class="ml-n5">
                                    <v-expansion-panel-header>
                                        <v-row>
                                            <v-col cols="12" sm="6">
                                                <strong>{{ patient.name }}</strong>
                                                ({{ patient.birth_date }})
                                            </v-col>
                                            <v-col cols="12" sm="6">
                                                <strong>N° DOC: {{ patient.id }}</strong>
                                                ({{ patient.sex == 'M' ? 'MASCULINO' : 'FEMENINO' }})
                                            </v-col>
                                        </v-row>
                                    </v-expansion-panel-header>
                                    <v-expansion-panel-content>
                                        <v-data-table :items="convert_into_array(patient.studies)" :headers="headers"
                                            dense show-select v-model="studies_select" :items-per-page="-1"
                                            item-key="hash" disable-sort disable-filtering disable-pagination
                                            hide-default-footer class="elevation-2 rounded">
                                            <template v-slot:item.datetime="{ item }">
                                                {{ item.datetime | moment('DD/MM/YYYY HH:mm A') }}
                                            </template>
                                            <template v-slot:item.file_paths="{ item }">
                                                <template v-if="item.loaded">
                                                    <template v-if="Array.isArray(item.file_paths)">
                                                        <v-btn icon small v-for="(file, i) in item.file_paths" :key="i"
                                                            @click="openReport(file)">
                                                            <v-icon color="error">mdi-file-pdf-box</v-icon>
                                                        </v-btn>
                                                    </template>
                                                </template>
                                                <template v-else>
                                                    <VueIcon icon="gif-servidor" left></VueIcon>
                                                    <!-- <v-progress-circular indeterminate color="amber" /> -->
                                                    <div v-show="false">{{ load_reports(item) }}</div>
                                                </template>
                                            </template>
                                        </v-data-table>
                                    </v-expansion-panel-content>
                                </v-expansion-panel>
                            </v-expansion-panels>
                        </v-timeline-item>
                    </v-timeline>
                    <v-alert v-else type="error" class="mt-6">
                        No hay datos de historial disponibles.
                    </v-alert>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn v-if="studies_select.length > 0" color="primary" @click="openImages()">
                        <v-icon left>mdi-eye</v-icon>Visualizar Imagenes</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </div>
</template>

<script>
import { mapState } from "vuex";
export default {
    props: {
        DocPaciente: { type: String, required: true },
    },
    data: () => ({
        icon: 'mdi-folder-multiple-image',
        title: 'HISTORIAL DE IMAGENOLOGÍA',
        dialog: false,
        items: new Array(),
        host: null,
        form: new Form({
            IdPaciente: null,
            Nombre: null,
        }),
        studies_select: [],
        headers: [
            { text: 'ID', value: 'id' },
            { text: 'MOD', value: 'modality' },
            { text: 'FECHA', value: 'datetime' },
            { text: 'DESCRIPCIÓN', value: 'description' },
            { text: 'REPORTE', value: 'file_paths' },
        ],
    }),
    mounted() {
        this.$store.dispatch('fetchMeta');
    },
    methods: {
        clear() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
            this.items = new Array();
            this.studies_select = [];
        },
        async open(nombre = null) {
            this.dialog = true;
            this.form.IdPaciente = this.DocPaciente;
            this.form.Nombre = nombre;
            this.fetchMeta();
        },
        close() {
            this.clear();
            this.dialog = false;
        },
        async fetchMeta() {
            try {
                this.form.busy = true;
                let params = {};
                params.service = "getEstudiosRealizados";
                params.params = { IdPaciente: this.form.IdPaciente };
                params.params.Nombre = this.form.Nombre;
                let { data } = await this.$fetchCommon('/imagenologia/common', params);
                this.items = data.data;
                this.host = data.host;
            } catch (error) {
                console.error(error);
                // this.$toast2('error', error)
            } finally {
                this.form.busy = false;
            }
        },
        async load_reports(study) {
            if (study.loaded || study.busy) return;
            try {
                study.busy = true;
                let params = {};
                params.service = "getReportesRealizados";
                params.params = { StudyHash: study.hash };
                let { data } = await this.$fetchCommon('/imagenologia/common', params);
                study.file_paths = data;
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                study.loaded = true;
                study.busy = false;
            }
        },
        openImages() {
            const now = Math.floor(Date.now() / 1000);
            let hash = this.studies_select.map((item) => item.hash);
            const payload = {
                array: hash,
                host: this.host,
            };
            let token = JSON.stringify(payload);
            token = btoa(unescape(encodeURIComponent(token)));
            window.open('/imagenologia/imagenes?token=' + token, '_blank');
        },
        openReport(file) {
            let url = "/imagenologia/common?service=showReport&hash=" + file;
            window.open(url, '_blank');
        },
        convert_into_array(data) {
            return Object.keys(data).map((key) => {
                let temp = data[key];
                temp.hash = key;
                return temp;
            }).sort((a, b) => {
                return new Date(b.datetime) - new Date(a.datetime);
            });
        }
    },
}
</script>

<style scoped>
tr:hover#item {
    cursor: pointer;
    background-color: #fdf7ec;
}
.hover-underline:hover {
    text-decoration: underline;
    text-decoration-color: #f0f8ff;
     text-decoration-thickness: 2px;
     text-underline-offset: 4px;
}
</style>

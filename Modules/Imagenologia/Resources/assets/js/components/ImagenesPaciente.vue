<template>
    <div>
        <v-btn icon class="mr-2" title="Historial Imagenologia" @click="open()" small>
            <v-avatar size="28">
                <img src="/img/icon/radiografia.svg">
            </v-avatar>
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
                    <v-btn icon @click="close()">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-card-text class="pt-3">
                    <v-skeleton-loader v-if="form.busy" type="list-item-three-line" :loading="form.busy" />
                    <v-timeline v-else align-top dense>
                        <v-timeline-item v-for="(patient, key) in items" :key="key" small color='teal lighten-3'>
                            <v-expansion-panels>
                                <v-expansion-panel>
                                    <v-expansion-panel-header>
                                        <v-row class="pt-1">
                                            <v-col cols="12" sm="6">
                                                <strong>{{ patient.name }}</strong>
                                                ({{ patient.birth_date }})
                                            </v-col>
                                            <v-col cols="12" sm="6">
                                                <strong>N°DOC: {{ patient.id }}</strong>
                                                ({{ patient.sex == 'M' ? 'MASCULINO' : 'FEMENINO' }})
                                            </v-col>
                                        </v-row>
                                    </v-expansion-panel-header>
                                    <v-expansion-panel-content>
                                        <v-data-table :items="convert_into_array(patient.studies)" :headers="headers"
                                            dense show-select v-model="studies_select" :items-per-page="-1"
                                            item-key="hash" disable-sort disable-filtering disable-pagination
                                            hide-default-footer>
                                            <template v-slot:item.datetime="{ item }">
                                                {{ item.datetime | moment('DD/MM/YYYY HH:mm A') }}
                                            </template>
                                            <template v-slot:item.file_paths="{ item }">
                                                <template v-if="Array.isArray(item.file_paths)">
                                                    <v-btn icon small v-for="(file, i) in item.file_paths" :key="i"
                                                        @click="openReport(file)">
                                                        <v-icon color="error">mdi-file-pdf-box</v-icon>
                                                    </v-btn>
                                                </template>
                                            </template>
                                        </v-data-table>
                                        <!-- <table class="table table-sm" style="font-size: .78rem" width="100%">
                                        <tbody>
                                            <tr class="text-center" style="background-color: #f1f1f1">
                                                <th>ID</th>
                                                <th>FECHA</th>
                                                <th>RESUMEN</th>
                                                <th></th>
                                            </tr>
                                            <tr v-for="(row, i) in patient.studies" style="font-size: .83rem"
                                                @click="clickItem(i)" :key="i" id="item">
                                                <td>{{ row.id }}</td>
                                                <td class="text-center">{{ row.datetime }}</td>
                                                <td class="text-center">{{ row.description }}</td>
                                                <td class="text-center">
                                                    <v-icon color="primary" @click="clickItem(i)">mdi-eye</v-icon>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table> -->
                                    </v-expansion-panel-content>
                                </v-expansion-panel>
                            </v-expansion-panels>
                        </v-timeline-item>
                    </v-timeline>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn v-if="studies_select.length > 0" color="primary" @click="openImages()">
                        Visualizar Imagenes</v-btn>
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
        icon: 'mdi-table',
        title: 'ESTUDIOS REALIZADOS',
        dialog: false,
        items: new Array(),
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
    computed: {
        // ...mapState({
        //     registro: state => state.enfermeria.kardex.form || {}
        // }),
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
                this.items = data;
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                this.form.busy = false;
            }
        },
        openImages() {
            const now = Math.floor(Date.now() / 1000);
            let hash = this.studies_select.map((item) => item.hash);
            const payload = {
                array: hash,
                host: "http://172.16.100.65:8181"
            };
            let token = JSON.stringify(payload);
            window.open('/imagenologia/imagenes?token=' + token, '_blank');
        },
        openReport(file) {
            let url = "http://172.16.100.65:8181/api/dicom/report/" + file;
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
</style>

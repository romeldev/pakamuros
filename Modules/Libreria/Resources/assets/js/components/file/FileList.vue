<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter :iconTag="icon" :iconColor="colorT" :textTag="title" @click:search="getData()"
                @click:clean="clearForm()" clearable :crud="$can(permissions, 'A')"
                @click:create="$emit('click:crud')">
                <template #body.append>
                    <v-col cols="12" md="6">
                        <v-autocomplete dense clearable v-model="form.EtiquetasIds" :items="meta.etiquetas" hide-details="auto"
                            label="Etiquetas" outlined :error-messages="form.errors.get('EtiquetasIds')" multiple
                            @change="getData()" @keydown.enter="getData()">
                            <template v-slot:selection="{ item, index }">
                                <v-chip label outlined color="primary" class="mt-1" small rounded>
                                    <!-- <v-icon left>mdi-label</v-icon> -->
                                    <span>{{ item.text }}</span>
                                    <v-icon right color="error" @click="rmTag(index)" small>mdi-close-circle</v-icon>
                                </v-chip>
                            </template>
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="10" md="4">
                            <v-text-field label="Nombre" v-model="form.Nombre" hide-details dense outlined
                                clearable @change="getData()" @keydown.enter="getData()">
                            </v-text-field>
                        </v-col>
                    <!-- <v-col cols="12" md="2">
                        <v-text-field label="Fecha Inicio" type="date" v-model="form.fechaInicio" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Fin" type="date" v-model="form.fechaFin" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-spacer></v-spacer>-->
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch queryActions
                :filters="form" @dblclick:row="verReporte($event)">
                <template #Etiquetas="{ item }">
                    <div v-if="item.Etiquetas.length > 0">
                        <v-chip v-for="(etiqueta, index) in item.Etiquetas" :key="index" color="info" dark rounded
                            class="mr-2 mt-1" small label>
                            <!-- <v-icon left small color="">mdi-label</v-icon> -->
                            {{ etiqueta }}
                        </v-chip>
                    </div>
                    <span v-else></span>
                </template>
                <template #actions="{ item }">
                    <CDataActionsDial :hiddeDelete="item.Enviado" @click="$emit('click:crud', $event, item)"
                        :permissions="permissions">
                        <template #body.append>
                            <v-list-item v-if="$can(permissions, 'C')" title="Oficio"
                                @click="verReporte(item)">
                                <v-icon small left class="warning--text">mdi-file-document</v-icon>
                                <v-list-item-title class="warning--text">Oficio</v-list-item-title>
                            </v-list-item>
                        </template>
                    </CDataActionsDial>
                </template>
            </CDataTable>
            <CPrintTicket ref="PrintTicket" />
            <PDFDialog ref="pdfDialog"></PDFDialog>
        </v-card-text>
    </v-card>
</template>

<script>
import moment from 'moment';
import { mapState, mapActions } from "vuex";
export default {
    components: {
    },
    data: () => ({
        apiUrl: "/libreria/file",
        title: "LIBRERÍA",
        icon: "mdi-library",
        colorT: "#585756",
        permissions: "Libreria",
        form: new Form({
            Nombre: null,
            EtiquetasIds: [],
            fechaInicio: moment().startOf('month').format('YYYY-MM-DD'),
            fechaFin: moment().format('YYYY-MM-DD'),
        }),
        meta: [],
        headers: [
            { text: 'Nombre', value: 'Nombre', "width": "30%" },
            { text: 'Etiquetas', value: 'Etiquetas', "width": "55%", align: 'center' },
            { text: 'F. Registro', value: 'FechaCreacion', "width": "14%", align: 'center' },
            { text: 'Acciones', value: 'actions', sortable: false, "width": "1%", align: 'center' },
        ],
    }),
    created() {
        this.getMeta();
    },
    methods: {
        clearForm() {
            this.form.reset();
            this.getData();
        },
        getData(reset = true) {
            this.$nextTick(() => {
                this.$refs.dataTable.getRecords(reset)
            });
        },
        verReporte(item) {
            let url = `${this.apiUrl}/${item.IdFile}?onlyview=1`;
            window.open(url, '_blank');
            // this.$refs.pdfDialog.openForm(url);
        },
        formato(item, formato = 'ticket') {
            let url = `${this.apiUrl}/${item.MovNumero}/${formato}`
            this.$refs.PrintTicket.open(url)
        },
        async getMeta() {
            try {
                let { data } = await this.$fetchCommon("/libreria/common", "metaFile");
                this.meta = data;
            } catch (error) {
                this.$toast2('error', error)
            }
        },
        rmTag(index) {
            this.form.EtiquetasIds.splice(index, 1);
        }
    },
};
</script>
<style scoped>
.fix-check-lbl>>>label {
    margin-bottom: 0px !important;
}
</style>

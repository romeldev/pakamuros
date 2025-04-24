<template>
    <v-card outlined elevation="0">
        <v-card-title>
            <v-row dense>
                <v-col cols="12" md="3">
                    <v-text-field label="ID Paciente" v-model="form.patient_id" hide-details="auto" dense outlined
                        clearable @keydown.enter="getData()" :loading="form.busy"
                        :error-messages="form.errors.get('patient_id')">
                    </v-text-field>
                </v-col>
                <v-col cols="12" md="3">
                    <v-text-field label="ID Estudio" v-model="form.study_id" hide-details="auto" dense outlined
                        clearable @keydown.enter="getData()" :loading="form.busy"
                        :error-messages="form.errors.get('study_id')">
                        >
                    </v-text-field>
                </v-col>
                <v-col cols="12" md="3">
                    <v-text-field label="UId Estudio" v-model="form.study_uid" hide-details="auto" dense outlined
                        clearable @keydown.enter="getData()" :loading="form.busy"
                        :error-messages="form.errors.get('study_uid')">
                        >
                    </v-text-field>
                </v-col>
                <v-col cols="12" md="3">
                    <v-text-field label="Modalidad Estudio" v-model="form.study_modality" hide-details="auto" dense
                        outlined clearable @keydown.enter="getData()" :loading="form.busy"
                        :error-messages="form.errors.get('study_modality')"> >
                    </v-text-field>
                </v-col>
                <v-col cols="12" sm="3">
                    <v-text-field outlined dense label="FECHA INICIAL ESTUDIO" hide-details="auto" :loading="form.busy"
                        v-model="form.date_init" type="date" @keyup.enter="getData()"></v-text-field>
                </v-col>
                <v-col cols="12" sm="3">
                    <v-text-field outlined dense label="FECHA FINAL ESTUDIO" hide-details="auto" :loading="form.busy"
                        v-model="form.date_end" type="date" @keyup.enter="getData()"></v-text-field>
                </v-col>
                <v-col v-if="haveChecked" cols="12" sm="3">
                    <v-btn color="primary" @click="openImages()">
                        <v-icon left>mdi-eye</v-icon>Visualizar Imagenes
                    </v-btn>
                </v-col>
            </v-row>
        </v-card-title>
        <v-card-text>
            <v-data-table :items="items" :headers="headers" dense show-select v-model="studies_select"
                :items-per-page="-1" item-key="hash" disable-filtering disable-pagination hide-default-footer
                class="elevation-2 rounded" sort-by="datetime" sort-desc>
                <template v-slot:item.datetime="{ item }">
                    {{ item.datetime | moment('DD/MM/YYYY HH:mm A') }}
                </template>
                <template v-slot:item.file_paths="{ item }">
                    <template v-if="item.loaded">
                        <template v-if="Array.isArray(item.file_paths)">
                            <v-btn icon small v-for="(file, i) in item.file_paths" :key="i" @click="openReport(file)">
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
            <!-- <table width="100%">
                <thead>
                    <tr>
                        <th width="5%"></th>
                        <th width="10%">Id Paciente</th>
                        <th width="15%">Paciente</th>
                        <th width="10%">F.Nacimiento</th>
                        <th width="10%">Modalidad</th>
                        <th width="10%">F.Estudio</th>
                        <th width="20%">Descripción de Estudio</th>
                        <th width="15%">Descripción Series</th>
                        <th width="5%"></th>
                    </tr>
                </thead>
                <tbody>
                    <template v-for="(patient, idx) in items">
                        <tr v-for="(study, si) in patient.studies" :key="si">
                            <td>
                                <v-checkbox dense class="custom-checkbox" v-model="study.checked" hide-details="auto">
                                </v-checkbox>
                            </td>
                            <td>{{ patient.id }}</td>
                            <td>
                                <v-avatar color="white" size="25" title="Femenino" v-if="patient.sex == 'F'">
                                    <v-icon dark color="pink">
                                        mdi-face-woman
                                    </v-icon>
                                </v-avatar>
                                <v-avatar color="white" size="25" title="Masculino" v-else>
                                    <v-icon dark color="blue">
                                        mdi-face-man
                                    </v-icon>
                                </v-avatar>
                                {{ patient.name }}
                            </td>
                            <td>{{ patient.birth_date }}</td>
                            <td>{{ study.modality }}</td>
                            <td>
                                {{ $moment(study.datetime, "YYYY-MM-DD HH:mm").format("DD-MM-YYYY") }}
                            </td>
                            <td>{{ study.description }}</td>
                            <td>{{Object.values(study.series).map((x) => x.description).join(", ")}}</td>
                            <td>
                                <template v-if="study.loaded">
                                    <template v-if="Array.isArray(study.file_paths)">
                                        <v-btn icon small v-for="(file, i) in study.file_paths" :key="i"
                                            @click="openReport(file)">
                                            <v-icon color="error">mdi-file-pdf-box</v-icon>
                                        </v-btn>
                                    </template>
                                </template>
                                <template v-else>
                                    <VueIcon icon="gif-servidor" left></VueIcon>
                                    <div v-show="false">{{ load_reports(study) }}</div>
                                </template>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table> -->
        </v-card-text>
    </v-card>
</template>

<script>
import moment from 'moment';
export default {
    data: () => ({
        permissions: 'LabPlantillas',
        title: "Pruebas de Laboratorio",
        icon: "mdi-test-tube",
        apiUrl: "/lab/plantilla/prueba",
        meta: {},
        items: [],
        studies_select: [],
        host: null,
        form: new Form({
            patient_id: null,
            study_id: null,
            study_uid: null,
            study_modality: null,
            date_init: moment().format("YYYY-MM-DD"),
            date_end: moment().format("YYYY-MM-DD"),
        }),
        headers: [
            { text: 'ID Paciente', value: 'patient_id' },
            { text: 'Paciente', value: 'patient_name' },
            { text: 'F.Nacimiento', value: 'patient_birth_date' },
            { text: 'Modalidad', value: 'modality' },
            { text: 'F.Estudio', value: 'datetime', sortable: true },
            { text: 'Descripción de Estudio', value: 'description' },
            { text: 'Descripción Series', value: 'series_description' },
            { text: 'Acciones', value: 'file_paths', sortable: false }
        ]
    }),
    computed: {
        haveChecked() {
            return this.studies_select.length > 0;
        },
    },
    methods: {
        convert_into_array(data) {
            return Object.keys(data).map((key) => {
                let temp = data[key];
                temp.hash = key;
                temp.loaded = false; // importante para reactividad
                temp.busy = false;   // también importante
                temp.checked = false;
                return temp;
            });
        },
        async getData() {
            try {
                this.form.busy = true;
                let params = {
                    service: "getEstudiosRealizados",
                    params: this.form.data()
                };
                let { data } = await this.$fetchCommon('/imagenologia/common', params);

                // Transformamos a un array plano de estudios con info del paciente embebida
                this.items = data.data.flatMap((patient) => {
                    return Object.keys(patient.studies).map((key) => {
                        const study = patient.studies[key];
                        return {
                            ...study,
                            hash: key,
                            loaded: false,
                            busy: false,
                            checked: false,
                            patient_id: patient.id,
                            patient_name: patient.name,
                            patient_sex: patient.sex,
                            patient_birth_date: patient.birth_date,
                        };
                    });
                });

                this.host = data.host;
            } catch (error) {
                console.error(error);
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
            let hash = this.studies_select.map((item) => item.hash);
            console.log(hash);
            const payload = {
                array: hash,
                host: this.host,
            };
            let token = JSON.stringify(payload);
            token = btoa(unescape(encodeURIComponent(token)));
            window.open('/imagenologia/imagenes?token=' + token, '_blank');
        },
        validateForm() {
            //debe tener al menos un filtro
            if (this.isNull(this.form.patient_id, true)
                && this.isNull(this.form.IdEstudio, true)
                && this.isNull(this.form.study_uid, true)
                && this.isNull(this.form.study_modality, true)) {
                this.form.errors.set('patient_id', 'Seleccione al menos un filtro');
                return false;
            }
            this.form.errors.clear();
            return true;
        }
    }

}
</script>

<style lang="css" scoped>
.custom-checkbox>>>.v-label {
    margin-bottom: 0 !important;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th,
td {
    padding: 4px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

tr:hover {
    background-color: #f5f5f5;
}

th {
    background-color: #f2f2f2;
    color: black;
}

th:first-child,
td:first-child {
    width: 50px;
}
</style>

<template>
    <v-card>
        <v-card-text>
            <template v-if="form.busy">
                <v-row>
                    <v-col class="text-center" cols="12">
                        <v-progress-circular v-if="form.busy" size="200" indeterminate
                            color="success"></v-progress-circular>
                    </v-col>
                </v-row>
            </template>
            <table width="100%" v-else>
                <tbody>
                    <tr v-for="(row, index) in form.Respuestas" :key="index" v-if="showQuestionBySex(row.tipo_sexo_id)">
                        <table width="100%">
                            <tr v-if="row.title">
                                <td colspan="2" class="border-bottom border-top">
                                    <b> {{ row.title }} </b>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    {{ row.pregunta }}
                                    <template v-if="row.tiene_repregunta && row.respuesta">
                                        <b>{{ row.repregunta }}</b>
                                    </template>
                                </td>
                                <template v-if="row.type == 'boolean'">
                                    <td width="10%">
                                        <v-switch v-model="row.respuesta" :label="row.respuesta ? 'SI' : 'NO'" dense
                                            hide-details="auto" class="custom-switch"
                                            style=" margin-top: 0px; padding-top: 0px;">
                                        </v-switch>
                                    </td>
                                </template>
                                <template v-if="row.type == 'date'">
                                    <td width="10%">
                                        <input type="date" v-model="row.respuesta" />
                                    </td>
                                </template>
                                <template v-if="row.type == 'number'">
                                    <td width="10%">
                                        <v-text-field dense hide-details type="number"
                                            v-model="row.respuesta"></v-text-field>
                                    </td>
                                </template>
                            </tr>
                            <template v-if="row.tiene_repregunta && row.respuesta">
                                <tr>
                                    <td colspan="2">
                                        <RepreguntaForm v-model="form.Respuestas[index]" :IdTipoSexo="form.IdTipoSexo" />
                                        {{
                                            row.respuestasRePregunta
                                                .map(function (item) {
                                                    return item["respuesta"];
                                                })
                                                .toString()
                                        }}
                                    </td>
                                </tr>
                            </template>
                        </table>
                    </tr>
                </tbody>
            </table>
        </v-card-text>
        <!-- <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn color="primary" outlined @click="save()" v-if="altered"> GUARDAR CUESTIONARIO</v-btn>
        </v-card-actions> -->
    </v-card>
</template>

<script>
export default {
    props: {
        idSolicitud: { type: Number / String, require: true },
        action: { type: String, default: "create", },
        readonly: { type: Boolean, default: false, },
    },
    components: {
        RepreguntaForm: () => import("./RepreguntaForm.vue"),
    },
    data: () => ({
        url: "/bancosangre/donacion/cuestionario-examinador",
        original: null,
        meta: [],
        form: new Form({
            SolicitudId: null,
            IdTipoSexo: null,
            Respuestas: [],
        })
    }),
    computed: {
        altered() {
            return this.original != JSON.stringify(this.form.data());
        }
    },
    watch: {
        idSolicitud(val) {
            this.form.SolicitudId = val;
            // this.$nextTick(() => {
            //     this.loadData();
            // });
        }
    },
    mounted() {
        this.form.SolicitudId = this.idSolicitud;
        this.resetAltered();
        this.loadData();
    },
    methods: {
        resetAltered() {
            this.original = JSON.stringify(this.form.data());
        },
        cleanForm() {
            this.form.clear();
            this.form.reset();
            this.form.Respuestas = this.meta.preguntas;
            this.resetAltered();
        },
        async loadData() {
            await this.getMeta();
            await this.find();
            if (this.form.Respuestas.length != 0) return;
            this.form.Respuestas = this.meta.preguntas;
        },
        async find() {
            if (this.isNull(this.idSolicitud)) return;
            try {
                let { data } = await this.form.get(`${this.url}/${this.idSolicitud}`);
                this.form.fill(data);
                this.resetAltered();
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        async getMeta() {
            if (this.meta.length != 0) return;
            try {
                this.form.busy = true;
                const params = { service: 'getMetaCRUDCuestEntrev' };
                const { data } = await this.form.get(`/bancosangre/common`, { params });
                this.meta = data;
            } catch (error) {
                this.$toast2("error", error);
            } finally {
                this.form.busy = false;
            }
        },
        async save() {
            try {
                this.form.busy = true;
                let url = this.url;
                let method = this.action == "create" ? "post" : "put";
                if (method == "put") {
                    url += `/${this.idSolicitud}`;
                }
                this.form.SolicitudId = this.idSolicitud;
                let { data } = await this.form.submit(method, url);
                this.form.fill(data);
                this.resetAltered();
                this.$toast2("success", "Cuestionario guardado");
            } catch (error) {
                this.$toast2("error", error);
            } finally {
                this.form.busy = false;
            }
        },
        showQuestionBySex(tipoSexoId) {
            if (!tipoSexoId) return true;
            return tipoSexoId == this.form.IdTipoSexo;
        },
    }

}
</script>

<style scoped>
td {
    color: black;
    font-family: Helvetica, Arial, sans-serif;
}

.custom-switch>>>.v-input--selection-controls__ripple {
    margin: 0px !important;
}

.custom-switch>>>.v-label {
    margin: 0px !important;
}

tr:hover {
    background-color: #90CAF9;
}
</style>

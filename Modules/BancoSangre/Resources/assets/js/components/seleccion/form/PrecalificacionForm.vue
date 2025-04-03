<template>
    <v-card>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" sm="6" md="6">
                    <v-select dense outlined :loading="form.busy" v-model="form.PrecalificacionId"
                        :items="meta.precalificaciones" label="PRECALIFICACIÓN" hide-details="auto"
                        :error-messages="form.errors.get('PrecalificacionId')" :readonly="readonly" @change="changePreCal">
                    </v-select>
                </v-col>
                <template v-if="form.PrecalificacionId == 3">
                    <v-col cols="6" sm="6" md="6">
                        <v-select dense outlined :loading="form.busy" v-model="form.PermanenciaId"
                            :items="meta.permanencias" label="PERMANENCIA" hide-details="auto" @change="clcFechaHabili()"
                            :error-messages="form.errors.get('PermanenciaId')" :readonly="readonly">
                        </v-select>
                    </v-col>
                    <v-col cols="6" sm="6" md="6">
                        <v-text-field dense outlined :loading="form.busy" v-model="form.Tiempo" label="TIEMPO" clearable
                            hide-details="auto" :error-messages="form.errors.get('Tiempo')" v-mask="'###'"
                            v-on:keyup="clcFechaHabili()" :readonly="readonly">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6" md="6">
                        <v-text-field dense outlined :loading="form.busy" v-model="form.FechaHabilitacion"
                            label="FECHA QUE PUEDE RETOMAR" clearable hide-details="auto"
                            :error-messages="form.errors.get('FechaHabilitacion')" type="date" :readonly="readonly">
                        </v-text-field>
                    </v-col>
                </template>
                <v-col cols="12" v-if="![1, 2].includes(form.PrecalificacionId)">
                    <v-textarea dense outlined hide-details="auto" rows="3" label="MOTIVOS" v-model="form.Motivo"
                        :error-messages="form.errors.get('Motivo')">
                    </v-textarea>
                </v-col>
                <v-col cols="12" sm="6" md="6" v-if="form.PrecalificacionId == 2">
                    <v-text-field dense outlined :loading="form.busy" v-model="form.CodigoDonante" label="CODIGO DONANTE"
                        clearable hide-details="auto" :error-messages="form.errors.get('CodigoDonante')" v-mask="'##########'"
                        :readonly="readonly">
                    </v-text-field>
                </v-col>
            </v-row>
        </v-card-text>
        <!-- <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn color="primary" outlined @click="save()" v-if="isNull(form.id) || altered"> GUARDAR
                PRECALIFICACIÓN</v-btn>
        </v-card-actions> -->
    </v-card>
</template>

<script>
export default {
    name: "PrecalificacionForm",
    props: {
        idSolicitud: { type: Number / String, require: true },
        value: { type: Number / String, default: null },
        action: { type: String, default: "create", },
        readonly: { type: Boolean, default: false, },
    },
    data: () => ({
        url: "/bancosangre/donacion/precalificacion",
        original: null,
        meta: [],
        form: new Form({
            id: null,
            PrecalificacionId: 1,
            SolicitudId: null,
            Tiempo: null,
            PermanenciaId: 3,
            FechaHabilitacion: null,
            Motivo: null,
            CodigoDonante: null,
        })
    }),
    computed: {
        valueCmp: {
            get() {
                return this.value;
            },
            set(val) {
                this.$emit('input', val);
            }
        },
        altered() {
            return this.original != JSON.stringify(this.form.data());
        }
    },
    watch: {
        "form.id": {
            handler(val) {
                this.valueCmp = val;
            },
            deep: true
        },
        value(val) {
            this.form.id = val;
            // this.$nextTick(() => {
            //     this.find();
            // });
        }
    },
    mounted() {
        this.getMeta();
        this.form.SolicitudId = this.idSolicitud;
        this.resetAltered();
        this.find();
    },
    methods: {
        resetAltered() {
            this.original = JSON.stringify(this.form.data());
        },
        cleanForm() {
            this.form.clear();
            this.form.reset();
            this.resetAltered();
        },
        changePreCal() {
            this.form.PermanenciaId = 3;
            this.form.Tiempo = null;
            this.form.FechaHabilitacion = null;
            this.form.Motivo = null;
        },
        async find() {
            console.log('find precalificacion', this.value)
            if (this.isNull(this.value)) return;
            try {
                let { data } = await this.form.get(`${this.url}/${this.value}`);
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
                const params = { service: 'getMetaCRUDPrecalificacion' };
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
                let method = this.form.id ? 'put' : 'post';
                if (method == 'put') {
                    url += `/${this.form.id}`;
                }
                this.form.SolicitudId = this.idSolicitud;
                let { data } = await this.form.submit(method, url);
                this.$emit('submit', data);
                this.form.fill(data);
                this.resetAltered();
                this.$toast2('success', 'Precalificación guardada');
            } catch (error) {
                this.$toast2("error", error);
            } finally {
                this.form.busy = false;
            }
        },
        clcFechaHabili() {
            let dateincrement = "days";
            if (!this.form.Tiempo) return;
            switch (this.form.PermanenciaId) {
                case 1:
                    dateincrement = "years";
                    break;
                case 2:
                    dateincrement = "months";
                    break;
                default:
                    dateincrement = "days";
                    break;
            }
            this.form.FechaHabilitacion = Moment()
                .add(this.form.Tiempo, dateincrement)
                .format("YYYY-MM-DD");
        },
    }

}
</script>

<style></style>

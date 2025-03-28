<template>
    <v-card>
        <v-card-text>
            <v-row dense>
                <v-col cols="12">
                    <v-autocomplete :loading="form.busy" dense outlined v-model="form.EspecialistaId"
                        :items="meta.especialistas" label="Especialista" hide-details="auto" :readonly="readonly"
                        :error-messages="form.errors.get('EspecialistaId')">
                    </v-autocomplete>
                </v-col>
                <v-col cols="6" sm="4" md="3">
                    <v-text-field dense outlined :loading="form.busy" v-model="form.Peso" label="Peso (Kgrs)" clearable
                        hide-details="auto" :error-messages="form.errors.get('Peso')" :readonly="readonly">
                    </v-text-field>
                </v-col>
                <v-col cols="6" sm="4" md="3">
                    <v-text-field dense outlined :loading="form.busy" v-model="form.Talla" label="Talla (Mt.)" clearable
                        hide-details="auto" :error-messages="form.errors.get('Talla')" :readonly="readonly">
                    </v-text-field>
                </v-col>
                <v-col cols="6" sm="4" md="3">
                    <v-text-field dense outlined :loading="form.busy" v-model="form.PresionSistolica"
                        label="Pres. Art. Sisto.(mmHg)" clearable hide-details="auto"
                        :error-messages="form.errors.get('PresionSistolica')" :readonly="readonly">
                    </v-text-field>
                </v-col>
                <v-col cols="6" sm="4" md="3">
                    <v-text-field dense outlined :loading="form.busy" v-model="form.PresionDiastolica"
                        label="Pres. Art. Diasto.(mmHg)" clearable hide-details="auto"
                        :error-messages="form.errors.get('PresionDiastolica')" :readonly="readonly">
                    </v-text-field>
                </v-col>
                <v-col cols="6" sm="4" md="3">
                    <v-text-field dense outlined :loading="form.busy" v-model="form.Temperatura" label="Temperatura"
                        clearable hide-details="auto" :error-messages="form.errors.get('Temperatura')" :readonly="readonly">
                    </v-text-field>
                </v-col>
                <v-col cols="6" sm="4" md="3">
                    <v-text-field dense outlined :loading="form.busy" v-model="form.FrecCardiaca"
                        label="Frec. Card. (I/min)" clearable hide-details="auto"
                        :error-messages="form.errors.get('FrecCardiaca')" :readonly="readonly">
                    </v-text-field>
                </v-col>
                <v-col cols="6" sm="6" md="3">
                    <v-select dense outlined :loading="form.busy" v-model="form.AccesVenosoId" :items="meta.accesos_venosos"
                        label="Acceso Venoso" hide-details="auto" :error-messages="form.errors.get('AccesVenosoId')"
                        :readonly="readonly">
                    </v-select>
                </v-col>
                <v-col cols="6" sm="6" md="3">
                    <v-select dense outlined :loading="form.busy" v-model="form.EstadoExamenFisicoId"
                        :items="meta.estados_examen" label="Estado Examen" hide-details="auto"
                        :error-messages="form.errors.get('EstadoExamenFisicoId')" :readonly="readonly">
                    </v-select>
                </v-col>
                <v-col cols="12">
                    <v-textarea dense outlined hide-details="auto" rows="3" auto-grow label="Observaciones" v-model="form.Observacion"
                        :error-messages="form.errors.get('Observacion')">
                    </v-textarea>
                </v-col>
            </v-row>
        </v-card-text>
        <!-- <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn color="primary" outlined @click="save()" v-if="isNull(form.id) || altered"> GUARDAR EXAMEN Fisico</v-btn>
        </v-card-actions> -->
    </v-card>
</template>

<script>
export default {
    props: {
        idSolicitud: { type: Number / String, require: true },
        value: { type: Number / String, default: null },
        action: { type: String, default: "create", },
        readonly: { type: Boolean, default: false, },
    },
    data: () => ({
        name: "ExamenFisicoForm",
        url: "/bancosangre/donacion/examen-fisico",
        original: null,
        meta: [],
        form: new Form({
            id: null,
            SolicitudId: null,
            EspecialistaId: null,
            Peso: null,
            Talla: null,
            PresionSistolica: null,
            PresionDiastolica: null,
            FrecCardiaca: null,
            Temperatura: null,
            AccesVenosoId: null,
            //
            EstadoExamenFisicoId: null,
            Observacion: null,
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
        this.original = JSON.stringify(this.form.data());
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
        async find() {
            console.log('find examen fisico', this.value)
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
                const params = { service: 'getMetaCRUDExamenFisico' };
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
                this.$toast2('success', 'Examen Fisico Guardado');
            } catch (error) {
                this.$toast2("error", error);
            } finally {
                this.form.busy = false;
            }
        },
    }

}
</script>

<style></style>

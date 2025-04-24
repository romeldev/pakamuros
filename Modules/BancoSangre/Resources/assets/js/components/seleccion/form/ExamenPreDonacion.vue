<template>
    <v-card>
        <v-card-text>
            <v-row dense>
                <v-col cols="12">
                    <v-autocomplete :loading="form.busy" dense outlined v-model="form.TomoPruebaId"
                        :items="meta.especialistas" label="Especialista Toma Prueba" hide-details="auto"
                        :readonly="readonly" :error-messages="form.errors.get('TomoPruebaId')">
                    </v-autocomplete>
                </v-col>
                <v-col cols="6" sm="4" md="3">
                    <v-text-field dense outlined :loading="form.busy" v-model="form.GrupoSanguineo" label="Grupo Sanguineo"
                        clearable hide-details="auto" :error-messages="form.errors.get('GrupoSanguineo')"
                        :readonly="readonly">
                    </v-text-field>
                </v-col>
                <v-col cols="6" sm="4" md="3">
                    <v-text-field dense outlined :loading="form.busy" v-model="form.FactorRh" label="Factor RH" clearable
                        hide-details="auto" :error-messages="form.errors.get('FactorRh')" :readonly="readonly">
                    </v-text-field>
                </v-col>
                <v-col cols="6" sm="4" md="3">
                    <v-text-field dense outlined :loading="form.busy" v-model="form.Titulacion" label="Titulacion" clearable
                        hide-details="auto" :error-messages="form.errors.get('Titulacion')" :readonly="readonly">
                    </v-text-field>
                </v-col>
                <v-col cols="6" sm="4" md="3">
                    <v-text-field dense outlined :loading="form.busy" v-model="form.Score" label="Score" clearable
                        hide-details="auto" :error-messages="form.errors.get('Score')" :readonly="readonly">
                    </v-text-field>
                </v-col>
                <v-col cols="6" sm="4" md="3">
                    <v-text-field dense outlined :loading="form.busy" v-model="form.Plaquetas" label="Plaquetas" clearable v-mask="'########'"
                        hide-details="auto" :error-messages="form.errors.get('Plaquetas')" :readonly="readonly">
                    </v-text-field>
                </v-col>
                <v-col cols="6" sm="4" md="3">
                    <v-select dense outlined :loading="form.busy" v-model="form.Fenotipo" :items="meta.fenotipos"
                        label="Fenotipo" hide-details="auto" :error-messages="form.errors.get('Fenotipo')"
                        :readonly="readonly">
                    </v-select>
                </v-col>
                <v-col cols="6" sm="4" md="3">
                    <v-text-field dense outlined :loading="form.busy" v-model="form.Hemoglobina" label="Hemoglobina"
                        clearable hide-details="auto" :error-messages="form.errors.get('Hemoglobina')" :readonly="readonly">
                    </v-text-field>
                </v-col>
                <v-col cols="6" sm="4" md="3">
                    <v-text-field dense outlined :loading="form.busy" v-model="form.Hematocrito" label="Hematocrito"
                        clearable hide-details="auto" :error-messages="form.errors.get('Hematocrito')" :readonly="readonly">
                    </v-text-field>
                </v-col>
                <v-col cols="12" sm="4" md="3">
                    <v-select dense outlined :loading="form.busy" v-model="form.AccesVenosoId" :items="meta.accesos_venosos"
                        label="Acceso Venoso" hide-details="auto" :error-messages="form.errors.get('AccesVenosoId')"
                        :readonly="readonly">
                    </v-select>
                </v-col>
                <v-col cols="12" sm="12" md="9">
                    <v-autocomplete :loading="form.busy" dense outlined v-model="form.ValidoPruebaId"
                        :items="meta.especialistas" label="Especialista Valida Prueba" hide-details="auto"
                        :readonly="readonly" :error-messages="form.errors.get('ValidoPruebaId')">
                    </v-autocomplete>
                </v-col>
                <v-col cols="3" sm="4" md="2">
                    <v-switch class="custom-checkbox" hide-details="auto" v-model="form.Diferido" inset dense label="DIFERIDO" :readonly="readonly"
                        @change="form.MotivoDiferido = null"></v-switch>
                </v-col>
                <v-col cols="9" sm="8" md="10" v-if="form.Diferido">
                    <v-textarea dense outlined hide-details="auto" rows="2" auto-grow label="MOTIVOS DIFERIDO"
                        v-model="form.MotivoDiferido" :error-messages="form.errors.get('MotivoDiferido')">
                    </v-textarea>
                </v-col>
            </v-row>
        </v-card-text>
        <!-- <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn color="primary" outlined @click="save()" v-if="isNull(form.id) || altered"> GUARDAR PRUEBAS</v-btn>
        </v-card-actions> -->
    </v-card>
</template>

<script>
export default {
    name: "ExamenPreDonacion",
    props: {
        idSolicitud: { type: Number / String, require: true },
        value: { type: Number / String, default: null },
        action: { type: String, default: "create", },
        readonly: { type: Boolean, default: false, },
    },
    data: () => ({
        url: "/bancosangre/donacion/examen-predonacion",
        original: null,
        meta: [],
        form: new Form({
            id: null,
            GrupoSanguineo: null,
            SolicitudId: null,
            TomoPruebaId: null,
            ValidoPruebaId: null,
            FactorRh: null,
            Titulacion: null,
            Score: null,
            Hemoglobina: null,
            Hematocrito: null,
            FenotipoId: null,
            Plaquetas: null,
            //Other model
            AccesVenosoId: null,
            Diferido: false,
            MotivoDiferido: null,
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
            // console.log(this.original);
            // console.log(JSON.stringify(this.form.data()));
            // console.log(this.original != JSON.stringify(this.form.data()));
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
        async find() {
            console.log('find examen predonacion', this.value)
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
                const params = { service: 'getMetaCRUDExamenPreDon' };
                const { data } = await this.form.get(`/bancosangre/common`, { params });
                this.meta = data;
            } catch (error) {
                Toastr.error(params.service);
            }
        },
        async save() {
            try {
                let url = this.url;
                let method = this.form.id ? 'put' : 'post';
                if (method == 'put') {
                    url += `/${this.form.id}`;
                }
                this.form.SolicitudId = this.idSolicitud;
                let { data } = await this.form.submit(method, url);
                this.$emit('submit', data)
                this.form.fill(data);
                this.resetAltered();
                this.$toast2('success', 'Examen Predonacion Guardado');
            } catch (error) {
                this.$toast2("error", error);
            }
        },
    }

}
</script>

<style scoped>
  .custom-checkbox >>> .v-label {
      margin-bottom: 0 !important;
  }
</style>

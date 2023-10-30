<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-spacer></v-spacer>
            <v-btn class="primary" small @click="onSubmit()"> Guardar </v-btn>
        </v-card-subtitle>
        <v-card-text>
            <v-row class="pt-5">
                <v-col cols="12" sm="6" md="4">
                    <v-checkbox
                    dense
                    outlined
                    label="Tiene Ecografía"
                    v-model="form.TieneEcografia"
                    hide-details="auto"
                    :error="form.errors.has('TieneEcografia')"
                    :error-messages="form.errors.get('TieneEcografia')"
                    :readonly="readonly"
                    @change="changeTieneEcografia"
                    ></v-checkbox>
                </v-col>
                <v-col cols="12" sm="6" md="4">
                    <v-text-field
                    dense
                    outlined
                    type="date"
                    label="Eco. Fecha"
                    v-model="form.FechaEcografica"
                    hide-details="auto"
                    :error="form.errors.has('FechaEcografica')"
                    :error-messages="form.errors.get('FechaEcografica')"
                    :readonly="readonly"
                    :disabled="!form.TieneEcografia"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6" md="2">
                    <v-select
                    dense
                    outlined
                    :items="Array.from({ length: 42 }, (_, index) => index + 1)"
                    label="Eco. Sem"
                    v-model="form.EcoCantSemanas"
                    hide-details="auto"
                    :error="form.errors.has('EcoCantSemanas')"
                    :error-messages="form.errors.get('EcoCantSemanas')"
                    :readonly="readonly"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="6" md="2">
                    <v-select
                    dense
                    outlined
                    :items="Array.from({ length: 6 }, (_, index) => index)"
                    label="Eco. Dias"
                    v-model="form.EcoCantDias"
                    hide-details="auto"
                    :error="form.errors.has('EcoCantDias')"
                    :error-messages="form.errors.get('EcoCantDias')"
                    :readonly="readonly"
                    ></v-select>
                </v-col>

                <v-col cols="12" sm="6" md="4">
                    <v-text-field
                    dense
                    outlined
                    type="date"
                    label="FUM"
                    v-model="form.Fum"
                    hide-details="auto"
                    :error="form.errors.has('Fum')"
                    :error-messages="form.errors.get('Fum')"
                    :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6" md="4">
                    <v-select
                    dense
                    outlined
                    :items="tiposCalculoFpp"
                    label="Calculo FPP"
                    v-model="form.FppCalculo"
                    hide-details="auto"
                    :error="form.errors.has('FppCalculo')"
                    :error-messages="form.errors.get('FppCalculo')"
                    :readonly="readonly"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="6" md="4">
                    <v-text-field
                    dense
                    outlined
                    type="date"
                    label="FPP"
                    :value="_fpp"
                    hide-details="auto"
                    :error="form.errors.has('Fpp')"
                    :error-messages="form.errors.get('Fpp')"
                    :readonly="readonly"
                    disabled
                    ></v-text-field>
                </v-col>

                <v-col cols="12" sm="6" md="4">
                    <v-checkbox
                    dense
                    outlined
                    label="Embarazo Gemelar"
                    v-model="form.EmbarazoGemelar"
                    hide-details="auto"
                    :error="form.errors.has('EmbarazoGemelar')"
                    :error-messages="form.errors.get('EmbarazoGemelar')"
                    :readonly="readonly"
                    @change="changeEmbarazoGemelar"
                    ></v-checkbox>
                </v-col>
                <v-col cols="12" sm="6" md="4">
                    <v-text-field
                    dense
                    outlined
                    label="N° Gemelar"
                    v-model="form.EmbarazoGemelarCant"
                    hide-details="auto"
                    :error="form.errors.has('EmbarazoGemelarCant')"
                    :error-messages="form.errors.get('EmbarazoGemelarCant')"
                    :readonly="readonly"
                    :disabled="!form.EmbarazoGemelar"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6" md="4">
                    <v-text-field
                    dense
                    outlined
                    label="Peso Preg."
                    v-model="form.PesoPreGestacional"
                    hide-details="auto"
                    :error="form.errors.has('PesoPreGestacional')"
                    :error-messages="form.errors.get('PesoPreGestacional')"
                    :readonly="readonly"
                    suffix="Kg"
                    ></v-text-field>
                </v-col>

                <v-col cols="12" sm="6" md="3">
                    <v-text-field
                    dense
                    outlined
                    label="N° Partos"
                    v-model="form.NroPartos"
                    hide-details="auto"
                    :error="form.errors.has('NroPartos')"
                    :error-messages="form.errors.get('NroPartos')"
                    :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6" md="3">
                    <v-text-field
                    dense
                    outlined
                    label="N° Partos Pretermino"
                    v-model="form.NroPartosPretermino"
                    hide-details="auto"
                    :error="form.errors.has('NroPartosPretermino')"
                    :error-messages="form.errors.get('NroPartosPretermino')"
                    :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6" md="3">
                    <v-text-field
                    dense
                    outlined
                    label="N° Aborto"
                    v-model="form.NroAborto"
                    hide-details="auto"
                    :error="form.errors.has('NroAborto')"
                    :error-messages="form.errors.get('NroAborto')"
                    :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6" md="3">
                    <v-text-field
                    dense
                    outlined
                    label="N° Hijos Vivos"
                    v-model="form.NroHijosVivos"
                    hide-details="auto"
                    :error="form.errors.has('NroHijosVivos')"
                    :error-messages="form.errors.get('NroHijosVivos')"
                    :readonly="readonly"
                    ></v-text-field>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
  </template>
  
  <script>
  export default {
    props: {
      IdAtencion: {
        type: Number,
        default: null,
      },
    },
  
    data() {
        return {
            icon: "mdi-file-document-edit-outline",
            title: "PRIMERA ENTREVISTA",
            apiResource: "/externa/atenciones-maternas",
    
            form: new Form({
                IdAtencionMaterna: null,
                IdAtencion: null,
                TieneEcografia: false,
                EcoCantSemanas: null,
                EcoCantDias: null,
                FechaEcografica: null,
                Fum: null,
                Fpp: null,
                FppCalculo: null,
        
                EmbarazoGemelar: false,
                EmbarazoGemelarCant: null,
                PesoPreGestacional: null,
                NroPartos: null,
                NroPartosPretermino: null,
                NroAbortos: null,
                NroHijosVivos: null,
            }),
    
            tiposCalculoFpp: [
                { value: "fur", text: "Por FUM" },
                { value: "eco", text: "Por ECO" },
            ],
        };
    },
  
    computed: {
        readonly() {
            return false;
        },
    
        _fpp() {
            if (this.form.FppCalculo == "fum" && this.form.Fum) {
                const fum = this.$moment(this.form.Fum);
                return fum.add(280, "days").format("YYYY-MM-DD");
            } else if (this.form.FppCalculo == "eco" && this.form.EcoCantSemanas && this.form.EcoCantDias) {
                return FechaEcografica.add(this.form.EcoCantSemanas, "weeks")
                .add(this.form.EcoCantDias, "days")
                .format("YYYY-MM-DD");
            }
        },
    },

    methods: {
        changeTieneEcografia() {
            if (!this.form.TieneEcografia) {
            this.form.EcoCantSemanas = null;
            this.form.EcoCantDias = null;
            this.form.FechaEcografica = null;
            }
        },
    
        changeEmbarazoGemelar() {
            if (!this.form.EmbarazoGemelar) {
            this.form.EmbarazoGemelarCant = null;
            }
        },
    
        async onSubmit() {
            if (this.form.IdAtencionMaterna == null) {
            this.form.IdAtencion = this.IdAtencion;
            }
    
            try {
                this.saving = true;
                this.form.clear();
        
                const method = this.form.IdAtencionMaterna ? "PUT" : "POST";
                const url = method == "POST"
                    ? `${this.apiResource}`
                    : `${this.apiResource}/${this.form.IdEntrevista}`;
                const { data } = await this.form.submit(method, url);
                // return
                if (this.action == "create") {
                    this.$toast("success", "datos guardados!");
                    this.$emit("submited", { action: this.action, item: data.data });
                } else if (this.action == "edit") {
                    this.$toast("success", "datos editados!");
                    this.$emit("submited", { action: this.action, item: data.data });
                } else if (this.action == "delete") {
                    this.$toast("info", "datos eliminada!");
                    this.$emit("submited", { action: this.action, item: data.data });
                }
                this.close();
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.saving = false;
            }
        },
    },
  };
  </script>
  
  <style>
  </style>
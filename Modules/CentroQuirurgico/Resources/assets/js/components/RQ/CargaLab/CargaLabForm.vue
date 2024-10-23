<template>
    <v-dialog v-model="dialog" scrollable persistent max-width="50rem" :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card>
            <v-card-title>
                <span>
                    <v-icon left> {{ icon }} </v-icon> {{ title }}
                </span>
                <v-spacer></v-spacer>
                <v-btn elevation="0" x-small @click="close()" :disabled="form.busy" color="error" title="Cerrar" fab
                    absolute right>
                    <v-icon color="white">mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <hr class="my-0" />
            <v-card-text>
                <v-row dense class="mt-2">
                    <v-col cols="12">
                        <v-autocomplete dense outlined label="CAMPO LABORATORIO" :items="meta['CamposLab']" clearable
                            v-model="form.Campo" hide-details="auto" :error-messages="form.errors.get('Campo')"
                            :readonly="readonly">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="6">
                        <v-autocomplete dense outlined label="EXAMEN PLANTILLA" :items="_examenes" clearable
                            v-model="form.IdExamenPlantilla" hide-details="auto" @change="getPruebas()"
                            :error-messages="form.errors.get('IdExamenPlantilla')" :readonly="readonly">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="6">
                        <v-autocomplete dense outlined label="PRUEBA PLANTILLA" :items="_pruebas" clearable
                            :disabled="!form.IdExamenPlantilla" v-model="form.CodigoInternoPrueba" hide-details="auto"
                            :error-messages="form.errors.get('CodigoInternoPrueba')" :readonly="readonly">
                        </v-autocomplete>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn elevation="0" @click="submit" :disabled="form.busy" color="primary">
                    {{ text_btn }}
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapActions, mapState } from "vuex";
import moment from "moment";
export default {
    data: () => ({
        title: "FORMULARIO CARGA LABORATORIO",
        dialog: false,
        action: "create",
        apiUrl: "/cqx/rq/carga-lab",
        srv_id: null,
        meta: [],
        form: new Form({
            id: null,
            Campo: null,
            IdExamenPlantilla: null,
            CodigoInternoPrueba: null,
        }),
    }),
    computed: {
        readonly() {
            return this.action === "read";
        },
        isCreate() {
            return this.action === "create";
        },
        icon() {
            return this.action === "create" ? "mdi-file-plus" : "mdi-pencil";
        },
        text_btn() {
            switch (this.action) {
                case "create":
                    return "Crear";
                case "edit":
                    return "Editar";
                case "delete":
                    return "Eliminar";
                default:
                    return "Guardar";
            }
        },
        _examenes() {
            if (!this.meta['examenes']) return [];
            if (!this.isCreate) return this.meta['examenes'];
            return this.meta['examenes'].filter(x => !x.disabled);
        },
        _pruebas() {
            if (!this.meta['pruebas']) return [];
            return this.meta['pruebas'];
        },
    },
    mounted() {
        this.getMeta();
    },
    methods: {
        clear() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
        },
        open(action = "create", data) {
            this.form.IdAlmacen = this.idFarmVentaDefault;
            this.action = action;
            this.dialog = true;
            if (data) {
                this.form.fillMatch(data);
                this.find(data.IdSeguimiento);
            }
        },
        close() {
            this.clear();
            this.dialog = false;
        },
        async submit() {
            try {
                if (
                    this.action === "delete" &&
                    !confirm("¿Está seguro de eliminar este registro?")
                )
                    return;
                if (this.action === "create") {
                    let { data } = await this.form.post(this.apiUrl);
                    this.$emit("event:success", data, this.action);
                } else if (this.action === "delete") {
                    let { data } = await this.form.delete(
                        `${this.apiUrl}/${this.form.IdSeguimiento}`
                    );
                    this.$emit("event:success", data, this.action);
                } else if (this.action === "edit") {
                    let { data } = await this.form.put(
                        `${this.apiUrl}/${this.form.IdSeguimiento}`
                    );
                    this.$emit("event:success", data, this.action);
                }
                this.$toast("success", "Operación realizada con éxito");
                this.close();
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        async find(id) {
            try {
                let { data } = await this.form.get(`${this.apiUrl}/${id}`);
                this.form.fillMatch(data);
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        async getMeta() {
            try {
                let params = { service: "metaRQCargaLab" };
                let { data } = await axios.get("/cqx/common", { params });
                this.meta = data;
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        async getPruebas() {
            try {
                let params = { service: "getPruebasByExamenPlantilla" };
                params.IdExamenPlantilla = this.form.IdExamenPlantilla;
                let { data } = await axios.get("/cqx/common", { params });
                console.log(data);
                this.meta.pruebas = data;
            } catch (error) {
                this.$toast2("error", error);
            }
        }
    },
};
</script>
<style scoped>
.rm-inputline>>> ::before,
::after {
    content: none !important;
}

.rm-inputline>>>.v-input__slot::after {
    content: none !important;
}

.pt-0-fix>>>.v-input__prepend-outer {
    margin-top: 0px !important;
}

.fix-check-lbl {
    margin-top: 0px !important;
    padding-top: 0px !important;
}

.fix-check-lbl>>>label {
    margin-bottom: 20px !important;
    margin-top: 0px !important;
}
</style>

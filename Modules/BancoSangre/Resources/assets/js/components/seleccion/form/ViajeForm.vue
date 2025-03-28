<template>
    <div class="text-center">
        <v-dialog v-model="dialog" persistent :max-width="dialogWidth">
            <template v-slot:activator="{ on, attrs }">
                <v-btn block v-bind="attrs" v-on="on" color="primary">
                    <v-icon left>mdi-train-car</v-icon>REGISTRAR VIAJE</v-btn>
            </template>
            <v-card>
                <v-card-title>
                    <v-icon left>mdi-train-car</v-icon>
                    REGISTRO DE VIAJE
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="close()">
                        <v-icon >mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
                <v-card-text class="pt-3">
                    <v-form ref="form">
                        <v-row>
                            <v-col cols="12" sm="6">
                                <v-text-field v-model="form.FechaViaje" :max="dateMax" :rules="[rules.required]"
                                    hideDetails="auto" outlined type="date" dense label="Fecha Viaje">
                                </v-text-field>
                            </v-col>
                            <v-col cols="12" sm="6">
                                <v-text-field v-model="form.Lugar" :rules="[rules.required]" hideDetails="auto" outlined
                                    dense label="Lugar">
                                </v-text-field>
                            </v-col>
                            <v-col cols="12" sm="6">
                                <v-select v-model="permanencia" :items="meta.permanencias" :rules="[rules.required]"
                                    hideDetails="auto" outlined dense label="Duracion">
                                </v-select>
                            </v-col>
                            <v-col cols="12" sm="6">
                                <v-text-field v-model="form.ValorPermanencia" :rules="[rules.required]" hideDetails="auto"
                                    outlined dense label="Permanencia">
                                </v-text-field>
                            </v-col>
                        </v-row>
                    </v-form>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <!-- <v-btn color="danger" text @click="close()"> Cerrar</v-btn> -->
                    <v-btn color="primary" dark @click="add()">Crear</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </div>
</template>

<script>
export default {
    props: {
        dialogWidth: { type: String, default: "40rem" },
    },
    data: () => ({
        dialog: false,
        dateMax: Moment().format("YYYY-MM-DD"),
        meta: [],
        rules: {
            required: (value) => !!value || "Requerido.",
        },
        form: new Form({
            id: null,
            Lugar: null,
            ValorPermanencia: null,
            PermanenciaId: null,
            Permanencia: null,
            FechaViaje: null,
            edit: true,
        }),
    }),
    computed: {
        permanencia: {
            get() {
                return this.form.PermanenciaId;
            },
            set(val) {
                if (val) {
                    var found = this.meta.permanencias.find((x) => x.value == val);
                    this.form.PermanenciaId = found.value;
                    this.form.Permanencia = found.text;
                }
            },
        },
    },
    created() {
        this.getMeta();
    },
    methods: {
        close() {
            this.dialog = false;
        },
        async getMeta() {
            try {
                const params = { service: "getPermanencias" };
                const { data } = await this.form.get(`/bancosangre/common`, { params });
                this.meta = data;
            } catch (error) {
                Toastr.error(params.service);
            }
        },
        add() {
            if (this.validateForm()) {
                this.$emit("add", this.form.data());
                this.form.clear();
                this.form.reset();
                this.$refs.form.reset();
                Toast.fire({
                    icon: "success",
                    title: "VIAJE CARGADO SATISFACTORIAMENTE",
                });
            }
        },
        validateForm() {
            if (!this.form.Lugar) {
                return false;
            }
            if (!this.form.ValorPermanencia) {
                return false;
            }
            if (!this.form.PermanenciaId) {
                return false;
            }
            if (!this.form.FechaViaje) {
                return false;
            }
            return true;
        },
    },
};
</script>

<style></style>

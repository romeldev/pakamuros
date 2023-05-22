<template>
    <v-row justify="center">
        <v-dialog v-model="showModal" persistent max-width="850px">
            <v-card>
                <v-card-title>
                    <h6>Registrar carta de garantía</h6>
                </v-card-title>
                <v-card-text class="pb-0">

                    <div class="row">
                        <div class="col">
                            <v-text-field
                                type="date"
                                v-model="fecha"
                                :error-messages="errors.fecha"
                                label="Fecha de carta de garantía"
                                :rules="reglaNotNull"
                            />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <v-text-field
                                type="number"
                                label="S/. Monto de garantía:"
                                v-model="monto"
                                :error-messages="errors.monto"
                                :rules="reglaNotNull"
                            >
                            </v-text-field>
                        </div>
                        <div class="col">
                            <v-select
                                v-model="acompTipoDoc"
                                :error-messages="errors.tipo_acomp"
                                item-text="descripcion"
                                item-value="id"
                                :items="tiposDocumento"
                                :rules="reglaNotNull"
                                label="Tipo de documento de acompañante:"
                                required
                            ></v-select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <v-text-field
                                :disabled="bloquearAcompanante"
                                type="text"
                                label="Número doc. acompañante"
                                v-model="acompNroDoc"
                                :error-messages="errors.nom_acomp"
                            >
                            </v-text-field>
                        </div>

                        <div class="col">
                            <v-text-field
                                :disabled="bloquearAcompanante"
                                type="text"
                                label="Nombre del acompañante:"
                                v-model="acompNombre"
                                :error-messages="errors.num_acomp"
                            >
                            </v-text-field>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <v-text-field
                                type="text"
                                label="Manómetro (Indique datos si en caso se otorga): "
                                v-model="manometro"
                                :error-messages="errors.manometro"
                            >
                            </v-text-field>
                        </div>

                        <div class="col-12">
                            <v-text-field
                                type="text"
                                label="Frasco humidificador (Indique datos si en caso se otorga): "
                                v-model="frascoHumidificador"
                                :error="errors.frasco_humidificador"
                            >
                            </v-text-field>
                        </div>

                        <div class="col-12">
                            <v-text-field
                                type="text"
                                label="Flujómetro (Indique datos si en caso se otorga): "
                                v-model="flujometro"
                                :error-messages="errors.flujometro"
                            >
                            </v-text-field>
                        </div>

                        <div class="col-12">
                            <v-text-field
                                type="text"
                                label="Carro portable (Indique datos si en caso se otorga): "
                                v-model="carroPortable"
                                :error-messages="errors.carro_portable"
                            >
                            </v-text-field>
                        </div>
                    </div>

                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="primary" text @click="store()"> Guardar</v-btn>
                    <v-btn color="blue darken-1" text @click="close()"> Cerrar</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </v-row>
</template>

<script>
export default {
    props: ["showModal", "return"],
    data: () => ({
        reglaNotNull: [(value) => !!value || "Campo es obligatorio."],
        errors: [],
        monto: null,
        acompNombre: null,
        acompTipoDoc: null,
        acompNroDoc: null,
        tiposDocumento: null,
        manometro: null,
        flujometro: null,
        frascoHumidificador: null,
        carroPortable: null,
        fecha: null,
        bloquearAcompanante: true

    }),
    watch: {
        showModal(val) {
            if (val === true) {
            }
        },
        acompTipoDoc(val) {
            if (val == "SIN ACOMPAÑANTE") {
                this.bloquearAcompanante = true;
            } else {
                this.bloquearAcompanante = false;
            }
        }
    },
    mounted() {
        this.tiposDocumento = [
            {id: "SIN ACOMPAÑANTE", descripcion: "SIN ACOMPAÑANTE"},
            {id: "DNI", descripcion: "DNI"},
            {id: "CARNET DE EXTRAJERÍA", descripcion: "CARNET DE EXTRAJERÍA"},
            {id: "PASAPORTE", descripcion: "PASAPORTE"},
        ]

        this.inicializar();
    },
    methods: {
        inicializar() {
            this.fecha = new Date().toISOString().substr(0, 10);
        },

        close() {
            this.$emit("update:showModal", false);
            this.initialForm();
        },
        store() {
            let url = '/api/oxigeno/carta_garantia/store';
            axios.post(url, {
                'monto': this.monto,
                'tipo_acomp': this.acompTipoDoc,
                'nom_acomp': this.acompNombre,
                'num_acomp': this.acompNroDoc,
                'manometro': this.manometro,
                'frasco_humidificador': this.frascoHumidificador,
                'flujometro': this.flujometro,
                'carro_portable': this.carroPortable,
                'fecha': this.fecha,
                IdEmpleado: this.$store.getters.GET_USER_ID
            })
                .then(({data}) => {
                    if (data.status === 200) {
                        Toast.fire({
                            icon: "success",
                            title: data.message,
                        });
                        let item = data.output;
                        this.$emit("update:return", item);
                        this.close();

                    } else {
                        this.swalMessage(data.message, "Error", "error");
                    }
                })
                .catch((error) => {
                    if (error.response.status == 422) {
                        this.errors = error.response.data.errors;
                    } else {
                        Toast.fire({
                            icon: "error",
                            title: error.response.data.message,
                        });
                    }
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        swalMessage(message, title = "Advertencia!", icon = "warning") {
            Swal.fire({
                title: title,
                text: message,
                icon: icon,
                confirmButtonText: "Ok",
            });
        },
    },
};
</script>

<style>
</style>

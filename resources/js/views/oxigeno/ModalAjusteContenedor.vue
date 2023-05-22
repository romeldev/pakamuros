<template>
    <v-row justify="center">
        <v-dialog
            v-model="modalState"
            max-width="600px"
        >
            <v-card>
                <v-card-text>
                    <v-container>
                        <v-row>
                            <v-col cols="12" class="mb-0 pb-0">
                                <table class="table table-hover table-sm">
                                    <thead>
                                    <tr>
                                        <th colspan="2" class="bg-green bg-light">Ajuste de disponibilidad de oxígeno:
                                        </th>
                                    </tr>
                                    <tr>
                                        <th>Clave</th>
                                        <th>Valor</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    <tr>
                                        <td>Tipo de contenedor</td>
                                        <td>{{ contenedor.tipo_contenedor.descripcion }}</td>
                                    </tr>

                                    <tr>
                                        <td>Serie</td>
                                        <td>{{ contenedor.serie }}</td>
                                    </tr>

                                    <tr>
                                        <td>Propietario</td>
                                        <td>{{ contenedor.nom_propietario }}</td>
                                    </tr>

                                    <tr>
                                        <td>Capacidad (m3)</td>
                                        <td>{{ contenedor.capacidad }} m3</td>
                                    </tr>

                                    <tr>
                                        <td>Disponibilidad actual (m3)</td>
                                        <td>{{ contenedor.disponibilidad }} m3</td>
                                    </tr>

                                    </tbody>
                                </table>
                            </v-col>

                            <v-col cols="12" class="my-0 py-0">
                                <v-text-field
                                    v-model="nueva_disponibilidad"
                                    type="number"
                                    :error-messages="errors.nueva_disponibilidad"
                                    label="Nueva disponibilidad (m3)"
                                    v-on:keyup.enter="guardarAjuste()"
                                ></v-text-field>
                            </v-col>
                        </v-row>
                    </v-container>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn
                        color="blue darken-1"
                        text
                        @click=" modalState = false"
                    >
                        Cerrar
                    </v-btn>
                    <v-btn
                        color="blue darken-1"
                        text
                        @click="guardarAjuste()"
                    >
                        Guardar
                    </v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </v-row>
</template>

<script>
export default {
    props: ['showModal', 'contenedor'],
    data: () => ({
        loading_button: false,
        nueva_disponibilidad: null,
        errors: {}
    }),

    computed: {
        modalState: {
            get() {
                return this.showModal;
            },
            set(val) {
                this.$emit("update:showModal", val);
            },
        },
    },

    methods: {
        guardarAjuste() {

            try {
                this.loading_button = true;
                this.errors = {};
                let capacidad = this.contenedor.capacidad;
                let disponibilidad = this.contenedor.disponibilidad;
                if (this.nueva_disponibilidad > capacidad || this.nueva_disponibilidad < 0)
                {
                    this.errors = { nueva_disponibilidad: "La nueva disponibilidad (m3) no puede ser menor a cero ni mayor a la capacidad del cilindro." };
                    return;
                }

                // AXIOS
                axios.post('/api/oxigeno/contenedor/ajuste', {
                    id_contenedor: this.contenedor.id,
                    nueva_disponibilidad: this.nueva_disponibilidad,
                    IdEmpleado: this.$store.getters.GET_USER_ID
                }).then(({data}) => {
                    this.contenedor.disponibilidad = this.nueva_disponibilidad;
                    this.$emit("update:contenedor", this.contenedor);
                    this.modalState = false;
                    Toast.fire({icon: "success", title: data.message});
                }).catch((error) => {
                    if (error.response.status === 422) {
                        this.errors = error.response.data.errors;
                    } else {
                        Toast.fire({ icon: "error", title: error.response.data.message});
                    }
                })
            }
            finally {
                this.loading_button = false;
            }



        }
    }
}
</script>

<style scoped>

</style>

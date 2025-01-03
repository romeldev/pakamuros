<template>
    <v-card class="elevation-0">
            <v-card-title>
                <v-icon left>mdi-calendar-clock</v-icon>
                CORRECCIÓN DE REPROGRAMACIÓN DE CITAS
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text>
                <v-row dense>
                    <v-col cols="12" sm="12" md="7">
                        <v-row dense>
                            <v-col cols="12" sm="6" md="6">
                                <v-text-field v-model="nombres_medico"
                                    outlined dense label="Profesional de la Salud"
                                    clearable disabled>
                                </v-text-field>
                            </v-col>
                            <v-col cols="12" sm="6" md="6">
                                <v-btn color="primary" block
                                       @click="dialogMedico = true">
                                    <v-icon>mdi-account-search</v-icon>Profesional de la Salud
                                </v-btn>
                            </v-col>
                            <v-col cols="6" sm="4" md="4">
                                <v-text-field v-model="nro_cuenta" type="number" clearable outlined dense label="Número de cuenta"></v-text-field>
                            </v-col>

                            <v-col cols="6" sm="8" md="8">
                                <v-select label="Tipo de producto" v-model="tipo_producto" clearable outlined dense :items="tipos_productos" item-text="text" item-value="id"></v-select>
                            </v-col>
                            <v-col cols="12" sm="6" md="4">
                                <v-text-field v-model="fecha_cita" type="date" clearable outlined dense label="Fecha cita"></v-text-field>
                            </v-col>

                            <v-col cols="6" sm="3" md="4">
                                <v-text-field v-model="hora_inicio" type="time" clearable outlined dense label="Hora inicio"></v-text-field>
                            </v-col>

                            <v-col cols="6" sm="3" md="4">
                                <v-text-field v-model="hora_fin" type="time" clearable outlined dense label="Hora fin"></v-text-field>
                            </v-col>
                            <v-col cols="12" sm="12" md=12>
                                <v-btn color="primary" class="btn btn-block" @click="enviar" :loading="loading">
                                    <span class="mdi mdi-tools"></span> Ejecutar corrección
                                </v-btn>
                            </v-col>
                        </v-row>
                    </v-col>
                    <v-col cols="12" sm="12" md="5">
                        <div class="alert alert-info pb-0">
                            <ul>
                                <li>
                                    <strong>Requisito:</strong> Se haya realizado la reprogramación de la cita por el personal admisionista.
                                </li>
                                <li>Tipos de inconsistencias que corrige:
                                    <ol>
                                        <li>Cita se muestra pero no se puede imprimir el ticket de cuenta.</li>
                                        <li>Cita no se muestra en la programación de citas.</li>
                                    </ol>
                                </li>
                                <li>
                                    <strong>Pasos:</strong>
                                    <ol>
                                        <li>Admisión realice la reprogramación de la cita.</li>
                                        <li>Se conozca los datos del médico, número de cuenta, fecha de cita, hora de inicio y hora de fin de la cita correcta. (tras la reprogramación)</li>
                                        <li>Si no se conoce el tipo de producto puede indicarse CONSULTA.</li>
                                        <li>Realizar la corrección de reprogramación de cita.</li>
                                    </ol>
                                </li>
                            </ul>
                        </div>
                    </v-col>
                </v-row>
            </v-card-text>
        <modal-medico
            :showModal.sync="dialogMedico"
            :return.sync="medico"
        ></modal-medico>

    </v-card>
</template>

<script>
import ModalMedico from "./ModalMedico";

export default {

    components: {
        ModalMedico
    },

    data: () => ({
        loading: false,
        cajas: null,
        reportes: null,
        nombres_medico: '',
        nro_cuenta: '',
        fecha_cita: '',
        hora_inicio: '',
        hora_fin: '',
        tipo_producto: '',
        tipos_productos: [
            {"id" : "C", "text" : "CONSULTA"},
            {"id" : "I", "text" : "INTERCONSULTA"},
        ],
        dialogMedico: false,
        medico: null,
        errors: null,
    }),
    watch: {
        nombres_medico: function (val) {
            this.nombres_medico = val.toUpperCase();
        },

        medico(val) {
            if (val != null) {
                this.nombres_medico = val.nombres;
            }
        },
    },
    computed:
    {
        maximaFecha() {
            let fecha = new Date();
            fecha.setDate(fecha.getDate() - 1);
            return fecha.toISOString().substr(0, 10);
        }
    },
    mounted() {
        this.inicializar();
    },
    methods: {
        inicializar()
        {
            let fecha = new Date();
            fecha.setDate(fecha.getDate() -1);
        },

        validar()
        {
            if (this.nombres_medico.length === 0) { throw "Debe seleccionar al médico." }
            if (this.nro_cuenta.length === 0) { throw "Debe indicar número de cuenta." }
            if (this.tipo_producto.length === 0) { throw "Debe seleccionar un tipo de producto." }
            if (this.fecha_cita.length === 0) { throw "Debe indicar fecha de cita." }
            if (this.hora_inicio.length === 0) { throw "Debe indicar hora de inicio." }
            if (this.hora_fin.length === 0) { throw "Debe indicar hora de fin." }
        },

        enviar()
        {
            try
            {
                this.loading = true;
                this.validar();

                axios.post('/soporte/reprogramacion',
                    {
                        id_medico: this.medico.id,
                        nro_cuenta: this.nro_cuenta,
                        fecha_cita: this.fecha_cita,
                        hora_inicio: this.hora_inicio,
                        hora_fin: this.hora_fin,
                        tipo_producto: this.tipo_producto,
                        id_empleado: this.$store.getters.GET_USER_ID
                    })
                .then(({data}) => {
                    this.$store.dispatch("SWAL_MESSAGE",{ message: data, title: "Respuesta", icon: "info" });
                });

            }
            catch (error)
            {
                this.$store.dispatch("SWAL_MESSAGE",{ message:error, title: "Ha ocurrido un error", icon: "error" });
            }
            finally {
                this.loading = false;
            }
        },
    },
};
</script>

<style></style>

<template>
    <v-row justify="center">
        <v-dialog v-model="showModal" persistent max-width="800px">
            <v-card>
                <v-card-title>
                    <h6>Datos del contenedor</h6>
                </v-card-title>
                <v-card-text class="pb-0">
                    <div class="row">
                        <div class="col-12">
                            <table class="table table-striped table-hover table-sm">
                                <thead>
                                <tr>
                                    <th>CLAVE</th>
                                    <th>VALOR</th>
                                </tr>
                                </thead>

                                <tbody>
                                <tr>
                                    <td>ID</td>
                                    <td>{{ contenedor.id }}</td>
                                </tr>

                                <tr>
                                    <td>Estado</td>
                                    <td>{{ contenedor.estado }}</td>
                                </tr>

                                <tr v-if="contenedor.id_tipo_contenedor != null">
                                    <td>Tipo de bien contenedor</td>
                                    <td>
                                        {{ contenedor.tipo_contenedor.descripcion }}
                                    </td>
                                </tr>

                                <tr>
                                    <td>Capacidad (m3)</td>
                                    <td>{{ contenedor.capacidad }}</td>
                                </tr>

                                <tr>
                                    <td>Capacidad producción (m3/h)</td>
                                    <td>{{ contenedor.capacidad_produccion }}</td>
                                </tr>

                                <tr>
                                    <td>Material</td>
                                    <td>{{ contenedor.material }}</td>
                                </tr>

                                <tr>
                                    <td>Marca</td>
                                    <td>{{ contenedor.marca.descripcion }}</td>
                                </tr>

                                <tr>
                                    <td>Serie</td>
                                    <td>{{ contenedor.serie }}</td>
                                </tr>

                                <tr>
                                    <td>N° Etiqueta Patrimonial</td>
                                    <td>{{ contenedor.n_epatrimonial }}</td>
                                </tr>

                                <tr>
                                    <td>Tipo de propietario</td>
                                    <td>{{ contenedor.tipo_propietario.descripcion }}</td>
                                </tr>

                                <tr>
                                    <td>N° HC / DNI / N° RUC</td>
                                    <td>{{ contenedor.n_iden_propietario }}</td>
                                </tr>

                                <tr>
                                    <td>Nombre / Razón Social</td>
                                    <td>{{ contenedor.nom_propietario }}</td>
                                </tr>

                                <tr>
                                    <td>Fecha de prueba</td>
                                    <td>{{ contenedor.f_prueba }}</td>
                                </tr>

                                <tr>
                                    <td>Estado de conservación</td>
                                    <td>{{ contenedor.est_conservacion }}</td>
                                </tr>

                                <tr>
                                    <td>Disponibilidad (m3)</td>
                                    <td>{{ contenedor.disponibilidad }}</td>
                                </tr>

                                <tr>
                                    <td>Servicio (Origen)</td>
                                    <td>{{ contenedor.servicio_origen_des }}</td>
                                </tr>

                                <tr>
                                    <td>Servicio (Actual)</td>
                                    <td>{{ contenedor.servicio_actual_des }}</td>
                                </tr>

                                <tr>
                                    <td>Ubicación actual</td>
                                    <td>{{ contenedor.ubicacion_actual }}</td>
                                </tr>

                                <tr v-if="contenedor.estado == 0">
                                    <td>Fecha de baja</td>
                                    <td>{{ contenedor.fecha_baja }}</td>
                                </tr>

                                <tr v-if="contenedor.estado == 0">
                                    <td>Motivo de baja</td>
                                    <td>{{ contenedor.motivo_baja }}</td>
                                </tr>
                                <tr v-if="contenedor.estado == 0">
                                    <td>Usuario de baja</td>
                                    <td>{{ contenedor.usuario_baja }}</td>
                                </tr>


                                </tbody>
                            </table>
                        </div>
                    </div>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="blue darken-1" text @click="close()"> Cerrar</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </v-row>
</template>

<script>
export default {
    props: {
        showModal: {type: Boolean, required: true},
        idContenedor: {type: Number / String, required: true},
    },
    data: () => ({
        contenedor: {
            id: null,
            capacidad: null,
            capacidad_produccion: null,
            material: null,
            serie: null,
            n_epatrimonial: null,
            n_iden_propietario: null,
            nom_propietario: null,
            f_prueba: null,
            est_conservacion: null,
            disponibilidad: null,
            id_servicio_origen: null,
            id_servicio_actual: null,
            ubicacion_actual: null,
            estado: null,
            motivo_baja: null,
            usuario_baja: null,
            fecha_baja: null,
            valvula: null,
            regulador: null,
            manometro: null,
            flujometro: null,
            frasco_humidificador: null,
            carro_portable: null,
            tipo_contenedor: {
                descripcion: null
            },
            tipo_propietario: {
                descripcion: null
            },
            marca: {
                descripcion: null
            },
        }
    }),

    computed: {

    },
    watch: {
        showModal(val) {
            if (val == true) {
                this.getContenedor(this.idContenedor);
            }
        }
    },
    mounted() {

    },
    methods: {
        getContenedor(id) {
            axios.post('/api/oxigeno/contenedor/show', {id: id}).then(({data}) => {
                this.contenedor = data.respuesta;
            });
        },
        close() {
            this.$emit("update:showModal", false);
        },
    },
};
</script>

<style></style>

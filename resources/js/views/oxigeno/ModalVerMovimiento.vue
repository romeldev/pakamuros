<template>
    <v-row justify="center">
        <v-dialog v-model="showModal" persistent max-width="800px">
            <v-card>
                <v-card-title>
                    <h6>Datos del movimiento</h6>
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
                                    <td>{{ movimiento.id }}</td>
                                </tr>

                                <tr>
                                    <td>Estado</td>
                                    <td>{{ movimiento.estado }}</td>
                                </tr>

                                <tr v-if="movimiento.id_tipo_movimiento != null">
                                    <td>Tipo de movimiento</td>
                                    <td>{{ movimiento.tipo_movimiento.tipo }}: {{
                                            movimiento.tipo_movimiento.descripcion
                                        }}
                                    </td>
                                </tr>

                                <tr>
                                    <th colspan="2">INFORMACIÓN ASOCIADA A TIPO DE MOVIMIENTO</th>
                                </tr>

                                <tr>
                                    <td>Comprobante</td>
                                    <td>{{ movimiento.comprobante }}</td>
                                </tr>

                                <tr v-if="movimiento.id_tipo_receta != null">
                                    <td>Tipo de receta</td>
                                    <td>{{ movimiento.tipo_receta.descripcion }}</td>
                                </tr>

                                <tr>
                                    <td>Receta</td>
                                    <td>{{ movimiento.receta }}</td>
                                </tr>

                                <tr>
                                    <td>Guía SISMED</td>
                                    <td>{{ movimiento.guia_sismed }}</td>
                                </tr>

                                <tr>
                                    <td>Guía SIGA (PECOSA)</td>
                                    <td>{{ movimiento.guia_siga }}</td>
                                </tr>

                                <tr>
                                    <td>Guía de remisión</td>
                                    <td>{{ movimiento.guia_remision }}</td>
                                </tr>

                                <tr>
                                    <td>Orden de compra</td>
                                    <td>{{ movimiento.orden_compra }}</td>
                                </tr>

                                <tr>
                                    <td>PPA</td>
                                    <td>{{ movimiento.ppa }}</td>
                                </tr>

                                <tr>
                                    <td>GUÍA PRODUCCIÓN</td>
                                    <td>{{ movimiento.guia_produccion }}</td>
                                </tr>

                                <tr>
                                    <th colspan="2">
                                        <hr>
                                    </th>
                                </tr>

                                <tr v-if="movimiento.id_contenedor != null">
                                    <td>Contenedor</td>
                                    <td>{{ movimiento.contenedor.descripcion }}</td>
                                </tr>

                                <tr>
                                    <td>Cantidad (m3)</td>
                                    <td>{{ movimiento.cantidad }}</td>
                                </tr>

                                <tr>
                                    <td>Tipo de destino</td>
                                    <td>{{ movimiento.tipo_destino }}</td>
                                </tr>

                                <tr>
                                    <td>Servicio</td>
                                    <td>{{ movimiento.servicio_des }}</td>
                                </tr>

                                <tr>
                                    <td>Ubicación</td>
                                    <td>{{ movimiento.ubicacion_actual }}</td>
                                </tr>

                                <tr>
                                    <td>Fecha</td>
                                    <td>{{ movimiento.fecha_des }}</td>
                                </tr>

                                <tr>
                                    <td>Hora</td>
                                    <td>{{ movimiento.hora_des }}</td>
                                </tr>

                                <tr>
                                    <td>Beneficiario (N° documento)</td>
                                    <td>{{ movimiento.n_iden_propietario }}</td>
                                </tr>

                                <tr>
                                    <td>Beneficiario (Nombres / Razón Social)</td>
                                    <td>{{ movimiento.nom_propietario }}</td>
                                </tr>

                                <tr>
                                    <td>CIE10</td>
                                    <td>{{ movimiento.cod_cie10 }} - {{ movimiento.des_cie10 }}</td>
                                </tr>

                                <tr>
                                    <td>Médico</td>
                                    <td>{{ movimiento.cmp_medico }} - {{ movimiento.nom_medico }}</td>
                                </tr>

<!--                                Datos carta de garantia -->
                                <tr v-if="mostrarCartaGarantia">
                                    <th colspan="2">DATOS DE CARTA DE GARANTÍA</th>
                                </tr>
                                <tr v-if="mostrarCartaGarantia">
                                    <td>Fecha de carta</td>
                                    <td>{{ movimiento.carta_garantia.fecha_des }}</td>
                                </tr>
                                <tr v-if="mostrarCartaGarantia">
                                    <td>Monto S/</td>
                                    <td>{{ movimiento.carta_garantia.monto }}</td>
                                </tr>

                                <tr v-if="mostrarCartaGarantia">
                                    <td>Tipo acompañante</td>
                                    <td>{{ movimiento.carta_garantia.tipo_acomp }}</td>
                                </tr>
                                <tr v-if="mostrarCartaGarantia">
                                    <td>N° Doc. acompañante</td>
                                    <td>{{ movimiento.carta_garantia.num_acomp }}</td>
                                </tr>

                                <tr v-if="mostrarCartaGarantia">
                                    <td>Nombre acompañante</td>
                                    <td>{{ movimiento.carta_garantia.nom_acomp }}</td>
                                </tr>

                                <tr v-if="mostrarCartaGarantia">
                                    <td>Manómetro</td>
                                    <td>{{ movimiento.carta_garantia.manometro }}</td>
                                </tr>

                                <tr v-if="mostrarCartaGarantia">
                                    <td>Frasco humidifcador</td>
                                    <td>{{ movimiento.carta_garantia.frasco_humidificador }}</td>
                                </tr>

                                <tr v-if="mostrarCartaGarantia">
                                    <td>Flujómetro</td>
                                    <td>{{ movimiento.carta_garantia.flujometro }}</td>
                                </tr>

                                <tr v-if="mostrarCartaGarantia">
                                    <td>Carro portable</td>
                                    <td>{{ movimiento.carta_garantia.carro_portable }}</td>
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
        idMovimiento: {type: Number / String, required: true},
    },
    data: () => ({
        movimiento: {
            id: null,
            estado: null,
            tipo_movimiento: {
                descripcion: null
            },
            tipo_receta: {
                descripcion: null
            },
            receta: null,
            comprobante: null,
            guia_siga: null,
            guia_sismed: null,
            guia_remision: null,
            orden_compra: null,
            ppa: null,
            guia_produccion: null,
            observacion: null,
            contenedor: {
                descripcion: null
            },
            cantidad: null,
            tipo_destino: null,
            servicio_des: null,
            direccion: null,
            fecha_des: null,
            hora_des: null,
            n_iden_propietario: null,
            nom_propietario: null,
            cod_cie10: null,
            des_cie10: null,
            cmp_medico: null,
            nom_medico: null,
            registra_carta: null,
            carta_garantia: {
                fecha_des: null,
                monto: null,
                tipo_acomp: null,
                num_acomp: null,
                nom_acomp: null,
                manometro: null,
                frasco_humidificador: null,
                flujometro: null,
                carro_portable: null
            }
        }
    }),

    computed: {
        mostrarCartaGarantia() {
            return (this.movimiento.registra_carta == 1);
        }
    },
    watch: {
        showModal(val) {
            if (val == true) {
                this.getMovimiento(this.idMovimiento);
            }
        }
    },
    mounted() {

    },
    methods: {
        getMovimiento(id) {
            axios.post('/api/oxigeno/movimiento/show', {id: id}).then(({data}) => {
                this.movimiento = data.output;
            });
        },
        close() {
            this.$emit("update:showModal", false);
        },
    },
};
</script>

<style></style>

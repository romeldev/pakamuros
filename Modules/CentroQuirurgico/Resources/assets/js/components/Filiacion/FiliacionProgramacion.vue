<template>
    <v-card outlined>
        <v-simple-table dense class="theme--light.v-data-table">
            <template v-slot:default>
                <thead>
                    <tr>
                        <th class="text-center" style="background-color: #115884; color: white !important;" colspan="2">
                            {{ title }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th width="100">Diagnósticos</th>
                        <td>
                            <template v-if="programacionCqx.Diagnosticos && programacionCqx.Diagnosticos.length > 0">
                                <div v-for="(diagnostico, key) in programacionCqx.Diagnosticos" :key="key">
                                    <b>{{ diagnostico.Codigo }}:</b> {{ diagnostico.Descripcion }}<br>
                                </div>
                            </template>
                            <p v-else>
                                No hay diagnósticos disponibles.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th>Procedimientos</th>
                        <td>
                            <template
                                v-if="programacionCqx.Procedimientos && programacionCqx.Procedimientos.length > 0">
                                <div v-for="(procedimiento, key) in programacionCqx.Procedimientos" :key="key">
                                    <b>{{ procedimiento.Codigo }}:</b> {{ procedimiento.Nombre }}<br>
                                </div>
                            </template>
                            <p v-else>
                                No hay procedimientos disponibles.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th>Cirujano</th>
                        <td>
                            <template v-if="programacionCqx.Cirujanos && programacionCqx.Cirujanos.length > 0">
                                <div v-for="(cirujano, key) in programacionCqx.Cirujanos" :key="key">
                                    {{ cirujano.ApellidosNombres }}<br>
                                </div>
                            </template>
                            <p v-else>
                                No hay cirujanos asignados.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <th>Anestesiólogo</th>
                        <td>
                            <template
                                v-if="programacionCqx.Anestesiologos && programacionCqx.Anestesiologos.length > 0">
                                <div v-for="(anestesiologo, key) in programacionCqx.Anestesiologos" :key="key">
                                    {{ anestesiologo.ApellidosNombres }}<br>
                                </div>
                            </template>
                            <p v-else>
                                No hay anestesiólogos asignados.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <th>Especialidad</th>
                        <td>{{ programacionCqx.Especialidad }}</td>
                    </tr>
                    <tr>
                        <th>Tipo Anestesia</th>
                        <td>{{ programacionCqx.TipoAnestesia }}</td>
                    </tr>
                    <tr>
                        <th>Sala</th>
                        <td>{{ programacionCqx.Sala }}</td>
                    </tr>
                    <tr>
                        <th>Tiempo</th>
                        <td>{{ programacionCqx.Tiempo }}</td>
                    </tr>
                    <tr>
                        <th>Observaciones</th>
                        <td>{{ programacionCqx.Observaciones }}</td>
                    </tr>

                </tbody>
            </template>
        </v-simple-table>
    </v-card>
</template>

<script>
import { mapState } from 'vuex';

export default {
    props: {
        atencion: {
            type: Object,
            required: true,
        },
    },

    data() {
        return {
            title: 'III.- INFORMACIÓN - PROGRAMACIÓN',

        }
    },
    mounted() {
        // this.obtenercuentaexterna()
        this.$nextTick(() => {
            // console.log(' Estado atencion desde mapState Filiacion Programacion:', this.atencion);

        })


    },

    computed: {
        programacionCqx() {

            if (this.atencion.AtencionPrevia === null) {
                return this.atencion.ProgramacionCqx || {};
            }

            return this.atencion.AtencionPrevia.ProgramacionCqx || {};

            // Si no, usa la que viene del store

        }

    },
    methods: {


    },

}
</script>

<style scoped>

.theme--light.v-data-table .v-data-table__wrapper th {
    background: #fff; /* Color de  124A71 fondo oscuro */
    color: rgb(15, 14, 14) !important;
}

/* Estilo para el cuerpo de la tabla (por defecto) */
.custom-table tbody td {
    background: #ffffff; /* Fondo de las celdas del cuerpo */
    color: #333333; /* Color del texto de las celdas */
}

/* Opcional: fondo alternativo para filas pares e impares */
.custom-table tbody tr:nth-child(even) {
    background: #f9f9f9; /* Fondo alternativo para las filas pares */
}

.custom-table tbody tr:nth-child(odd) {
    background: #ffffff; /* Fondo alternativo para las filas impares */
}
</style>

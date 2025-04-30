<template>
    <v-card outlined >
        <v-simple-table  dense class="theme--light.v-data-table">
            <template v-slot:default>
                <thead>
                    <tr>
                        <th class="text-center"style="background-color: #115884; color: white !important;" colspan="2">
                            {{ title }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th>Diagnósticos</th>
                        <td>
                            <ul class="custom-li">
                                <li v-for="(diagnostico, key) in programacionCqx.Diagnosticos" :key="key">
                                    <b>{{ diagnostico.Codigo }}:</b> {{ diagnostico.Descripcion }}
                                </li>
                            </ul>
                            <p v-if="programacionCqx.Diagnosticos && programacionCqx.Diagnosticos.length === 0">
                                No hay diagnósticos disponibles.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th>Procedimientos</th>
                        <td>
                            <ul class="custom-li">
                                <li v-for="(procedimiento, key) in programacionCqx.Procedimientos" :key="key">
                                    <b>{{ procedimiento.Codigo }}:</b> {{ procedimiento.Nombre }}
                                </li>
                            </ul>
                        </td>
                    </tr>
                    <tr>
                        <th>Cirujano</th>
                        <td>
                            <ul class="custom-li">
                                <li v-for="(cirujano, key) in programacionCqx.Cirujanos" :key="key">
                                    {{ cirujano.ApellidosNombres }}
                                </li>
                            </ul>
                        </td>
                    </tr>
                    <tr>
                        <th>Anestesiologo</th>
                        <td>
                            <ul class="custom-li">
                                <li v-for="(anestesiologo, key) in programacionCqx.Anestesiologos" :key="key">
                                    {{ anestesiologo.ApellidosNombres }}
                                </li>
                            </ul>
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
            title: 'III.- PROGRAMACIÓN',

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
            

            if(this.atencion.AtencionPrevia === null){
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
.custom-li {
    padding-left: 0px;
    margin-bottom: 0;
    list-style-type: none;
}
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

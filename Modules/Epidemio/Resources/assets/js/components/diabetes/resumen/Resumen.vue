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
                        <th width="150">Nombres</th>
                        <td>{{ seguimiento.ApellidosNombres }}</td>
                    </tr>
                    <tr>
                        <th>N° Historia</th>
                        <td>{{ seguimiento.NroDocumento }}</td>
                    </tr>
                    <tr>
                        <th>N° Archivo</th>
                        <td>{{ seguimiento.NroHistoriaClinica }}</td>
                    </tr>
                    <tr>
                        <th>Fecha Nacimiento</th>
                        <td>
                            {{ seguimiento.FechaNacimiento | moment('DD/MM/YYYY') }}
                            <!-- (<span v-html="atencion.EdadText"></span>) -->
                        </td>
                    </tr>
                    <tr>
                        <th>Edad</th>
                        <td>
                            {{ atencion.EdadText }}
                        </td>
                    </tr>
                    <tr>
                        <th>Sexo</th>
                        <td>{{ seguimiento.Sexo }}</td>
                    </tr>

                    <tr>
                        <th>Teléfono</th>
                        <td>{{ seguimiento.Telefono }}</td>
                    </tr>
                    <!-- <tr>
                        <th>Telefono Acompañante</th>
                        <td>{{ seguimiento.TelefonoAcompanante }}</td>
                    </tr>
                    <tr>
                        <th>Grado Instrucción</th>
                        <td>{{ seguimiento.GradoInstruccion }}</td>
                    </tr>
                    <tr>
                        <th>{{ seguimiento.DocIdentidad }}</th>
                        <td>{{ seguimiento.NroDocumento }}</td>
                    </tr>
                    <tr>
                        <th>Ubigeo</th>
                        <td>
                            <span v-html="seguimiento.Pais"></span>/
                            <span v-html="seguimiento.Departamento"></span>/
                            <span v-html="seguimiento.Provincia"></span>/
                            <span v-html="seguimiento.Distrito"></span>/
                            <span v-html="seguimiento.Direccion"></span>
                        </td>
                    </tr>
                    <tr>
                        <th>Seguro</th>
                        <td><span v-if="seguimiento.Asegurado == 1" v-html="seguimiento.TipoSeguro"></span></td>
                    </tr> -->

                </tbody>
            </template>
        </v-simple-table>
    </v-card>
</template>

<script>
import { mapActions, mapState } from "vuex";
export default {
    data: () => ({
        title: 'II.- INFORMACIÓN - PACIENTE',
    }),
    computed: {
        ...mapState({
            registro: state => state.epidemio.diabetes.form || {}
        }),
        seguimiento() {
            return this.registro.Seguimiento || {}
        },
        atencion() {
            return this.registro.Atencion || {}
        }
    },
    mounted() {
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

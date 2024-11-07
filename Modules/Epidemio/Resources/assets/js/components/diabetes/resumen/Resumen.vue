<template>

    <v-card outlined>
        <v-simple-table dense class="theme--light.v-data-table">
            <template v-slot:default>
                <thead>
                    <tr>
                        <th class="text-center" colspan="2">
                            {{ title }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th width="150">Establecimiento</th>
                        <td>{{ seguimiento.EESS }}</td>
                    </tr>
                    <tr>
                        <th>Historia Clínica</th>
                        <td>{{ seguimiento.NroDocumento }}</td>
                    </tr>
                    <tr>
                        <th>N° Archivo</th>
                        <td>{{ seguimiento.NroHistoriaClinica }}</td>
                    </tr>
                    <tr>
                        <th>Sexo</th>
                        <td>{{ seguimiento.Sexo }}</td>
                    </tr>
                    <tr>
                        <th>Fecha Nacimiento - Edad</th>
                        <td>
                            {{ seguimiento.FechaNacimiento | moment('DD/MM/YYYY') }}
                            (<span v-html="atencion.EdadText"></span>)
                        </td>
                    </tr>
                    <tr>
                        <th>Teléfono</th>
                        <td>{{ seguimiento.Telefono }}</td>
                    </tr>
                    <tr>
                        <th>Teléfono Acompañante</th>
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
                    </tr>

                </tbody>
            </template>
        </v-simple-table>
    </v-card>
</template>

<script>
import { mapActions, mapState } from "vuex";
export default {
    data: () => ({
        title: 'RESUMEN',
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
        console.log('Registro', this.registro);
    },

}
</script>

<style></style>

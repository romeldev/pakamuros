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
                        <th>Historia Clinica</th>
                        <td>{{ paciente.NroDocumento }}</td>
                    </tr>
                    <tr>
                        <th>N°Archivo</th>
                        <td>{{ paciente.NroHistoriaClinica }}</td>
                    </tr>
                    <tr>
                        <th>Sexo</th>
                        <td>{{ paciente.Sexo }}</td>
                    </tr>
                    <tr>
                        <th>Fecha Nacimiento</th>
                        <td>
                            {{ paciente.FechaNacimiento | moment('DD/MM/YYYY') }}
                            (<span v-html="atencion.EdadText"></span>)
                        </td>
                    </tr>
                    <tr>
                        <th>Telefono</th>
                        <td>{{ paciente.Telefono }}</td>
                    </tr>
                    <tr>
                        <th>Grado Instrucción</th>
                        <td>{{ paciente.GradoInstruccion }}</td>
                    </tr>
                    <tr>
                        <th>{{ paciente.DocIdentidad }}</th>
                        <td>{{ paciente.NroDocumento }}</td>
                    </tr>
                    <tr>
                        <th>Grupoe Sanguineo</th>
                        <td>{{ paciente.GrupoSanguineo }}</td>
                    </tr>
                    <tr>
                        <th>Factor RH</th>
                        <td>{{ paciente.FactorRh }}</td>
                    </tr>
                    <tr>
                        <th>Ubigeo</th>
                        <td>
                            <span v-html="paciente.Pais"></span>/
                            <span v-html="paciente.Departamento"></span>/
                            <span v-html="paciente.Provincia"></span>/
                            <span v-html="paciente.Distrito"></span>/
                            <span v-html="paciente.Direccion"></span>
                        </td>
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
            registro: state => state.enfermeria.kardex.form || {}
        }),
        paciente() {
            return this.registro.Paciente || {}
        },
        atencion() {
            return this.registro.Atencion || {}
        }
    },
    mounted() {
        // console.log('Registro', this.registro);
    },

}
</script>

<style></style>

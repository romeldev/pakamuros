<template>
    <v-alert dense outlined color="info" border="left">
        <v-row>
            <v-col cols="12" sm="6">
                <v-row no no-gutters>
                    <v-col cols="12" sm="6">
                        <b>Cuenta:</b> {{ atencion.IdCuenta }}
                    </v-col>
                    <v-col cols="12" sm="6">
                        <b>F.Ingreso:</b> {{ atencion.FechaHoraIngreso | moment('DD/MM/YYY hh:mm A') }}
                    </v-col>
                    <v-col cols="12" sm="6">
                        <b>S.Ingreso:</b> {{ atencion.Servicio }}
                    </v-col>
                    <v-col cols="12" sm="6">
                        <b>S.Actual:</b> {{ atencion.ServicioActual }}
                    </v-col>
                    <v-col cols="12" sm="6">
                        <b>Medico:</b> {{ atencion.MedicoActual }}
                    </v-col>
                </v-row>
            </v-col>
            <v-col cols="12" sm="6">
                <v-row no no-gutters>
                    <v-col cols="12" sm="4">
                        <b>Paciente:</b> {{ paciente.ApellidosNombres }}
                    </v-col>
                    <v-col cols="12" sm="4">
                        <b>Historia:</b> {{ paciente.NroHistoriaClinica }}
                    </v-col>
                    <v-col cols="12" sm="4">
                        <b>{{paciente.DocIdentidad}}:</b> {{ paciente.NroDocumento }}
                    </v-col>


                    <v-col cols="12" sm="4">
                        <b>Edad:</b> {{ paciente.EdadText }}
                    </v-col>
                    <v-col cols="12" sm="4">
                        <b>Sexo:</b> {{ paciente.Sexo }}
                    </v-col>
                    <v-col cols="12" sm="4">
                        <b>Estado.Civil:</b> {{ paciente.EstadoCivil }}
                    </v-col>

                    <v-col cols="12">
                        <b>Ocupacion:</b> {{ paciente.Ocupacion }}
                    </v-col>
                </v-row>
            </v-col>
        </v-row>
    </v-alert>
</template>

<script>
export default {
    props: {
        atencion: { type: Object }
    },

    computed: {
        paciente() {
            return this.atencion.paciente
        }
    }
}
</script>

<style>
    .label {
        font-weight: 600;
        display: inline-block;
        width: 90px;
    }
</style>

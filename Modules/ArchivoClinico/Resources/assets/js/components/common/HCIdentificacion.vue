<template>
    <v-card elevation="2" >
        <v-card-title>
            HISTORIA CLÍNICA <template v-if="!paciente.busy">#{{ paciente.NroHistoriaClinica }}</template>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text v-if="paciente.busy">
            <v-skeleton-loader v-bind="attrs" type="article, list-item-two-line, table-tfoot"
                elevation="0"></v-skeleton-loader>
        </v-card-text>
        <v-card-text v-else>
            <v-row dense>
                <v-col cols="12" sm="6" md="4">
                    <v-text-field
                        label="Paciente"
                        :value="paciente.ApellidosNombres"
                        readonly outlined
                        plain dense
                        hide-details
                    /> 
                </v-col>
                <v-col cols="6" sm="6" md="4">
                    <v-text-field
                        :label="paciente.tipoDocIdentidad"
                        :value="paciente.NroDocumento"
                        readonly outlined
                        plain dense
                        hide-details
                    /> 
                </v-col>
                <v-col cols="6" sm="6" md="4">
                    <v-text-field
                        label="Fecha Nacimiento"
                        :value="paciente.FechaNacimientoText"
                        readonly outlined
                        plain dense
                        hide-details
                    /> 
                </v-col>
                <v-col cols="12" sm="6" md="4">
                    <v-text-field
                        label="Sexo"
                        :value="paciente.Sexo"
                        readonly outlined
                        plain dense
                        hide-details
                    /> 
                </v-col>
                <v-col cols="12" sm="12" md="8">
                    <v-text-field
                        label="Dirección"
                        :value="paciente.DireccionDomicilio"
                        readonly outlined
                        plain dense
                        hide-details
                    /> 
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        elevation: {
            type: [String, Number],
            default: 0,
        },
        height: {
            type: [String, Number],
            default: "40rem",
        },
    },
    data: () => ({
        paciente: new Form({
            ApellidosNombres: null,
            DireccionDomicilio: null,
            FechaNacimientoText: null,
            tipoDocIdentidad: null,
            NroDocumento: null,
            NroHistoriaClinica: null,
            Sexo: null,
        }),
        attrs: {
            class: 'mb-0',
            boilerplate: true,
            elevation: 2,
        },
    }),
    methods: {
        async getPaciente(id) {
            try {
                let { data } = await this.paciente.get("/common?service=getPacienteByDir&param=" + id);
                this.paciente.fill(data);
            } catch (error) {
                this.$toast('error', error);
            }
        },
    },
}
</script>

<style></style>

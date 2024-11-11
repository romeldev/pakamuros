<template>
    <v-card :elevation="elevation" :height="height">
        <!-- :height="height" -->
        <v-card-title class="p-1">
            <h4>HISTORIA CLÍNICA
                <template v-if="!paciente.busy">
                    #{{ paciente.NroHistoriaClinica }}
                </template>
            </h4>
        </v-card-title>
        <!-- <v-card-title class="p-1" v-if="!paciente.busy">
            <h1>#{{ paciente.NroHistoriaClinica }}</h1>
        </v-card-title> -->
        <v-card-text v-if="paciente.busy">
            <v-skeleton-loader v-bind="attrs" type="article, list-item-two-line, table-tfoot"
                elevation="0"></v-skeleton-loader>
        </v-card-text>
        <v-card-text v-else>
            <v-row dense no-gutters>
                <v-col cols="3">
                    <strong>Paciente</strong>
                </v-col>
                <v-col cols="9">{{ paciente.ApellidosNombres }}</v-col>
                <v-col cols="3">
                    <strong>{{ paciente.tipoDocIdentidad }}</strong>
                </v-col>
                <v-col cols="9">{{ paciente.NroDocumento }}</v-col>
                <v-col cols="3">
                    <strong>Dirección</strong>
                </v-col>
                <v-col cols="9">{{ paciente.DireccionDomicilio }}</v-col>
                <v-col cols="3">
                    <strong>F. Nacimiento</strong>
                </v-col>
                <v-col cols="9">{{ paciente.FechaNacimientoText }}</v-col>
                <v-col cols="3">
                    <strong>Sexo</strong>
                </v-col>
                <v-col cols="9">{{ paciente.Sexo }}</v-col>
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
            class: 'mb-4',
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

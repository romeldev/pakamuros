<template>
    <v-card outlined>
        <v-card-subtitle class="py-2 ">
            <span class="font-weight-bold susalud--text text--lighten-1">{{ title }}</span>
        </v-card-subtitle>
        <!-- <v-divider class="my-0"></v-divider> -->
        <v-card-text class="pb-2">
            <v-row no-gutters>
                <v-col cols="12" sm="4">
                    N° Autorizacion:
                    <v-chip color="red darken-1" text-color="white" small label v-if="!!nuAutorizacion">
                        <b>{{ nuAutorizacion }}</b>
                    </v-chip>
                </v-col>
                <v-col cols="12" sm="4">
                    Código de asegurado: {{ solicitud.coAfPaciente }}
                </v-col>
                <v-col cols="12" sm="4">
                    N° declaración accidente: 
                </v-col>
                <v-col cols="12" sm="4">
                    Poliza /Contrato: {{ solicitud.nuContratoPaciente }}
                </v-col>
                <v-col cols="12" sm="4">
                    Certificado: {{ solicitud.nuCertificado }}
                </v-col>
                <v-col cols="12" sm="4">
                    N° codigo origen: 
                </v-col>
                <v-col cols="12" sm="4">
                    Producto: {{ solicitud.deProducto }}
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>

export default {
    props: {
        solicitud: {
            type: Object,
        },
        nuAutorizacion: {
            type: String,
            default: null,
        }
    },
    data() {
        return {
            title: 'INFORMACIÓN GENERAL',
        }
    },
}
</script>
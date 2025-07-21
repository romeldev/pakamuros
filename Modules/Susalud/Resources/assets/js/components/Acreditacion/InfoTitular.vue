<template>
    <v-card outlined>
        <v-card-subtitle class="py-2">
            <span class="font-weight-bold susalud--text text--lighten-1">{{ title }}</span>
        </v-card-subtitle>
        <!-- <v-divider class="my-0"></v-divider> -->
        <v-card-text class="pb-2">
            <v-row no-gutters>
                <v-col cols="12">
                    Apellidos y Nombres: {{ solicitud._noPaTitular }}
                </v-col>

                <v-col cols="12" sm="4">
                    T. Documento: {{ solicitud._tiDoTitular }}
                </v-col>
                <v-col cols="12" sm="4">
                    N° Documento: {{ solicitud.nuDoTitular }}
                </v-col>
                <v-col cols="12" sm="4">
                    Moneda: {{ solicitud._coMoneda }}
                </v-col>

                <v-col cols="12">
                    Nombre Contratante: {{ solicitud._noContratante }}
                </v-col>
                <v-col cols="12" sm="6">
                    T. Documento (contratante): {{ solicitud._tiDoContratante }}
                </v-col>
                <v-col cols="12" sm="6">
                    N° Documento (contratante): {{ solicitud.coReContratante }}
                </v-col>

                <v-col cols="12" sm="6">
                    Tipo de afiliación: {{ solicitud._coTiPolizaAfiliacion }}
                </v-col>
                <v-col cols="12" sm="6">
                    Fecha de afiliacion: {{ solicitud._feIncTitular }}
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
    },
    data() {
        return {
            title: 'DATOS DEL TITULAR',
        }
    },
}
</script>
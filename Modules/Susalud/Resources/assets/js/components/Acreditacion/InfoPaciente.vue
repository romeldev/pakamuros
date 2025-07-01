<template>
    <v-card outlined>
        <v-card-subtitle class="py-2">
            <span class="font-weight-bold">{{ title }}</span>
        </v-card-subtitle>
        <v-divider class="my-0"></v-divider>
        <v-card-text>
            <v-row no-gutters>
                <v-col cols="12" sm="4">
                    N° Autorizacion:
                </v-col>
                <v-col cols="12" sm="4">
                    Código de asegurado:
                </v-col>
                <v-col cols="12" sm="4">
                    N° declaración accidente:
                </v-col>
                <v-col cols="12" sm="4">
                    Poliza /Contrato:
                </v-col>
                <v-col cols="12" sm="4">
                    Certificado:
                </v-col>
                <v-col cols="12" sm="4">
                    N° solicitud origen:
                </v-col>
                <v-col cols="12" sm="4">
                    Producto:
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>

export default {
    data() {
        return {
            title: 'INFORMACIÓN GENERAL',
        }
    },
}
</script>
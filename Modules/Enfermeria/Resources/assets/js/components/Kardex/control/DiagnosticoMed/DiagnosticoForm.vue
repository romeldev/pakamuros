<template>
    <v-dialog v-model="dialog" width="500" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">

        <v-card :loading="busy">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: {
        IdAtencion: { type: Number },
        Secuencia: { type: Number },
    },
    data: () => ({
        icon: 'mdi-file-eye-outline',
        title: 'DIAGNÓSTICOS MEDICOS',
        dialog: false,
        busy: false,
        meta: [],
    }),

    mounted() {
        this.getMeta();
    },

    methods: {
        async getMeta() {
            try {
                let params = { service: 'getDiagnosticosMedBySecuencia' }
                params.params = { IdAtencion: this.IdAtencion, Secuencia: this.Secuencia }
                let { data } = this.$fetchCommon('/enfermeria/common', params)
            } catch (error) {
                this.$toast2('error', error)
            }
        },

        open() {
            this.dialog = true;
        },

        close() {
            this.dialog = false;
        },
    }
}
</script>

<style></style>

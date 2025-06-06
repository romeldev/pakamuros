<template>
    <v-dialog v-model="dialog" width="500" persistent >
        <v-card outlined tile flat color="#E6F6F8">
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
            </v-card-title>
            <!-- <v-divider class="my-0"></v-divider> -->
            <v-card-text class="pb-0">
                {{ message }}
            </v-card-text>
            <v-card-actions>
                <v-btn color="error darken-1" text @click="onResponse('NO')" class="w-50">
                    <v-icon left>mdi-close</v-icon>
                    Rechazar
                </v-btn>
                <v-btn color="green darken-1" text @click="onResponse('SI')" class="w-50">
                    <v-icon left>mdi-check</v-icon>
                    Autorizar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>


<script>
export default {
    data() {
        return {
            icon: "mdi-file-document-edit-outline",
            title: "Consentimiento Informado",
            message: "Autoriza el envío de esta atencion al Repositorio de Historias Clinicas, para su posterior consulta por parte de profesionales de la salud debidamente autorizado?",
            dialog: false,

            form: new Form({
                IdConsentimiento: null,
                IdAtencion: null,
                IdPaciente: null,
                Solicitantes: [],
            })
        }
    },

    mounted() {
        // this.open({
        //     IdAtencion: 1035542,
        //     IdPaciente: 620,
        //     IdSolicitante: null,
        // })
    },

    methods: {
        async open(data) {
            this.form.IdAtencion = data.IdAtencion;
            this.form.IdPaciente = data.IdPaciente;
            this.form.Solicitantes = data.Solicitantes || [];
            this.dialog = true;
        },

        close() {
            this.dialog = false;
        },

        onResponse(value) {
            this.$emit('response', value)
            this.close();
        }
    }
}
</script>
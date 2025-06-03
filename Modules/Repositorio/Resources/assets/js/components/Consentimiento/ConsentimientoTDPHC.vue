<template>
    <v-dialog
        v-model="dialog"
        width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined tile flat>
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="my-0"></v-divider>
            <v-card-text class="pa-0">
                consentimiento
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: {
        
    },

    data() {
        return {
            icon: "mdi-file-document-edit-outline",
            title: "Consentimiento TDPHC",
            dialog: false,

            form: new Form({
                IdConsentimiento: null,
                IdAtencion: null,
                IdPaciente: null,
                Solicitantes: [],
                Tipo
            })
        };
    },

    mounted() {
        this.open({
            IdAtencion: 1035542,
            IdPaciente: 620,
            IdSolicitante: null,
        })
    },

    methods: {
        async open(data) {
            this.dialog = true;
        },

        close() {
            this.dialog = false;
        },

        async getDocuments() {
            try {
                this.loading = true;
                const params = {
                    ...this.form.data(),
                };
                const { data } = await this.form.get('/repositorio/ips/docs', {
                    params,
                });

                this.items.push(...data.items);
                this.hasMore = data.has_more;
            } catch (error) {
                console.error(error.message);
                this.$toast("error", "Error al cargar los documentos del paciente");
            } finally {
                this.loading = false;
            }
        },
    },
};
</script>

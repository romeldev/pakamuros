<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- IdCapitulo -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="meta.capitulos"
                            label="Capítulo"
                            v-model="form.IdCapitulo"
                            hide-details="auto"
                            :error="form.errors.has('IdCapitulo')"
                            :error-messages="form.errors.get('IdCapitulo')"
                            :loading="loadingMeta"
                        ></v-autocomplete>
                    </v-col>
                    <!-- IdGrupo -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="_grupos"
                            label="Grupo"
                            v-model="form.IdGrupo"
                            hide-details="auto"
                            :error="form.errors.has('IdGrupo')"
                            :error-messages="form.errors.get('IdGrupo')"
                        ></v-autocomplete>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn text
                    @click="close()"
                >
                    Cerrar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-loupe',
            title: 'ATENCIÓN',
            apiResource: '/central/atenciones',
            dialog: false,
            saving: false,

            form: new Form({
                IdAtencion: null,
            }),

            action: null,

            meta: {
                categorias: [],
            },
            loadingMeta: false,
            loadedMeta: false,
        }
    },

    methods: {
        open({action, item=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },
    }
}
</script>

<style>

</style>

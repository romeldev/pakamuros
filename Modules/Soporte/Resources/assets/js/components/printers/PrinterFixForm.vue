<template>
    <v-dialog v-model="showModal" width="50rem" persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card>
            <v-card-title>
                <v-icon left>mdi-printer-pos-cog</v-icon>
                <template v-if="$vuetify.breakpoint.xsOnly">
                    RECONECCIÓN DE IMPRESORA
                </template>
                <template v-else>
                    FORMULARIO DE RECONECCIÓN DE IMPRESORA
                </template>
                <v-spacer></v-spacer>
                <!-- <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn> -->
                <v-btn dark x-small fab absolute right @click="close()" color="error" style="right: 20px;top: 16px;" title="Cerrar">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12">
                        <v-text-field dense outlined hide-details="auto" label="Conexion" v-model="form.conexion"
                            placeholder="\\HGJ0563\ce-10-ticket" :error-messages="form.errors.get('conexion')"
                            clearable />
                    </v-col>
                    <v-col cols="12">
                        <v-text-field dense outlined hide-details="auto" label="Hostname" v-model="form.hostname"
                            placeholder="HGJ0563" :error-messages="form.errors.get('hostname')" clearable />
                    </v-col>
                    <v-col cols="12">
                        <v-text-field dense outlined hide-details="auto" label="Host User Auth" v-model="form.user"
                            placeholder="HJAEN\\Test" :error-messages="form.errors.get('user')" clearable />
                    </v-col>
                    <v-col cols="12">
                        <v-text-field dense outlined hide-details="auto" label="Host User Password" v-model="form.password"
                            placeholder="PEPAPIG1411" :error-messages="form.errors.get('password')" clearable />
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" @click="save" :loading="form.busy">RECONECTAR</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data: () => ({
        api: "/soporte/printers/reconnect",
        showModal: false,
        form: new Form({
            conexion: null,
            hostname: null,
            user: null,
            password: null,
        }),
    }),
    methods: {
        openForm() {
            this.showModal = true;
        },
        close() {
            this.showModal = false;
            this.form.reset();
            this.form.clear();
        },
        async save() {
            let url = this.api;
            try {
                let { data } = await this.form.post(url);
                this.$emit('event:success', data);
                this.close();
            } catch (error) {
                this.$toast2('error', error);
            }
        }
    }
}
</script>
<style scoped>
.v-btn--fab.v-size--small.v-btn--absolute.v-btn--top {
    top: 5px;
}
</style>

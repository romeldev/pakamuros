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
                <v-row dense justify="center">
                    <v-col cols="12">
                        <v-text-field dense outlined hide-details="auto" label="NOMBRE DE EQUIPO EN RED"
                            v-model="form.hostname" placeholder="HGJ0563" :error-messages="form.errors.get('hostname')"
                            clearable />
                    </v-col>
                    <!-- <v-col cols="12" sm="6">
                        <v-text-field dense outlined hide-details="auto" label="USUARIO DE ACCESO EN RED"
                            v-model="form.user" placeholder="HJAEN\Test" :error-messages="form.errors.get('user')"
                            clearable />
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined hide-details="auto" label="CONTRASEÑA DE ACCESO EN RED"
                            v-model="form.password" placeholder="PEPAPIG1411"
                            :append-icon="form.showPassword ? 'mdi-eye' : 'mdi-eye-off'"
                            :type="form.showPassword ? 'text' : 'password'"
                            @click:append="form.showPassword = !form.showPassword"
                            :error-messages="form.errors.get('password')" clearable />
                    </v-col> -->
                    <v-col cols="12" sm="8" md="6" class="d-flex justify-center">
                        <v-btn color="success" @click="fetchShared" dense :loading="form.busy" block>
                            <v-icon>mdi-magnify</v-icon> LISTAR IMPRESORAS COMPARTIDAS</v-btn>

                    </v-col>
                    <v-col cols="12">
                        <v-data-table dense show-select item-key="name" :headers="headers"
                            :items-per-page="-1" :loading="form.busy" :items="shared"
                            v-model="form.printers"  disable-sort hide-default-footer
                            :footer-props="{ 'items-per-page-options': [-1], }"
                            class="elevation-2 rounded mt-2">
                        </v-data-table>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" @click="save" :loading="form.busy"
                    :disabled="form.printers.length == 0">RECONNECTAR</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data: () => ({
        api: "/soporte/printers",
        showModal: false,
        shared: [],
        form: new Form({
            printers: [],
            hostname: null,
            user: null,
            password: null,
            showPassword: false,
        }),
        headers: [
            { text: 'IMPRESORAS COMPARTIDAS', value: 'name' },
        ],
    }),
    methods: {
        openForm() {
            this.showModal = true;
        },
        close() {
            this.showModal = false;
            this.form.reset();
            this.form.clear();
            this.shared = [];
        },
        async save() {
            let url = this.api + '/reconnect';
            try {
                let { data } = await this.form.post(url);
                this.$emit('event:success', data);
                Swal.fire({
                    title: "Éxito",
                    text: "Impresora reconectada correctamente",
                    icon: "success",
                    confirmButtonText: "Ok",
                });
            } catch (error) {
                console.log(error);
                Swal.fire({
                    title: "Error",
                    text: this.htt_mssg(error),
                    icon: "error",
                    confirmButtonText: "Ok",
                });
            }
        },
        async fetchShared() {
            let url = this.api + '/shared-by-host'
            try {
                let { data } = await this.form.post(url);
                this.shared = data;
            } catch (error) {
                this.$toast2('error', error);
            }
        },
    }
}
</script>
<style scoped>
.v-btn--fab.v-size--small.v-btn--absolute.v-btn--top {
    top: 5px;
}
</style>

<template>
    <v-dialog v-model="showModal" width="30rem">
        <v-card>
            <v-card-title>
                <v-icon left>mdi-printer</v-icon>
                FORMULARIO IMPRESORA
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12">
                        <v-text-field dense outlined hide-details="auto" label="Nombre" v-model="form.Nombre"
                            :error="form.errors.has('Nombre')" :error-messages="form.errors.get('Nombre')"
                            clearable></v-text-field>
                    </v-col>
                    <v-col cols="12">
                        <v-autocomplete dense outlined hide-details="auto" label="Conexiones en línea" v-model="form.Conexion"
                            :error="form.errors.has('Conexion')" :error-messages="form.errors.get('Conexion')"
                            :items="printers" clearable></v-autocomplete>
                    </v-col>
                    <v-col cols="12">
                        <v-text-field dense outlined hide-details="auto" label="Conexión Actual" v-model="form.Conexion"
                            :error="form.errors.has('Conexion')" :error-messages="form.errors.get('Conexion')"
                            readonly></v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" @click="save">GUARDAR</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data: () => ({
        api: "/soporte/printers",
        showModal: false,
        printers: [],
        action: 'create',
        form: new Form({
            id: null,
            Nombre: null,
            Conexion: null,
        }),
    }),
    methods: {
        openForm(action = 'create', item) {
            this.getCrud();
            this.action = action;
            this.showModal = true;
            if (item) {
                this.form.fill(item)
                this.form.id = item.IdImpresora;
            }
        },
        close() {
            this.showModal = false;
            this.form.reset();
            this.form.clear();
        },
        async getCrud() {
            try {
                let { data } = await axios.get(this.api + '/form');
                this.printers = data.printers.map(item => {
                    return item.name
                });
            } catch (error) {
                this.$store.dispatch('notification/SHOW_ERROR', error);
            }
        },
        save() {
            let url = this.api;
            this.form.req(url, this.action)
                .then(({ data }) => {
                    this.$emit('event:success', data);
                    this.$store.dispatch('notification/SHOW_SUCCESS', 'Registro guardado correctamente');
                    this.close();
                })
                .catch(error => {
                    console.log(error);
                });
        }
    }
}
</script>
<style scoped>
.v-btn--fab.v-size--small.v-btn--absolute.v-btn--top {
    top: 5px;
}
</style>

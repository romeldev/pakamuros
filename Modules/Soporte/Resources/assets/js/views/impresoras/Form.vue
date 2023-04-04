<template>
    <v-dialog v-model="showModal" width="30rem">
        <v-card>
            <v-fab-transition>
                <v-btn color="error" fab small dark top right absolute @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-fab-transition>
            <v-card-title>FORMULARIO IMPRESORA</v-card-title>
            <v-card-text>
                <v-row>
                    <v-col cols="12">
                        <v-text-field dense outlined hide-details="auto" label="Nombre" v-model="form.Nombre"
                            :error="form.errors.has('Nombre')" :error-messages="form.errors.get('Nombre')"
                            clearable></v-text-field>
                    </v-col>
                    <v-col cols="12">
                        <v-autocomplete dense outlined hide-details="auto" label="Conexiones en linea" v-model="form.Conexion"
                            :error="form.errors.has('Conexion')" :error-messages="form.errors.get('Conexion')"
                            :items="printers" clearable></v-autocomplete>
                    </v-col>
                    <v-col cols="12">
                        <v-text-field dense outlined hide-details="auto" label="Conexion Actual" v-model="form.Conexion"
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
    props: {
        api: {
            type: String,
            required: true
        }
    },
    data: () => ({
        showModal: false,
        printers: [],
        form: new Form({
            id: null,
            Nombre: null,
            Conexion: null,
        }),
    }),
    methods: {
        open(item) {
            this.getCrud();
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
            if (this.form.id) {
                url = `${this.api}/${this.form.id}`;
            }
            this.form.post(url)
                .then(({ data }) => {
                    this.$emit('event:saved', data);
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

<template>
    <v-dialog v-model="showModal" persistent max-width="40rem">
        <v-card elevation="0">
            <v-card-title class="headline grey lighten-2">
                <span>Asociar Pago</span>
                <v-spacer></v-spacer>
                <v-btn icon @click="closeModal">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-container>
                    <v-row dense>
                        <v-col cols="12">
                            <v-alert type="warning" text>La orden de laboratorio es particular pero no tiene un pago
                                asociado, para continuar
                                con el proceso ingresar la serie y correlativo de un comprobante valido </v-alert>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field v-model="form.Serie" label="Serie" outlined dense clearable
                                hide-details="auto" :error-messages="form.errors.get('Serie')"></v-text-field>
                        </v-col>
                        <v-col cols="6">
                            <v-text-field v-model="form.Numero" label="Correlativo" outlined dense hide-details="auto" v-mask="'########'"
                                :error-messages="form.errors.get('Numero')" clearable></v-text-field>
                        </v-col>
                    </v-row>
                </v-container>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="error" text @click="closeModal">Cancelar</v-btn>
                <v-btn color="primary" text @click="onSave">Guardar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data: () => ({
        showModal: false,
        form: new Form({
            Serie: null,
            Numero: null,
            IdOrden: null,
        })
    }),
    methods: {
        openModal(item) {
            this.showModal = true;
            this.form.IdOrden = item.IdOrdenLaboratorio;
        },
        closeModal() {
            this.form.reset();
            this.form.clear();
            this.showModal = false;
        },
        async onSave() {
            try {
                await this.form.post('/lab/orden/asociar-pago');
                this.$emit('refresh');
                this.closeModal();
            } catch (error) {
                this.$toast2('error', error)
            }
        },
    },
}
</script>

<style></style>

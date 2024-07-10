<template>
    <v-card width="400" class="mx-auto mt-5" outlined>
        <v-card-title>
            Paciente
        </v-card-title>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-text-field solo
                        label="DNI"
                        placeholder="Escana el DNI"
                        v-model="form.Documento"
                        hide-details="auto"
                        :error="form.errors.has('Documento')"
                        :error-messages="form.errors.get('Documento')"
                        append-icon="mdi-magnify"
                        @keyup.enter="onSearch"
                        :loading="loading"
                        :disabled="loading"
                        clearable
                        :readonly="true"
                        @touchstart="handleTouchStart"
                        ref="dniField"
                    ></v-text-field>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import { readonly } from 'vue';

export default {

    data() {
        return {
            loading: false,
            readonly: true,

            form: new Form({
                Documento: null,
            })
        }
    },

    methods: {
        async onSearch() {
            try {
                this.loading = true;
                const {data} = await this.form.post(`/api/archivo/pacientes/${this.form.Codigo}/actualiza-reniec`);
                console.log(data)
            } catch (error) {
                console.log(error.message);
                this.$toast('error', 'Ocurrió un error al buscar el paciente')
            } finally {
                this.loading = false;
            }
        },

        handleTouchStart() {
            this.readonly = false;
            this.$nextTick(() => {
                // this.$refs.dniField.$el.querySelector('input').focus();

                this.$refs.dniField.focus();
            });
        }
    }
}
</script>

<style>

</style>
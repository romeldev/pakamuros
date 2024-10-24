<template>
    <v-card outlined>
         <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-textarea dense outlined rows="2"
                        label="Motivo de consulta"
                        v-model="form.MotivoConsulta"
                        hide-details="auto" clearable
                        :error="form.errors.has('MotivoConsulta')"
                        :error-messages="form.errors.get('MotivoConsulta')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12">
                    <v-textarea dense outlined rows="1"
                        label="Tiempo de enfermedad"
                        v-model="form.TiempoEnfermedad"
                        hide-details="auto" clearable
                        :error="form.errors.has('TiempoEnfermedad')"
                        :error-messages="form.errors.get('TiempoEnfermedad')"
                    ></v-textarea>
                </v-col>
                <v-col cols="12">
                    <v-textarea dense outlined rows="2"
                        label="Relato"
                        v-model="form.Relato"
                        hide-details="auto" clearable
                        :error="form.errors.has('Relato')"
                        :error-messages="form.errors.get('Relato')"
                    ></v-textarea>
                </v-col>
            </v-row>
        </v-card-text>
        <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn text small color="primary" @click="onSave()" :loading="saving">Guardar</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
export default {
    props: {
        IdAtencion: { type: Number },
        Anamnesis: { type: Object },
    },

    data() {
        return {
            icon: 'mdi-clipboard-edit-outline',
            title: 'ANAMNESIS',
            saving: false,

            form: new Form({
                MotivoConsulta: null,
                TiempoEnfermedad: null,
                Relato: null,
            }),
        }
    },

    watch: {
        Anamnesis: {
            immediate: true,
            deep: true,
            handler(value) {
                if(value){
                    const data = JSON.parse(JSON.stringify(value))
                    this.form.fill(data)
                }
            }
        }
    },

    methods: {
        async onSave() {
            try {
                this.saving = true
                const {data} = await this.form.put(`/externa/atenciones/${this.IdAtencion}/anamnesis`)
                this.$store.commit('externa/atencion/SET_ANAMNESIS', data.data)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al guardar datos de la anamnesis')
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style>

</style>

<template>
    <v-card outlined>
        <v-card-subtitle class="py-2 d-flex">
            <b>{{ title }}</b>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <!-- FhirServerUrl -->
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="FHIR Server (URL)"
                        v-model="form.FhirServerUrl"
                        hide-details="auto"
                        :error="form.errors.has('FhirServerUrl')"
                        :error-messages="form.errors.get('FhirServerUrl')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- FhirInterfaceUrl -->
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="FHIR Interface (URL)"
                        v-model="form.FhirInterfaceUrl"
                        hide-details="auto"
                        :error="form.errors.has('FhirInterfaceUrl')"
                        :error-messages="form.errors.get('FhirInterfaceUrl')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
            </v-row>
        </v-card-text>
        <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn small color="primary" @click="onSave()" :loading="saving">Guardar</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
export default {
    props: {
        dataForm: {
            type: Object,
            default: () => ({})
        },
        readonly: {
            type: Boolean,
            default: false
        }
    },

    data() {
        return {
            title: 'REPOSITORIO',
            saving: false,
            form: new Form({
                FhirServerUrl: null,
                FhirInterfaceUrl: null,
            })
        }
    },

    watch: {
        dataForm: {
            deep: true,
            immediate: true,
            handler: function (val) {
                if(Object.keys(val).length > 0){
                    this.form.fill(val)
                }
            },
        }
    },

    methods: {
        async onSave() {
            try {
                this.saving = true
                const {data} = await this.form.put('/common/sistema/repositorio')
                this.$emit('update', data.data)
                this.$toast('success', 'Configuracion guardada!')
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al guardar los datos')
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style>

</style>

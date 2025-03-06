<template>
    <v-card outlined>
        <v-card-subtitle class="py-2 d-flex">
            <b>{{ title }}</b>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <!-- ClientId -->
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="Client Id"
                        v-model="form.ClientId"
                        hide-details="auto"
                        :error="form.errors.has('ClientId')"
                        :error-messages="form.errors.get('ClientId')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- ClientSecret -->
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="Client Secret"
                        v-model="form.ClientSecret"
                        hide-details="auto"
                        :error="form.errors.has('ClientSecret')"
                        :error-messages="form.errors.get('ClientSecret')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- TokenUrl -->
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="Token URL"
                        v-model="form.TokenUrl"
                        hide-details="auto"
                        :error="form.errors.has('TokenUrl')"
                        :error-messages="form.errors.get('TokenUrl')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Port -->
                <!-- <v-col cols="12">
                    <v-text-field dense outlined
                        label="Port"
                        v-model="form.Port"
                        hide-details="auto"
                        :error="form.errors.has('Port')"
                        :error-messages="form.errors.get('Port')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col> -->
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
            title: 'FIRMA DIGITAL',
            saving: false,
            form: new Form({
                ClientId: null,
                ClientSecret: null,
                TokenUrl: null,
                // Port: null,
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
                const {data} = await this.form.put('/common/sistema/firma')
                this.$emit('update', data.data)
                this.$toast('success', 'Datos de FIRMA guardados!')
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

<template>
    <v-card outlined>
        <v-card-subtitle class="py-2 d-flex">
            <b>{{ title }}</b>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <!-- Url -->
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="URL"
                        v-model="form.Url"
                        hide-details="auto"
                        :error="form.errors.has('Url')"
                        :error-messages="form.errors.get('Url')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Token -->
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="Token"
                        v-model="form.Token"
                        hide-details="auto"
                        :error="form.errors.has('Token')"
                        :error-messages="form.errors.get('Token')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- OAuthClientServer -->
                <v-col cols="12">
                    <v-textarea dense outlined
                        rows="1"
                        label="OAuth Client Server"
                        v-model="form.OAuthClientServer"
                        hide-details="auto"
                        :error="form.errors.has('OAuthClientServer')"
                        :error-messages="form.errors.get('OAuthClientServer')"
                        :readonly="readonly"
                    ></v-textarea>
                </v-col>
                <!-- OAuthClientServerToken -->
                <v-col cols="12">
                    <v-textarea dense outlined
                        rows="1"
                        label="OAuth Client Server Token"
                        v-model="form.OAuthClientServerToken"
                        hide-details="auto"
                        :error="form.errors.has('OAuthClientServerToken')"
                        :error-messages="form.errors.get('OAuthClientServerToken')"
                        :readonly="readonly"
                    ></v-textarea>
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
            title: 'PK - CENTER',
            saving: false,
            form: new Form({
                Url: null,
                Token: null,
                OAuthClientServer: null,
                OAuthClientServerToken: null,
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
                const {data} = await this.form.put('/common/sistema/pkcenter')
                this.$emit('update', data.data)
                this.$toast('success', 'Datos PK-CENTER guardados!')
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

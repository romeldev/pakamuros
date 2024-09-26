<template>
    <v-card outlined>
        <v-card-subtitle class="py-2 d-flex">
            <b>{{ title }}</b>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <!-- UrlAuth -->
                <v-col cols="12"  sm="6">
                    <v-text-field dense outlined label="Url Auth" v-model="form.UrlAuth" hide-details="auto"
                        :error="form.errors.has('UrlAuth')" :error-messages="form.errors.get('UrlAuth')"
                        :readonly="readonly"></v-text-field>
                </v-col>
                <!-- UrlService -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined label="Url Service" v-model="form.UrlService" hide-details="auto"
                        :error="form.errors.has('UrlService')" :error-messages="form.errors.get('UrlService')"
                        :readonly="readonly"></v-text-field>
                </v-col>
                <!-- ClientId -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined label="Client Id" v-model="form.ClientId" hide-details="auto"
                        :error="form.errors.has('ClientId')" :error-messages="form.errors.get('ClientId')"
                        :readonly="readonly"></v-text-field>
                </v-col>
                <!-- GrantType -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined label="Grant Type" v-model="form.GrantType" hide-details="auto"
                        :error="form.errors.has('GrantType')" :error-messages="form.errors.get('GrantType')"
                        :readonly="readonly"></v-text-field>
                </v-col>
                <!-- ClientSecret -->
                <v-col cols="12">
                    <v-text-field dense outlined label="Client Secret" v-model="form.ClientSecret" hide-details="auto"
                        :error="form.errors.has('ClientSecret')" :error-messages="form.errors.get('ClientSecret')"
                        :readonly="readonly"></v-text-field>
                </v-col>
            </v-row>
        </v-card-text>
        <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn small text color="blue" @click="onSave()" :loading="saving">Guardar</v-btn>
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
            title: 'Diabetes CDC',
            saving: false,
            form: new Form({
                ClientId: null,
                ClientSecret: null,
                GrantType: null,
                UrlAuth: null,
                UrlService: null,
            })
        }
    },

    watch: {
        dataForm: {
            deep: true,
            immediate: true,
            handler: function (val) {
                if (Object.keys(val).length > 0) {
                    this.form.fill(val)
                }
            },
        }
    },

    methods: {
        async onSave() {
            try {
                this.saving = true
                const { data } = await this.form.put('/common/sistema/diabetes')
                this.$emit('update', data.data)
                this.$toast('success', 'Datos Diabetes guardados!')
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

<style></style>

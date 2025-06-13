<template>
    <v-card outlined>
        <v-card-subtitle class="py-2 d-flex">
            <b>{{ title }}</b>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <!-- Webservice -->
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="Web Service"
                        v-model="form.Webservice"
                        hide-details="auto"
                        :error="form.errors.has('Webservice')"
                        :error-messages="form.errors.get('Webservice')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- SetisisUrl -->
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="SITISIS URL"
                        v-model="form.SetisisUrl"
                        hide-details="auto"
                        :error="form.errors.has('SetisisUrl')"
                        :error-messages="form.errors.get('SetisisUrl')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Canal -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Canal"
                        v-model="form.Canal"
                        hide-details="auto"
                        :error="form.errors.has('Canal')"
                        :error-messages="form.errors.get('Canal')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Usuario -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Usuario"
                        v-model="form.Usuario"
                        hide-details="auto"
                        :error="form.errors.has('Usuario')"
                        :error-messages="form.errors.get('Usuario')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Autorizacion -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Autorización"
                        v-model="form.Autorizacion"
                        hide-details="auto"
                        :error="form.errors.has('Autorizacion')"
                        :error-messages="form.errors.get('Autorizacion')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- PasswordZip -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Password Zip"
                        v-model="form.PasswordZip"
                        hide-details="auto"
                        :error="form.errors.has('PasswordZip')"
                        :error-messages="form.errors.get('PasswordZip')"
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
            title: 'SOASIS',
            saving: false,
            form: new Form({
                Canal: null,
                Usuario: null,
                Autorizacion: null,
                Webservice: null,
                PasswordZip: null,
                SetisisUrl: null,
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
                const {data} = await this.form.put('/common/sistema/soasis')
                this.$emit('update', data.data)
                this.$toast('success', 'Datos SOASIS guardados!')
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

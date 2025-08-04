<template>
    <v-card outlined>
        <v-card-subtitle class="py-2 d-flex">
            <v-icon left>{{ icon }}</v-icon>
            <b>{{ title }}</b>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>

            <v-row>
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="URL Pakamuros Toolkit"
                        v-model="form.UrlPkmToolkit"
                        hide-details="auto"
                        :error="form.errors.has('UrlPkmToolkit')"
                        :error-messages="form.errors.get('UrlPkmToolkit')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
            </v-row>

            
        </v-card-text>
        <v-card-actions>
            <v-btn @click="getPublicIp()" :loading="loadingPubliIp" text color="info">
                <v-icon left>mdi-earth</v-icon>
                OBTENER IP PUBLICA
            </v-btn>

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
            icon: 'mdi-incognito',
            title: 'DEV TOOLS',
            loadingPubliIp: false,
            saving: false,

            form: new Form({
                UrlPkmToolkit: null,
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
                const {data} = await this.form.put('/common/sistema/core')
                this.$emit('update', data.data)
                this.$toast('success', 'Datos guardados!')
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al guardar los datos')
            } finally {
                this.saving = false
            }
        },

        async getPublicIp() {
            try {
                this.loadingPubliIp = true
                const { data } = await axios.get('/common?service=getPublicIp')
                this.$toast('success', `IP Publica ${data.data.ip}`)
            } catch (error) {
                this.$toast('error', 'Error al obtener la IP publica')
            } finally {
                this.loadingPubliIp = false
            }
        }
    }
}
</script>

<style>

</style>
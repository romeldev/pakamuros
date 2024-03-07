<template>
    <v-card outlined>
        <v-card-subtitle class="py-2 d-flex">
            <v-icon left>mdi-microsoft-windows</v-icon>
            <b>{{ title }}</b>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <span class="font-weight-bold info--text" v-if="checking">
                        <v-icon left color="info">mdi-reload-alert</v-icon>
                        CONSULTANDO ACTUALIZACIONES...
                    </span>

                    <v-btn class="warning" @click="update()" :loading="updating" v-if="updated===false">
                        <v-icon left>mdi-auto-fix</v-icon>
                        ACTUALIZAR
                    </v-btn>

                    <span class="font-weight-bold success--text" v-if="updated===true">
                        <v-icon left color="success" small>mdi-check-bold</v-icon>
                        SISTEMA ACTUALIZADO!
                    </span>
                </v-col>
                <v-col cols="12">
                    <v-btn class="warning" :loading="updating" v-if="updated===false" @click="update()">Actualizar</v-btn>
                </v-col>
            </v-row>
        </v-card-text>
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
            title: 'ACTUALIZACION DEL SISTEMA',
            saving: false,
            form: new Form({
                Url: null,
                Token: null,
            }),

            updated: null,
            checking: false,
            updating: false,


            dataCheck: {},

            dataUpdate: {},
        }
    },

    mounted() {
        this.check()
    },

    methods: {
        async check() {
            try {
                this.checking = true
                const {data} = await this.form.get('/common/sistema/check-updates')
                this.updated = data.updated
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al consultar las actualizaciones')
            } finally {
                this.checking = false
            }
        },

        async update() {
            try {
                this.updating = true
                const {data} = await this.form.post('/common/sistema/make-updates')
                console.log(data)

                if(data.success) {
                    this.updated = true
                    this.$toast('success', 'Sistema actualizado correctamente')
                    console.log('message', data.message)
                }else {
                    this.$toast('error', 'Ocurrio un error al altualizar el sistema')
                    console.warn('message', data.message)
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al altualizar el sistema')
            } finally {
                this.updating = false
            }
        },
    }
}
</script>

<style>

</style>
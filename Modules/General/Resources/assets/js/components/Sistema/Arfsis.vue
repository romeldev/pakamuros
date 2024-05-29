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
                <!-- Clave -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Clave"
                        v-model="form.Clave"
                        hide-details="auto"
                        :error="form.errors.has('Clave')"
                        :error-messages="form.errors.get('Clave')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Pkoc -->
                <v-col cols="12" sm="6">
                    <v-switch dense
                        class="ma-0 pl-5 custom-switch"
                        color="success"
                        v-model="form.PkocActivo"
                        inset
                        label="Habilitar plugin PKOC"
                        hide-details
                        true-value="1"
                        false-value="0"
                    ></v-switch>
                </v-col>
                <!-- Clave -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="PKOC URL"
                        v-model="form.PkocUrl"
                        hide-details="auto"
                        :error="form.errors.has('PkocUrl')"
                        :error-messages="form.errors.get('PkocUrl')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
            </v-row>
        </v-card-text>
        <v-card-actions>
            <v-switch dense
                class="ma-0 pl-5 custom-switch"
                v-model="form.Activo"
                inset
                label="Habilitar"
                hide-details
                true-value="1"
                false-value="0"
            ></v-switch>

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
            title: 'ARFSIS',
            saving: false,
            form: new Form({
                Url: null,
                Usuario: null,
                Clave: null,
                Activo: null,

                PkocActivo: null,
                PkocUrl: null,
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
                const {data} = await this.form.put('/common/sistema/arfsis')
                this.$emit('update', data.data)
                this.$toast('success', 'Datos ARFSIS guardados!')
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